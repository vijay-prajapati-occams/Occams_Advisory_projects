import { Fragment } from "react";
import Button from "@/components/ui/Button";

export const metadata = { title: "CTA Button - Design System" };

const SIZES = [
    { key: "sm", label: "Small" },
    { key: "md", label: "Medium" },
    { key: "lg", label: "Large" },
];

const VARIANTS = [
    {
        key: "primary", label: "Primary",
        hover: "bg-primary-hover",
        pressed: "bg-primary-pressed",
    },
    {
        key: "secondary", label: "Secondary",
        hover: "bg-lavender",
        pressed: "bg-lavender-pressed",
    },
];

const COLUMNS = ["Default", "Hover", "Pressed", "With Icon"];

function Cell({ size, variant, column }) {
    const common = { size, variant: variant.key };

    if (column === "Hover")
        return (
            <Button {...common} className={variant.hover} disableHover tabIndex={-1}>
                Button Label
            </Button>
        )
    if (column === "Pressed")
        return (
            <Button {...common} className={variant.pressed} tabIndex={-1}>
                Button Label
            </Button>
        )
    if (column === "With Icon")
        return (
            <Button {...common} withArrow>
                Button Label
            </Button>
        );
    return <Button {...common}>Button Label</Button>
}

const CtaShowcase = () => {
    return (
        <main className="mx-auto w-full max-w-6xl px-6 py-16">
            <p className="overline text-primary">Design System</p>
            <h1 className="heading-1 mt-2">CTA Button</h1>

            <p className="body-l mt-4 max-w-2xl">
                Website ka har CTA yahi component use karta hai. Neeche saare 24
                combinations hain - 3 sizes × 2 variants × 4 states. Window resize
                karke dekho, sab fluid hain.
            </p>

            <section className="mt-14">
                <h2 className="heading-3">Saare variants</h2>

                <div className="mt-6 overflow-x-auto">
                    <div className="min-w-208 rounded-2xl border border-border p-8">
                        <div className="grid items-center gap-x-8 gap-y-10" style={{ gridTemplateColumns: "10rem repeat(4, 1fr)" }}>
                            <div />

                            {COLUMNS.map((c) => (
                                <p key={c} className="label text-center opacity-60">{c}</p>
                            ))}

                            {SIZES.map((size) =>
                                VARIANTS.map((variant) => (
                                    <Fragment key={`${size.key}-${variant.key}`}>
                                        <p className="label opacity-60">{size.label} / {variant.label}</p>

                                        {COLUMNS.map((column) => (
                                            <div key={column} className="flex justify-center">
                                                <Cell size={size.key} variant={variant} column={column} />
                                            </div>
                                        ))}
                                    </Fragment>
                                ))
                            )}
                        </div>
                    </div>
                </div>

                <p className="caption mt-3 opacity-60">
                    Hover aur Pressed columns pinned previews hain. Asli interaction
                    neeche &ldquo;Live&rdquo; section me test karo.
                </p>
            </section>

            <section className="mt-16">
                <h2 className="heading-3">Live - hover aur click karke dekho</h2>

                <div className="mt-6 flex flex-wrap items-center gap-4">
                    <Button size="lg" withArrow>
                        Book a Consultation
                    </Button>

                    <Button size="lg" variant="secondary" withArrow>
                        Learn More
                    </Button>

                    <Button size="md">Medium Primary</Button>

                    <Button size="md" variant="secondary">
                        Medium Secondary
                    </Button>

                    <Button size="sm">Small Primary</Button>

                    <Button size="sm" variant="secondary">
                        Small Secondary
                    </Button>
                </div>

                <p className="caption mt-3 opacity-60">
                    Tab dabake keyboard focus ring bhi dekh sakte ho.
                </p>
            </section>

            {/* ---- Disabled ---- */}
            <section className="mt-16">
                <h2 className="heading-3">Disabled</h2>

                <div className="mt-6 flex flex-wrap items-center gap-4">
                    <Button size="md" disabled>
                        Primary Disabled
                    </Button>

                    <Button size="md" variant="secondary" disabled>
                        Secondary Disabled
                    </Button>

                    <Button size="md" href="/design-system" disabled>
                        Link Disabled
                    </Button>
                </div>
            </section>

            {/* ---- Full width ---- */}
            <section className="mt-16">
                <h2 className="heading-3">Mobile pe full width</h2>

                <p className="body-m mt-2 max-w-2xl">
                    Iske liye alag prop nahi hai - <code>className</code> se seedha:
                </p>

                <div className="mt-6 max-w-sm rounded-2xl border border-border p-6">
                    <Button size="lg" withArrow className="w-full sm:w-auto">
                        Book a Consultation
                    </Button>
                </div>
            </section>

            {/* ---- Sizing reference ---- */}
            <section className="mt-16 mb-8">
                <h2 className="heading-3">Sizing</h2>

                <p className="body-m mt-2 max-w-2xl">
                    Height kahin set nahi hai. Box{" "}
                    <strong>padding + content</strong> se banta hai, isliye lamba label
                    ya icon lagne pe button khud adjust ho jaata hai.
                </p>

                <div className="mt-6 overflow-x-auto">
                    <table className="w-full min-w-xl border-collapse">
                        <thead>
                            <tr className="border-b border-border text-left">
                                {["Size", "Padding Y", "Padding X", "Font", "Banti height"].map((h) => (
                                    <th key={h} className="label py-3 opacity-60">{h}</th>
                                ))}
                            </tr>
                        </thead>

                        <tbody className="body-s">
                            {[
                                ["sm", "10px", "16 → 20px", "13 → 14px", "35 → 36px"],
                                ["md", "14 → 15px", "20 → 28px", "14 → 16px", "44 → 48px"],
                                ["lg", "15 → 18px", "24 → 36px", "16 → 18px", "48 → 56px"],
                            ].map((row) => (
                                <tr key={row[0]} className="border-b border-border">
                                    {row.map((cell, i) => (
                                        <td key={i} className="py-3">
                                            {cell}
                                        </td>
                                    ))}
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </div>

                <p className="caption mt-3 opacity-60">
                    Values 320px → 1280px ke beech fluid hain. md aur lg mobile pe bhi
                    44px+ rehte hain (WCAG touch target).
                </p>
            </section>
        </main>
    );
}

export default CtaShowcase