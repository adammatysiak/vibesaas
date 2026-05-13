import { PortalLayout } from '@/Layouts/PortalLayout';

export default function Onboarding() {
  const steps = [
    { title: 'Set tenant profile', details: 'Configure legal name, support inbox, and timezone.', done: true },
    { title: 'Invite first teammates', details: 'Add members and assign initial access roles.', done: false },
    { title: 'Choose billing plan', details: 'Activate trial or subscription for this tenant.', done: false },
    { title: 'Connect AI provider keys', details: 'Configure BYOK credentials in AiHub.', done: false },
  ];

  return (
    <PortalLayout>
      <main className="surface-card p-5 md:p-6">
        <h2 className="text-2xl font-semibold">Tenant onboarding wizard</h2>
        <p className="muted-copy mt-2 text-sm">
          Complete setup for identity, billing, collaboration, and AI configuration.
        </p>

        <ol className="mt-5 grid gap-3">
          {steps.map((step, index) => (
            <li key={step.title} className="surface-card flex gap-3 p-4">
              <div
                className="mt-0.5 inline-flex h-7 w-7 items-center justify-center rounded-full text-sm font-semibold"
                style={{
                  backgroundColor: step.done ? 'var(--accent)' : 'var(--surface-2)',
                  color: step.done ? 'var(--accent-contrast)' : 'var(--text)',
                }}
              >
                {index + 1}
              </div>
              <div>
                <p className="font-semibold">{step.title}</p>
                <p className="muted-copy text-sm">{step.details}</p>
              </div>
            </li>
          ))}
        </ol>
      </main>
    </PortalLayout>
  );
}
