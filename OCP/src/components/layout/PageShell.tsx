import type { ReactNode } from 'react';
import { Footer } from './Footer';
import { Header } from './Header';

type PageShellProps = {
  route: string;
  /** Inner pages show their title in the header block; the homepage has none. */
  title?: string;
  variant?: 'dark' | 'light';
  /** Background of the page content area (theme default is cream). */
  className?: string;
  children: ReactNode;
};

export function PageShell({ route, title, variant = 'light', className = 'bg-cream', children }: PageShellProps) {
  return (
    <>
      <Header variant={variant} currentPath={route} title={title} />
      <main id="content" tabIndex={-1} className={`outline-none ${className}`}>
        {children}
      </main>
      <Footer />
    </>
  );
}
