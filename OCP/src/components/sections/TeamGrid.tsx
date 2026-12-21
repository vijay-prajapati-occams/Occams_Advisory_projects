'use client';

import { useRef, useState } from 'react';
import { Glyph } from '@/components/ui/Glyph';
import type { TeamMember } from '@/content/team';
import { Picture } from '@/components/ui/Picture';

/** Team cards with the theme's "info" hover box and the bio pop-up (native modal dialog). */
export function TeamGrid({ members }: { members: TeamMember[] }) {
  const dialogRef = useRef<HTMLDialogElement>(null);
  const [active, setActive] = useState<TeamMember | null>(null);

  const open = (m: TeamMember) => {
    setActive(m);
    // Wait for the dialog content to render before opening.
    requestAnimationFrame(() => {
      dialogRef.current?.showModal();
      dialogRef.current?.querySelector<HTMLElement>('.oc-bio-scroll')?.scrollTo(0, 0);
    });
  };
  const close = () => dialogRef.current?.close();

  return (
    <>
      <div className="grid grid-cols-1 gap-y-[20px] sm:grid-cols-2 sm:gap-x-[20px] md:grid-cols-4 md:gap-x-[30px] md:gap-y-0">
        {members.map((m) => (
          <article key={m.name} className="oc-team-card group relative aspect-[330/462] overflow-hidden">
            <Picture
              src={m.photo}
              alt={m.name}
              width={531}
              height={644}
              loading="lazy"
              className="absolute inset-0 h-full w-full object-cover"
            />
            <div className="oc-team-box absolute right-[7px] bottom-[7px] left-[7px] z-[2] overflow-hidden bg-navy p-[18px] transition-all duration-300">
              <h4 className="text-[20px] leading-[24px] font-bold text-white [overflow-wrap:break-word] sm:text-[22px] sm:leading-[26.4px] md:text-[22px] md:leading-[26.4px] md:tracking-[-0.5px] xl:text-[24px] xl:leading-[28.8px]">
                {m.name}
              </h4>
              <div className="mt-[8px] text-[16px] leading-[20px] text-white">{m.role}</div>
              <div className="oc-team-links mt-[12px] mb-[-8px] flex min-h-[40px] flex-wrap items-start overflow-hidden pt-[10px] md:mt-[20px]">
                <button
                  type="button"
                  className="oc-team-link relative mt-[4px] mr-[15px] mb-[6px] block h-[18px] whitespace-nowrap cursor-pointer text-center text-[12px] leading-[18px] font-bold text-white hover:text-orange"
                  onClick={() => open(m)}
                  aria-haspopup="dialog"
                  aria-label={`Read more about ${m.name}`}
                >
                  {'Read more   |'}
                </button>
                <a
                  href={m.linkedin}
                  target="_blank"
                  rel="noopener noreferrer"
                  className="oc-team-link relative mt-[4px] mr-[15px] mb-[6px] block h-[18px] whitespace-nowrap text-center text-[12px] leading-[18px] font-bold text-white hover:text-orange"
                  aria-label={`${m.name} on LinkedIn (opens in a new tab)`}
                >
                  Linkedin
                </a>
              </div>
            </div>
          </article>
        ))}
      </div>

      <dialog
        ref={dialogRef}
        className="oc-bio-dialog m-auto w-[calc(80vw-30px)] max-w-none overflow-visible bg-transparent p-0 text-white backdrop:bg-black/60"
        aria-label={active ? `${active.name} biography` : 'Biography'}
        onClick={(e) => {
          if (e.target === e.currentTarget) close();
        }}
        onClose={() => setActive(null)}
      >
        {active ? (
          <div className="relative">
            <button
              type="button"
              onClick={close}
              className="absolute top-[-7px] right-[-4px] z-10 h-[24px] w-[26px] cursor-pointer"
              aria-label="Close"
              autoFocus
            >
              <img src="/assets/icons/popup-close.png" alt="" width={30} height={30} className="h-[24px] w-[26px]" />
            </button>
            <div className="oc-bio-scroll max-h-[calc(100vh-36px)] overflow-y-auto bg-white shadow-[0_0_8px_3px_rgb(100,97,97)]">
              <div className="block bg-navy px-[12px] pt-[12px] pb-[50px] min-[900px]:flex min-[900px]:justify-center min-[900px]:py-[50px] min-[900px]:pr-0 min-[900px]:pl-[80px]">
                <div className="flex w-full flex-col items-start min-[900px]:w-[36%]">
                  <p className="mb-[25.12px] w-full min-[900px]:mb-[26.69px]">
                    <Picture
                      src={active.photo}
                      alt={active.name}
                      width={531}
                      height={644}
                      className="h-auto w-full min-[900px]:w-[200px] min-[1401px]:w-[315px]"
                    />
                  </p>
                  <h1 className="m-0 text-[34px] leading-[56px] font-bold tracking-[-1.8px] text-white min-[900px]:max-[1400px]:text-[28px]">
                    {active.name}
                  </h1>
                  <h2
                    className={`m-0 text-[22px] leading-[33px] font-thin tracking-[-1.4px] text-white min-[900px]:max-[1400px]:text-[16px] ${active.roleTall ? 'h-[70px]' : 'h-[40px]'}`}
                  >
                    {active.popupRole}
                  </h2>
                  <div className="flex items-center pt-[30px] min-[900px]:pt-0">
                    <a
                      href={active.linkedin}
                      target="_blank"
                      rel="noopener noreferrer"
                      className="flex items-center text-[17px] text-white hover:text-orange"
                      aria-label={`${active.name} on LinkedIn (opens in a new tab)`}
                    >
                      <span className="border-r border-white/50 pt-[3px] pr-[10px]">
                        <Glyph name="linkedin" size={16} className="h-[16px] w-auto" />
                      </span>
                      {active.followText ? <span className="pl-[4px]">Follow on Linked In</span> : null}
                    </a>
                    {active.email ? (
                      <a href={`mailto:${active.email}`} className="ml-[10px] block" aria-label={`Email ${active.name}`}>
                        <img src="/assets/icons/envelope-solid.png" alt="" width={20} height={20} className="w-[20px] pt-[3px] pr-[10px] box-content" />
                      </a>
                    ) : null}
                  </div>
                </div>
                <div className="flex w-full flex-col justify-start bg-navy pt-[26px] min-[900px]:w-1/2 min-[900px]:pt-0">
                  {active.bioHtml.map((html, i) => (
                    <p
                      key={i}
                      className="oc-bio-text mb-[25.12px] text-[16px] leading-[27.999px] text-white"
                      dangerouslySetInnerHTML={{ __html: html }}
                    />
                  ))}
                </div>
              </div>
            </div>
          </div>
        ) : null}
      </dialog>
    </>
  );
}
