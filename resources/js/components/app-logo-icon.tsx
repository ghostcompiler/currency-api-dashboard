import type { HTMLAttributes } from 'react';

export default function AppLogoIcon({
    className,
    ...props
}: HTMLAttributes<HTMLImageElement>) {
    return (
        <img
            src="/logo.png"
            alt="ghostcompiler-api logo"
            className={className}
            {...props}
        />
    );
}
