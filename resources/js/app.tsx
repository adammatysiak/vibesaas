import '../css/app.css';
import './bootstrap';
import { createInertiaApp } from '@inertiajs/react';
import { createRoot } from 'react-dom/client';
import type React from 'react';
const pages = import.meta.glob('./Pages/**/*.tsx') as Record<string, () => Promise<{ default: React.ComponentType<any> }>>;
const moduleComponents = import.meta.glob('../../app/Modules/**/Frontend/**/*.tsx');
window.vibesaasModules = moduleComponents;
createInertiaApp({
  resolve: async (name) => {
    const page = pages[`./Pages/${name}.tsx`];
    if (!page) throw new Error(`Page not found: ${name}`);
    return (await page()).default;
  },
  setup({ el, App, props }) { createRoot(el).render(<App {...props} />); },
});
