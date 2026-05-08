export {};

declare global {
  interface Window {
    vibesaasModules: Record<string, () => Promise<unknown>>;
  }
}
