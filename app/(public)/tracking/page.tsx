import Icon from "@/components/Icon";
import StatusBadge from "@/components/StatusBadge";
import { findShipmentByCode, getShipmentEvents } from "@/lib/data";
import { formatWeight, rupiah, tanggal, tanggalWaktu, waLink } from "@/lib/utils";

export const dynamic = "force-dynamic";

const STATUS_STEPS: Record<string, string> = {
  received: "Diterima di kantor",
  in_transit: "Dalam perjalanan",
  arrived: "Tiba di kota tujuan",
  out_for_delivery: "Sedang diantar",
  delivered: "Terkirim",
};

export default async function TrackingPage({
  searchParams,
}: {
  searchParams: Promise<Record<string, string | string[] | undefined>>;
}) {
  const params = await searchParams;
  const raw = Array.isArray(params.code) ? params.code[0] : params.code;
  const code = String(raw || "").trim();
  const shipment = code ? await findShipmentByCode(code.toUpperCase()) : null;
  const events = shipment ? await getShipmentEvents(Number(shipment.id)) : [];
  const notFound = code !== "" && !shipment;
  const wa = waLink(
    `Halo Bali Purnama Express, saya ingin menanyakan paket dengan resi ${code || ""}`
  );

  return (
    <>
      <section className="page-hero">
        <div className="container">
          <nav className="breadcrumbs">
            <a href="/">Beranda</a>
            <Icon name="chevron-right" />
            <span>Cek Resi</span>
          </nav>
          <h1 className="page-hero__title">Lacak paket Anda</h1>
          <p className="page-hero__sub">
            Masukkan kode resi Bali Purnama Express untuk melihat posisi dan status pengiriman
            secara real-time.
          </p>
        </div>
      </section>

      <div className="container">
        <div className="tracking-box">
          <form className="tracking-form" action="/tracking" method="get">
            <div className="input-group" style={{ flex: 1 }}>
              <Icon name="package" />
              <input
                className="input"
                type="text"
                name="code"
                defaultValue={code}
                placeholder="Contoh: BPE-240101-A1B2C3"
                aria-label="Kode resi"
                autoComplete="off"
                required
              />
            </div>
            <button className="btn btn--primary" type="submit">
              <Icon name="search" /> Lacak
            </button>
          </form>
          <p className="text-muted" style={{ fontSize: ".76rem", margin: "12px 0 0" }}>
            Kode resi tercantum pada bukti pengiriman yang Anda terima setelah membuat pesanan.
          </p>
        </div>
      </div>

      <section className="section" style={{ paddingTop: 56 }}>
        <div className="container">
          {notFound ? (
            <div className="surface" style={{ maxWidth: 620, margin: "0 auto" }}>
              <div className="empty-state">
                <Icon name="package" />
                <h3>Resi tidak ditemukan</h3>
                <p>
                  Kami tidak menemukan paket dengan kode <strong>{code}</strong>. Periksa kembali
                  kode resi Anda atau hubungi tim kami.
                </p>
                <div
                  style={{
                    display: "flex",
                    gap: 10,
                    justifyContent: "center",
                    flexWrap: "wrap",
                    marginTop: 18,
                  }}
                >
                  <a className="btn btn--outline btn--sm" href="/kirim-paket">
                    Kirim Paket
                  </a>
                  <a className="btn btn--primary btn--sm" href={wa} target="_blank" rel="noopener">
                    <Icon name="whatsapp" /> Hubungi Kami
                  </a>
                </div>
              </div>
            </div>
          ) : shipment ? (
            <>
              <div className="tracking-result">
                <div className="surface" style={{ overflow: "hidden" }}>
                  <div className="tracking-number">
                    <div>
                      <small>Nomor Resi</small>
                      <strong>{shipment.tracking_code}</strong>
                    </div>
                    <div style={{ display: "flex", gap: 8, alignItems: "center" }}>
                      <StatusBadge status={shipment.status} />
                      <button
                        className="btn btn--ghost-light btn--sm"
                        type="button"
                        data-copy={shipment.tracking_code}
                      >
                        Salin
                      </button>
                    </div>
                  </div>
                  <div className="tracking-meta">
                    <div className="info-row">
                      <span>Rute</span>
                      <strong>
                        {shipment.origin || "-"} → {shipment.destination || "-"}
                      </strong>
                    </div>
                    <div className="info-row">
                      <span>Layanan</span>
                      <strong>{shipment.service === "express" ? "Express (+50%)" : "Reguler"}</strong>
                    </div>
                    <div className="info-row">
                      <span>Berat</span>
                      <strong>{formatWeight(shipment.weight_kg)} kg</strong>
                    </div>
                    <div className="info-row">
                      <span>Biaya</span>
                      <strong>{rupiah(shipment.cost)}</strong>
                    </div>
                    <div className="info-row">
                      <span>Pembayaran</span>
                      <strong>
                        <StatusBadge status={shipment.payment_status} />
                      </strong>
                    </div>
                    <div className="info-row">
                      <span>Tanggal kirim</span>
                      <strong>{tanggal(shipment.created_at)}</strong>
                    </div>
                  </div>
                  <div style={{ padding: "0 22px 22px" }}>
                    <div className="notice-box">
                      <strong>Barang:</strong> {shipment.item_description}
                      <br />
                      <strong>Penerima:</strong> {shipment.receiver_name} ·{" "}
                      {shipment.receiver_phone}
                      <br />
                      {shipment.receiver_address}
                    </div>
                  </div>
                </div>

                <div className="surface">
                  <div className="surface__head">
                    <h3>Riwayat pengiriman</h3>
                  </div>
                  <div className="surface__body">
                    {events.length ? (
                      <div className="timeline">
                        {events.map((event: any, index: number) => (
                          <div
                            className={`timeline-item ${index === 0 ? "is-active" : "is-done"}`}
                            key={event.id}
                          >
                            <strong>
                              {STATUS_STEPS[event.status] ||
                                String(event.status)
                                  .replace(/_/g, " ")
                                  .replace(/\b\w/g, (c: string) => c.toUpperCase())}
                            </strong>
                            <span>
                              {tanggalWaktu(event.occurred_at)}
                              {event.location ? ` · ${event.location}` : ""}
                            </span>
                            {event.description ? <p>{event.description}</p> : null}
                          </div>
                        ))}
                      </div>
                    ) : (
                      <p className="text-muted" style={{ fontSize: ".86rem", margin: 0 }}>
                        Belum ada riwayat perjalanan untuk paket ini.
                      </p>
                    )}
                  </div>
                </div>
              </div>

              <div
                style={{
                  display: "flex",
                  gap: 10,
                  flexWrap: "wrap",
                  justifyContent: "center",
                  marginTop: 26,
                }}
              >
                <a
                  className="btn btn--outline"
                  href={`/konfirmasi-pembayaran?code=${encodeURIComponent(shipment.tracking_code)}`}
                >
                  <Icon name="wallet" /> Konfirmasi Pembayaran
                </a>
                <a className="btn btn--primary" href={wa} target="_blank" rel="noopener">
                  <Icon name="whatsapp" /> Tanya via WhatsApp
                </a>
              </div>
            </>
          ) : (
            <div className="grid grid--3">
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
                  <Icon name="package" />
                </span>
                <h3 style={{ fontSize: "1rem" }}>Resi unik</h3>
                <p className="text-muted" style={{ fontSize: ".85rem", margin: 0 }}>
                  Setiap paket mendapat kode resi unik yang dapat dilacak kapan saja.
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
                <h3 style={{ fontSize: "1rem" }}>Update berkala</h3>
                <p className="text-muted" style={{ fontSize: ".85rem", margin: 0 }}>
                  Status diperbarui oleh petugas di setiap titik perjalanan paket Anda.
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
                <h3 style={{ fontSize: "1rem" }}>Aman &amp; terpantau</h3>
                <p className="text-muted" style={{ fontSize: ".85rem", margin: 0 }}>
                  Paket ditangani tim berpengalaman dengan pencatatan serah-terima.
                </p>
              </div>
            </div>
          )}
        </div>
      </section>
    </>
  );
}
