import { $, $$, animators } from '../util';

/**
 * Dialogs built on the native <dialog> element (focus trapping, Escape and inert background for free).
 * Triggers are real links, so without JavaScript they simply navigate to the contact page.
 */
export function initModals(): void {
    $$<HTMLElement>('[data-modal-open]').forEach((trigger) => {
        const dialog = $<HTMLDialogElement>(`dialog[data-modal="${trigger.dataset.modalOpen}"]`);
        if (!dialog || typeof dialog.showModal !== 'function') return;

        trigger.addEventListener('click', (event) => {
            if ((event as MouseEvent).metaKey || (event as MouseEvent).ctrlKey) return; // let people open the link in a new tab
            event.preventDefault();
            prefill(dialog, trigger);
            dialog.showModal();
            document.body.classList.add('is-locked');
            animators.modalOpen?.(dialog);
        });
    });

    $$<HTMLDialogElement>('dialog[data-modal]').forEach((dialog) => {
        const close = (): void => {
            const finish = (): void => dialog.close();
            animators.modalClose ? animators.modalClose(dialog, finish) : finish();
        };

        $$<HTMLElement>('[data-modal-close]', dialog).forEach((button) => button.addEventListener('click', close));

        // Click on the backdrop (the dialog element itself, outside its inner box) closes it.
        dialog.addEventListener('click', (event) => {
            if (event.target === dialog) close();
        });

        dialog.addEventListener('cancel', (event) => {
            if (animators.modalClose) {
                event.preventDefault();
                close();
            }
        });

        dialog.addEventListener('close', () => document.body.classList.remove('is-locked'));
    });
}

/** "Get quotation" buttons on package cards / pages carry the package to enquire about. */
function prefill(dialog: HTMLDialogElement, trigger: HTMLElement): void {
    const field = $<HTMLInputElement>('[data-field-package]', dialog);
    const note = $<HTMLElement>('[data-package-note]', dialog);
    const title = $<HTMLElement>('[data-package-title]', dialog);

    if (field) field.value = trigger.dataset.package ?? '';
    if (note && title) {
        title.textContent = trigger.dataset.packageTitle ?? '';
        note.hidden = !trigger.dataset.packageTitle;
    }
}
