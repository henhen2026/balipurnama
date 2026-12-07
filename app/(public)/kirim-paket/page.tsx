import Icon from "@/components/Icon";
import ShipmentForm from "@/components/ShipmentForm";
import { getPackageRoutes } from "@/lib/data";
import { formatWeight, rupiah, waLink } from "@/lib/utils";

export const dynamic = "force-dynamic";

export default async function SendPackagePage() {
  const routes = await getPackageRoutes();
  const wa = waLink("Halo Bali Purnama Express, saya ingin mengirim paket.");

  return (
    <>
      <section className="page-hero">
        <div className="container">
          <nav className="breadcrumbs">
            <a href="/">Beranda</a>
            <Icon name="chevron-right" />
            <span>Kirim Paket</span>
          </nav>
          <h1 className="page-hero__title">Bali Purnama Express</h1>
          <p className="page-hero__sub">
            Kirim paket antar pulau dengan harga transparan, estimasi cepat, dan tracking resi
            online. Titipkan paket Anda, kami antar sampai tujuan.
          </p>
        </div>
      </section>

      <section className="section">
        <div className="container">
          <div className="package-hero">
            <div data-reveal>
              <span className="eyebrow">Layanan Pengiriman</span>
              <h2
                style={{
                  fontFamily: "var(--font-display)",
                  fontWeight: 500,
                  fontSize: "clamp(1.9rem,3vw,2.6rem)",
                }}
              >
                Paket sampai, Anda tenang.
              </h2>
              <p className="text-muted" style={{ fontSize: ".95rem", lineHeight: 1.75 }}>
                Bali Purnama Express melayani pengiriman paket Surabaya–Bali dan sebaliknya
                memanfaatkan jadwal keberangkatan armada kami. Setiap paket dicatat, ditimbang, dan
                dilacak hingga diterima.
              </p>
              <div className="feature-list" style={{ marginTop: 22 }}>
                <div className="feature-item">
                  <span className="feature-item__num">01</span>
                  <div>
                    <strong>Harga transparan</strong>
                    <p>
                      Tarif dasar + harga per kg yang jelas. Estimasi langsung muncul saat Anda
                      mengisi form.
                    </p>
                  </div>
                </div>
                <div className="feature-item">
                  <span className="feature-item__num">02</span>
                  <div>
                    <strong>Tracking online</strong>
                    <p>
                      Dapatkan nomor resi unik dan pantau status paket kapan pun melalui halaman Cek
                      Resi.
                    </p>
                  </div>
                </div>
                <div className="feature-item">
                  <span className="feature-item__num">03</span>
                  <div>
                    <strong>Ditangani tim berpengalaman</strong>
                    <p>Paket dicatat saat diterima dan diserahkan dengan konfirmasi penerima.</p>
                  </div>
                </div>
              </div>
              <img
                src="/assets/images/fleet/express.jpg"
                alt="Bali Purnama Express"
                style={{
                  borderRadius: "var(--radius-lg)",
                  marginTop: 26,
                  width: "100%",
                  aspectRatio: "16/9",
                  objectFit: "cover",
                }}
                loading="lazy"
              />
            </div>

            <div className="package-calculator" data-reveal="2">
              <div style={{ marginBottom: 18 }}>
                <h2 style={{ fontSize: "1.25rem", marginBottom: 4 }}>Buat pengiriman</h2>
                <p className="text-muted" style={{ fontSize: ".82rem", margin: 0 }}>
                  Isi data pengirim, penerima, dan paket Anda.
                </p>
              </div>
              <ShipmentForm routes={routes} />
            </div>
          </div>
        </div>
      </section>

      <section className="section section--cream">
        <div className="container">
          <div className="section-head" data-reveal>
            <span className="eyebrow">Tarif Pengiriman</span>
            <h2>Harga jelas, tanpa biaya kejutan.</h2>
            <p>
              Tarif di bawah merupakan estimasi. Biaya akhir menyesuaikan berat dan layanan yang
              dipilih.
            </p>
          </div>
          <div className="surface" style={{ overflow: "hidden" }} data-reveal>
            <div className="table-wrap">
              <table className="rate-table">
                <thead>
                  <tr>
                    <th>Rute</th>
                    <th>Tarif dasar</th>
                    <th>Per kg</th>
                    <th>Berat min.</th>
                    <th>Estimasi</th>
                    <th />
                  </tr>
                </thead>
                <tbody>
                  {routes.map((route: any) => (
                    <tr key={route.id}>
                      <td>
                        <strong>
                          {route.origin} → {route.destination}
                        </strong>
                      </td>
                      <td>{rupiah(route.base_price)}</td>
                      <td>{rupiah(route.price_per_kg)}</td>
                      <td>{formatWeight(route.min_weight)} kg</td>
                      <td>{route.estimated_days}</td>
                      <td style={{ textAlign: "right" }}>
                        <a
                          className="btn btn--outline btn--sm"
                          href={waLink(
                            `Halo Bali Purnama Express, saya ingin mengirim paket rute ${route.origin} - ${route.destination}.`
                          )}
                          target="_blank"
                          rel="noopener"
                        >
                          Tanya
                        </a>
                      </td>
                    </tr>
                  ))}
                </tbody>
              </table>
            </div>
          </div>

          <div className="grid grid--3" style={{ marginTop: 26 }}>
            <div className="surface" style={{ padding: 24 }} data-reveal>
              <span
                style={{
                  width: 42,
                  height: 42,
                  borderRadius: 11,
                  background: "var(--teal-soft)",
                  color: "var(--teal)",
                  display: "grid",
                  placeItems: "center",
                  marginBottom: 14,
                }}
              >
                <Icon name="box" />
              </span>
              <h3 style={{ fontSize: "1rem" }}>Kemasan aman</h3>
              <p className="text-muted" style={{ fontSize: ".85rem", margin: 0 }}>
                Bungkus barang dengan baik. Kami dapat membantu pengemasan ulang di kantor.
              </p>
            </div>
            <div className="surface" style={{ padding: 24 }} data-reveal="2">
              <span
                style={{
                  width: 42,
                  height: 42,
                  borderRadius: 11,
                  background: "var(--gold-soft)",
                  color: "var(--gold-dark)",
                  display: "grid",
                  placeItems: "center",
                  marginBottom: 14,
                }}
              >
                <Icon name="truck" />
              </span>
              <h3 style={{ fontSize: "1rem" }}>Ikut jadwal armada</h3>
              <p className="text-muted" style={{ fontSize: ".85rem", margin: 0 }}>
                Paket diberangkatkan bersama armada travel untuk estimasi yang lebih cepat.
              </p>
            </div>
            <div className="surface" style={{ padding: 24 }} data-reveal="3">
              <span
                style={{
                  width: 42,
                  height: 42,
                  borderRadius: 11,
                  background: "var(--info-soft)",
                  color: "var(--info)",
                  display: "grid",
                  placeItems: "center",
                  marginBottom: 14,
                }}
              >
                <Icon name="shield" />
              </span>
              <h3 style={{ fontSize: "1rem" }}>Serah-terima tercatat</h3>
              <p className="text-muted" style={{ fontSize: ".85rem", margin: 0 }}>
                Setiap perpindahan status dicatat dan dapat Anda pantau lewat resi.
              </p>
            </div>
          </div>
        </div>
      </section>
    </>
  );
}
