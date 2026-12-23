import Button from "./ui/Button";

const Profile = () => {
    return (
        <div className="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-10">
            <div className="lg:col-span-5">
                <img src="/images/ritu_goel.webp" alt="Dr. Ritu Goel" width="680" height="681"
                    className="block lg:h-auto sm:h-100 h-auto w-full max-w-170 object-contain"
                />
            </div>

            <div className="lg:col-span-7 h-full flex flex-col justify-center">
                <h6 className="caption text-primary">CLINICAL PRACTICE</h6>
                <h1 className="heading-3 text-primary mt-2">Is MindClaire right for you?</h1>

                <p className="title-m text-ink mt-4">
                    MindClaire<span className="text-primary"> offers integrative psychiatric care for individuals </span>
                    who want more than a diagnosis they want a partner
                    <span className="text-primary"> who listens deeply, thinks holistically, and builds a plan that fits their life.</span>
                </p>

                <p className="body-m mt-4 text-black">
                    Dr. Goel sees children, adolescents, and adults up to age 60. She does not participate with insurance but provides a superbill
                    you can submit directly to your insurance provider for potential out-of-network reimbursement.
                </p>

                <div className="p-6 lg:p-7.5 rounded-3xl bg-[linear-gradient(272.96deg,#5C2D8D_7.56%,#9D4EDD_93.42%)] mt-6">
                    <div className="relative z-10">
                        <div className="flex sm:flex-row flex-col sm:items-center gap-4">
                            <div className="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-[#F5D9FF]">
                                <img src="/logo/headphones.png" alt="Headphones" className="w-max h-max" />
                            </div>

                            <h2 className="heading-4 text-surface">Free 15-Minute Phone Consultation</h2>
                        </div>

                        <p className="body-m max-w-180 text-surface mt-4">
                            Not sure if we're the right fit? Start with a no-obligation call Dr. Goel will listen and let you know
                            honestly whether MindClaire can help.
                        </p>

                        <Button size="md" variant="secondary" withArrow className="mt-6">
                            Schedule your free call
                        </Button>
                    </div>
                </div>
            </div>
        </div>
    );
};

export default Profile