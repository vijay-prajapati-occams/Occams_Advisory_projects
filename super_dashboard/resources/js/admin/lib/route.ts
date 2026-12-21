/** Typed access to Ziggy's global route() helper (injected by the @routes Blade directive). */
type RouteParams = Record<string, unknown> | string | number | Array<string | number>;

interface Router {
    current(name?: string, params?: RouteParams): boolean | string;
    has(name: string): boolean;
}

declare global {
    interface Window {
        route: ((name: string, params?: RouteParams, absolute?: boolean) => string) & (() => Router);
    }
}

export function route(name: string, params?: RouteParams, absolute = false): string {
    return window.route(name, params, absolute);
}

/** True when the current route matches the pattern (wildcards allowed: "admin.agencies.*"). */
export function routeIs(pattern: string): boolean {
    return Boolean(window.route().current(pattern));
}

export function hasRoute(name: string): boolean {
    return window.route().has(name);
}
