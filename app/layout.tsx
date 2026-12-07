import type { Metadata, Viewport } from "next";
import BodyClass from "@/components/BodyClass";
import "./globals.css";

export const metadata: Metadata = {
  title: "Bali Purnama 99 — Travel & Express Antar Provinsi",
  description:
    "Layanan travel premium Surabaya–Denpasar, Denpasar–Surabaya, Denpasar–Malang, dan Denpasar–Singaraja dengan antar jemput ke alamat Anda.",
  keywords:
    "travel surabaya denpasar, travel bali surabaya, travel murah bali, kirim paket bali surabaya, bali purnama 99",
  icons: { icon: "/assets/images/brand/favicon.svg" },
};

export const viewport: Viewport = {
  themeColor: "#0b1f2e",
};

export default function RootLayout({ children }: { children: React.ReactNode }) {
  return (
    <html lang="id">
      <head>
        <link rel="preconnect" href="https://fonts.googleapis.com" />
        <link rel="preconnect" href="https://fonts.gstatic.com" crossOrigin="" />
      </head>
      <body>
        <BodyClass />
        {children}
        <script src="/assets/js/app.js" defer />
      </body>
    </html>
  );
}
