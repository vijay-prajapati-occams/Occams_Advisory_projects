export interface AuthUser {
    id: number;
    name: string;
    email: string;
    initials: string;
    job_title: string | null;
    is_super_admin: boolean;
}

export interface SharedProps {
    app: { name: string; base_domain: string };
    auth: { user: AuthUser; permissions: string[] } | null;
    flash: { success: string | null; error: string | null; info: string | null; payload: unknown };
    nav: {
        unread_inquiries: number;
        recent_agencies: Array<{ id: number; name: string; slug: string; status: string }>;
    } | null;
    errors: Record<string, string>;
    [key: string]: unknown;
}

/** Laravel LengthAwarePaginator JSON shape. */
export interface Paginated<T> {
    data: T[];
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
    from: number | null;
    to: number | null;
    links: Array<{ url: string | null; label: string; active: boolean }>;
    prev_page_url: string | null;
    next_page_url: string | null;
}

export interface Option<V = string | number> {
    value: V;
    label: string;
}

export interface MediaSummary {
    id: number;
    url: string;
    thumb: string | null;
    alt: string | null;
    name: string;
    kind: 'image' | 'video' | string;
    width: number | null;
    height: number | null;
}

export interface TableFilters {
    search?: string | null;
    sort?: string | null;
    direction?: 'asc' | 'desc' | null;
    per_page?: number | null;
    [key: string]: unknown;
}

export interface Breadcrumb {
    label: string;
    href?: string;
}

export type ThemeTokens = Record<'primary' | 'secondary' | 'accent' | 'header' | 'footer' | 'button' | 'text' | 'background', string>;

declare module 'vue' {
    interface ComponentCustomProperties {
        route: typeof import('../lib/route').route;
    }
}
