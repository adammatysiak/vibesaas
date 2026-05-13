import { Link } from '@inertiajs/react';
import type { ReactNode } from 'react';

export function AuthLayout({
  children,
  title,
  description,
}: {
  children: ReactNode;
  title: string;
  description: string;
}) {
  return (
    <main className="mx-auto flex min-h-screen w-full max-w-5xl items-center px-5 py-10">
      <section className="grid w-full overflow-hidden rounded-2xl border md:grid-cols-2" style={{ borderColor: 'var(--border)' }}>
        <aside className="p-6 md:p-8" style={{ backgroundColor: 'var(--surface-2)' }}>
          <p className="text-xs uppercase tracking-[0.3em]" style={{ color: 'var(--accent)' }}>
            vibesaas
          </p>
          <h1 className="mt-4 text-3xl font-semibold">{title}</h1>
          <p className="muted-copy mt-3 text-sm">{description}</p>
          <div className="mt-6 text-sm">
            <Link href="/" className="underline decoration-dotted underline-offset-4">
              Back to marketing site
            </Link>
          </div>
        </aside>

        <div className="p-6 md:p-8" style={{ backgroundColor: 'var(--surface)' }}>
          {children}
        </div>
      </section>
    </main>
  );
}
