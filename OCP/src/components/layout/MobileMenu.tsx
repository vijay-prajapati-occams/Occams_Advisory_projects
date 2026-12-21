'use client';

import Link from 'next/link';
import { useCallback, useEffect, useId, useRef, useState } from 'react';
import { Glyph } from '@/components/ui/Glyph';
import { contact, primaryNav } from '@/content/site';

type MobileMenuProps = {
  /** Colour of the burger icon in the header row. */
  burgerClassName: string;
};

export function MobileMenu({ burgerClassName }: MobileMenuProps) {
  const [open, setOpen] = useState(false);
  const [subOpen, setSubOpen] = useState(false);
  const panelRef = useRef<HTMLDivElement>(null);
  const openerRef = useRef<HTMLButtonElement>(null);
  const closeRef = useRef<HTMLButtonElement>(null);
  const panelId = useId();

  const close = useCallback(() => {
    setOpen(false);
    openerRef.current?.focus();
  }, []);

  useEffect(() => {
    if (!open) return;
    const prevOverflow = document.body.style.overflow;
    document.body.style.overflow = 'hidden';
    closeRef.current?.focus();
    const onKey = (e: KeyboardEvent) => {
      if (e.key === 'Escape') {
        e.preventDefault();
        close();
        return;
      }
      if (e.key !== 'Tab' || !panelRef.current) return;
      const focusables = panelRef.current.querySelectorAll<HTMLElement>('a[href], button:not([disabled])');
      if (!focusables.length) return;
      const first = focusables[0];
      const last = focusables[focusables.length - 1];
      if (e.shiftKey && document.activeElement === first) {
        e.preventDefault();
        last.focus();
      } else if (!e.shiftKey && document.activeElement === last) {
        e.preventDefault();
        first.focus();
      }
    };
    document.addEventListener('keydown', onKey);
    return () => {
      document.body.style.overflow = prevOverflow;
      document.removeEventListener('keydown', onKey);
    };
  }, [open, close]);

  return (
    <>
      <button
        ref={openerRef}
        type="button"
        className={`flex h-[26px] w-[26px] cursor-pointer items-center justify-center ${burgerClassName}`}
        aria-label="Open menu"
        aria-expanded={open}
        aria-controls={panelId}
        onClick={() => setOpen(true)}
      >
        <Glyph name="menu" size={18} />
      </button>

      <div
        ref={panelRef}
        id={panelId}
        role="dialog"
        aria-modal="true"
        aria-label="Menu"
        aria-hidden={!open}
        inert={!open}
        className="fixed inset-x-0 top-0 z-[100003] overflow-hidden bg-navy text-center text-footer-text transition-[height] duration-[450ms] ease-[cubic-bezier(0.5,1,0.89,1)]"
        style={{ height: open ? '100%' : 0 }}
      >
        <div className="h-full overflow-y-auto">
          <div className="flex items-center justify-between px-[22px] py-[24px]">
            <Link href="/" onClick={() => setOpen(false)} className="block">
              <img src="/assets/logo/logo-white.png" alt="Occams Capital Partners" width={170} height={25} className="h-[25px] w-[170px]" />
            </Link>
            <button
              ref={closeRef}
              type="button"
              className="mt-[3px] flex h-[17px] w-[17px] cursor-pointer items-center justify-center text-white"
              aria-label="Close menu"
              onClick={close}
            >
              <Glyph name="close" size={17} />
            </button>
          </div>

          <nav aria-label="Mobile" className="mx-[20px] mt-[32px]">
            <ul>
              {primaryNav.map((item) => (
                <li key={item.href}>
                  <div className="relative inline-flex items-center">
                    <Link
                      href={item.href}
                      onClick={() => setOpen(false)}
                      className="inline-block px-[44px] py-[3px] text-[22px] leading-[33px] font-bold text-white"
                    >
                      <span>{item.label}</span>
                    </Link>
                    {item.children ? (
                      <button
                        type="button"
                        className="absolute top-0 right-[-1px] flex h-[37px] w-[16px] cursor-pointer items-center justify-center text-white"
                        aria-expanded={subOpen}
                        aria-label={`${subOpen ? 'Collapse' : 'Expand'} ${item.label} submenu`}
                        onClick={() => setSubOpen((v) => !v)}
                      >
                        <Glyph name="childArrow" size={16} />
                      </button>
                    ) : null}
                  </div>
                  {item.children && subOpen ? (
                    <ul className="pt-[9px] pb-[8px]">
                      {item.children.map((child) => (
                        <li key={child.href}>
                          <Link
                            href={child.href}
                            onClick={() => setOpen(false)}
                            className="inline-block px-[24px] py-[4.8px] text-[16px] leading-[24px] font-normal text-white"
                          >
                            {child.label}
                          </Link>
                        </li>
                      ))}
                    </ul>
                  ) : null}
                </li>
              ))}
            </ul>
          </nav>

          <div className="mx-[20px] mt-[24px] border-t border-white/15 py-[16px]">
            <a
              href={contact.linkedin}
              target="_blank"
              rel="noopener noreferrer"
              className="inline-flex h-[26px] items-center px-px text-white hover:text-orange"
              aria-label="Occams Capital on LinkedIn (opens in a new tab)"
            >
              <Glyph name="linkedin" size={14} />
            </a>
          </div>
        </div>
      </div>
    </>
  );
}
