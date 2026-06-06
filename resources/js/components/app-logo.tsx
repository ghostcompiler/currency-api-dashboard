export default function AppLogo() {
    return (
        <>
            <div className="flex aspect-square size-8 items-center justify-center overflow-hidden rounded-md bg-sidebar-primary">
                <img
                    src="/logo.png"
                    alt="ghostcompiler-api logo"
                    className="size-full object-cover"
                />
            </div>
            <div className="ml-2 grid flex-1 text-left text-sm">
                <span className="mb-0.5 truncate leading-tight font-bold">
                    ghostcompiler-api
                </span>
            </div>
        </>
    );
}
