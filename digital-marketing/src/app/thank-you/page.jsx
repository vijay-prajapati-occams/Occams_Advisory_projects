import Link from "next/link";
import Script from "next/script";

export const metadata = {
    title: "Thank You | Occams Digital",
    description: "Thank you for contacting Occams Digital. Our team will get back to you as soon as possible.",
    other: {
        "google-site-verification": [
            "atbu8KlkNTFRr8TX0HshA5dp9uhWSo_lFEAbXIosu04",
            "CatU_r5mh1OZfYIe-1sfUxg4p9DknZ2NkQ0CxXe_PDw",
        ],
    },
};

const ThankYouPage = () => {
    return (
        <>
            <Script id="gtm-script" strategy="afterInteractive">
                {`(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-TSGSQHP');`}
            </Script>

            <Script id="hotjar-script" strategy="afterInteractive">
                {`(function(h,o,t,j,a,r){h.hj=h.hj||function(){(h.hj.q=h.hj.q||[]).push(arguments)};
h._hjSettings={hjid:2830174,hjsv:6};a=o.getElementsByTagName('head')[0];
r=o.createElement('script');r.async=1;r.src=t+h._hjSettings.hjid+j+h._hjSettings.hjsv;
a.appendChild(r);})(window,document,'https://static.hotjar.com/c/hotjar-','.js?sv=');`}
            </Script>

            <Script id="metricool-script" strategy="afterInteractive">
                {`function loadScript(callback){var head=document.getElementsByTagName("head")[0],script=document.createElement("script");
script.type="text/javascript";script.src="https://tracker.metricool.com/resources/be.js";
script.onreadystatechange=callback;script.onload=callback;head.appendChild(script);}
loadScript(function(){if(window.beTracker){window.beTracker.t({hash:"2cb5f48c22cc9fecddd077c973920421"});}});`}
            </Script>

            <noscript>
                <iframe
                    src="https://www.googletagmanager.com/ns.html?id=GTM-TSGSQHP"
                    height="0"
                    width="0"
                    style={{ display: "none", visibility: "hidden" }}
                />
            </noscript>

            <main className="relative min-h-screen overflow-hidden bg-[#f47b39] px-4 py-6 sm:px-6 lg:px-8">
                <div className="pointer-events-none absolute inset-0">
                    <div className="absolute -left-16 top-0 h-72 w-72 rounded-full bg-[#0086BC]/18 blur-3xl sm:h-96 sm:w-96" />
                    <div className="absolute right-0 top-20 h-72 w-72 rounded-full bg-[#F06B21]/16 blur-3xl sm:h-[28rem] sm:w-[28rem]" />
                    <div className="absolute bottom-0 left-1/4 h-80 w-80 rounded-full bg-[#0C84BC]/12 blur-3xl sm:h-[32rem] sm:w-[32rem]" />
                    <div className="absolute inset-0 bg-[linear-gradient(135deg,rgba(255,255,255,0.60)_0%,rgba(255,255,255,0.28)_100%)]" />
                </div>

                <section className="relative mx-auto mt-8 flex max-w-4xl items-center justify-center px-4 py-12 text-center sm:mt-12 sm:py-20">
                    <div className="w-full rounded-[28px] border border-white/70 bg-white/88 px-6 py-12 shadow-[0_20px_60px_rgba(12,132,188,0.12)] backdrop-blur-xl sm:px-10">
                        <div className="mx-auto mb-6 flex h-16 w-16 items-center justify-center rounded-full bg-[#F06B21]/10 text-3xl text-[#F06B21]">
                            ✓
                        </div>

                        <h1 className="text-4xl font-medium leading-tight text-[#0086BC] sm:text-5xl lg:text-[72px]">
                            Thank you for contacting us!
                        </h1>

                        <p className="mx-auto mt-5 max-w-2xl text-lg leading-8 text-[#1f2937] sm:text-xl">
                            We’ve received your request and our team will get back to you as soon as possible.
                        </p>

                        <div className="mt-10">
                            <Link
                                href="/"
                                className="inline-flex items-center justify-center rounded-full bg-[#F06B21] px-8 py-3 text-base font-semibold text-white transition-transform duration-300 hover:scale-105"
                            >
                                Back To Home
                            </Link>
                        </div>
                    </div>
                </section>
            </main>
        </>
    );
};

export default ThankYouPage;
