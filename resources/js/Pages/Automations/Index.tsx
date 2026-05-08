type Workflow = {
  id: number;
  name: string;
  trigger: string;
  enabled: boolean;
  last_ran_at?: string | null;
};

export default function Index({ workflows = [] }: { workflows: Workflow[] }) {
  return (
    <main className="mx-auto max-w-5xl p-8">
      <p className="text-sm uppercase tracking-[0.3em] text-cyan-300">Automations</p>
      <h1 className="mt-3 text-3xl font-bold">Workflow Builder</h1>
      <div className="mt-8 overflow-hidden rounded-xl border border-slate-800">
        {workflows.map((workflow) => (
          <div key={workflow.id} className="grid grid-cols-4 gap-4 border-b border-slate-800 p-4 text-sm last:border-0">
            <strong>{workflow.name}</strong>
            <span>{workflow.trigger}</span>
            <span>{workflow.enabled ? 'Enabled' : 'Disabled'}</span>
            <span>{workflow.last_ran_at ?? 'Never'}</span>
          </div>
        ))}
      </div>
    </main>
  );
}
