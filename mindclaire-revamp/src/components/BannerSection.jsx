"use client";

const BannerSection = ({ label, title, description, image }) => {
    return (
        <section style={{ backgroundImage: `url(${image})` }} className={`bg-cover bg-position-[85%_center]
            bg-no-repeat md:bg-center flex items-center sm:px-10 px-5 md:h-[65vh] h-[70vh]`}
        >
            <div className="container relative z-20 mx-auto flex flex-col justify-center">
                {label && (
                    <h4 className="heading-5 text-white">{label}</h4>
                )}

                <div className="my-5 h-px w-full bg-[#DAACFF] lg:my-7" />

                <div className="grid grid-cols-1 gap-4 lg:grid-cols-12 lg:items-start lg:gap-8">
                    <div className="lg:col-span-5 heading-4 text-white">{title}</div>
                    <div className="lg:col-span-7 body-l text-white">{description}</div>
                </div>
            </div>
        </section>
    );
};

export default BannerSection