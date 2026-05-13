import { Link } from '@inertiajs/react';
import { Button } from '@/components/ui/button';

export default function Home() {
  return (
    <main className="mx-auto flex min-h-screen w-full max-w-6xl flex-col justify-center px-6 py-12">
      <section className="surface-card overflow-hidden px-6 py-10 md:px-10 md:py-12">
        <p className="text-sm uppercase tracking-[0.4em]" style={{ color: 'var(--accent)' }}>
          vibesaas
        </p>
        <h1 className="mt-4 max-w-4xl text-4xl font-bold tracking-tight md:text-6xl">
          Laravel SaaS foundations for bespoke business portals.
        </h1>
        <p className="muted-copy mt-5 max-w-2xl text-base md:text-lg">
          Multi-tenant, modular, billing-ready, AI-native, and built for teams that need full source ownership.
        </p>

        <div className="mt-8 flex flex-wrap items-center gap-3">
          <Button asChild>
            <Link href="/register">Create account</Link>
          </Button>
          <Button asChild variant="secondary">
            <Link href="/login">Sign in</Link>
          </Button>
          <Button asChild variant="secondary">
            <Link href="/portal">Open portal</Link>
          </Button>
        </div>
      </section>
    </main>
  );
}
