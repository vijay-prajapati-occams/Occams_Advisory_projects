import type { Metadata } from 'next';
import { PageShell } from '@/components/layout/PageShell';
import { LegalDocument } from '@/components/sections/LegalDocument';
import { pageMetadata } from '@/lib/metadata';

export const metadata: Metadata = pageMetadata('/privacy-policy/');

export default function PrivacyPage() {
  return (
    <PageShell route="/privacy-policy/" title="Privacy Policy">
      <section className="px-[10px] sm:px-[20px] md:px-[15px] xl:px-[60px]">
        <div className="oc-boxed px-[10px] py-[40px] sm:py-[60px] md:px-[15px] md:py-[80px] lg:py-[90px] xl:pt-[120.7px] xl:pb-[125.8px] lp:pt-[100px] lp:pb-[102px]">
          <LegalDocument file="privacy-policy.html" className="oc-legal-privacy" />
        </div>
      </section>
    </PageShell>
  );
}
