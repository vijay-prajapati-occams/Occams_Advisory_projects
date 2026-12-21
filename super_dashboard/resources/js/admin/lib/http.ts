/**
 * Small JSON client for dashboard endpoints that are not Inertia page visits
 * (media uploads, async pickers, autosave). Sends the CSRF token and surfaces Laravel validation errors.
 */
export class HttpError extends Error {
    constructor(
        public status: number,
        message: string,
        public errors: Record<string, string[]> = {},
    ) {
        super(message);
    }

    first(): string {
        return Object.values(this.errors)[0]?.[0] ?? this.message;
    }
}

function csrfToken(): string {
    return document.querySelector<HTMLMetaElement>('meta[name="csrf-token"]')?.content ?? '';
}

async function request<T>(method: string, url: string, body?: unknown, signal?: AbortSignal): Promise<T> {
    const isForm = body instanceof FormData;

    const response = await fetch(url, {
        method,
        signal,
        credentials: 'same-origin',
        headers: {
            Accept: 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': csrfToken(),
            ...(body !== undefined && !isForm ? { 'Content-Type': 'application/json' } : {}),
        },
        body: body === undefined ? undefined : isForm ? (body as FormData) : JSON.stringify(body),
    });

    const data = response.status === 204 ? null : await response.json().catch(() => null);

    if (!response.ok) {
        throw new HttpError(response.status, data?.message ?? `Request failed (${response.status})`, data?.errors ?? {});
    }

    return data as T;
}

export const http = {
    get: <T>(url: string, signal?: AbortSignal) => request<T>('GET', url, undefined, signal),
    post: <T>(url: string, body?: unknown) => request<T>('POST', url, body),
    put: <T>(url: string, body?: unknown) => request<T>('PUT', url, body),
    patch: <T>(url: string, body?: unknown) => request<T>('PATCH', url, body),
    delete: <T>(url: string) => request<T>('DELETE', url),
};
