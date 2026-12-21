import { reactive } from 'vue';

export interface Toast {
    id: number;
    tone: 'success' | 'error' | 'info';
    message: string;
}

const state = reactive<{ toasts: Toast[] }>({ toasts: [] });
let nextId = 0;

function push(tone: Toast['tone'], message: string, duration = 4500): void {
    const id = ++nextId;
    state.toasts.push({ id, tone, message });
    if (duration > 0) window.setTimeout(() => dismiss(id), tone === 'error' ? duration * 1.6 : duration);
}

function dismiss(id: number): void {
    const index = state.toasts.findIndex((toast) => toast.id === id);
    if (index !== -1) state.toasts.splice(index, 1);
}

export function useToast() {
    return {
        toasts: state.toasts,
        success: (message: string) => push('success', message),
        error: (message: string) => push('error', message),
        info: (message: string) => push('info', message),
        dismiss,
    };
}
