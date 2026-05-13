import { PortalLayout } from '@/Layouts/PortalLayout';
import { Link } from '@inertiajs/react';

export default function Dashboard() {
  const cards = [
    { label: 'MRR', value: '$18,240', hint: '+6.2% month-over-month' },
    { label: 'Open tickets', value: '14', hint: '3 due within 4h' },
    { label: 'Automation runs', value: '162', hint: '12 failed in last 7 days' },
    { label: 'AI token budget', value: '72%', hint: '218k of 300k monthly tokens' },
  ];

  return (
    <PortalLayout>
      <main className="grid gap-5">
        <section className="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
          {cards.map((card) => (
            <article key={card.label} className="surface-card p-4">
              <p className="text-xs uppercase tracking-[0.18em]" style={{ color: 'var(--text-muted)' }}>
                {card.label}
              </p>
              <p className="mt-3 text-2xl font-semibold">{card.value}</p>
              <p className="muted-copy mt-1 text-sm">{card.hint}</p>
            </article>
          ))}
        </section>

        <section className="grid gap-5 lg:grid-cols-2">
          <article className="surface-card p-5">
            <h2 className="text-xl font-semibold">Today&apos;s priority queue</h2>
            <ul className="mt-4 grid gap-3 text-sm">
              <li className="surface-card p-3">Follow up 4 stale leads in the wholesale pipeline.</li>
              <li className="surface-card p-3">Approve 2 pending AI mutation actions in AiHub.</li>
              <li className="surface-card p-3">Review SLA breaches for enterprise support tickets.</li>
            </ul>
          </article>

          <article className="surface-card p-5">
            <h2 className="text-xl font-semibold">Quick actions</h2>
            <div className="mt-4 grid gap-3 text-sm">
              <Link className="surface-card p-3 hover:opacity-90" href="/onboarding">
                Continue onboarding checklist
              </Link>
              <Link className="surface-card p-3 hover:opacity-90" href="/billing">
                Open billing plans and usage meters
              </Link>
              <Link className="surface-card p-3 hover:opacity-90" href="/helpdesk">
                Review open support requests
              </Link>
              <Link className="surface-card p-3 hover:opacity-90" href="/security/2fa">
                Harden account with 2FA and passkeys
              </Link>
            </div>
          </article>
        </section>
      </main>
    </PortalLayout>
  );
}
