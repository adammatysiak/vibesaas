import { PortalLayout } from '@/Layouts/PortalLayout';

export default function Billing() {
  return (
    <PortalLayout>
      <main className="grid gap-5">
        <section className="grid gap-4 lg:grid-cols-3">
          <article className="surface-card p-5 lg:col-span-2">
            <p className="text-xs uppercase tracking-[0.18em]" style={{ color: 'var(--text-muted)' }}>
              Active plan
            </p>
            <h2 className="mt-2 text-2xl font-semibold">Growth</h2>
            <p className="muted-copy mt-2 text-sm">
              Includes CRM, helpdesk, automations, and AI usage metering through Stripe Meters.
            </p>
            <div className="mt-5 grid gap-2 text-sm md:grid-cols-2">
              <div className="surface-card p-3">
                <p className="font-semibold">$249 / month</p>
                <p className="muted-copy">Base subscription</p>
              </div>
              <div className="surface-card p-3">
                <p className="font-semibold">$37.22</p>
                <p className="muted-copy">Current usage charges</p>
              </div>
            </div>
          </article>

          <article className="surface-card p-5">
            <h3 className="text-lg font-semibold">Usage this cycle</h3>
            <ul className="mt-4 grid gap-3 text-sm">
              <li className="surface-card p-3">AI tokens: 218,004 / 300,000</li>
              <li className="surface-card p-3">API requests: 1.2M / 2M</li>
              <li className="surface-card p-3">Contacts imported: 3,410</li>
            </ul>
          </article>
        </section>

        <section className="surface-card p-5">
          <h3 className="text-lg font-semibold">Recent invoices</h3>
          <div className="mt-4 overflow-x-auto">
            <table className="w-full min-w-[560px] text-left text-sm">
              <thead>
                <tr style={{ color: 'var(--text-muted)' }}>
                  <th className="pb-3 pr-4">Invoice</th>
                  <th className="pb-3 pr-4">Date</th>
                  <th className="pb-3 pr-4">Amount</th>
                  <th className="pb-3">Status</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td className="py-2 pr-4">INV-2026-0520</td>
                  <td className="py-2 pr-4">May 1, 2026</td>
                  <td className="py-2 pr-4">$286.22</td>
                  <td className="py-2">Paid</td>
                </tr>
                <tr>
                  <td className="py-2 pr-4">INV-2026-0418</td>
                  <td className="py-2 pr-4">Apr 1, 2026</td>
                  <td className="py-2 pr-4">$261.04</td>
                  <td className="py-2">Paid</td>
                </tr>
              </tbody>
            </table>
          </div>
        </section>
      </main>
    </PortalLayout>
  );
}
