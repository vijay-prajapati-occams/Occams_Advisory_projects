"use client";

import React, { Fragment, useState } from "react";
import Swal from "sweetalert2";
import { submitMailRequest } from "@/utils/mailRequest";

const MAIL_ENDPOINT = process.env.NEXT_PUBLIC_MAIL_ENDPOINT || "/mail/endpoint.php";

const inputClass = `w-full h-[50px] body-3 rounded-[10px] border border-[#C9D0D8] text-[#3D3D3D] outline-none
    px-4 transition-all duration-200 placeholder:text-[#3D3D3D]
    focus:border-[#F36B21] focus:ring-2 focus:ring-[#F36B21]/20`;

const textareaClass = `w-full min-h-[220px] lg:min-h-[270px] body-3 rounded-[10px] border border-[#C9D0D8]
    px-4 py-3 text-[#3D3D3D] outline-none transition-all duration-200 placeholder:text-[#3D3D3D]
    focus:border-[#F36B21] focus:ring-2 focus:ring-[#F36B21]/20`;

const labelClass = "block body-3 text-[#3A3A3A] mb-2";
const sectionHeadingClass = "text-xl leading-7 font-bold text-[#3A3A3A]";

const ContactWave = () => {
    const [isSubmitting, setIsSubmitting] = useState(false);

    const handleContactSubmit = async (event) => {
        event.preventDefault();
        const form = event.currentTarget;
        const formData = new FormData(form);

        const payload = {
            form: "contact",
            first_name: (formData.get("first_name") || "").toString().trim(),
            email: (formData.get("email") || "").toString().trim(),
            subject: (formData.get("subject") || "").toString().trim(),
            message: (formData.get("message") || "").toString().trim(),
        };

        if (!payload.first_name || !payload.email || !payload.subject || !payload.message) {
            Swal.fire({
                icon: "error",
                title: "Missing fields",
                text: "All fields are required.",
                confirmButtonColor: "#F36B21",
            });
            return;
        }

        setIsSubmitting(true);

        try {
            const response = await submitMailRequest(MAIL_ENDPOINT, {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify(payload),
            });

            const contentType = response.headers.get("content-type") || "";
            let data;

            if (contentType.includes("application/json")) {
                data = await response.json();
            } else {
                const raw = await response.text();
                throw new Error(
                    raw.includes("<!DOCTYPE") || raw.includes("<html")
                        ? "Mail endpoint returned HTML. Check NEXT_PUBLIC_MAIL_ENDPOINT and PHP server."
                        : (raw || "Unexpected non-JSON response from mail endpoint.")
                );
            }

            if (!response.ok || !data.success) {
                throw new Error(data?.message || "Failed to send message.");
            }

            form.reset();
            Swal.fire({
                icon: "success",
                title: "Sent",
                text: data.message || "Message sent successfully.",
                confirmButtonColor: "#F36B21",
            });
        } catch (error) {
            Swal.fire({
                icon: "error",
                title: "Submit failed",
                text: error.message || "Something went wrong.",
                confirmButtonColor: "#F36B21",
            });
        } finally {
            setIsSubmitting(false);
        }
    };

    return (
        <Fragment>
            <section className="sm:px-10 px-5">
                <div className="container mx-auto spacing">
                    <h4 className="heading-4 text-black">
                        Speak to us
                    </h4>
                </div>
            </section>
            <section className="w-full flex justify-center items-center relative sm:px-10 px-5">
                <div className='container mx-auto hidden lg:flex items-center justify-center gap-9'>
                    <form className="w-full flex flex-col border border-[#D4D4D4] bg-white px-5 py-7 sm:px-8 sm:py-9 lg:px-8 lg:py-10 rounded-[22px]"
                        onSubmit={handleContactSubmit}
                    >
                        <h5 className={sectionHeadingClass}>Send a Message</h5>

                        <div className="grid grid-cols-1 md:grid-cols-3 gap-x-8 gap-y-7 lg:gap-x-10 mt-8">
                            <div>
                                <label className={labelClass}>
                                    Full Name <span className="text-red-600">*</span>
                                </label>

                                <input name="first_name" placeholder="Your Full Name" required className={inputClass} />
                            </div>

                            <div>
                                <label className={labelClass}>
                                    Email ID <span className="text-red-600">*</span>
                                </label>

                                <input name="email" type="email" placeholder="Your Email ID" required className={inputClass} />
                            </div>

                            <div>
                                <label className={labelClass}>
                                    Subject <span className="text-red-600">*</span>
                                </label>

                                <input name="subject" placeholder="e.g. Guest idea, collaboration, feedback" required
                                    className={inputClass}
                                />
                            </div>
                        </div>

                        <div className="mt-8">
                            <label className={labelClass}>
                                Your message <span className="text-red-600">*</span>
                            </label>

                            <textarea required name="message" placeholder="Write something" className={textareaClass}></textarea>
                        </div>

                        <div className="mt-8 flex flex-col gap-3">
                            <button type="submit" disabled={isSubmitting} className={`inline-flex flex-nowrap items-center
                                gap-3 rounded-full cursor-pointer cta-1 justify-center whitespace-nowrap bg-[#F36B21]
                                py-2 pl-5 pr-2.5 text-[#ffffff] disabled:opacity-60 btn-professional w-max`}
                            >
                                <span className="whitespace-nowrap">{isSubmitting ? "Sending..." : "Send Message"}</span>
                                <img src='/logo/email-contact.png' alt="Button" className="h-auto w-max shrink-0" />
                            </button>
                        </div>
                    </form>
                </div>

                <div className="w-full container mx-auto lg:hidden flex flex-col items-center justify-center gap-7">
                    <form className="w-full flex flex-col border border-[#D4D4D4] bg-white px-5 py-7 sm:px-8 sm:py-9 rounded-[22px]"
                        onSubmit={handleContactSubmit}
                    >
                        <h5 className={sectionHeadingClass}>Send a Message</h5>

                        <div className="grid grid-cols-1 md:grid-cols-3 gap-x-8 gap-y-7 mt-8">
                            <div>
                                <label className={labelClass}>
                                    Full Name <span className="text-red-600">*</span>
                                </label>

                                <input name="first_name" placeholder="Your Full Name" required className={inputClass} />
                            </div>

                            <div>
                                <label className={labelClass}>
                                    Email ID <span className="text-red-600">*</span>
                                </label>

                                <input name="email" type="email" placeholder="Your Email ID" required className={inputClass} />
                            </div>

                            <div>
                                <label className={labelClass}>
                                    Subject <span className="text-red-600">*</span>
                                </label>

                                <input name="subject" placeholder="e.g. Guest idea, collaboration, feedback" required
                                    className={inputClass}
                                />
                            </div>
                        </div>

                        <div className="mt-8">
                            <label className={labelClass}>
                                Your message <span className="text-red-600">*</span>
                            </label>

                            <textarea required name="message" placeholder="Write something" className={textareaClass}></textarea>
                        </div>

                        <div className="mt-8 flex flex-col gap-3">
                            <button type="submit" disabled={isSubmitting} className={`inline-flex flex-nowrap items-center 
                                gap-3 rounded-full cursor-pointer cta-1 justify-center whitespace-nowrap bg-[#F36B21] 
                                py-2 pl-5 pr-2.5 text-[#ffffff] disabled:opacity-60 btn-professional w-max`}
                            >
                                <span className="whitespace-nowrap">{isSubmitting ? "Sending..." : "Send Message"}</span>
                                <img src='/logo/email-contact.png' alt="Button" className="h-auto w-max shrink-0" />
                            </button>
                        </div>
                    </form>
                </div>
            </section>
        </Fragment>
    )
}

export default ContactWave
