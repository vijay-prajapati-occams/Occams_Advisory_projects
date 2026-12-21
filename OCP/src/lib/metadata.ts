import type { Metadata } from 'next';
import { ROBOTS, seo } from '@/content/seo';
import { SITE_NAME, SITE_URL } from '@/content/site';

/** Build Next.js metadata for a route from the preserved original SEO values. */
export function pageMetadata(route: string): Metadata {
  const s = seo[route];
  if (!s) throw new Error(`No SEO entry for ${route}`);
  return {
    title: { absolute: s.title },
    alternates: { canonical: s.canonical },
    robots: ROBOTS,
    openGraph: {
      type: s.ogType,
      siteName: SITE_NAME,
      url: s.ogType === 'article' ? s.canonical : undefined,
      title: s.ogTitle,
      description: s.ogDescription,
      images: s.ogImage ? [{ url: `${SITE_URL}${s.ogImage}` }] : undefined,
    },
  };
}
