'use client';

import Script from 'next/script';
import { type FormEvent, useEffect, useRef, useState } from 'react';
import { contact } from '@/content/site';

/**
 * Contact form reproducing the original WPForms form (#24502): same labels,
 * required field, validation messages and "Sending..." state. Submissions
 * are POSTed as JSON to an external HTTPS endpoint (see form-service/ and
 * DEPLOYMENT.md) because the static export has no server runtime.
 */
const ENDPOINT = process.env.NEXT_PUBLIC_FORM_ENDPOINT ?? '';
/** Optional Cloudflare Turnstile site key; when set the form-service must have TURNSTILE_SECRET. */
const TURNSTILE_SITE_KEY = process.env.NEXT_PUBLIC_TURNSTILE_SITE_KEY ?? '';

/** Unverified: the original's server-side confirmation text could not be observed without sending a live enquiry. */
const SUCCESS_MESSAGE = 'Thanks for contacting us! We will be in touch with you shortly.';
const MSG_REQUIRED = 'This field is required.';
const MSG_EMAIL = 'Please enter a valid email address.';

// Same rule as WPForms' client-side email check (local@domain.tld).
const EMAIL_RE = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;

type Status = 'idle' | 'sending' | 'success' | 'error';

const inputBase =
  'block h-[43px] w-full rounded-[3px] border bg-white px-[14px] text-[16px] leading-[16px] text-[rgba(0,0,0,0.7)] outline-none transition-[border,box-shadow] duration-150 focus:border-form-blue focus:shadow-[0_0_0_1px_#066aab,0_1px_2px_0_rgba(0,0,0,0.15)] min-[600px]:w-[60%]';

export function ContactForm() {
  const [status, setStatus] = useState<Status>('idle');
  const [emailError, setEmailError] = useState<string | null>(null);
  const [touched, setTouched] = useState(false);
  const startedAt = useRef<number>(0);
  const emailRef = useRef<HTMLInputElement>(null);

  useEffect(() => {
    startedAt.current = Date.now();
  }, []);

  const validateEmail = (value: string) => {
    const v = value.trim();
    if (!v) return MSG_REQUIRED;
    if (!EMAIL_RE.test(v)) return MSG_EMAIL;
    return null;
  };

  const onSubmit = async (e: FormEvent<HTMLFormElement>) => {
    e.preventDefault();
    const form = e.currentTarget;
    const data = new FormData(form);
    const err = validateEmail(String(data.get('email') ?? ''));
    setTouched(true);
    setEmailError(err);
    if (err) {
      emailRef.current?.focus();
      return;
    }
    setStatus('sending');
    try {
      if (!ENDPOINT) throw new Error('Form endpoint is not configured (NEXT_PUBLIC_FORM_ENDPOINT).');
      const res = await fetch(ENDPOINT, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        body: JSON.stringify({
          name: String(data.get('name') ?? '').trim(),
          company: String(data.get('company') ?? '').trim(),
          email: String(data.get('email') ?? '').trim(),
          message: String(data.get('message') ?? '').trim(),
          website: String(data.get('website') ?? ''),
          elapsedMs: Date.now() - startedAt.current,
          pageUrl: window.location.href,
          pageTitle: document.title,
          turnstileToken: String(data.get('cf-turnstile-response') ?? ''),
        }),
      });
      const body = (await res.json().catch(() => ({}))) as { ok?: boolean };
      if (!res.ok || body.ok === false) throw new Error(`Form endpoint responded ${res.status}`);
      setStatus('success');
    } catch (error) {
      console.error(error);
      setStatus('error');
    }
  };

  if (status === 'success') {
    return (
      <div
        role="status"
        className="mb-[24px] rounded-[3px] border border-[#b4d39b] bg-[#e0ffc7] p-[15px] text-[16px] leading-[1.5] text-[rgba(0,0,0,0.7)]"
      >
        <p>{SUCCESS_MESSAGE}</p>
      </div>
    );
  }

  const showEmailError = touched && emailError;

  return (
    <form noValidate onSubmit={onSubmit} aria-label="Request a complimentary consultation">
      <div className="py-[15px] max-[599px]:px-px">
        <label htmlFor="cf-name" className="mb-[15px] block text-[16px] leading-[19px] font-bold text-[rgba(0,0,0,0.85)]">
          Full Name
        </label>
        <input id="cf-name" name="name" type="text" autoComplete="name" maxLength={200} className={`${inputBase} border-[rgba(0,0,0,0.25)]`} />
      </div>
      <div className="py-[15px] max-[599px]:px-px">
        <label htmlFor="cf-company" className="mb-[15px] block text-[16px] leading-[19px] font-bold text-[rgba(0,0,0,0.85)]">
          Company
        </label>
        <input
          id="cf-company"
          name="company"
          type="text"
          autoComplete="organization"
          maxLength={200}
          className={`${inputBase} border-[rgba(0,0,0,0.25)]`}
        />
      </div>
      <div className="py-[15px] max-[599px]:px-px">
        <label htmlFor="cf-email" className="mb-[15px] block text-[16px] leading-[19px] font-bold text-[rgba(0,0,0,0.85)]">
          Email{' '}
          <span className="font-normal text-form-error" aria-hidden="true">
            *
          </span>
        </label>
        <input
          ref={emailRef}
          id="cf-email"
          name="email"
          type="email"
          autoComplete="email"
          spellCheck={false}
          required
          maxLength={254}
          aria-required="true"
          aria-invalid={showEmailError ? true : undefined}
          aria-describedby={showEmailError ? 'cf-email-error' : undefined}
          onBlur={(e) => {
            if (!touched && !e.currentTarget.value) return;
            setTouched(true);
            setEmailError(validateEmail(e.currentTarget.value));
          }}
          onChange={(e) => {
            if (touched) setEmailError(validateEmail(e.currentTarget.value));
          }}
          className={`${inputBase} ${showEmailError ? 'border-form-error shadow-[0_0_0_1px_#d63637] focus:border-form-error focus:shadow-[0_0_0_1px_#d63637]' : 'border-[rgba(0,0,0,0.25)]'}`}
        />
        {showEmailError ? (
          <em id="cf-email-error" role="alert" className="mt-[15px] block pl-[5px] text-[14px] leading-[17px] font-normal text-form-error not-italic">
            {emailError}
          </em>
        ) : null}
      </div>
      <div className="py-[15px] max-[599px]:px-px">
        <label htmlFor="cf-message" className="mb-[15px] block text-[16px] leading-[19px] font-bold text-[rgba(0,0,0,0.85)]">
          Your Message
        </label>
        <textarea
          id="cf-message"
          name="message"
          maxLength={5000}
          className="block h-[120px] w-full resize-y rounded-[3px] border border-[rgba(0,0,0,0.25)] bg-white p-[14px] text-[16px] leading-[1.3] text-[rgba(0,0,0,0.7)] outline-none transition-[border,box-shadow] duration-150 focus:border-form-blue focus:shadow-[0_0_0_1px_#066aab,0_1px_2px_0_rgba(0,0,0,0.15)]"
        />
      </div>
      {/* Honeypot: hidden from people, often filled by bots. */}
      <div className="absolute left-[-9999px] h-px w-px overflow-hidden" aria-hidden="true">
        <label htmlFor="cf-website">Website</label>
        <input id="cf-website" name="website" type="text" tabIndex={-1} autoComplete="off" />
      </div>
      {TURNSTILE_SITE_KEY ? (
        <>
          <Script src="https://challenges.cloudflare.com/turnstile/v0/api.js" strategy="lazyOnload" />
          <div className="cf-turnstile" data-sitekey={TURNSTILE_SITE_KEY} data-appearance="interaction-only" />
        </>
      ) : null}
      <div className="mt-[10px] flex items-center gap-[10px]">
        <button
          type="submit"
          disabled={status === 'sending'}
          className="h-[41px] cursor-pointer rounded-[3px] bg-form-blue px-[15px] text-[17px] leading-[17px] font-medium text-white transition-[filter] duration-150 ease-in-out hover:brightness-90 disabled:cursor-wait disabled:opacity-80"
        >
          {status === 'sending' ? 'Sending...' : 'Submit'}
        </button>
        {status === 'sending' ? (
          <span className="inline-block h-[26px] w-[26px] animate-spin rounded-full border-[3px] border-form-blue/30 border-t-form-blue" aria-hidden="true" />
        ) : null}
      </div>
      <p className="sr-only" aria-live="polite">
        {status === 'sending' ? 'Sending your message' : ''}
      </p>
      {status === 'error' ? (
        <div role="alert" className="mt-[20px] rounded-[3px] border border-form-error bg-[#fcf0f1] p-[10px] text-[15px] leading-[1.4] text-form-error">
          Sorry, your message could not be sent. Please try again later or email us at{' '}
          <a className="underline" href={`mailto:${contact.email}`}>
            {contact.email}
          </a>
          .
        </div>
      ) : null}
    </form>
  );
}
