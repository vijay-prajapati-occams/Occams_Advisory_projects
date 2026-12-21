import type { Metadata } from 'next';
import { PageShell } from '@/components/layout/PageShell';
import { LegalDocument } from '@/components/sections/LegalDocument';
import { pageMetadata } from '@/lib/metadata';

export const metadata: Metadata = pageMetadata('/terms-conditions/');

export default function TermsPage() {
  return (
    <PageShell route="/terms-conditions/" title="Terms & Conditions">
      <section className="px-[10px] sm:px-[20px] md:px-[15px] xl:px-[60px]">
        <div className="oc-boxed pt-[50px] pb-[101px]">
          <LegalDocument file="terms-conditions.html" className="oc-legal-terms" />
        </div>
      </section>
    </PageShell>
  );
}
