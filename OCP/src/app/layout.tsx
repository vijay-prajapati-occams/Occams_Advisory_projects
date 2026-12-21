import type { Metadata, Viewport } from 'next';
import Script from 'next/script';
import type { ReactNode } from 'react';
import { RevealController } from '@/components/layout/RevealController';
import { ScrollToTop } from '@/components/layout/ScrollToTop';
import { SITE_URL } from '@/content/site';
import '@/styles/globals.css';

/** Google Tag Manager container used by the original site. Set NEXT_PUBLIC_GTM_ID="" to disable (e.g. staging). */
const GTM_ID = process.env.NEXT_PUBLIC_GTM_ID ?? 'GTM-THFNPR9S';

export const metadata: Metadata = {
  metadataBase: new URL(SITE_URL),
  formatDetection: { telephone: false },
  icons: {
    icon: [
      { url: '/favicon.ico', sizes: '48x48' },
      { url: '/assets/logo/site-icon.png', sizes: '32x32', type: 'image/png' },
      { url: '/assets/logo/site-icon.png', sizes: '192x192', type: 'image/png' },
    ],
    apple: '/assets/logo/site-icon.png',
  },
  other: { 'msapplication-TileImage': `${SITE_URL}/assets/logo/site-icon.png` },
};

export const viewport: Viewport = {
  width: 'device-width',
  initialScale: 1,
};

export default function RootLayout({ children }: { children: ReactNode }) {
  return (
    <html lang="en-US" suppressHydrationWarning>
      <head>
        {/* Enables entrance animations only when JS runs; content stays visible without JS. */}
        <script dangerouslySetInnerHTML={{ __html: "document.documentElement.classList.add('oc-js')" }} />
        <link rel="preload" href="/assets/fonts/dm-sans-latin.woff2" as="font" type="font/woff2" crossOrigin="anonymous" />
      </head>
      <body>
        {GTM_ID ? (
          <noscript>
            <iframe
              src={`https://www.googletagmanager.com/ns.html?id=${GTM_ID}`}
              height="0"
              width="0"
              style={{ display: 'none', visibility: 'hidden' }}
              title="Google Tag Manager"
            />
          </noscript>
        ) : null}
        <a
          href="#content"
          className="sr-only-focusable fixed top-[6px] left-[6px] z-[100010] bg-white px-[8px] text-orange"
        >
          Skip to content
        </a>
        <a
          href="#footer"
          className="sr-only-focusable fixed top-[6px] left-[140px] z-[100010] bg-white px-[8px] text-orange"
        >
          Skip to footer
        </a>
        <div id="top" tabIndex={-1} className="outline-none" />
        {children}
        <ScrollToTop />
        <RevealController />
        {GTM_ID ? (
          <Script id="gtm" strategy="afterInteractive">
            {`(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','${GTM_ID}');`}
          </Script>
        ) : null}
      </body>
    </html>
  );
}
