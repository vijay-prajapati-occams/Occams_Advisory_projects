import "./globals.css";
import { Inter, Instrument_Serif } from "next/font/google";
import Navbar from "@/components/Navbar";
import Footer from "@/components/Footer";
import LenisProvider from "@/components/LenisProvider";

const inter = Inter({
    subsets: ["latin"],
    weight: ["400", "500", "600", "700"],
    variable: "--font-inter",
    display: "swap",
    preload: true,
});

const instrumentSerif = Instrument_Serif({
    variable: "--font-serif-display",
    subsets: ["latin"],
    weight: "400",
    style: ["normal", "italic"],
    display: "swap",
});

export const metadata = {
    title: "Holistic Mental Wellness Treatment & Integrative Psychiatric Services Long Beach, CA | Mind Claire",
    description: "Mindclaire, Ritu Goel MD. provides personalized Mental care, healing & treatment consultation in California for children, teens, young adults & Parents/ Guardian",
    icons: { icon: "/logo/fevicon.svg" },
};

export default function RootLayout({ children }) {
    return (
        <html lang="en" data-scroll-behavior="smooth" className={`${inter.variable} ${instrumentSerif.variable}`}>
            <body className="antialiased font-inter">
                <LenisProvider>
                    <Navbar />

                    {children}

                    <Footer />
                </LenisProvider>
            </body>
        </html>
    );
}