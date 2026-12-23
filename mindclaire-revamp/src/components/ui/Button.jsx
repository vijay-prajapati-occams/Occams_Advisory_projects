import Link from "next/link";
import { Fragment } from "react";

const VARIANTS = { primary: "btn-primary", secondary: "btn-secondary" };
const SIZES = { sm: "btn-sm", md: "btn-md", lg: "btn-lg" };

export function ArrowRight(props) {
    return (
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2.25"
            strokeLinecap="round" strokeLinejoin="round" aria-hidden="true" {...props}
        >
            <path d="M5 12h14M13 6l6 6-6 6" />
        </svg>
    );
}

const Button = ({
    variant = "primary", size = "md", href, withArrow = false, icon, disabled = false,
    disableHover = false, className = "", children, ...props
}) => {
    const classes = [
        "button", "btn", disableHover ? "btn-no-hover" : "", VARIANTS[variant] ?? VARIANTS.primary, SIZES[size] ?? SIZES.md, className,
    ].filter(Boolean).join(" ");

    const content = (
        <Fragment>
            {children}
            {icon ?? (withArrow ? <ArrowRight /> : null)}
        </Fragment>
    );

    if (href) {
        return (
            <Link href={href} className={classes} aria-disabled={disabled || undefined}
                tabIndex={disabled ? -1 : undefined}  {...props}
            >
                {content}
            </Link>
        );
    }

    return (
        <button type="button" className={classes} disabled={disabled} {...props}>
            {content}
        </button>
    );
}

export default Button