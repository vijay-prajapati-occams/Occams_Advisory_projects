import { reactive } from 'vue';

export interface ConfirmOptions {
    title: string;
    message?: string;
    confirmLabel?: string;
    cancelLabel?: string;
    tone?: 'danger' | 'default';
    /** When set, the user must type this text to enable the confirm button (destructive actions). */
    requireText?: string;
}

interface ConfirmState {
    open: boolean;
    options: ConfirmOptions;
    resolve: ((confirmed: boolean) => void) | null;
}

export const confirmState = reactive<ConfirmState>({ open: false, options: { title: '' }, resolve: null });

/** Promise-based confirmation dialog rendered once by <ConfirmDialog /> in the layout. */
export function useConfirm() {
    return (options: ConfirmOptions): Promise<boolean> =>
        new Promise((resolve) => {
            confirmState.options = options;
            confirmState.resolve = resolve;
            confirmState.open = true;
        });
}

export function settleConfirm(confirmed: boolean): void {
    confirmState.resolve?.(confirmed);
    confirmState.resolve = null;
    confirmState.open = false;
}
