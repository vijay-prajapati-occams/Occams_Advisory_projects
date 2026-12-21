import { useConfirm, type ConfirmOptions } from '@/composables/useConfirm';

/**
 * useConfirm() for the content modules, with a guard for the shared dialog.
 *
 * The layout's <ConfirmDialog> wraps its confirm button in reka's AlertDialogAction (as-child). reka merges
 * its own "close" handler BEFORE the button's click handler, so the dialog reports "cancelled" a moment before
 * the button can report "confirmed" — the promise resolves false even though the user confirmed.
 * Until that is fixed in the UI kit we note the click on the confirm button ourselves (capture phase, so it runs
 * first) and treat it as the answer. Once the dialog resolves true by itself this wrapper changes nothing.
 */
export function useConfirmAction() {
    const confirm = useConfirm();

    return (options: ConfirmOptions): Promise<boolean> =>
        new Promise((resolve) => {
            const label = options.confirmLabel ?? 'Confirm';
            let accepted = false;

            const onClick = (event: MouseEvent): void => {
                const button = event.target instanceof Element ? event.target.closest<HTMLButtonElement>('[role="alertdialog"] button') : null;
                if (button && !button.disabled && button.textContent?.trim() === label) accepted = true;
            };

            document.addEventListener('click', onClick, true);

            confirm(options).then((confirmed) => {
                document.removeEventListener('click', onClick, true);
                resolve(confirmed || accepted);
            });
        });
}
