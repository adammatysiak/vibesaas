import { PortalLayout } from '@/Layouts/PortalLayout';

export default function Dashboard() {
  return <PortalLayout><main className="mx-auto max-w-5xl p-8"><h1 className="text-3xl font-bold">Customer Dashboard</h1><p className="mt-4 text-slate-300">A tenant-scoped dashboard ready for module widgets.</p></main></PortalLayout>;
}
