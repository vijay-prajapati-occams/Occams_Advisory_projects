"use client";

import { CERTIFICATE_DATA } from '@/utils/staticData'
import React from 'react'
import { withBasePath } from '@/utils/basePath';

const Certificates = () => {
    return (
        <section className="relative sm:px-15 px-7.5">
            <div className="container mx-auto">
                <h2 className="text-center text-h1 text-h1-bold text-[#F47B39]">
                    Certificates and Accreditations
                </h2>

                <p className="text-center text-body-2 mt-5 text-[#6C6C6C]">
                    Demonstrating our commitment to excellence, security, and industry best practices.
                </p>

                <div className="mt-8 grid grid-cols-1 gap-6 lg:grid-cols-2 lg:max-w-275 mx-auto">
                    {CERTIFICATE_DATA?.map((item, index) => (
                        <div key={index} className={`flex sm:items-center lg:gap-3 sm:rounded-full border border-[#676767] 
                            shadow-primary sm:p-4 p-6 gap-4 sm:flex-row flex-col rounded-2xl transition-all duration-300 
                            ease-in hover:border-[#F36B21] hover:bg-[linear-gradient(154deg,#FFF_70.02%,#F36B21_123.85%)] 
                            hover:scale-103`}
                        >
                            <img src={item?.image} alt={item?.title} className="w-25 object-contain sm:w-max" />

                            <div>
                                <h3 className={`text-h4 text-[#0D0D0D]`}>{item?.title}</h3>
                                <p className="text-body-2 mt-3 text-[#B0B0B0]">{item?.desc}</p>
                            </div>
                        </div>
                    ))}
                </div>
            </div>

            <img src={withBasePath('/images/certificate-bg.svg')} alt="" className='md:flex hidden absolute right-0 top-0 w-90' />
        </section>
    )
}

export default Certificates
