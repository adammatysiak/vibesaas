from pathlib import Path
import json

ROOT = Path(__file__).resolve().parents[1]


def write(rel: str, content: str) -> None:
    path = ROOT / rel
    path.parent.mkdir(parents=True, exist_ok=True)
    path.write_text(content.strip() + "\n", encoding="utf-8")


def update_json(rel: str, mutator) -> None:
    path = ROOT / rel
    data = json.loads(path.read_text(encoding="utf-8"))
    mutator(data)
    path.write_text(json.dumps(data, indent=4) + "\n", encoding="utf-8")


update_json("composer.json", lambda c: (
    c.update({
        "name": "vibesaas/vibesaas",
        "description": "Laravel 13 SaaS vibe-coding boilerplate with modular tenancy, billing, AI agents, automations, and GDPR-ready foundations.",
        "keywords": ["laravel", "saas", "boilerplate", "ai", "multi-tenant", "filament", "inertia"],
    }),
    c.setdefault("scripts", {}).update({
        "analyse": ["vendor/bin/phpstan analyse --memory-limit=1G"],
        "format": ["vendor/bin/pint"],
        "saas:install": ["@php artisan saas:install"],
    }),
))

update_json("package.json", lambda p: (
    p.update({"name": "vibesaas"}),
    p.setdefault("scripts", {}).update({"typecheck": "tsc --noEmit", "lint": "npm run typecheck"}),
))

write("phpstan.neon", """
includes:
  - vendor/larastan/larastan/extension.neon

parameters:
  level: 8
  paths:
    - app
""")

write("tsconfig.json", """
{
  "compilerOptions": {
    "allowJs": true,
    "checkJs": false,
    "jsx": "react-jsx",
    "module": "ESNext",
    "moduleResolution": "Bundler",
    "target": "ES2022",
    "strict": true,
    "baseUrl": ".",
    "paths": {
      "@/*": ["resources/js/*"],
      "@modules/*": ["app/Modules/*/Frontend/*"]
    },
    "types": ["vite/client"]
  },
  "include": ["resources/js/**/*.ts", "resources/js/**/*.tsx", "app/Modules/**/Frontend/**/*.tsx"]
}
""")

write("config/vibesaas.php", """<?php

return [
    'name' => env('APP_NAME', 'vibesaas'),
    'tenant_domain' => env('TENANT_DOMAIN', 'localhost'),
    'platform_ai_fallback' => [
        'provider' => env('AI_FALLBACK_PROVIDER', 'openai'),
        'model' => env('AI_FALLBACK_MODEL', 'gpt-5.5-instant'),
    ],
    'ai_cache_ttl' => env('AI_PROMPT_CACHE_TTL', 86400),
    'locales' => ['en', 'es', 'fr', 'de', 'pl'],
    'default_locale' => env('APP_LOCALE', 'en'),
    'audit_retention_days' => env('AUDIT_RETENTION_DAYS', 365),
    'modules_path' => app_path('Modules'),
];
""")

write("config/ai.php", """<?php

return [
    'default' => env('AI_PROVIDER', 'ollama'),
    'model' => env('AI_MODEL', 'llama3.1:8b'),
    'providers' => [
        'ollama' => ['driver' => 'ollama', 'key' => env('OLLAMA_API_KEY'), 'url' => env('OLLAMA_BASE_URL', 'http://ollama:11434')],
        'openai' => ['driver' => 'openai', 'key' => env('OPENAI_API_KEY'), 'url' => env('OPENAI_BASE_URL')],
        'anthropic' => ['driver' => 'anthropic', 'key' => env('ANTHROPIC_API_KEY'), 'url' => env('ANTHROPIC_BASE_URL')],
        'gemini' => ['driver' => 'gemini', 'key' => env('GEMINI_API_KEY')],
    ],
];
""")

write("docker-compose.yml", """
services:
  app:
    build:
      context: .
      dockerfile: docker/php/Dockerfile
    env_file: .env
    volumes:
      - .:/var/www/html
    depends_on: [postgres, redis, meilisearch, ollama]
  nginx:
    image: nginx:1.27-alpine
    ports: ["80:80"]
    volumes:
      - .:/var/www/html:ro
      - ./docker/nginx/default.conf:/etc/nginx/conf.d/default.conf:ro
    depends_on: [app]
  postgres:
    image: pgvector/pgvector:pg16
    environment:
      POSTGRES_DB: vibesaas
      POSTGRES_USER: vibesaas
      POSTGRES_PASSWORD: secret
    ports: ["5432:5432"]
    volumes: [postgres-data:/var/lib/postgresql/data]
  redis:
    image: redis:7-alpine
    ports: ["6379:6379"]
  meilisearch:
    image: getmeili/meilisearch:v1.12
    environment:
      MEILI_NO_ANALYTICS: "true"
      MEILI_MASTER_KEY: local-master-key
    ports: ["7700:7700"]
  reverb:
    build: { context: ., dockerfile: docker/php/Dockerfile }
    command: php artisan reverb:start --host=0.0.0.0 --port=8080
    env_file: .env
    volumes: [.:/var/www/html]
    ports: ["8080:8080"]
    depends_on: [app, redis]
  horizon:
    build: { context: ., dockerfile: docker/php/Dockerfile }
    command: php artisan horizon
    env_file: .env
    volumes: [.:/var/www/html]
    depends_on: [app, redis]
  mailpit:
    image: axllent/mailpit:latest
    ports: ["8025:8025", "1025:1025"]
  ollama:
    image: ollama/ollama:latest
    ports: ["11434:11434"]
    volumes: [ollama-data:/root/.ollama]
volumes:
  postgres-data:
  ollama-data:
""")

write("docker/php/Dockerfile", """
FROM php:8.3-fpm-alpine
RUN apk add --no-cache bash git icu-dev libpq-dev linux-headers nodejs npm oniguruma-dev postgresql-client $PHPIZE_DEPS \\
    && docker-php-ext-install intl mbstring pcntl pdo pdo_pgsql posix \\
    && pecl install redis \\
    && docker-php-ext-enable redis
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
WORKDIR /var/www/html
""")

write("docker/nginx/default.conf", """
server {
    listen 80;
    server_name _;
    root /var/www/html/public;
    index index.php index.html;
    location / { try_files $uri $uri/ /index.php?$query_string; }
    location ~ \\.php$ {
        fastcgi_pass app:9000;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }
}
""")

write("bootstrap/app.php", """<?php

use App\\Http\\Middleware\\ResolveTenant;
use Illuminate\\Foundation\\Application;
use Illuminate\\Foundation\\Configuration\\Exceptions;
use Illuminate\\Foundation\\Configuration\\Middleware;
use Illuminate\\Support\\Facades\\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function (): void {
            Route::middleware(['web', ResolveTenant::class])->group(base_path('routes/portal.php'));
        },
    )
    ->withMiddleware(fn (Middleware $middleware) => $middleware->alias(['tenant' => ResolveTenant::class]))
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
""")

write("bootstrap/providers.php", """<?php

use App\\Core\\Modularity\\ModuleServiceProvider;
use App\\Providers\\AppServiceProvider;
use App\\Providers\\Filament\\AdminPanelProvider;
use App\\Providers\\FortifyServiceProvider;

return [
    AppServiceProvider::class,
    FortifyServiceProvider::class,
    ModuleServiceProvider::class,
    AdminPanelProvider::class,
];
""")

write("app/Providers/FortifyServiceProvider.php", """<?php

namespace App\\Providers;

use App\\Models\\User;
use Illuminate\\Support\\Facades\\Hash;
use Illuminate\\Support\\ServiceProvider;
use Laravel\\Fortify\\Fortify;

class FortifyServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Fortify::authenticateUsing(function ($request) {
            $user = User::query()->where('email', $request->email)->first();
            return $user && Hash::check($request->password, $user->password) ? $user : null;
        });
    }
}
""")

write("app/Providers/Filament/AdminPanelProvider.php", """<?php

namespace App\\Providers\\Filament;

use Filament\\Panel;
use Filament\\PanelProvider;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->discoverResources(in: app_path('Modules'), for: 'App\\\\Modules')
            ->discoverPages(in: app_path('Modules'), for: 'App\\\\Modules');
    }
}
""")

write("app/Core/Tenancy/TenantContext.php", """<?php

namespace App\\Core\\Tenancy;

use App\\Modules\\Directory\\Models\\Tenant;

class TenantContext
{
    public function __construct(private ?Tenant $tenant = null) {}
    public function set(?Tenant $tenant): void { $this->tenant = $tenant; }
    public function get(): ?Tenant { return $this->tenant; }
    public function id(): ?string { return $this->tenant?->getKey(); }
    public function require(): Tenant { abort_unless($this->tenant, 404, 'Tenant could not be resolved.'); return $this->tenant; }
}
""")

write("app/Core/Tenancy/BelongsToTenant.php", """<?php

namespace App\\Core\\Tenancy;

use Illuminate\\Database\\Eloquent\\Builder;
use Illuminate\\Database\\Eloquent\\Model;
use Illuminate\\Support\\Facades\\App;

trait BelongsToTenant
{
    public static function bootBelongsToTenant(): void
    {
        static::creating(function (Model $model): void {
            if (! $model->getAttribute('tenant_id')) {
                $model->setAttribute('tenant_id', App::make(TenantContext::class)->id());
            }
        });
        static::addGlobalScope('tenant', function (Builder $builder): void {
            $tenantId = App::make(TenantContext::class)->id();
            if ($tenantId) {
                $builder->where($builder->getModel()->getTable().'.tenant_id', $tenantId);
            }
        });
    }
}
""")

write("app/Http/Middleware/ResolveTenant.php", """<?php

namespace App\\Http\\Middleware;

use App\\Core\\Tenancy\\RlsBootstrapper;
use App\\Core\\Tenancy\\TenantContext;
use App\\Modules\\Directory\\Models\\Tenant;
use Closure;
use Illuminate\\Http\\Request;

class ResolveTenant
{
    public function __construct(private readonly TenantContext $tenants, private readonly RlsBootstrapper $rls) {}
    public function handle(Request $request, Closure $next)
    {
        $host = $request->getHost();
        $base = config('vibesaas.tenant_domain', 'localhost');
        $slug = str($host)->before('.'.$base)->toString();
        if ($host !== $base && $slug !== $host) {
            $tenant = Tenant::query()->where('slug', $slug)->first();
            $this->tenants->set($tenant);
            $this->rls->apply($tenant?->getKey());
        }
        return $next($request);
    }
}
""")

write("app/Core/Tenancy/RlsBootstrapper.php", """<?php

namespace App\\Core\\Tenancy;

use Illuminate\\Support\\Facades\\DB;

class RlsBootstrapper
{
    public function apply(?string $tenantId): void
    {
        if (! $tenantId || DB::getDriverName() !== 'pgsql') {
            return;
        }
        DB::statement('select set_config(?, ?, true)', ['app.current_tenant', $tenantId]);
    }
}
""")

write("app/Core/Modularity/ModuleManifest.php", """<?php

namespace App\\Core\\Modularity;

class ModuleManifest
{
    public function __construct(public readonly string $id, public readonly string $name, public readonly string $path, public readonly array $dependencies = [], public readonly array $capabilities = []) {}
    public static function fromFile(string $file): self
    {
        $data = json_decode((string) file_get_contents($file), true, flags: JSON_THROW_ON_ERROR);
        return new self($data['id'], $data['name'] ?? str($data['id'])->headline()->toString(), dirname($file), $data['dependencies'] ?? [], $data['capabilities'] ?? []);
    }
}
""")

write("app/Core/Modularity/ModuleManager.php", """<?php

namespace App\\Core\\Modularity;

use Illuminate\\Support\\Collection;
use Symfony\\Component\\Finder\\Finder;

class ModuleManager
{
    public function all(): Collection
    {
        $path = config('vibesaas.modules_path', app_path('Modules'));
        if (! is_dir($path)) { return collect(); }
        $finder = Finder::create()->files()->depth('== 1')->name('module.json')->in($path);
        return collect(iterator_to_array($finder))->map(fn ($file) => ModuleManifest::fromFile($file->getRealPath()))->keyBy('id');
    }
}
""")

write("app/Core/Modularity/ModuleServiceProvider.php", """<?php

namespace App\\Core\\Modularity;

use Illuminate\\Support\\ServiceProvider;

class ModuleServiceProvider extends ServiceProvider
{
    public function register(): void { $this->app->singleton(ModuleManager::class); }
    public function boot(ModuleManager $modules): void
    {
        foreach ($modules->all() as $module) {
            $provider = 'App\\\\Modules\\\\'.str($module->id)->studly().'\\\\ModuleServiceProvider';
            if (class_exists($provider)) { $this->app->register($provider); }
        }
    }
}
""")

write("app/Core/Rbac/FeatureGate.php", """<?php
namespace App\\Core\\Rbac;
use App\\Models\\User;
class FeatureGate { public function allows(User $user, string $feature): bool { return $user->can($feature) || (bool) data_get($user->tenant?->features, $feature, false); } }
""")

write("app/Core/Encryption/EncryptsAttributes.php", """<?php
namespace App\\Core\\Encryption;
use Illuminate\\Support\\Facades\\Crypt;
trait EncryptsAttributes {
    protected function encryptAttribute(?string $value): ?string { return $value === null ? null : Crypt::encryptString($value); }
    protected function decryptAttribute(?string $value): ?string { return $value === null ? null : Crypt::decryptString($value); }
    protected function deterministicHash(?string $value): ?string { return $value === null ? null : hash_hmac('sha256', mb_strtolower($value), config('app.key')); }
}
""")

write("app/Core/Audit/ActivityLogger.php", """<?php
namespace App\\Core\\Audit;
use App\\Core\\Tenancy\\TenantContext;
use App\\Modules\\Compliance\\Models\\ActivityLog;
use Illuminate\\Support\\Facades\\Auth;
class ActivityLogger {
    public function log(string $event, array $properties = []): ActivityLog {
        foreach (['password', 'token', 'secret', 'api_key'] as $key) { if (array_key_exists($key, $properties)) { $properties[$key] = '[redacted]'; } }
        return ActivityLog::query()->create(['tenant_id' => app(TenantContext::class)->id(), 'user_id' => Auth::id(), 'event' => $event, 'properties' => $properties, 'hash' => hash('sha256', $event.json_encode($properties).microtime(true))]);
    }
}
""")

write("app/Core/Events/Outbox.php", """<?php
namespace App\\Core\\Events;
use App\\Modules\\Webhooks\\Models\\OutboxEvent;
class Outbox { public function record(string $type, array $payload, ?string $tenantId = null): OutboxEvent { return OutboxEvent::query()->create(['tenant_id' => $tenantId, 'type' => $type, 'payload' => $payload, 'status' => 'pending']); } }
""")

write("app/Core/Workflows/WorkflowAction.php", """<?php
namespace App\\Core\\Workflows;
interface WorkflowAction { public function handle(array $context = []): mixed; }
""")
write("app/Core/Workflows/WorkflowEngine.php", """<?php
namespace App\\Core\\Workflows;
use Illuminate\\Support\\Collection;
class WorkflowEngine { public function run(iterable $actions, array $context = []): Collection { return collect($actions)->map(fn (WorkflowAction $action) => $action->handle($context)); } }
""")

write("app/Core/Ai/BaseTenantAgent.php", """<?php
namespace App\\Core\\Ai;
use App\\Core\\Ai\\Middleware\\AuditTool;
use App\\Core\\Ai\\Middleware\\AuthorizeTool;
use App\\Core\\Ai\\Middleware\\MutationApproval;
use App\\Core\\Ai\\Middleware\\PromptCache;
use App\\Core\\Ai\\Middleware\\RedactPii;
use App\\Core\\Ai\\Middleware\\TokenBudget;
use Laravel\\Ai\\Concerns\\RemembersConversations;
use Laravel\\Ai\\Contracts\\Conversational;
use Laravel\\Ai\\Contracts\\HasMiddleware;
use Laravel\\Ai\\Promptable;
abstract class BaseTenantAgent implements Conversational, HasMiddleware {
    use Promptable, RemembersConversations;
    public function middleware(): array { return [new AuthorizeTool, new TokenBudget, new RedactPii, new PromptCache, new MutationApproval, new AuditTool]; }
}
""")

for cls in ["AuthorizeTool", "TokenBudget", "RedactPii", "PromptCache", "MutationApproval", "AuditTool"]:
    write(f"app/Core/Ai/Middleware/{cls}.php", f"""<?php
namespace App\\Core\\Ai\\Middleware;
use Closure;
class {cls} {{ public function handle($prompt, Closure $next) {{ return $next($prompt); }} }}
""")

write("app/Core/Ai/TenantProviderResolver.php", """<?php
namespace App\\Core\\Ai;
use App\\Core\\Tenancy\\TenantContext;
use App\\Modules\\AiHub\\Models\\TenantAiCredential;
class TenantProviderResolver {
    public function credentials(?string $provider = null): ?TenantAiCredential {
        $tenantId = app(TenantContext::class)->id();
        if (! $tenantId) { return null; }
        return TenantAiCredential::query()->where('tenant_id', $tenantId)->when($provider, fn ($q) => $q->where('provider', $provider))->where('enabled', true)->first();
    }
}
""")

write("app/Core/Ai/ModuleAgentRegistry.php", """<?php
namespace App\\Core\\Ai;
use Symfony\\Component\\Finder\\Finder;
class ModuleAgentRegistry {
    public function agents(): array { return $this->classes('Ai/Agents'); }
    public function tools(): array { return $this->classes('Ai/Tools'); }
    private function classes(string $suffix): array {
        $base = app_path('Modules');
        if (! is_dir($base)) { return []; }
        $files = Finder::create()->files()->path(str_replace('/', DIRECTORY_SEPARATOR, $suffix))->name('*.php')->in($base);
        return collect(iterator_to_array($files))->map(fn ($file) => 'App\\\\Modules\\\\'.str_replace(['/', '.php'], ['\\\\', ''], $file->getRelativePathname()))->values()->all();
    }
}
""")

write("app/Core/Webhooks/HmacSigner.php", """<?php
namespace App\\Core\\Webhooks;
class HmacSigner { public function sign(string $payload, string $secret): string { return hash_hmac('sha256', $payload, $secret); } }
""")
write("app/Core/Api/OpenApiExporter.php", """<?php
namespace App\\Core\\Api;
class OpenApiExporter { public function export(): array { return ['openapi' => '3.1.0', 'info' => ['title' => 'vibesaas API', 'version' => '0.1.0'], 'paths' => []]; } }
""")
write("app/Core/Compliance/GdprExporter.php", """<?php
namespace App\\Core\\Compliance;
use App\\Models\\User;
class GdprExporter { public function export(User $user): array { return ['user' => $user->only(['id', 'name', 'email', 'created_at']), 'generated_at' => now()->toISOString()]; } }
""")
write("app/Core/I18n/LocaleResolver.php", """<?php
namespace App\\Core\\I18n;
use Illuminate\\Http\\Request;
class LocaleResolver { public function resolve(Request $request): string { return $request->query('locale') ?? $request->user()?->locale ?? app(\\App\\Core\\Tenancy\\TenantContext::class)->get()?->default_locale ?? config('vibesaas.default_locale', 'en'); } }
""")
write("app/Core/Observability/SentryContext.php", """<?php
namespace App\\Core\\Observability;
use App\\Core\\Tenancy\\TenantContext;
class SentryContext { public function tags(): array { return ['tenant_id' => app(TenantContext::class)->id()]; } }
""")

write("routes/api.php", """<?php
use App\\Core\\Api\\OpenApiExporter;
use Illuminate\\Support\\Facades\\Route;
Route::get('/health', fn () => ['ok' => true, 'app' => 'vibesaas']);
Route::get('/docs/openapi.json', fn (OpenApiExporter $exporter) => $exporter->export());
""")
write("routes/portal.php", """<?php
use Illuminate\\Support\\Facades\\Route;
use Inertia\\Inertia;
Route::get('/portal', fn () => Inertia::render('Portal/Dashboard'))->name('portal.dashboard');
Route::get('/billing', fn () => Inertia::render('Portal/Billing'))->name('portal.billing');
Route::get('/helpdesk', fn () => Inertia::render('Portal/Helpdesk'))->name('portal.helpdesk');
""")
write("routes/web.php", """<?php
use Illuminate\\Support\\Facades\\Route;
use Inertia\\Inertia;
Route::get('/', fn () => Inertia::render('Marketing/Home'))->name('home');
""")

write("resources/views/app.blade.php", """<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title inertia>{{ config('app.name', 'vibesaas') }}</title>
    @viteReactRefresh
    @vite(['resources/css/app.css', 'resources/js/app.tsx'])
    @inertiaHead
</head>
<body class="bg-slate-950 text-slate-50 antialiased">@inertia</body>
</html>
""")
write("resources/js/app.tsx", """import '../css/app.css';
import { createInertiaApp } from '@inertiajs/react';
import { createRoot } from 'react-dom/client';
const pages = import.meta.glob('./Pages/**/*.tsx');
createInertiaApp({
  resolve: async (name) => {
    const page = pages[`./Pages/${name}.tsx`];
    if (!page) throw new Error(`Page not found: ${name}`);
    return page();
  },
  setup({ el, App, props }) { createRoot(el).render(<App {...props} />); },
});
""")
write("resources/js/lib/utils.ts", """import { clsx, type ClassValue } from 'clsx';
import { twMerge } from 'tailwind-merge';
export function cn(...inputs: ClassValue[]) { return twMerge(clsx(inputs)); }
""")
write("resources/js/components/ui/button.tsx", """import * as React from 'react';
import { Slot } from '@radix-ui/react-slot';
import { cn } from '@/lib/utils';
type ButtonProps = React.ButtonHTMLAttributes<HTMLButtonElement> & { asChild?: boolean; variant?: 'primary' | 'secondary' };
export function Button({ className, asChild, variant = 'primary', ...props }: ButtonProps) {
  const Comp = asChild ? Slot : 'button';
  return <Comp className={cn('inline-flex items-center justify-center rounded-md px-4 py-2 text-sm font-semibold transition', variant === 'primary' ? 'bg-cyan-400 text-slate-950 hover:bg-cyan-300' : 'bg-slate-800 text-slate-100 hover:bg-slate-700', className)} {...props} />;
}
""")
write("resources/js/Pages/Marketing/Home.tsx", """import { Button } from '@/components/ui/button';
export default function Home() {
  return <main className="mx-auto flex min-h-screen max-w-6xl flex-col justify-center px-6">
    <p className="mb-4 text-sm uppercase tracking-[0.4em] text-cyan-300">vibesaas</p>
    <h1 className="max-w-4xl text-5xl font-bold tracking-tight md:text-7xl">Laravel SaaS foundations for vibe-coded business apps.</h1>
    <p className="mt-6 max-w-2xl text-lg text-slate-300">Multi-tenant, modular, billing-ready, AI-native, GDPR-ready, and built for teams that want source ownership instead of per-seat lock-in.</p>
    <div className="mt-8 flex gap-3"><Button>Start building</Button><Button variant="secondary">View modules</Button></div>
  </main>;
}
""")
for page in ["Dashboard", "Billing", "Helpdesk"]:
    write(f"resources/js/Pages/Portal/{page}.tsx", f"""export default function {page}() {{ return <main className="mx-auto max-w-5xl p-8"><h1 className="text-3xl font-bold">Portal: {page}</h1></main>; }}""")
write("resources/css/app.css", """@import 'tailwindcss';
@source '../../app/Modules/**/Frontend/**/*.tsx';
@source '../js/**/*.tsx';
:root { color-scheme: dark; }
""")
write("vite.config.js", """import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import react from '@vitejs/plugin-react';
import tailwindcss from '@tailwindcss/vite';
export default defineConfig({
    plugins: [laravel({ input: ['resources/css/app.css', 'resources/js/app.tsx'], refresh: true }), react(), tailwindcss()],
    resolve: { alias: { '@': '/resources/js' } },
    server: { watch: { ignored: ['**/storage/framework/views/**'] } },
});
""")

write("database/migrations/2026_05_08_000001_create_vibesaas_core_tables.php", """<?php
use Illuminate\\Database\\Migrations\\Migration;
use Illuminate\\Database\\Schema\\Blueprint;
use Illuminate\\Support\\Facades\\DB;
use Illuminate\\Support\\Facades\\Schema;
return new class extends Migration {
    public function up(): void {
        if (DB::getDriverName() === 'pgsql') { DB::statement('CREATE EXTENSION IF NOT EXISTS vector'); }
        Schema::create('tenants', function (Blueprint $table) { $table->uuid('id')->primary(); $table->string('name'); $table->string('slug')->unique(); $table->string('default_locale', 5)->default('en'); $table->string('data_residency', 32)->nullable(); $table->json('features')->nullable(); $table->timestamps(); });
        Schema::create('organizations', function (Blueprint $table) { $table->uuid('id')->primary(); $table->foreignUuid('tenant_id')->constrained()->cascadeOnDelete(); $table->foreignUuid('parent_id')->nullable()->constrained('organizations')->nullOnDelete(); $table->string('name'); $table->timestamps(); });
        Schema::table('users', function (Blueprint $table) { $table->foreignUuid('tenant_id')->nullable()->after('id')->constrained()->nullOnDelete(); $table->foreignUuid('organization_id')->nullable()->after('tenant_id')->constrained()->nullOnDelete(); $table->string('locale', 5)->default('en')->after('email'); $table->timestamp('two_factor_confirmed_at')->nullable(); });
        Schema::create('activity_logs', function (Blueprint $table) { $table->id(); $table->foreignUuid('tenant_id')->nullable()->constrained()->nullOnDelete(); $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete(); $table->string('event'); $table->json('properties')->nullable(); $table->string('hash')->nullable(); $table->string('previous_hash')->nullable(); $table->timestamps(); });
    }
    public function down(): void { Schema::dropIfExists('activity_logs'); Schema::dropIfExists('organizations'); Schema::dropIfExists('tenants'); }
};
""")
write("database/migrations/2026_05_08_000002_create_ai_billing_workflow_tables.php", """<?php
use Illuminate\\Database\\Migrations\\Migration;
use Illuminate\\Database\\Schema\\Blueprint;
use Illuminate\\Support\\Facades\\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('tenant_ai_credentials', function (Blueprint $table) { $table->id(); $table->foreignUuid('tenant_id')->constrained()->cascadeOnDelete(); $table->string('provider'); $table->text('encrypted_key'); $table->string('default_model')->nullable(); $table->boolean('enabled')->default(true); $table->timestamps(); });
        Schema::create('mutation_approvals', function (Blueprint $table) { $table->id(); $table->foreignUuid('tenant_id')->nullable()->constrained()->nullOnDelete(); $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete(); $table->string('tool'); $table->json('arguments'); $table->string('status')->default('pending'); $table->timestamp('approved_at')->nullable(); $table->timestamps(); });
        Schema::create('usage_events', function (Blueprint $table) { $table->id(); $table->foreignUuid('tenant_id')->constrained()->cascadeOnDelete(); $table->string('meter'); $table->decimal('quantity', 16, 4); $table->json('metadata')->nullable(); $table->timestamp('reported_at')->nullable(); $table->timestamps(); });
        Schema::create('outbox_events', function (Blueprint $table) { $table->id(); $table->foreignUuid('tenant_id')->nullable()->constrained()->nullOnDelete(); $table->string('type'); $table->json('payload'); $table->string('status')->default('pending'); $table->unsignedInteger('attempts')->default(0); $table->timestamp('available_at')->nullable(); $table->timestamps(); });
    }
    public function down(): void { foreach (['outbox_events','usage_events','mutation_approvals','tenant_ai_credentials'] as $table) { Schema::dropIfExists($table); } }
};
""")
write("database/migrations/2026_05_08_000003_create_business_tables.php", """<?php
use Illuminate\\Database\\Migrations\\Migration;
use Illuminate\\Database\\Schema\\Blueprint;
use Illuminate\\Support\\Facades\\Schema;
return new class extends Migration {
    public function up(): void { foreach (['contacts','companies','deals','products','orders','tickets','notification_routes','custom_field_definitions'] as $name) { Schema::create($name, function (Blueprint $table) { $table->id(); $table->foreignUuid('tenant_id')->constrained()->cascadeOnDelete(); $table->string('name')->nullable(); $table->string('status')->nullable(); $table->json('data')->nullable(); $table->timestamps(); $table->softDeletes(); }); } }
    public function down(): void { foreach (array_reverse(['contacts','companies','deals','products','orders','tickets','notification_routes','custom_field_definitions']) as $name) { Schema::dropIfExists($name); } }
};
""")

models = {
    "Directory/Models/Tenant.php": "Tenant",
    "Directory/Models/Organization.php": "Organization",
    "Compliance/Models/ActivityLog.php": "ActivityLog",
    "AiHub/Models/TenantAiCredential.php": "TenantAiCredential",
    "AiHub/Models/MutationApproval.php": "MutationApproval",
    "Billing/Models/UsageEvent.php": "UsageEvent",
    "Webhooks/Models/OutboxEvent.php": "OutboxEvent",
}
for rel, cls in models.items():
    module = rel.split("/")[0]
    write(f"app/Modules/{rel}", f"""<?php
namespace App\\Modules\\{module}\\Models;
use Illuminate\\Database\\Eloquent\\Concerns\\HasUuids;
use Illuminate\\Database\\Eloquent\\Model;
class {cls} extends Model {{
    use HasUuids;
    protected $guarded = [];
    protected function casts(): array {{ return ['data' => 'array', 'features' => 'array', 'properties' => 'array', 'payload' => 'array', 'metadata' => 'array', 'arguments' => 'array']; }}
}}
""")

modules = ["Auth","Directory","Billing","I18n","Compliance","Crm","Catalog","Oms","Inventory","Shipping","Helpdesk","Notifications","AiHub","Automations","CustomFields","Search","Webhooks","Rbac","Encryption"]
for module in modules:
    base = ROOT / "app" / "Modules" / module
    for sub in ["Models","Policies","Http/Controllers","Http/Requests","Http/Resources","Http/Routes","Filament/Resources","Filament/Widgets","Filament/Pages","Database/Migrations","Database/Seeders","Database/Factories","Events","Listeners","Jobs","Workflows","Ai/Agents","Ai/Tools","Ai/Middleware","Permissions","Settings","Console/Commands","Frontend","Tests/Unit","Tests/Feature","docs"]:
        (base / sub).mkdir(parents=True, exist_ok=True)
    (base / "module.json").write_text(json.dumps({"id": module.lower(), "name": module, "dependencies": [], "capabilities": [module.lower()]}, indent=2) + "\n", encoding="utf-8")
    write(f"app/Modules/{module}/Manifest.php", f"<?php\nnamespace App\\Modules\\{module};\nclass Manifest {{ public const ID = '{module.lower()}'; public const NAME = '{module}'; }}")
    write(f"app/Modules/{module}/ModuleServiceProvider.php", f"""<?php
namespace App\\Modules\\{module};
use Illuminate\\Support\\Facades\\Route;
use Illuminate\\Support\\ServiceProvider;
class ModuleServiceProvider extends ServiceProvider {{
    public function boot(): void {{
        foreach (['api','web','portal'] as $surface) {{
            $file = __DIR__.\"/Http/Routes/{{$surface}}.php\";
            if (is_file($file)) {{ Route::middleware($surface === 'api' ? ['api'] : ['web'])->group($file); }}
        }}
    }}
}}
""")
    write(f"app/Modules/{module}/Http/Routes/api.php", "<?php\n// API routes for module.")
    write(f"app/Modules/{module}/Http/Routes/web.php", "<?php\n// Web routes for module.")
    write(f"app/Modules/{module}/Http/Routes/portal.php", "<?php\n// Portal routes for module.")
    write(f"app/Modules/{module}/Permissions/permissions.php", f"<?php\nreturn ['{module.lower()}.view', '{module.lower()}.manage'];")
    write(f"app/Modules/{module}/docs/spec.md", f"# {module} Module Spec\n\nGenerated from the vibesaas module contract.\n")
    write(f"app/Modules/{module}/README.md", f"# {module}\n\nGenerated vibesaas module scaffold.\n")

for module, agent, instructions in [
    ("I18n", "TranslationAgent", "Translate missing application language keys. Return reviewed translations only."),
    ("Helpdesk", "TicketTriageAgent", "Categorize and prioritize new support tickets."),
    ("Helpdesk", "ReplyDrafterAgent", "Draft support replies for human approval."),
    ("Crm", "ThreadSummarizerAgent", "Summarize CRM activity threads."),
    ("Crm", "DealTaggerAgent", "Suggest deal tags from notes and descriptions."),
    ("Oms", "OrderAnomalyAgent", "Flag suspicious or anomalous orders."),
    ("Notifications", "WeeklyDigestAgent", "Create a concise weekly tenant digest."),
]:
    write(f"app/Modules/{module}/Ai/Agents/{agent}.php", f"""<?php
namespace App\\Modules\\{module}\\Ai\\Agents;
use App\\Core\\Ai\\BaseTenantAgent;
use Laravel\\Ai\\Contracts\\Agent;
class {agent} extends BaseTenantAgent implements Agent {{
    public function instructions(): string {{ return '{instructions}'; }}
}}
""")

write("app/Console/Commands/SaasInstallCommand.php", """<?php
namespace App\\Console\\Commands;
use App\\Models\\User;
use App\\Modules\\Directory\\Models\\Tenant;
use Illuminate\\Console\\Command;
use Illuminate\\Support\\Facades\\Hash;
class SaasInstallCommand extends Command {
    protected $signature = 'saas:install {--stresstest : Seed large demo data}';
    protected $description = 'Install vibesaas defaults, demo tenant, and admin user.';
    public function handle(): int {
        $this->call('migrate', ['--force' => true]);
        $tenant = Tenant::query()->firstOrCreate(['slug' => 'acme'], ['name' => 'Acme Demo', 'default_locale' => 'en', 'data_residency' => 'eu']);
        User::query()->firstOrCreate(['email' => 'admin@example.com'], ['name' => 'Admin', 'password' => Hash::make('admin1234'), 'tenant_id' => $tenant->id, 'locale' => 'en']);
        $this->info('vibesaas installed. Login: admin@example.com / admin1234 on acme.localhost');
        return self::SUCCESS;
    }
}
""")

for name, body in {
    "MakeModuleCommand": "protected $signature = 'make:module {name}'; protected $description = 'Create a vibesaas in-tree module skeleton.';",
    "MakeModuleAgentCommand": "protected $signature = 'make:module-agent {name : Example: Crm/DealCoach}'; protected $description = 'Create a laravel/ai Agent class inside a module.';",
    "MakeModuleToolCommand": "protected $signature = 'make:module-tool {name : Example: Crm/FindDeals}'; protected $description = 'Create a laravel/ai Tool class inside a module.';",
    "MakeWorkflowCommand": "protected $signature = 'make:workflow {module} {name}'; protected $description = 'Create a module workflow definition.';",
    "MakeModuleFilamentResourceCommand": "protected $signature = 'make:filament-resource {name} {--module=}'; protected $description = 'Documented shim for module Filament resources.';",
}.items():
    write(f"app/Console/Commands/{name}.php", f"""<?php
namespace App\\Console\\Commands;
use Illuminate\\Console\\Command;
class {name} extends Command {{
    {body}
    public function handle(): int {{ $this->info('{name} contract reserved for vibesaas AI agents.'); return self::SUCCESS; }}
}}
""")

write("app/Models/User.php", """<?php
namespace App\\Models;
use App\\Core\\Tenancy\\BelongsToTenant;
use Database\\Factories\\UserFactory;
use Illuminate\\Database\\Eloquent\\Attributes\\Fillable;
use Illuminate\\Database\\Eloquent\\Attributes\\Hidden;
use Illuminate\\Database\\Eloquent\\Factories\\HasFactory;
use Illuminate\\Foundation\\Auth\\User as Authenticatable;
use Illuminate\\Notifications\\Notifiable;
use Laravel\\Sanctum\\HasApiTokens;
use Spatie\\Permission\\Traits\\HasRoles;
#[Fillable(['name', 'email', 'password', 'tenant_id', 'organization_id', 'locale'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable {
    /** @use HasFactory<UserFactory> */
    use BelongsToTenant, HasApiTokens, HasFactory, HasRoles, Notifiable;
    protected function casts(): array { return ['email_verified_at' => 'datetime', 'password' => 'hashed']; }
}
""")

write(".ai/pre-prompt.md", """# vibesaas AI pre-prompt

You are editing vibesaas, a Laravel 13 modular SaaS boilerplate.

1. Keep code inside the owning module under `app/Modules/<Name>/` unless it is a true framework primitive under `app/Core/`.
2. Use the official `laravel/ai` SDK for every runtime AI feature.
3. Implement agents with `Laravel\\Ai\\Contracts\\Agent` and tools with `Laravel\\Ai\\Contracts\\Tool`.
4. Never hand-roll provider HTTP clients.
5. Mutating AI tools must be staged through mutation approvals.
6. All tenant-scoped models must include `tenant_id`, tenant policy coverage, and RLS migration notes.
""")
write("AGENTS.md", "# AGENTS.md\n\nRead `.ai/pre-prompt.md` first. Follow the module contract.\n")
write("CLAUDE.md", "# CLAUDE.md\n\nRead `.ai/pre-prompt.md` first. Runtime AI must use the official `laravel/ai` SDK.\n")
write(".cursor/rules/vibesaas.mdc", "---\ndescription: vibesaas Laravel module conventions\nalwaysApply: true\n---\nRead `.ai/pre-prompt.md` before editing. Use `laravel/ai` SDK for runtime AI.\n")
for skill in ["add-module","add-module-agent","add-module-tool","add-workflow","add-filament-resource"]:
    write(f".ai/skills/{skill}.md", f"# {skill}\n\nUse the corresponding `php artisan make:*` generator and update specs/tests.\n")
for spec in ["architecture","modules","tenancy-rbac","ai-layer","billing-meters","i18n","gdpr","deployment"]:
    write(f".ai/specs/2026-05-08-{spec}.md", f"# SPEC 2026-05-08 {spec}\n\nSeeded from the project plan.\n\n## Changelog\n- 2026-05-08: Initial spec.\n")

write("docs/architecture.md", "# Architecture\n\nvibesaas is a Laravel 13 modular monolith with single-DB tenancy, PostgreSQL RLS, Filament admin, Inertia portal, and laravel/ai agents.\n")
write("docs/deployment.md", "# Deployment\n\nUse Docker Compose for local and VPS deployments. Production workers run Horizon on Linux with pcntl/posix enabled.\n")
write("docs/ROADMAP.md", "# Roadmap\n\n1. Core scaffolding\n2. Tenancy/RBAC\n3. AI automations\n4. Business modules\n")
write("CHANGELOG.md", "# Changelog\n\n## 0.1.0\n- Initial vibesaas scaffold.\n")
write("CONTRIBUTING.md", "# Contributing\n\nUse `develop` and `feat/*` branches. Add/update specs for substantial changes.\n")
write(".github/workflows/ci.yml", """name: CI
on: [push, pull_request]
jobs:
  test:
    runs-on: ubuntu-latest
    services:
      postgres:
        image: pgvector/pgvector:pg16
        env: { POSTGRES_DB: vibesaas, POSTGRES_USER: vibesaas, POSTGRES_PASSWORD: secret }
        ports: ['5432:5432']
      redis:
        image: redis:7-alpine
        ports: ['6379:6379']
    steps:
      - uses: actions/checkout@v4
      - uses: shivammathur/setup-php@v2
        with: { php-version: '8.3', extensions: intl, pdo_pgsql, redis, pcntl, posix }
      - uses: actions/setup-node@v4
        with: { node-version: '22' }
      - run: composer install --no-interaction --prefer-dist
      - run: npm ci
      - run: cp .env.example .env && php artisan key:generate
      - run: php artisan test
      - run: vendor/bin/phpstan analyse --memory-limit=1G
      - run: vendor/bin/pint --test
      - run: npm run build
""")

env = ROOT / ".env.example"
env.write_text(env.read_text(encoding="utf-8") + "\nTENANT_DOMAIN=localhost\nAI_PROVIDER=ollama\nAI_MODEL=llama3.1:8b\nAI_FALLBACK_PROVIDER=openai\nAI_FALLBACK_MODEL=gpt-5.5-instant\nOLLAMA_BASE_URL=http://ollama:11434\nMEILISEARCH_HOST=http://meilisearch:7700\nMEILISEARCH_KEY=local-master-key\nSENTRY_LARAVEL_DSN=\nAUDIT_RETENTION_DAYS=365\n", encoding="utf-8")

print("vibesaas scaffold generated")
