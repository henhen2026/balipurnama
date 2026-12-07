import Icon from "@/components/Icon";
import { getAllTariffs } from "@/lib/data";
import { rupiah, tomorrowISO } from "@/lib/utils";

export const dynamic = "force-dynamic";

export default async function TariffsPage() {
  const tariffs = await getAllTariffs();
  const tomorrow = tomorrowISO();

  return (
    <>
      <section className="page-hero">
        <div className="container">
          <nav className="breadcrumbs">
            <a href="/">Beranda</a>
            <Icon name="chevron-right" />
            <span>Tarif</span>
          </nav>
          <h1 className="page-hero__title">Tarif yang transparan</h1>
          <p className="page-hero__sub">
            Harga normal untuk semua rute dan kelas. Harga dapat berubah pada hari raya atau high
            season — cek harga realtime di halaman reservasi.
          </p>
        </div>
      </section>

      <section className="section">
        <div className="container">
          <div className="surface" data-reveal>
            <div className="surface__head">
              <div>
                <h3>Daftar tarif tiket travel</h3>
                <p className="text-muted" style={{ fontSize: ".8rem", margin: "4px 0 0" }}>
                  Termasuk makan 1x, snack box, dan biaya penyeberangan ferry.
                </p>
              </div>
              <a className="btn btn--primary btn--sm" href="/reservasi">
                Pesan Tiket <Icon name="arrow-right" />
              </a>
            </div>
            <div className="table-wrap">
              <table className="data-table" style={{ minWidth: 760 }}>
                <thead>
                  <tr>
                    <th>Rute</th>
                    <th>Kelas</th>
                    <th>Fasilitas</th>
                    <th>Tarif</th>
                    <th style={{ textAlign: "right" }}>Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  {tariffs.map((tariff: any) => (
                    <tr key={tariff.id}>
                      <td>
                        <strong>
                          {tariff.origin} → {tariff.destination}
                        </strong>
                        <span className="cell-sub">{tariff.distance_km} km</span>
                      </td>
                      <td>
                        <span className="badge badge--info">{tariff.class_name}</span>
                      </td>
                      <td style={{ maxWidth: 300, fontSize: ".76rem", color: "var(--muted)" }}>
                        {tariff.facilities}
                      </td>
                      <td>
                        <strong style={{ fontSize: ".98rem" }}>{rupiah(tariff.price)}</strong>
                        <span className="cell-sub">per kursi</span>
                      </td>
                      <td>
                        <div className="table-actions">
                          <a
                            className="btn btn--outline btn--sm"
                            href={`/reservasi?${new URLSearchParams({
                              origin: tariff.origin,
                              destination: tariff.destination,
                              class_id: String(tariff.class_id),
                              date: tomorrow,
                            })}`}
                          >
                            Pesan
                          </a>
                        </div>
                      </td>
                    </tr>
                  ))}
                </tbody>
              </table>
            </div>
          </div>

          <div className="grid grid--2 mt-32">
            <div className="notice-box" data-reveal>
              <strong>Yang sudah termasuk dalam harga:</strong>
              <ul style={{ margin: "10px 0 0", paddingLeft: 18, listStyle: "disc" }}>
                <li style={{ listStyle: "disc", marginBottom: 4 }}>Makan malam prasmanan 1x</li>
                <li style={{ listStyle: "disc", marginBottom: 4 }}>Snack box &amp; air mineral</li>
                <li style={{ listStyle: "disc", marginBottom: 4 }}>Biaya penyeberangan kapal ferry</li>
                <li style={{ listStyle: "disc" }}>Selimut, bantal, dan fasilitas armada</li>
              </ul>
            </div>
            <div className="surface" style={{ padding: 24 }} data-reveal="2">
              <h3 style={{ fontSize: "1rem", display: "flex", alignItems: "center", gap: 8 }}>
                <Icon name="package" /> Tarif pengiriman paket
              </h3>
              <p className="text-muted" style={{ fontSize: ".86rem" }}>
                Bali Purnama Express melayani pengiriman paket mulai Rp 25.000 + Rp 8.000/kg.
                Hitung estimasi biaya paket Anda secara instan.
              </p>
              <a className="btn btn--teal btn--sm" href="/kirim-paket">
                Hitung biaya paket <Icon name="arrow-right" />
              </a>
            </div>
          </div>
        </div>
      </section>
    </>
  );
}
