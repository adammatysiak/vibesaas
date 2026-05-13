import { PortalLayout } from '@/Layouts/PortalLayout';

export default function Helpdesk() {
  const tickets = [
    { id: 'TCK-901', subject: 'Invoice mismatch after upgrade', priority: 'High', status: 'Open' },
    { id: 'TCK-894', subject: 'Shipment tracking not updating', priority: 'Medium', status: 'Waiting on carrier' },
    { id: 'TCK-881', subject: 'Need additional team seats', priority: 'Low', status: 'Open' },
  ];

  return (
    <PortalLayout>
      <main className="grid gap-5">
        <section className="surface-card p-5">
          <h2 className="text-xl font-semibold">Support center</h2>
          <p className="muted-copy mt-2 text-sm">
            Tenant-facing queue for ticket intake, AI-assisted drafts, and SLA deadlines.
          </p>
          <button
            type="button"
            className="mt-4 rounded-md px-4 py-2 text-sm font-semibold"
            style={{ backgroundColor: 'var(--accent)', color: 'var(--accent-contrast)' }}
          >
            Create new ticket
          </button>
        </section>

        <section className="surface-card overflow-hidden">
          <div className="overflow-x-auto p-5">
            <table className="w-full min-w-[640px] text-left text-sm">
              <thead>
                <tr style={{ color: 'var(--text-muted)' }}>
                  <th className="pb-3 pr-4">ID</th>
                  <th className="pb-3 pr-4">Subject</th>
                  <th className="pb-3 pr-4">Priority</th>
                  <th className="pb-3">Status</th>
                </tr>
              </thead>
              <tbody>
                {tickets.map((ticket) => (
                  <tr key={ticket.id}>
                    <td className="py-2 pr-4">{ticket.id}</td>
                    <td className="py-2 pr-4">{ticket.subject}</td>
                    <td className="py-2 pr-4">{ticket.priority}</td>
                    <td className="py-2">{ticket.status}</td>
                  </tr>
                ))}
              </tbody>
            </table>
          </div>
        </section>
      </main>
    </PortalLayout>
  );
}
