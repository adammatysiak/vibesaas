import { Link, usePage } from '@inertiajs/react';
import { useEffect, useMemo, useState, type ReactNode } from 'react';

type Theme = 'light' | 'dark';

const navItems = [
  { href: '/portal', label: 'Dashboard' },
  { href: '/billing', label: 'Billing' },
  { href: '/helpdesk', label: 'Helpdesk' },
  { href: '/onboarding', label: 'Onboarding' },
  { href: '/profile', label: 'Profile' },
  { href: '/security/2fa', label: '2FA' },
  { href: '/automations', label: 'Automations' },
  { href: '/ai/assistant', label: 'AI Assistant' },
];

export function PortalLayout({ children }: { children: ReactNode }) {
  const { url } = usePage();
  const [theme, setTheme] = useState<Theme>('dark');

  useEffect(() => {
    const saved = window.localStorage.getItem('vibesaas.theme');
    const preferred = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
    const initialTheme: Theme = saved === 'light' || saved === 'dark' ? saved : preferred;
    setTheme(initialTheme);
    document.documentElement.dataset.theme = initialTheme;
  }, []);

  const toggleTheme = (): void => {
    const nextTheme: Theme = theme === 'dark' ? 'light' : 'dark';
    setTheme(nextTheme);
    document.documentElement.dataset.theme = nextTheme;
    window.localStorage.setItem('vibesaas.theme', nextTheme);
  };

  const headerSubtitle = useMemo(() => {
    if (url.startsWith('/billing')) return 'Subscription and usage overview';
    if (url.startsWith('/helpdesk')) return 'Support workflows and ticket health';
    if (url.startsWith('/onboarding')) return 'Tenant activation checklist';
    if (url.startsWith('/profile')) return 'Identity and preferences';
    if (url.startsWith('/security')) return 'Security hardening';
    return 'Customer portal';
  }, [url]);

  return (
    <div className="min-h-screen">
      <aside className="surface-card fixed inset-y-3 left-3 hidden w-64 overflow-hidden md:block">
        <div className="border-b p-5" style={{ borderColor: 'var(--border)' }}>
          <p className="text-xs uppercase tracking-[0.26em]" style={{ color: 'var(--text-muted)' }}>
            vibesaas
          </p>
          <p className="mt-1 text-lg font-semibold">Tenant Portal</p>
        </div>

        <nav className="grid gap-1 p-3">
          {navItems.map((item) => {
            const active = url === item.href || url.startsWith(`${item.href}/`);
            return (
              <Link
                key={item.href}
                href={item.href}
                className="rounded-md px-3 py-2 text-sm font-medium transition"
                style={{
                  color: active ? 'var(--accent-contrast)' : 'var(--text)',
                  backgroundColor: active ? 'var(--accent)' : 'transparent',
                }}
              >
                {item.label}
              </Link>
            );
          })}
        </nav>
      </aside>

      <div className="mx-auto max-w-7xl px-4 pb-8 pt-4 md:pl-[18.5rem] md:pr-6 md:pt-6">
        <header className="surface-card mb-5 flex flex-wrap items-center justify-between gap-3 px-4 py-3 md:px-5">
          <div>
            <p className="text-sm uppercase tracking-[0.16em]" style={{ color: 'var(--text-muted)' }}>
              {headerSubtitle}
            </p>
            <h1 className="text-xl font-semibold md:text-2xl">vibesaas Portal</h1>
          </div>
          <div className="flex items-center gap-2">
            <button
              type="button"
              onClick={toggleTheme}
              className="rounded-md border px-3 py-2 text-xs font-semibold uppercase tracking-[0.14em]"
              style={{ borderColor: 'var(--border)', backgroundColor: 'var(--surface-2)' }}
            >
              {theme === 'dark' ? 'Light' : 'Dark'} mode
            </button>
            <Link
              href="/logout"
              method="post"
              as="button"
              className="rounded-md border px-3 py-2 text-xs font-semibold uppercase tracking-[0.14em]"
              style={{ borderColor: 'var(--border)', backgroundColor: 'var(--surface-2)' }}
            >
              Sign out
            </Link>
          </div>
        </header>
        {children}
      </div>
    </div>
  );
}
