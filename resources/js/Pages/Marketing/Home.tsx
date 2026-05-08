import { Button } from '@/components/ui/button';
export default function Home() {
  return <main className="mx-auto flex min-h-screen max-w-6xl flex-col justify-center px-6">
    <p className="mb-4 text-sm uppercase tracking-[0.4em] text-cyan-300">vibesaas</p>
    <h1 className="max-w-4xl text-5xl font-bold tracking-tight md:text-7xl">Laravel SaaS foundations for vibe-coded business apps.</h1>
    <p className="mt-6 max-w-2xl text-lg text-slate-300">Multi-tenant, modular, billing-ready, AI-native, GDPR-ready, and built for teams that want source ownership instead of per-seat lock-in.</p>
    <div className="mt-8 flex gap-3"><Button>Start building</Button><Button variant="secondary">View modules</Button></div>
  </main>;
}
