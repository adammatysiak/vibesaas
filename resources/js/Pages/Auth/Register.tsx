import { AuthLayout } from '@/Layouts/AuthLayout';
import { Link, useForm } from '@inertiajs/react';
import type { FormEvent } from 'react';

type RegisterForm = {
  name: string;
  email: string;
  password: string;
  password_confirmation: string;
};

export default function Register() {
  const { data, setData, post, processing, errors } = useForm<RegisterForm>({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
  });

  const submit = (event: FormEvent<HTMLFormElement>): void => {
    event.preventDefault();
    post('/register', {
      onFinish: () => {
        setData('password', '');
        setData('password_confirmation', '');
      },
    });
  };

  return (
    <AuthLayout title="Create your account" description="Start onboarding your tenant workspace with secure auth and portal access.">
      <form onSubmit={submit} className="grid gap-3 text-sm">
        <label className="grid gap-1">
          <span className="muted-copy">Full name</span>
          <input
            className="rounded-md border px-3 py-2"
            style={{ borderColor: 'var(--border)' }}
            value={data.name}
            onChange={(event) => setData('name', event.target.value)}
            autoComplete="name"
            required
          />
          {errors.name ? <span className="text-red-500">{errors.name}</span> : null}
        </label>

        <label className="grid gap-1">
          <span className="muted-copy">Email</span>
          <input
            type="email"
            className="rounded-md border px-3 py-2"
            style={{ borderColor: 'var(--border)' }}
            value={data.email}
            onChange={(event) => setData('email', event.target.value)}
            autoComplete="email"
            required
          />
          {errors.email ? <span className="text-red-500">{errors.email}</span> : null}
        </label>

        <label className="grid gap-1">
          <span className="muted-copy">Password</span>
          <input
            type="password"
            className="rounded-md border px-3 py-2"
            style={{ borderColor: 'var(--border)' }}
            value={data.password}
            onChange={(event) => setData('password', event.target.value)}
            autoComplete="new-password"
            required
          />
          {errors.password ? <span className="text-red-500">{errors.password}</span> : null}
        </label>

        <label className="grid gap-1">
          <span className="muted-copy">Confirm password</span>
          <input
            type="password"
            className="rounded-md border px-3 py-2"
            style={{ borderColor: 'var(--border)' }}
            value={data.password_confirmation}
            onChange={(event) => setData('password_confirmation', event.target.value)}
            autoComplete="new-password"
            required
          />
        </label>

        <button
          type="submit"
          disabled={processing}
          className="mt-2 rounded-md px-4 py-2 font-semibold disabled:opacity-60"
          style={{ backgroundColor: 'var(--accent)', color: 'var(--accent-contrast)' }}
        >
          {processing ? 'Creating account...' : 'Create account'}
        </button>
      </form>

      <p className="muted-copy mt-5 text-sm">
        Already registered?{' '}
        <Link href="/login" className="underline decoration-dotted underline-offset-4">
          Sign in
        </Link>
      </p>
    </AuthLayout>
  );
}
