import { PortalLayout } from '@/Layouts/PortalLayout';

export default function Profile() {
  return (
    <PortalLayout>
      <main className="grid gap-5 lg:grid-cols-2">
        <section className="surface-card p-5">
          <h2 className="text-xl font-semibold">Personal details</h2>
          <form className="mt-4 grid gap-3 text-sm">
            <label className="grid gap-1">
              <span className="muted-copy">Full name</span>
              <input className="rounded-md border px-3 py-2" style={{ borderColor: 'var(--border)' }} defaultValue="Portal User" />
            </label>
            <label className="grid gap-1">
              <span className="muted-copy">Email</span>
              <input className="rounded-md border px-3 py-2" style={{ borderColor: 'var(--border)' }} defaultValue="portal@example.com" />
            </label>
            <label className="grid gap-1">
              <span className="muted-copy">Locale</span>
              <select className="rounded-md border px-3 py-2" style={{ borderColor: 'var(--border)' }} defaultValue="en">
                <option value="en">English</option>
                <option value="es">Spanish</option>
                <option value="fr">French</option>
                <option value="de">German</option>
                <option value="pl">Polish</option>
              </select>
            </label>
          </form>
        </section>

        <section className="surface-card p-5">
          <h2 className="text-xl font-semibold">Notification preferences</h2>
          <form className="mt-4 grid gap-3 text-sm">
            <label className="surface-card flex items-center justify-between p-3">
              Email digests
              <input type="checkbox" defaultChecked />
            </label>
            <label className="surface-card flex items-center justify-between p-3">
              In-app alerts
              <input type="checkbox" defaultChecked />
            </label>
            <label className="surface-card flex items-center justify-between p-3">
              SMS urgent notices
              <input type="checkbox" />
            </label>
          </form>
        </section>
      </main>
    </PortalLayout>
  );
}
