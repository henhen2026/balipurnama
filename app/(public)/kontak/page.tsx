import Icon from "@/components/Icon";
import ContactForm from "@/components/ContactForm";
import { getSettings } from "@/lib/settings";
import { waLink } from "@/lib/utils";

export const dynamic = "force-dynamic";

const SUBJECTS = ["Pemesanan tiket", "Sewa charter", "Pengiriman paket", "Kerja sama", "Lainnya"];

export default async function ContactPage() {
  const settings = await getSettings();
  const wa = waLink("Halo Bali Purnama 99, saya ingin bertanya.");
  const waCharter = waLink("Halo Bali Purnama 99, saya ingin menyewa charter.");
  const waPaket = waLink("Halo Bali Purnama Express, saya ingin mengirim paket.");

  return (
    <>
      <section className="page-hero">
        <div className="container">
          <nav className="breadcrumbs">
            <a href="/">Beranda</a>
            <Icon name="chevron-right" />
            <span>Kontak</span>
          </nav>
          <h1 className="page-hero__title">Kami siap membantu</h1>
          <p className="page-hero__sub">
            Hubungi tim kami untuk pemesanan tiket, sewa charter, pengiriman paket, atau pertanyaan
            lainnya.
          </p>
        </div>
      </section>

      <section className="section">
        <div className="container">
          <div className="contact-grid">
            <div data-reveal>
              <span className="eyebrow">Hubungi Kami</span>
              <h2
                style={{
                  fontFamily: "var(--font-display)",
                  fontWeight: 500,
                  fontSize: "2rem",
                  marginBottom: 14,
                }}
              >
                Bicara langsung dengan tim kami.
              </h2>
              <p className="text-muted" style={{ fontSize: ".92rem", marginBottom: 24 }}>
                Layanan pemesanan tersedia 24 jam setiap hari. Untuk respons tercepat, hubungi kami
                melalui WhatsApp.
              </p>

              <div className="team-list" style={{ marginBottom: 24 }}>
                <a className="team-item" href={wa} target="_blank" rel="noopener">
                  <span className="team-avatar" style={{ background: "#e7f8ee", color: "#1d9e5c" }}>
                    <Icon name="whatsapp" />
                  </span>
                  <div>
                    <strong>WhatsApp Admin</strong>
                    <span>Respon cepat · 24 jam</span>
                  </div>
                  <span style={{ marginLeft: "auto", color: "var(--teal)" }}>
                    <Icon name="arrow-up-right" />
                  </span>
                </a>
                <a className="team-item" href={`tel:${settings.phone_primary}`}>
                  <span className="team-avatar">
                    <Icon name="phone" />
                  </span>
                  <div>
                    <strong>{settings.phone_primary}</strong>
                    <span>Kantor Pusat Denpasar</span>
                  </div>
                </a>
                <a className="team-item" href={`mailto:${settings.email}`}>
                  <span
                    className="team-avatar"
                    style={{ background: "var(--gold-soft)", color: "var(--gold-dark)" }}
                  >
                    <Icon name="mail" />
                  </span>
                  <div>
                    <strong>{settings.email}</strong>
                    <span>Email resmi</span>
                  </div>
                </a>
              </div>

              <div className="surface" style={{ padding: 22, marginBottom: 16 }}>
                <h3 style={{ fontSize: ".95rem", display: "flex", alignItems: "center", gap: 8 }}>
                  <Icon name="map-pin" /> Kantor Pusat Denpasar
                </h3>
                <p className="text-muted" style={{ fontSize: ".86rem", marginBottom: 8 }}>
                  {settings.address_denpasar}
                </p>
                <p style={{ fontSize: ".84rem", margin: 0 }}>
                  <Icon name="phone" />{" "}
                  <a href={`tel:${settings.phone_primary}`}>{settings.phone_primary}</a> ·{" "}
                  <a href={`tel:${settings.phone_secondary}`}>{settings.phone_secondary}</a>
                </p>
              </div>
              <div className="surface" style={{ padding: 22 }}>
                <h3 style={{ fontSize: ".95rem", display: "flex", alignItems: "center", gap: 8 }}>
                  <Icon name="map-pin" /> Kantor Perwakilan Surabaya
                </h3>
                <p className="text-muted" style={{ fontSize: ".86rem", marginBottom: 8 }}>
                  {settings.address_surabaya}
                </p>
                <div style={{ display: "flex", gap: 8, flexWrap: "wrap" }}>
                  <a
                    className="btn btn--outline btn--sm"
                    href={waCharter}
                    target="_blank"
                    rel="noopener"
                  >
                    <Icon name="whatsapp" /> Sewa Charter
                  </a>
                  <a
                    className="btn btn--outline btn--sm"
                    href={waPaket}
                    target="_blank"
                    rel="noopener"
                  >
                    <Icon name="package" /> Kirim Paket
                  </a>
                </div>
              </div>
            </div>

            <div className="surface" data-reveal="2">
              <div className="surface__head">
                <div>
                  <h3>Kirim pesan</h3>
                  <p className="text-muted" style={{ fontSize: ".78rem", margin: "4px 0 0" }}>
                    Kami akan membalas melalui email atau telepon.
                  </p>
                </div>
              </div>
              <div className="surface__body">
                <ContactForm subjects={SUBJECTS} />
              </div>
            </div>
          </div>
        </div>
      </section>
    </>
  );
}
