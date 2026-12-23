import { Inter } from "next/font/google";
import "./globals.css";
import Navbar from "@/components/Navbar";
import Footer from "@/components/Footer";
import LenisProvider from "@/components/LenisProvider";
import { withBasePath } from "@/utils/basePath";

const inter = Inter({
    subsets: ["latin"],
    weight: ["400", "500", "600", "700"],
});

export const metadata = {
    title: "Digital Marketing Agency | SEO & Web Design | Occams Digital",
    description: "Boost your online presence in Sarasota, FL with our expert digital marketing services. We offer SEO, PPC, web design, social media, and more to drive leads & growth.",
    keywords: [
        "digital marketing Sarasota FL",
        "digital marketing services Sarasota",
        "SEO Sarasota Florida",
        "Sarasota digital marketing agency",
        "local digital marketing Sarasota",
        "web design Sarasota",
        "PPC management Sarasota",
        "social media marketing Sarasota",
    ],
};

export default function RootLayout({ children }) {
    return (
        <html lang="en">
            <body className={`${inter.className} antialiased`}>
                <link rel="icon" href={withBasePath("/logo/Fevicon.svg")} />

                <LenisProvider>
                    <Navbar />

                    {children}

                    <Footer />
                </LenisProvider>
            </body>
        </html>
    );
}
