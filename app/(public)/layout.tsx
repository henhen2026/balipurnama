import PublicHeader from "@/components/PublicHeader";
import PublicFooter from "@/components/PublicFooter";
import Icon from "@/components/Icon";
import { getSettings } from "@/lib/settings";
import { getSession } from "@/lib/auth";
import { waLink } from "@/lib/utils";

export default async function PublicLayout({ children }: { children: React.ReactNode }) {
  const [settings, session] = await Promise.all([getSettings(), getSession()]);

  if (settings.maintenance === "1" && !session) {
    return (
      <div
        style={{
          minHeight: "100vh",
          display: "grid",
          placeItems: "center",
          background: "#0b1f2e",
          color: "#fff",
          textAlign: "center",
          padding: 24,
        }}
      >
        <div>
          <h1 style={{ fontSize: 28, margin: "0 0 12px", fontFamily: "var(--font-display)" }}>
            Kami sedang melakukan pemeliharaan
          </h1>
          <p style={{ opacity: 0.75, maxWidth: 420, lineHeight: 1.6, margin: "0 auto 18px" }}>
            Website akan segera kembali. Untuk pemesanan mendesak, silakan hubungi WhatsApp kami.
          </p>
          <a
            className="btn btn--gold"
            href={waLink("Halo Bali Purnama 99, saya ingin bertanya.")}
            target="_blank"
            rel="noopener"
          >
            <Icon name="whatsapp" /> Hubungi WhatsApp
          </a>
        </div>
      </div>
    );
  }

  const headerBrand = {
    siteName: settings.site_name,
    email: settings.email,
    phonePrimary: settings.phone_primary,
    instagram: settings.instagram,
    facebook: settings.facebook,
    whatsappUrl: waLink("Halo Bali Purnama 99, saya ingin bertanya."),
  };
  return (
    <>
      <PublicHeader brand={headerBrand} />
      <main>{children}</main>
      <PublicFooter settings={settings} />
    </>
  );
}
