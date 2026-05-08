import * as React from 'react';
import { Slot } from '@radix-ui/react-slot';
import { cn } from '@/lib/utils';
type ButtonProps = React.ButtonHTMLAttributes<HTMLButtonElement> & { asChild?: boolean; variant?: 'primary' | 'secondary' };
export function Button({ className, asChild, variant = 'primary', ...props }: ButtonProps) {
  const Comp = asChild ? Slot : 'button';
  return <Comp className={cn('inline-flex items-center justify-center rounded-md px-4 py-2 text-sm font-semibold transition', variant === 'primary' ? 'bg-cyan-400 text-slate-950 hover:bg-cyan-300' : 'bg-slate-800 text-slate-100 hover:bg-slate-700', className)} {...props} />;
}
