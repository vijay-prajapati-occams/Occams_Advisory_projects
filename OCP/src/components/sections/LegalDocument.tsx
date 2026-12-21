import fs from 'node:fs';
import path from 'node:path';

/**
 * Renders a legal document whose HTML was copied from the original page's
 * rich-text widgets (see src/content/legal/). Read at build time only.
 */
export function LegalDocument({ file, className = '' }: { file: string; className?: string }) {
  const html = fs.readFileSync(path.join(process.cwd(), 'src/content/legal', file), 'utf8');
  const parts = html.split('\n<!-- widget -->\n');
  return (
    <div className={`oc-legal ${className}`}>
      {parts.map((part, i) => (
        <div key={i} className="oc-legal-block" dangerouslySetInnerHTML={{ __html: part }} />
      ))}
    </div>
  );
}
