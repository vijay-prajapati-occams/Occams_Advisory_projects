import Link from 'next/link';
import type { ReactNode } from 'react';

/** Theme "default" button: navy fill, orange on hover. */
export function Button({ href, children, className = '' }: { href: string; children: ReactNode; className?: string }) {
  return (
    <Link
      href={href}
      className={`inline-block bg-navy px-[32px] py-[13px] text-[15px] leading-[21px] font-bold text-white transition-colors duration-300 hover:bg-orange md:px-[36px] md:py-[15px] xl:px-[42px] xl:py-[19px] ${className}`}
    >
      {children}
    </Link>
  );
}
