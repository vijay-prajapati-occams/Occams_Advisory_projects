import { $, $$ } from '../util';

interface InquiryResponse {
    message?: string;
    redirect?: string;
    preview?: boolean;
    errors?: Record<string, string[]>;
}

/**
 * Inquiry forms submit inline with fetch and show field-level errors from the server.
 * All validation happens server-side; if the request cannot be made the browser falls back
 * to a normal form POST, so an inquiry is never lost to a script failure.
 */
export function initForms(): void {
    $$<HTMLFormElement>('form[data-inquiry-form]').forEach((form) => {
        form.addEventListener('submit', async (event) => {
            if (!window.fetch || form.dataset.native === 'true') return;
            event.preventDefault();

            const button = $<HTMLButtonElement>('button[type="submit"]', form);
            const label = $<HTMLElement>('[data-submit-label]', form);
            const status = $<HTMLElement>('[data-form-status]', form);
            const originalLabel = label?.textContent ?? '';

            clearErrors(form);
            if (status) status.hidden = true;
            button?.classList.add('is-loading');
            button?.setAttribute('aria-busy', 'true');
            if (label) label.textContent = 'Sending…';

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    body: new FormData(form),
                    headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                    credentials: 'same-origin',
                });

                const data: InquiryResponse = await response.json().catch(() => ({}));

                if (response.ok) {
                    if (data.redirect && !data.preview) {
                        window.location.assign(data.redirect);
                        return;
                    }
                    showStatus(status, data.message ?? 'Thank you — your inquiry has been sent.', false);
                    if (!data.preview) form.reset();
                } else if (response.status === 422 && data.errors) {
                    showErrors(form, data.errors);
                    showStatus(status, 'Please check the highlighted fields and try again.', true);
                } else if (response.status === 429) {
                    showStatus(status, 'You have sent several requests in a short time. Please wait a minute and try again.', true);
                } else if (response.status === 419) {
                    // Session expired (e.g. the page was open for hours): a native submit refreshes it.
                    form.dataset.native = 'true';
                    showStatus(status, 'Your session expired. Please reload the page and send the form again.', true);
                } else {
                    showStatus(status, data.message ?? 'Something went wrong. Please try again.', true);
                }
            } catch {
                // Network or script problem: hand over to the browser.
                form.dataset.native = 'true';
                form.submit();
                return;
            } finally {
                button?.classList.remove('is-loading');
                button?.removeAttribute('aria-busy');
                if (label) label.textContent = originalLabel;
            }
        });
    });
}

function showStatus(status: HTMLElement | null, message: string, isError: boolean): void {
    if (!status) return;
    status.textContent = message;
    status.classList.toggle('form__status--error', isError);
    status.setAttribute('role', isError ? 'alert' : 'status');
    status.hidden = false;
    status.scrollIntoView({ block: 'nearest', behavior: 'smooth' });
}

function clearErrors(form: HTMLFormElement): void {
    $$<HTMLElement>('[data-error-for]', form).forEach((el) => (el.textContent = ''));
    $$<HTMLElement>('[aria-invalid="true"]', form).forEach((el) => el.removeAttribute('aria-invalid'));
}

function showErrors(form: HTMLFormElement, errors: Record<string, string[]>): void {
    let first: HTMLElement | null = null;

    Object.entries(errors).forEach(([name, messages]) => {
        const field = form.elements.namedItem(name);
        const slot = $<HTMLElement>(`[data-error-for="${name}"]`, form);

        if (slot) slot.textContent = messages[0] ?? '';

        if (field instanceof HTMLElement) {
            field.setAttribute('aria-invalid', 'true');
            if (slot) {
                if (!slot.id) slot.id = `${field.id || name}-error`;
                field.setAttribute('aria-describedby', slot.id);
            }
            first ??= field;
        }
    });

    (first as HTMLElement | null)?.focus();
}
