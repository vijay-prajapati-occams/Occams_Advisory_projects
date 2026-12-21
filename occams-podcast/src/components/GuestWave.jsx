"use client";

import React, { Fragment, useRef, useState } from "react";
import Swal from "sweetalert2";
import { submitMailRequest } from "@/utils/mailRequest";

const MAIL_ENDPOINT = process.env.NEXT_PUBLIC_MAIL_ENDPOINT || "/mail/endpoint.php";

const inputClass = `w-full h-[50px] body-3 rounded-[10px] border border-[#C9D0D8] text-[#3D3D3D] outline-none
    px-4 transition-all duration-200 placeholder:text-[#3D3D3D]
    focus:border-[#F36B21] focus:ring-2 focus:ring-[#F36B21]/20`;

const textareaClass = `w-full min-h-[230px] body-3 rounded-[10px] border border-[#C9D0D8] px-4 py-3 text-[#3D3D3D] outline-none
    transition-all duration-200 placeholder:text-[#3D3D3D]
    focus:border-[#F36B21] focus:ring-2 focus:ring-[#F36B21]/20`;

const labelClass = "block body-3 text-[#3A3A3A] mb-2";

const sectionHeadingClass = "text-xl leading-7 font-bold text-[#3A3A3A]";

function GuestFormFields({
    handleSubmit,
    fileInputRef,
    picName,
    isSubmitting,
    handleProfilePicChange,
    consent,
    onConsentChange,
}) {
    const socialLinks = [
        { name: "social_linkedin", label: "LinkedIn", placeholder: "https://www.linkedin.com/in/you", required: false },
        { name: "social_facebook", label: "Facebook", placeholder: "https://www.facebook.com/in/you", required: false },
        { name: "social_instagram", label: "Instagram", placeholder: "https://www.instagram.com/in/you", required: false },
        { name: "social_x", label: "X", placeholder: "https://www.x.com/in/you", required: false },
        { name: "social_tiktok", label: "TikTok", placeholder: "https://www.tiktok.com/in/you", required: false },
    ];

    return (
        <form
            className="container  mx-auto w-full rounded-[22px] border border-[#D4D4D4] bg-white px-5 py-7 sm:px-8 sm:py-9 lg:px-8 lg:py-10"
            onSubmit={handleSubmit}
            encType="multipart/form-data"
        >
            <h5 className={sectionHeadingClass}>
                Personal &amp; Company Information
            </h5>

            <div className="grid grid-cols-1 md:grid-cols-3 gap-x-8 gap-y-7 lg:gap-x-10 mt-8">
                <div>
                    <label className={labelClass}>
                        Full name <span className="text-red-600">*</span>
                    </label>
                    <input name="full_name" placeholder="Your full name" required className={inputClass} />
                </div>

                <div>
                    <label className={labelClass}>
                        Email address <span className="text-red-600">*</span>
                    </label>
                    <input name="email" type="email" placeholder="Your email address" required className={inputClass} />
                </div>

                <div>
                    <label className={labelClass}>
                        Title
                    </label>
                    <input name="title" placeholder="e.g. CEO, Author, Consultant" className={inputClass} />
                </div>

                <div>
                    <label className={labelClass}>
                        Company name
                    </label>
                    <input name="company_name" placeholder="Your company name" className={inputClass} />
                </div>

                <div>
                    <label className={labelClass}>
                        Company website
                    </label>
                    <input name="company_website" type="url" placeholder="https://www.yourcompanyname.com"
                        className={inputClass}
                    />
                </div>

                <div className="md:col-span-3">
                    <h5 className={sectionHeadingClass}>
                        Social Links
                    </h5>
                </div>

                {socialLinks.map((link) => (
                    <div key={link.name}>
                        <label className={labelClass}>
                            {link.label} {link.required && <span className="text-red-600">*</span>}
                        </label>
                        <input name={link.name} type="url" placeholder={link.placeholder}
                            required={link.required} className={inputClass}
                        />
                    </div>
                ))}

                <div className="md:col-start-1 md:col-span-1">
                    <label className={labelClass}>
                        Short Bio
                    </label>
                    <textarea name="short_bio" placeholder="A brief 1-2 sentence bio" className={textareaClass} />
                </div>

                <div className="md:col-span-2">
                    <label className={labelClass}>
                        Long Bio
                    </label>
                    <textarea name="long_bio" placeholder="A detail bio for the show notes..." className={textareaClass} />
                </div>

                <div className="md:col-start-1 md:col-span-1">
                    <label className={labelClass}>
                        Upload your Profile picture
                    </label>
                    <div className="w-full h-[50px] rounded-[10px] border border-[#C9D0D8] flex items-center px-4 gap-3 cursor-pointer"
                        onClick={() => fileInputRef.current?.click()}
                    >
                        <span className="body-3 text-[#000000] truncate flex-1">
                            {picName || "Upload photo ( JPG, PNG, Max 5MB)"}
                        </span>
                        <span className="text-[#F36B21] body-3 shrink-0">Browse</span>
                        <input ref={fileInputRef} name="profile_pic" type="file"
                            accept="image/jpeg,image/png,image/webp" className="hidden"
                            onChange={handleProfilePicChange}
                        />
                    </div>
                </div>
            </div>

            <input type="hidden" name="consent" value={consent ? "true" : ""} />

            <div className="mt-6">
                <label className="flex items-start gap-3 cursor-pointer group">
                    <div className="relative mt-0.5 shrink-0">
                        <input type="checkbox" checked={consent}
                            onChange={(e) => onConsentChange(e.target.checked)} className="sr-only"
                        />
                        <div className={`w-5 h-5 rounded-[2px] border flex items-center justify-center transition-colors duration-200
                            ${consent ? "bg-[#F36B21] border-[#F36B21]" : "bg-transparent border-[#8A8A8A] group-hover:border-[#666666]"}`}>
                            {consent && (
                                <svg width="11" height="8" viewBox="0 0 11 8" fill="none">
                                    <path d="M1 4L4 7L10 1" stroke="white" strokeWidth="1.8" strokeLinecap="round" strokeLinejoin="round" />
                                </svg>
                            )}
                        </div>
                    </div>
                    <span className="body-3 text-[#3D3D3D] leading-relaxed max-w-[66rem]">
                        By submitting this form, you give Occams Advisory the right to use the recorded interview and use your name, photo, bio, and voice in the episode, as well as in any marketing assets used to promote the podcast.
                    </span>
                </label>
            </div>

            <div className="mt-6">
                <button type="submit" disabled={isSubmitting || !consent}
                    className={`inline-flex flex-nowrap items-center gap-3 rounded-full cursor-pointer cta-1
                        justify-center whitespace-nowrap bg-[#F36B21] py-2 pl-5 pr-2.5 text-white
                        disabled:opacity-60 disabled:cursor-not-allowed btn-professional w-max`}
                >
                    <span className="whitespace-nowrap">{isSubmitting ? "Submitting..." : "Submit Profile"}</span>
                    <img src='/logo/contact-submit.svg' alt="Submit" className="h-10 w-10 shrink-0" />
                </button>
            </div>
        </form>
    );
}

const GuestWave = () => {
    const [isSubmitting, setIsSubmitting] = useState(false);
    const [picName, setPicName] = useState("");
    const [consent, setConsent] = useState(false);
    const fileInputRef = useRef(null);

    const handleSubmit = async (event) => {
        event.preventDefault();
        const form = event.currentTarget;
        const formData = new FormData(form);

        const required = ["full_name", "email"];
        for (const field of required) {
            if (!(formData.get(field) || "").toString().trim()) {
                Swal.fire({
                    icon: "error",
                    title: "Missing fields",
                    text: "Please fill in your full name and email address.",
                    confirmButtonColor: "#F36B21",
                });
                return;
            }
        }

        formData.set("form", "guest");
        setIsSubmitting(true);

        try {
            const response = await submitMailRequest(MAIL_ENDPOINT, {
                method: "POST",
                body: formData,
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
                throw new Error(data?.message || "Failed to submit.");
            }

            form.reset();
            setPicName("");
            setConsent(false);
            Swal.fire({
                icon: "success",
                title: "Submitted",
                text: data.message || "Your profile has been submitted successfully.",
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
                        Be a Guest
                    </h4>

                    <div className="mt-8">
                        <GuestFormFields
                            handleSubmit={handleSubmit}
                            fileInputRef={fileInputRef}
                            picName={picName}
                            isSubmitting={isSubmitting}
                            handleProfilePicChange={(event) => setPicName(event.target.files?.[0]?.name || "")}
                            consent={consent}
                            onConsentChange={setConsent}
                        />
                    </div>
                </div>
            </section>
        </Fragment>
    );
};

export default GuestWave;
