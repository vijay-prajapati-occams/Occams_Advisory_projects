import React from 'react'
import { withBasePath } from '@/utils/basePath';

const GetFromDay = () => {
    return (
        <section className="sm:px-15 px-7.5">
            <div className="container mx-auto">
                <h2 className="text-center text-h1 text-h1-bold text-[#F47B39]">
                    What you get from Day 1
                </h2>

                <div className="mx-auto mt-12 grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-3">
                    <div className={`relative linear-background rounded-[30px] border-[3px] border-[#FFD3BB] 
                        sm:py-9 sm:px-7 py-7 px-5 lg:min-h-105 md:min-h-100 min-h-80 hover:-translate-y-1 transition-all
                        duration-200 ease-in`}
                    >
                        <div className="relative z-20 h-full flex flex-col justify-between">
                            <img src={withBasePath("/images/digital-marketing.svg")} alt="Digital Marketing"
                                className="md:w-max w-20"
                            />

                            <div className="flex gap-4 flex-col">
                                <h3 className="text-h4">
                                    Digital Marketing <br className='md:flex hidden' /> Strategist
                                </h3>

                                <p className="text-caption-2 text-[#7B7A7A]">
                                    A dedicated lead to align your business goals with a high-growth roadmap and
                                    measurable KPIs from the jump.
                                </p>
                            </div>
                        </div>

                        <img className="absolute right-0 bottom-0 lg:w-55.75 md:w-53 w-42.5 rounded-[30px]"
                            src={withBasePath("/images/digital-vector.svg")} alt="Digital Marketing"
                        />
                    </div>

                    <div className={`flex flex-col justify-between rounded-[30px] border-[#FFD3BB] bg-white 
                        border-[3px] sm:py-9 sm:px-7 py-7 px-5 lg:min-h-105 md:min-h-100 min-h-80 hover:-translate-y-1 
                        transition-all duration-200 ease-in`}
                    >
                        <img src={withBasePath("/images/social-media.svg")} alt="Social Media" className="md:w-max w-20" />

                        <div className="flex gap-4 flex-col">
                            <h3 className="text-h4">
                                Social Media <br className='md:flex hidden' /> Marketing Specialist
                            </h3>

                            <p className="text-caption-2 text-[#7B7A7A]">
                                Turning your profiles into engagement engines with consistent posting schedules and
                                community management.
                            </p>
                        </div>
                    </div>

                    <div className={`relative linear-background rounded-[30px] border-[3px] border-[#FFD3BB] 
                        sm:py-9 sm:px-7 py-7 px-5 lg:min-h-105 md:min-h-100 min-h-80 hover:-translate-y-1 transition-all
                        duration-200 ease-in`}
                    >
                        <div className="relative z-20 h-full flex flex-col justify-between">
                            <img src={withBasePath("/images/creative-content.svg")} alt="Creative Content"
                                className="md:w-max w-20"
                            />

                            <div className="flex gap-4 flex-col">
                                <h3 className="text-h4">
                                    Creative content <br className='md:flex hidden' /> Writer
                                </h3>

                                <p className="text-caption-2 text-[#7B7A7A]">
                                    High-converting copy and compelling storytelling designed to establish your
                                    brand voice and build trust.
                                </p>
                            </div>
                        </div>

                        <img className="absolute right-0 top-0 lg:w-auto w-auto rounded-[30px]"
                            src={withBasePath("/images/creative-vector-top.svg")} alt="Creative Content"
                        />
                        <img className="absolute right-0 bottom-0 lg:w-auto w-auto rounded-[30px]"
                            src={withBasePath("/images/creative-vector-bottom.svg")} alt="Creative Content"
                        />
                    </div>

                    <div className={`flex flex-col justify-between rounded-[30px] border-[#FFD3BB] bg-white 
                        border-[3px] sm:py-9 sm:px-7 py-7 px-5 lg:min-h-107 md:min-h-100 min-h-80 hover:-translate-y-1 
                        transition-all duration-200 ease-in`}
                    >
                        <img src={withBasePath("/images/search-engine.svg")} alt="Search Engine" className="md:w-max w-20" />

                        <div className="flex gap-4 flex-col">
                            <h3 className="text-h4">
                                Search Engine <br className='md:flex hidden' /> Optimisation (SEO)
                            </h3>

                            <p className="text-caption-2 text-[#7B7A7A]">
                                In-depth technical audits and keyword mapping to start climbing the rankings and
                                capturing organic intent.
                            </p>
                        </div>
                    </div>

                    <div className={`relative linear-background rounded-[30px] border-[3px] border-[#FFD3BB] 
                        sm:py-9 sm:px-7 py-7 px-5 lg:min-h-107 md:min-h-90 min-h-80 md:col-span-2 hover:-translate-y-1 
                        transition-all duration-300 ease-in`}
                    >
                        <div className="relative z-20 h-full flex flex-col justify-between">
                            <img src={withBasePath("/images/performance.svg")} alt="Performance & PPC Advertising"
                                className="md:w-max w-20"
                            />

                            <div className="flex gap-4 flex-col">
                                <h3 className="text-h4">
                                    Performance & PPC <br className='md:flex hidden' /> advertising specialist
                                </h3>

                                <p className="text-caption-2 text-[#7B7A7A] max-w-135">
                                    Rapid deployment of data-driven campaigns across Google and Meta to drive immediate
                                    traffic and lead generation.
                                </p>
                            </div>
                        </div>

                        <img className="lg:flex hidden absolute -right-0.75 -top-0.5 lg:w-auto w-auto rounded-[30px]"
                            src={withBasePath("/images/performance-vector.png")} alt="Performance & PPC Advertising"
                        />

                        <img className="flex lg:hidden absolute right-0 top-0 lg:w-auto w-auto rounded-[30px]"
                            src={withBasePath("/images/creative-vector-top.svg")} alt="Creative Content"
                        />
                        <img className="flex lg:hidden absolute right-0 bottom-0 lg:w-auto w-auto rounded-[30px]"
                            src={withBasePath("/images/creative-vector-bottom.svg")} alt="Creative Content"
                        />
                    </div>
                </div>
            </div>
        </section>
    )
}

export default GetFromDay
