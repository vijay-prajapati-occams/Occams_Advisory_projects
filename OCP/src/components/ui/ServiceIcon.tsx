import { serviceIcons } from '@/content/icons';

type ServiceIconProps = { name: string; className?: string };

/** One of the original single-colour service SVG icons, coloured via currentColor. */
export function ServiceIcon({ name, className }: ServiceIconProps) {
  const icon = serviceIcons[name];
  if (!icon) throw new Error(`Unknown service icon: ${name}`);
  return (
    <svg
      xmlns="http://www.w3.org/2000/svg"
      viewBox={icon.viewBox}
      className={className}
      fill="currentColor"
      fillRule="evenodd"
      clipRule="evenodd"
      aria-hidden="true"
      focusable="false"
      dangerouslySetInnerHTML={{ __html: icon.body }}
    />
  );
}
