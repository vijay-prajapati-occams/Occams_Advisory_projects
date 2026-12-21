import Link from 'next/link';
import { DownArrow } from '@/components/ui/DownArrow';
import { primaryNav } from '@/content/site';
import { HeaderController } from './HeaderController';
import { MobileMenu } from './MobileMenu';

type HeaderProps = {
  /** "dark" = homepage header over the navy hero; "light" = inner pages. */
  variant: 'dark' | 'light';
  /** Current route, used for the active navigation underline. */
  currentPath: string;
  /** Page title shown in the header title block (light variant only). */
  title?: string;
};

function isAncestor(href: string, currentPath: string) {
  const item = primaryNav.find((i) => i.href === href);
  return !!item?.children?.some((c) => c.href === currentPath);
}

function DesktopNav({ currentPath, tone }: { currentPath: string; tone: 'white' | 'ink' }) {
  return (
    <nav aria-label="Primary">
      <ul className="flex">
        {primaryNav.map((item) => {
          const current = item.href === currentPath;
          return (
            <li key={item.href} className="oc-nav-item relative">
              <Link
                href={item.href}
                aria-current={current ? 'page' : undefined}
                data-ancestor={isAncestor(item.href, currentPath) ? 'true' : undefined}
                className={`oc-nav-link block p-[14.4px] lp:p-[12.8px] text-[16px] leading-[24px] font-medium ${tone === 'white' ? 'text-white' : 'text-ink'}`}
                style={{ ['--nav-line' as string]: tone === 'white' ? '#002856' : '#d5af66' }}
              >
                <span>{item.label}</span>
              </Link>
              {item.children ? (
                <ul className="oc-submenu absolute top-[68px] lp:top-[65px] left-[-8.5px] z-10 w-[180px] bg-white py-[12px] text-left shadow-[1px_1px_2px_0_rgba(0,0,0,0.2)]">
                  {item.children.map((child) => (
                    <li key={child.href}>
                      <Link
                        href={child.href}
                        aria-current={child.href === currentPath ? 'page' : undefined}
                        className="oc-submenu-link block px-[19.2px] py-[7.8px] text-[12px] leading-[18px] font-normal text-black hover:text-navy-ink focus-visible:text-navy-ink"
                      >
                        <span>{child.label}</span>
                      </Link>
                    </li>
                  ))}
                </ul>
              ) : null}
            </li>
          );
        })}
      </ul>
    </nav>
  );
}

export function Header({ variant, currentPath, title }: HeaderProps) {
  const dark = variant === 'dark';
  return (
    <header
      data-variant={variant}
      className={`oc-header z-[100002] ${dark ? 'absolute inset-x-0 top-0' : 'relative bg-cream'}`}
    >
      <HeaderController />

      {/* Desktop row (≥1280px) */}
      <div className="hidden h-[112px] items-center px-[55px] py-[20px] xl:flex lp:h-[109px]">
        <div className={`shrink-0 px-[15px] ${dark ? 'w-[30.08%]' : 'w-[30.53%]'}`}>
          <Link href="/" className="block w-fit" aria-label="Occams Capital Partners — home">
            {dark ? (
              <img src="/assets/logo/logo-white.png" alt="Independent Investment Bank" width={339} height={50} className="h-auto max-h-[50px] w-auto max-w-full" fetchPriority="high" />
            ) : (
              <img src="/assets/logo/logo-color.png" alt="Independent Investment Bank" width={339} height={50} className="h-auto max-h-[50px] w-auto max-w-full" fetchPriority="high" />
            )}
          </Link>
        </div>
        <div className={`flex flex-1 px-[15px] ${dark ? 'justify-start' : 'justify-end'}`}>
          <div className={dark ? 'ml-[-15px]' : 'mr-[23px] lp:mr-[25px]'}>
            <DesktopNav currentPath={currentPath} tone={dark ? 'white' : 'ink'} />
          </div>
        </div>
      </div>

      {/* Desktop fixed row: only rendered visible once the page has scrolled far enough */}
      <div className="oc-fixed-desktop fixed inset-x-0 top-0 hidden h-[72px] items-center bg-white px-[55px] shadow-[0_3px_10px_0_rgba(0,0,0,0.1)]" aria-hidden="true" inert>
        <div className={`shrink-0 px-[15px] ${dark ? 'w-[366px]' : 'w-[30.4%]'}`}>
          <Link href="/" className="block w-fit" tabIndex={-1}>
            <img src="/assets/logo/logo-color.png" alt="" width={305} height={45} className="h-[45px] w-auto max-w-full" />
          </Link>
        </div>
        <div className={`flex flex-1 px-[15px] ${dark ? 'justify-start' : 'justify-end'}`}>
          <div className={dark ? 'ml-[-15px]' : 'mr-[-6px]'}>
            <DesktopNav currentPath={currentPath} tone="ink" />
          </div>
        </div>
      </div>

      {/* Tablet / mobile row (<1280px). Becomes fixed on scroll. */}
      <div className="oc-mobile-row-placeholder xl:hidden">
        <div
          className={`oc-mobile-row flex h-[62px] items-center justify-between px-[20px] sm:px-[30px] md:h-[77px] md:px-[30px] xl:hidden ${dark ? 'bg-transparent' : 'bg-white'}`}
          data-tone={dark ? 'dark' : 'light'}
        >
          <Link href="/" className="block min-w-0" aria-label="Occams Capital Partners — home">
            {dark ? (
              <img src="/assets/logo/logo-white.png" alt="Independent Investment Bank" width={272} height={40} className="h-auto w-[165px] sm:w-[170px] md:w-[272px]" />
            ) : (
              <img src="/assets/logo/logo-color.svg" alt="Independent Investment Bank" width={272} height={40} className="h-auto w-[165px] sm:w-[170px] md:w-[272px]" />
            )}
          </Link>
          <MobileMenu burgerClassName={dark ? 'text-white' : 'text-ink'} />
        </div>
      </div>

      {title ? (
        <div className="px-[10px] text-center sm:px-[20px] md:px-[15px] xl:px-[60px]">
          <div className="oc-boxed px-[10px] pt-[30px] sm:pt-[35px] md:px-[15px] md:pt-[45px] lg:pt-[50px] xl:pt-[60px] lp:pt-[50px]">
            <h1 className="text-[27px] leading-[31px] font-bold text-ink sm:text-[30px] sm:leading-[35px] md:text-[38px] md:leading-[42px] md:tracking-[-1.8px] lg:text-[46px] lg:leading-[46px] xl:text-[57.001px] xl:leading-[57.001px]">
              {title}
            </h1>
            <div className="flex h-[11px] justify-center pt-[5px] box-content md:h-[12px] md:pt-[17px] xl:h-[13px] xl:pt-[28px]">
              <DownArrow className="relative z-[2] h-[15px] w-[15px] shrink-0 text-black" />
            </div>
          </div>
        </div>
      ) : null}
    </header>
  );
}
