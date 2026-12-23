"use client";

import React, { useState } from 'react'
import { useRouter } from 'next/navigation';
import Swal from 'sweetalert2';
import { withBasePath } from '@/utils/basePath';

const GetStarted = () => {
    const router = useRouter();
    const [isSubmitting, setIsSubmitting] = useState(false);
    const formEndpoint = withBasePath("/phpmailer/send.php");

    const handleSubmit = async (event) => {
        event.preventDefault();

        const form = event.currentTarget;
        const formData = new FormData(form);

        setIsSubmitting(true);

        try {
            const response = await fetch(formEndpoint, {
                method: "POST",
                headers: {
                    Accept: "application/json",
                },
                body: formData,
            });

            const rawBody = await response.text();
            let result = null;

            try {
                result = rawBody ? JSON.parse(rawBody) : null;
            } catch {
                throw new Error("The form endpoint did not return valid JSON. Make sure your hosting runs PHP and that `phpmailer/send.php` is uploaded alongside the build files.");
            }

            if (!response.ok || !result?.success) {
                throw new Error(
                    result?.message ||
                    rawBody ||
                    "Unable to submit the form right now."
                );
            }

            form.reset();
            await Swal.fire({
                title: "Thank you!",
                text: "Your form has been submitted successfully.",
                icon: "success",
                confirmButtonText: "Continue",
                confirmButtonColor: "#F36B21",
            });
            router.push("/thank-you");
        } catch (error) {
            await Swal.fire({
                title: "Submission failed",
                text: error.message || "Something went wrong. Please try again.",
                icon: "error",
                confirmButtonText: "OK",
                confirmButtonColor: "#F36B21",
            });
        } finally {
            setIsSubmitting(false);
        }
    };

    return (
        <div className="lg:rounded-3xl rounded-2xl bg-white lg:p-6 p-4 backdrop-blur-[80px] shadow-xl lg:ml-auto">
            <form id="getStarted" method="POST" action={formEndpoint} onSubmit={handleSubmit}>
                <div className="grid grid-cols-1 lg:gap-5 gap-3.5 lg:grid-cols-2">
                    <div>
                        <label className="block text-base font-medium text-black mb-1.5">
                            Name <span className="text-red-600">*</span>
                        </label>

                        <input name="full_name" placeholder="Enter Name" required className={`w-full h-12.5 text-base 
                            rounded-lg border-[0.5px] text-black outline-none border-[#F16A21] bg-white px-4 
                            focus:ring-1 transition-all duration-200 focus:border-[#F16A21] 
                            focus:ring-[#F16A21] placeholder:text-[#424242]`}
                        />
                    </div>

                    <div>
                        <label className="block text-base font-medium text-black mb-1.5">
                            Email <span className="text-red-600">*</span>
                        </label>

                        <input name="email" type="email" placeholder="Enter Email" required className={`w-full text-base 
                            rounded-lg border-[0.5px] text-black outline-none border-[#F16A21] bg-white px-4 
                            focus:ring-1 transition-all duration-200 focus:border-[#F16A21] h-12.5
                            focus:ring-[#F16A21] placeholder:text-[#424242]`}
                        />
                    </div>

                    <div>
                        <label className="block text-base font-medium text-black mb-1.5">
                            Phone Number <span className="text-red-600">*</span>
                        </label>

                        <input name="phone" type="tel" inputMode="numeric" maxLength="12" placeholder="+1-XXX-XXX-XXXX"
                            required className={`w-full text-base rounded-lg border-[0.5px] text-black outline-none
                            focus:ring-1 border-[#F16A21] bg-white focus:border-[#F16A21] focus:ring-[#F16A21]
                            px-4 transition-all duration-200 appearance-none h-12.5 placeholder:text-[#424242]`}
                            onChange={(e) => {
                                e.target.value = e.target.value.replace(/[^0-9]/g, "").slice(0, 12);
                            }}
                        />
                    </div>

                    <div>
                        <label className="block text-base font-medium text-black mb-1.5">
                            Company Name <span className="text-red-600">*</span>
                        </label>

                        <input name="company_name" placeholder="Enter Company Name" required className={`w-full text-base 
                            rounded-lg border-[0.5px] text-black outline-none border-[#F16A21] bg-white px-4 
                            focus:ring-1 transition-all duration-200 focus:border-[#F16A21] h-12.5
                            focus:ring-[#F16A21] placeholder:text-[#424242]`}
                        />
                    </div>
                </div>

                <div className="md:mt-5 mt-4">
                    <label className="block text-base font-medium text-black mb-1.5">
                        Additional Details
                    </label>

                    <textarea id="helpTextarea" name="details" placeholder="Write here" className={`w-full min-h-28 
                        text-base rounded-lg p-4 text-black outline-none border-[0.5px] border-[#F16A21] 
                        focus:ring-1 bg-white transition-all duration-200 focus:border-[#F16A21] 
                        focus:ring-[#F16A21] placeholder:text-[#424242]`}></textarea>
                </div>

                <div className="md:mt-5 mt-4">
                    <button type="submit" className={`rounded-full bg-[#F36B21] py-3.5 px-7.5 text-base text-white 
                        border-transparent transition-all duration-500 ease-in hover:scale-105 cursor-pointer
                        disabled:opacity-70 disabled:cursor-not-allowed`}
                        disabled={isSubmitting}
                    >
                        {isSubmitting ? "Submitting..." : "Let’s Get You Started"}
                    </button>
                </div>
            </form>
        </div>
    )
}

export default GetStarted
