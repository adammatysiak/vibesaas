import { Link } from '@inertiajs/react';
import type { ReactNode } from 'react';

export function PortalLayout({ children }: { children: ReactNode }) {
  return (
    <div className="min-h-screen bg-slate-950 text-slate-50">
      <aside className="fixed inset-y-0 left-0 hidden w-64 border-r border-slate-800 p-6 md:block">
        <div className="font-bold">vibesaas</div>
        <nav className="mt-8 grid gap-3 text-sm text-slate-300">
          <Link href="/portal">Dashboard</Link>
          <Link href="/billing">Billing</Link>
          <Link href="/helpdesk">Helpdesk</Link>
          <Link href="/profile">Profile</Link>
          <Link href="/automations">Automations</Link>
          <Link href="/ai/assistant">AI Assistant</Link>
        </nav>
      </aside>
      <div className="md:pl-64">{children}</div>
    </div>
  );
}
