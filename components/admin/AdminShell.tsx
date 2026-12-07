"use client";

import { usePathname } from "next/navigation";
import Icon from "@/components/Icon";
import Brand from "@/components/Brand";
import { logoutAction } from "@/app/actions/admin";

interface Props {
  user: { id: number; name: string; email: string; role: string };
  counts: { todayBookings: number; pendingPayments: number; newMessages: number };
  children: React.ReactNode;
}

const TITLES: Record<string, string> = {
  reservasi: "Reservasi",
  pembayaran: "Pembayaran",
  pengiriman: "Pengiriman",
  pelanggan: "Pelanggan",
  pesan: "Pesan Masuk",
  rute: "Rute",
  kelas: "Kelas Armada",
  armada: "Armada",
  jadwal: "Jadwal",
  tarif: "Tarif Tiket",
  "tarif-paket": "Tarif Paket",
  blog: "Artikel & Berita",
  galeri: "Galeri",
  faq: "FAQ",
  testimoni: "Testimoni",
  akun: "Akun Admin",
  pengaturan: "Pengaturan",
  profil: "Profil Saya",
};

export default function AdminShell({ user, counts, children }: Props) {
  const pathname = usePathname() || "/admin";
  const segments = pathname.split("/").filter(Boolean);
  const current = segments[1] || "";
  const title = current ? TITLES[current] || "Dashboard" : "Dashboard";
  const crumb = segments.length > 1 ? segments.slice(1).join(" / ") : "Ringkasan";

  const isActive = (href: string) =>
    href === "/admin" ? pathname === "/admin" : pathname === href || pathname.startsWith(href + "/");

  const link = (href: string, label: string, iconName: string, badge = 0) => (
    <a className={`sidebar__link ${isActive(href) ? "is-active" : ""}`} href={href}>
      <Icon name={iconName} />
      <span>{label}</span>
      {badge > 0 ? <span className="badge">{badge}</span> : null}
    </a>
  );

  return (
    <>
      <div className="admin-shell">
        <aside className="sidebar" id="adminSidebar">
          <div className="sidebar__head">
            <a className="brand" href="/admin">
              <Brand tagline="Admin Panel" />
            </a>
          </div>
          <div className="sidebar__body">
            <div className="sidebar__group">
              <div className="sidebar__label">Ringkasan</div>
              {link("/admin", "Dashboard", "dashboard")}
              {link("/admin/reservasi", "Reservasi", "ticket", counts.todayBookings)}
              {link("/admin/pembayaran", "Pembayaran", "wallet", counts.pendingPayments)}
              {link("/admin/pengiriman", "Pengiriman", "truck")}
              {link("/admin/pelanggan", "Pelanggan", "users")}
              {link("/admin/pesan", "Pesan Masuk", "message", counts.newMessages)}
            </div>
            <div className="sidebar__group">
              <div className="sidebar__label">Katalog</div>
              {link("/admin/rute", "Rute", "route")}
              {link("/admin/kelas", "Kelas Armada", "sparkles")}
              {link("/admin/armada", "Armada", "truck")}
              {link("/admin/jadwal", "Jadwal", "clock")}
              {link("/admin/tarif", "Tarif Tiket", "tag")}
              {link("/admin/tarif-paket", "Tarif Paket", "package")}
            </div>
            <div className="sidebar__group">
              <div className="sidebar__label">Konten</div>
              {link("/admin/blog", "Artikel & Berita", "edit")}
              {link("/admin/galeri", "Galeri", "image")}
              {link("/admin/faq", "FAQ", "info")}
              {link("/admin/testimoni", "Testimoni", "star")}
            </div>
            <div className="sidebar__group">
              <div className="sidebar__label">Sistem</div>
              {link("/admin/pengaturan", "Pengaturan", "settings")}
              {user.role === "superadmin" ? link("/admin/akun", "Akun Admin", "shield") : null}
              {link("/admin/profil", "Profil Saya", "user")}
            </div>
          </div>
          <div className="sidebar__foot">
            <div className="sidebar__user">
              <span className="sidebar__avatar">{user.name.slice(0, 1).toUpperCase()}</span>
              <div style={{ minWidth: 0 }}>
                <strong>{user.name}</strong>
                <span>{user.role.charAt(0).toUpperCase() + user.role.slice(1)}</span>
              </div>
            </div>
          </div>
        </aside>

        <div className="admin-main">
          <div className="admin-topbar">
            <div className="admin-topbar__left">
              <button className="admin-menu-toggle" type="button" aria-label="Buka menu admin">
                <Icon name="menu" />
              </button>
              <div>
                <h1 className="admin-topbar__title">{title}</h1>
                <div className="admin-topbar__crumb">Dashboard / {crumb}</div>
              </div>
            </div>
            <div className="admin-topbar__actions">
              <a className="btn btn--outline btn--sm" href="/" target="_blank" rel="noopener">
                <Icon name="globe" /> Lihat Website
              </a>
              <a className="icon-btn" href="/admin/profil" aria-label="Profil">
                <Icon name="user" />
              </a>
              <form action={logoutAction} style={{ margin: 0 }}>
                <button className="icon-btn icon-btn--danger" type="submit" aria-label="Keluar" title="Keluar">
                  <Icon name="logout" />
                </button>
              </form>
            </div>
          </div>
          <div className="admin-content">{children}</div>
        </div>
      </div>
      <div className="admin-sidebar-backdrop" />
    </>
  );
}
