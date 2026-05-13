import { AuthLayout } from '@/Layouts/AuthLayout';
import { Link, useForm } from '@inertiajs/react';
import type { FormEvent } from 'react';

type LoginForm = {
  email: string;
  password: string;
  remember: boolean;
};

export default function Login() {
  const { data, setData, post, processing, errors } = useForm<LoginForm>({
    email: '',
    password: '',
    remember: false,
  });

  const submit = (event: FormEvent<HTMLFormElement>): void => {
    event.preventDefault();
    post('/login', {
      onFinish: () => setData('password', ''),
    });
  };

  return (
    <AuthLayout title="Welcome back" description="Sign in to access your tenant portal, billing, and support workspace.">
      <form onSubmit={submit} className="grid gap-3 text-sm">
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
            autoComplete="current-password"
            required
          />
          {errors.password ? <span className="text-red-500">{errors.password}</span> : null}
        </label>

        <label className="mt-1 inline-flex items-center gap-2">
          <input
            type="checkbox"
            checked={data.remember}
            onChange={(event) => setData('remember', event.target.checked)}
          />
          <span className="muted-copy">Remember me</span>
        </label>

        <button
          type="submit"
          disabled={processing}
          className="mt-2 rounded-md px-4 py-2 font-semibold disabled:opacity-60"
          style={{ backgroundColor: 'var(--accent)', color: 'var(--accent-contrast)' }}
        >
          {processing ? 'Signing in...' : 'Sign in'}
        </button>
      </form>

      <p className="muted-copy mt-5 text-sm">
        Need an account?{' '}
        <Link href="/register" className="underline decoration-dotted underline-offset-4">
          Create one
        </Link>
      </p>
    </AuthLayout>
  );
}
