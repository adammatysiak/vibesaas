import { PortalLayout } from '@/Layouts/PortalLayout';

export default function TwoFactor() {
  return <PortalLayout><main className="mx-auto max-w-5xl p-8"><h1 className="text-3xl font-bold">Two-Factor Authentication</h1><p className="mt-4 text-slate-300">TOTP, passkeys, and recovery code UX hooks for Fortify.</p></main></PortalLayout>;
}
