import React from 'react'
import { SOCIAL_DATA, UIUX_DATA } from '@/utils/staticData';
import { withBasePath } from '@/utils/basePath';

const OurWork = () => {
    const ALL_UIUX = [...UIUX_DATA, ...UIUX_DATA];
    const ALL_SOCIAL = [...SOCIAL_DATA, ...SOCIAL_DATA];

    return (
        <section className="px-2.5">
            <div style={{ backgroundImage: `url('${withBasePath("/images/our-work-bg.webp")}')` }} className={` 
                sm:rounded-[30px] rounded-[20px] bg-center bg-cover md:py-12 py-8 md:px-6 px-3`}
            >
                <div className='sm:px-6 px-2'>
                    <div className="container mx-auto">
                        <h2 className="text-center text-h1 text-h1-bold text-[#F47B39]">
                            A Sampling of our work
                        </h2>

                        <p className="text-center text-body-2 mt-5 text-[#D8D3D3]">
                            Built to Perform Everywhere
                        </p>
                    </div>
                </div>

                <div className='sm:px-6 px-2 lg:mt-10 mt-6'>
                    <div className="container mx-auto">
                        <h2 className="lg:text-[22px] text-xl font-medium text-white mb-5">
                            UIUX
                        </h2>
                    </div>
                </div>

                <div className="relative overflow-hidden marquee-mask">
                    <div className="marquee flex w-max items-center">
                        {ALL_UIUX?.map((item, index) => (
                            <div key={index} className="flex items-center justify-center px-3">
                                <img src={item?.src} alt={item?.title}
                                    className="transition duration-300 hover:opacity-100"
                                />
                            </div>
                        ))}
                    </div>
                </div>

                <div className='sm:px-6 px-2 lg:mt-10 mt-6'>
                    <div className="container mx-auto">
                        <h2 className="lg:text-[22px] text-xl font-medium text-white mb-5">
                            Social Creative
                        </h2>
                    </div>
                </div>

                <div className="relative overflow-hidden marquee-mask">
                    <div className="marquee-reverse flex w-max items-center">
                        {ALL_SOCIAL?.map((item, index) => (
                            <div key={index} className="flex items-center justify-center px-3">
                                <img src={item?.src} alt={item?.title}
                                    className="transition duration-300 hover:opacity-100"
                                />
                            </div>
                        ))}
                    </div>
                </div>

                <div className='sm:px-6 px-2'>
                    <div className="container mx-auto">
                        <p className="text-center text-body-2 lg:mt-10 mt-6 text-[#A8A3A3]">
                            Social media, paid ads, websites, branding - we build assets that drive real growth.
                        </p>
                    </div>
                </div>
            </div>
        </section>
    )
}

export default OurWork
