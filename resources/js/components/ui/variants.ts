import type { VariantProps } from 'class-variance-authority';
import { cva } from 'class-variance-authority';

export const alertVariants = cva(
    'relative w-full rounded-lg border px-4 py-3 text-sm grid has-[>svg]:grid-cols-[calc(var(--spacing)*4)_1fr] grid-cols-[0_1fr] has-[>svg]:gap-x-3 gap-y-0.5 items-start [&>svg]:size-4 [&>svg]:translate-y-0.5 [&>svg]:text-current',
    {
        variants: {
            variant: {
                default: 'bg-card text-card-foreground',
                destructive:
                    'text-destructive bg-card [&>svg]:text-current *:data-[slot=alert-description]:text-destructive/90',
            },
        },
        defaultVariants: {
            variant: 'default',
        },
    },
);

export type AlertVariants = VariantProps<typeof alertVariants>;

export const buttonVariants = cva(
    "inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-lg text-sm leading-5 font-semibold tracking-[0.1px] transition-colors disabled:pointer-events-none disabled:opacity-50 [&_svg]:pointer-events-none [&_svg:not([class*='size-'])]:size-5 shrink-0 [&_svg]:shrink-0 outline-none focus-visible:ring-2 focus-visible:ring-brand/30 focus-visible:ring-offset-1",
    {
        variants: {
            variant: {
                default: 'bg-brand text-white shadow-card hover:bg-brand/90',
                destructive: 'bg-danger text-white hover:bg-danger/90',
                outline: 'border border-line bg-card text-heading hover:bg-subtle',
                secondary: 'bg-subtle text-heading hover:bg-line/60',
                ghost: 'text-body hover:bg-subtle hover:text-heading',
                link: 'text-brand underline-offset-4 hover:underline',
            },
            size: {
                default: 'h-11 px-5 py-2 has-[>svg]:px-4',
                sm: 'h-9 gap-1.5 rounded-lg px-3 has-[>svg]:px-2.5',
                lg: 'h-12 rounded-lg px-6 has-[>svg]:px-5',
                icon: 'size-11',
                'icon-sm': 'size-9',
                'icon-lg': 'size-12',
            },
        },
        defaultVariants: {
            variant: 'default',
            size: 'default',
        },
    },
);

export type ButtonVariants = VariantProps<typeof buttonVariants>;
