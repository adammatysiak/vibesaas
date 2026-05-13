import { AuthLayout } from '@/Layouts/AuthLayout';
import { useForm } from '@inertiajs/react';
import type { FormEvent } from 'react';

type ChallengeForm = {
  code: string;
  recovery_code: string;
};

export default function TwoFactorChallenge() {
  const { data, setData, post, processing, errors } = useForm<ChallengeForm>({
    code: '',
    recovery_code: '',
  });

  const submit = (event: FormEvent<HTMLFormElement>): void => {
    event.preventDefault();
    post('/two-factor-challenge');
  };

  return (
    <AuthLayout title="Two-factor challenge" description="Enter your authenticator code or a recovery code to finish signing in.">
      <form onSubmit={submit} className="grid gap-3 text-sm">
        <label className="grid gap-1">
          <span className="muted-copy">Authentication code</span>
          <input
            className="rounded-md border px-3 py-2"
            style={{ borderColor: 'var(--border)' }}
            value={data.code}
            onChange={(event) => setData('code', event.target.value)}
            autoComplete="one-time-code"
            placeholder="123456"
          />
          {errors.code ? <span className="text-red-500">{errors.code}</span> : null}
        </label>

        <label className="grid gap-1">
          <span className="muted-copy">Recovery code</span>
          <input
            className="rounded-md border px-3 py-2"
            style={{ borderColor: 'var(--border)' }}
            value={data.recovery_code}
            onChange={(event) => setData('recovery_code', event.target.value)}
            autoComplete="off"
            placeholder="Use only if you lost your device"
          />
          {errors.recovery_code ? <span className="text-red-500">{errors.recovery_code}</span> : null}
        </label>

        <button
          type="submit"
          disabled={processing}
          className="mt-2 rounded-md px-4 py-2 font-semibold disabled:opacity-60"
          style={{ backgroundColor: 'var(--accent)', color: 'var(--accent-contrast)' }}
        >
          {processing ? 'Verifying...' : 'Verify and continue'}
        </button>
      </form>
    </AuthLayout>
  );
}
