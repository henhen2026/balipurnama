import Icon from "./Icon";
import Brand from "./Brand";
import type { Settings } from "@/lib/settings";
import { waLink } from "@/lib/utils";

const MENU: [string, string][] = [
  ["Beranda", "/"],
  ["Rute", "/rute"],
  ["Tarif", "/tarif"],
  ["Reservasi", "/reservasi"],
  ["Cek Resi", "/tracking"],
  ["Berita", "/blog"],
  ["Galeri", "/galeri"],
  ["Kontak", "/kontak"],
];

const SERVICES: [string, string][] = [
  ["Tiket Travel", "/reservasi"],
  ["Kirim Paket", "/kirim-paket"],
  ["Lacak Reservasi", "/lacak"],
  ["Konfirmasi Pembayaran", "/konfirmasi-pembayaran"],
  ["Tentang Kami", "/tentang"],
  ["FAQ", "/faq"],
  ["Syarat & Ketentuan", "/syarat-ketentuan"],
];

export default function PublicFooter({ settings }: { settings: Settings }) {
  const wa = waLink("Halo Bali Purnama 99, saya ingin bertanya.");
  const year = new Date().getFullYear();

  return (
    <>
      <footer className="site-footer">
        <div className="container">
          <div className="footer__grid">
            <div className="footer__brand">
              <a className="brand" href="/">
                <Brand tagline="Travel & Express" />
              </a>
              <p className="footer__about">{settings.site_description}</p>
              <div className="footer__social">
                {settings.facebook ? (
                  <a href={settings.facebook} target="_blank" rel="noopener" aria-label="Facebook">
                    <Icon name="facebook" />
                  </a>
                ) : null}
                {settings.instagram ? (
                  <a href={settings.instagram} target="_blank" rel="noopener" aria-label="Instagram">
                    <Icon name="instagram" />
                  </a>
                ) : null}
                <a href={wa} target="_blank" rel="noopener" aria-label="WhatsApp">
                  <Icon name="whatsapp" />
                </a>
                <a href={`mailto:${settings.email}`} aria-label="Email">
                  <Icon name="mail" />
                </a>
              </div>
            </div>
            <div className="footer__col">
              <h4>Menu</h4>
              <ul>
                {MENU.map(([label, href]) => (
                  <li key={href}>
                    <a href={href}>{label}</a>
                  </li>
                ))}
              </ul>
            </div>
            <div className="footer__col">
              <h4>Layanan</h4>
              <ul>
                {SERVICES.map(([label, href]) => (
                  <li key={href}>
                    <a href={href}>{label}</a>
                  </li>
                ))}
              </ul>
            </div>
            <div className="footer__col footer__col--contact">
              <h4>Kantor Kami</h4>
              <div className="footer__contact">
                <strong>Kantor Pusat Denpasar</strong>
                {settings.address_denpasar}
                <br />
                <a href={`tel:${settings.phone_primary}`}>{settings.phone_primary}</a> ·{" "}
                <a href={`tel:${settings.phone_secondary}`}>{settings.phone_secondary}</a>
              </div>
              <div className="footer__contact">
                <strong>Kantor Perwakilan Surabaya</strong>
                {settings.address_surabaya}
                <br />
                <a href={wa} target="_blank" rel="noopener">
                  Chat WhatsApp
                </a>
              </div>
            </div>
          </div>
          <div className="footer__bottom">
            <span>
              © {year} {settings.site_name}. {settings.footer_note}
            </span>
            <div className="footer__legal">
              <a href="/syarat-ketentuan">Syarat & Ketentuan</a>
              <a href="/faq">Pusat Bantuan</a>
              <a href="/admin/login">Admin</a>
            </div>
          </div>
        </div>
      </footer>
      <a className="wa-float" href={wa} target="_blank" rel="noopener" aria-label="Chat WhatsApp">
        <Icon name="whatsapp" />
      </a>
    </>
  );
}
