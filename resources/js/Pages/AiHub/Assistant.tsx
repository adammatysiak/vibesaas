export default function Assistant({ agents = [], tools = [] }: { agents: string[]; tools: string[] }) {
  return (
    <main className="mx-auto max-w-5xl p-8">
      <p className="text-sm uppercase tracking-[0.3em] text-cyan-300">AiHub</p>
      <h1 className="mt-3 text-3xl font-bold">Assistant Registry</h1>
      <section className="mt-8 grid gap-6 md:grid-cols-2">
        <div className="rounded-xl border border-slate-800 bg-slate-900 p-5">
          <h2 className="font-semibold">Agents</h2>
          <ul className="mt-4 space-y-2 text-sm text-slate-300">
            {agents.map((agent) => <li key={agent}>{agent}</li>)}
          </ul>
        </div>
        <div className="rounded-xl border border-slate-800 bg-slate-900 p-5">
          <h2 className="font-semibold">Tools</h2>
          <ul className="mt-4 space-y-2 text-sm text-slate-300">
            {tools.map((tool) => <li key={tool}>{tool}</li>)}
          </ul>
        </div>
      </section>
    </main>
  );
}
