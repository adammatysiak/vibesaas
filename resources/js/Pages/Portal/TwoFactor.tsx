import { PortalLayout } from '@/Layouts/PortalLayout';

export default function TwoFactor() {
  return (
    <PortalLayout>
      <main className="grid gap-5 lg:grid-cols-2">
        <section className="surface-card p-5">
          <h2 className="text-xl font-semibold">Authenticator app setup</h2>
          <p className="muted-copy mt-2 text-sm">
            Connect an authenticator app to enable TOTP login challenges.
          </p>
          <div className="surface-card mt-4 p-4 text-sm">
            Placeholder QR region. Wire this to Fortify 2FA endpoints in the next integration pass.
          </div>
          <button
            type="button"
            className="mt-4 rounded-md px-4 py-2 text-sm font-semibold"
            style={{ backgroundColor: 'var(--accent)', color: 'var(--accent-contrast)' }}
          >
            Enable two-factor authentication
          </button>
        </section>

        <section className="surface-card p-5">
          <h2 className="text-xl font-semibold">Recovery and passkeys</h2>
          <ul className="mt-4 grid gap-3 text-sm">
            <li className="surface-card p-3">Generate fresh recovery codes for account recovery.</li>
            <li className="surface-card p-3">Add passkeys for passwordless authentication.</li>
            <li className="surface-card p-3">Review active trusted devices and browser sessions.</li>
          </ul>
        </section>
      </main>
    </PortalLayout>
  );
}
