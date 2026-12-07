"use client";

import { usePathname } from "next/navigation";
import Icon from "./Icon";
import Brand from "./Brand";

interface Props {
  brand: { siteName: string; email: string; phonePrimary: string; instagram: string; facebook: string; whatsappUrl: string };
}

const NAV = [
  { href: "/", label: "Beranda" },
  { href: "/rute", label: "Rute" },
  { href: "/tarif", label: "Tarif" },
  { href: "/kirim-paket", label: "Kirim Paket" },
  { href: "/tracking", label: "Cek Resi" },
  { href: "/blog", label: "Blog" },
  { href: "/kontak", label: "Kontak" },
];

export default function PublicHeader({ brand }: Props) {
  const pathname = usePathname() || "/";
  const isActive = (href: string) =>
    href === "/" ? pathname === "/" : pathname === href || pathname.startsWith(href + "/");

  return (
    <>
      <div className="topbar">
        <div className="container topbar__inner">
          <div className="topbar__left">
            <a href={`mailto:${brand.email}`}>
              <Icon name="mail" /> {brand.email}
            </a>
            <span className="topbar__divider" />
            <a href={`tel:${brand.phonePrimary}`}>
              <Icon name="phone" /> {brand.phonePrimary}
            </a>
          </div>
          <div className="topbar__right">
            <a href="/reservasi">Reservasi Online</a>
            <span className="topbar__divider" />
            <a href="/konfirmasi-pembayaran">Konfirmasi Pembayaran</a>
            {brand.instagram ? (
              <>
                <span className="topbar__divider" />
                <a href={brand.instagram} target="_blank" rel="noopener" aria-label="Instagram">
                  <Icon name="instagram" />
                </a>
              </>
            ) : null}
            {brand.facebook ? (
              <a href={brand.facebook} target="_blank" rel="noopener" aria-label="Facebook">
                <Icon name="facebook" />
              </a>
            ) : null}
          </div>
        </div>
      </div>

      <header className="site-header" id="siteHeader">
        <div className="container header__inner">
          <a className="brand brand--logo" href="/" aria-label={`${brand.siteName} — Travel & Express`}>
            {/* eslint-disable-next-line @next/next/no-img-element */}
            <img
              className="brand__logo"
              src="/assets/images/brand/logo.png"
              alt={brand.siteName}
              width={212}
              height={100}
              decoding="async"
            />
          </a>
          <div className="header__actions">
            <button className="nav-toggle" type="button" aria-label="Buka menu" aria-expanded="false" aria-controls="mainNav">
              <Icon name="menu" />
            </button>
          </div>
        </div>
      </header>

      <nav className="nav" id="mainNav" aria-label="Navigasi utama">
        <button className="nav-close" type="button" aria-label="Tutup menu">
          <Icon name="x" />
        </button>
        <div className="nav__label">Menu</div>
        {NAV.map((item) => (
          <a key={item.href} className={`nav__link ${isActive(item.href) ? "is-active" : ""}`} href={item.href}>
            {item.label}
          </a>
        ))}
        <div className="nav__cta">
          <a className="btn btn--outline btn--block" href={brand.whatsappUrl} target="_blank" rel="noopener">
            <Icon name="whatsapp" /> WhatsApp
          </a>
          <a className="btn btn--outline btn--block" href="/lacak">
            <Icon name="ticket" /> Lacak Tiket
          </a>
          <a className="btn btn--primary btn--block" href="/reservasi">
            <Icon name="ticket" /> Pesan Tiket
          </a>
        </div>
      </nav>
      <div className="nav-backdrop" />
    </>
  );
}
