import Icon from "@/components/Icon";
import StatusBadge from "@/components/StatusBadge";
import { findBookingByCode } from "@/lib/data";
import { rupiah, tanggal, waLink } from "@/lib/utils";

export const dynamic = "force-dynamic";

export default async function TrackBookingPage({
  searchParams,
}: {
  searchParams: Promise<Record<string, string | string[] | undefined>>;
}) {
  const params = await searchParams;
  const raw = Array.isArray(params.code) ? params.code[0] : params.code;
  const code = String(raw || "").trim();
  const booking = code ? await findBookingByCode(code.toUpperCase()) : null;
  const notFound = code !== "" && !booking;
  const stepOrder = ["pending", "confirmed", "completed"];
  const currentIndex = booking ? stepOrder.indexOf(booking.status) : -1;
  const wa = waLink("Halo Bali Purnama 99, saya ingin menanyakan reservasi saya.");

  const steps = [
    { label: "Reservasi dibuat", desc: "Kursi ditahan, menunggu pembayaran.", state: 0 },
    { label: "Terkonfirmasi", desc: "Pembayaran terverifikasi, kursi dikunci.", state: 1 },
    { label: "Perjalanan selesai", desc: "Anda telah tiba di tujuan.", state: 2 },
  ];

  return (
    <>
      <section className="page-hero">
        <div className="container">
          <nav className="breadcrumbs">
            <a href="/">Beranda</a>
            <Icon name="chevron-right" />
            <span>Lacak Reservasi</span>
          </nav>
          <h1 className="page-hero__title">Lacak reservasi</h1>
          <p className="page-hero__sub">
            Masukkan kode reservasi yang Anda terima saat pemesanan untuk melihat status dan detail
            perjalanan.
          </p>
        </div>
      </section>

      <div className="container">
        <div className="tracking-box">
          <form className="tracking-form" action="/lacak" method="get">
            <div className="input-group" style={{ flex: 1 }}>
              <Icon name="ticket" />
              <input
                className="input"
                type="text"
                name="code"
                defaultValue={code}
                placeholder="Contoh: BP-240101-A1B2C3"
                aria-label="Kode reservasi"
                autoComplete="off"
                required
              />
            </div>
            <button className="btn btn--primary" type="submit">
              <Icon name="search" /> Lacak
            </button>
          </form>
          <p className="text-muted" style={{ fontSize: ".76rem", margin: "12px 0 0" }}>
            Kode reservasi tercantum pada halaman sukses pemesanan dan dapat Anda simpan atau cetak.
          </p>
        </div>
      </div>

      <section className="section" style={{ paddingTop: 56 }}>
        <div className="container">
          {notFound ? (
            <div className="surface" style={{ maxWidth: 620, margin: "0 auto" }}>
              <div className="empty-state">
                <Icon name="ticket" />
                <h3>Reservasi tidak ditemukan</h3>
                <p>
                  Kami tidak menemukan reservasi dengan kode <strong>{code}</strong>. Periksa
                  kembali kode Anda atau hubungi tim kami.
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
                  <a className="btn btn--outline btn--sm" href="/reservasi">
                    Pesan Tiket
                  </a>
                  <a className="btn btn--primary btn--sm" href={wa} target="_blank" rel="noopener">
                    <Icon name="whatsapp" /> Hubungi Kami
                  </a>
                </div>
              </div>
            </div>
          ) : booking ? (
            <>
              <div className="tracking-result">
                <div className="surface" style={{ overflow: "hidden" }}>
                  <div className="tracking-number">
                    <div>
                      <small>Kode reservasi</small>
                      <strong>{booking.code}</strong>
                    </div>
                    <div style={{ display: "flex", gap: 8, alignItems: "center" }}>
                      <StatusBadge status={booking.status} />
                      <button
                        className="btn btn--ghost-light btn--sm"
                        type="button"
                        data-copy={booking.code}
                      >
                        Salin
                      </button>
                    </div>
                  </div>
                  <div className="tracking-meta">
                    <div className="info-row">
                      <span>Rute</span>
                      <strong>
                        {booking.origin} → {booking.destination}
                      </strong>
                    </div>
                    <div className="info-row">
                      <span>Keberangkatan</span>
                      <strong>
                        {tanggal(booking.travel_date, true)} ·{" "}
                        {String(booking.departure_time).slice(0, 5)}
                      </strong>
                    </div>
                    <div className="info-row">
                      <span>Kelas</span>
                      <strong>{booking.class_name}</strong>
                    </div>
                    <div className="info-row">
                      <span>Armada</span>
                      <strong>
                        {booking.fleet_name} ({booking.plate_number})
                      </strong>
                    </div>
                    <div className="info-row">
                      <span>Kursi</span>
                      <strong>{booking.seat_numbers}</strong>
                    </div>
                    <div className="info-row">
                      <span>Pembayaran</span>
                      <strong>
                        <StatusBadge status={booking.payment_status} />
                      </strong>
                    </div>
                    <div className="info-row">
                      <span>Total</span>
                      <strong>{rupiah(booking.total)}</strong>
                    </div>
                    <div className="info-row">
                      <span>Penumpang</span>
                      <strong>{booking.passenger_name}</strong>
                    </div>
                  </div>
                  <div style={{ padding: "0 22px 22px" }}>
                    <div className="notice-box">
                      <strong>Penjemputan:</strong> {booking.pickup_address || "-"}
                      <br />
                      <strong>Pengantaran:</strong> {booking.dropoff_address || "-"}
                    </div>
                  </div>
                </div>

                <aside style={{ display: "flex", flexDirection: "column", gap: 18 }}>
                  <div className="surface">
                    <div className="surface__head">
                      <h3>Status perjalanan</h3>
                    </div>
                    <div className="surface__body">
                      <div className="timeline">
                        {steps.map((step) => {
                          const cancelled =
                            booking.status === "cancelled" || booking.status === "expired";
                          const cls = cancelled
                            ? step.state === 0
                              ? "is-done"
                              : ""
                            : step.state < currentIndex
                              ? "is-done"
                              : step.state === currentIndex
                                ? "is-active"
                                : "";
                          return (
                            <div className={`timeline-item ${cls}`} key={step.label}>
                              <strong>{step.label}</strong>
                              <p>{step.desc}</p>
                            </div>
                          );
                        })}
                      </div>
                      {booking.status === "cancelled" || booking.status === "expired" ? (
                        <div
                          className="alert alert--danger"
                          style={{ marginTop: 14, fontSize: ".8rem" }}
                        >
                          <Icon name="alert" />
                          <div>
                            Reservasi ini telah{" "}
                            {booking.status === "cancelled" ? "dibatalkan" : "kedaluwarsa"}.
                          </div>
                        </div>
                      ) : null}
                    </div>
                  </div>

                  {booking.payment_status === "unpaid" ||
                  booking.payment_status === "waiting" ? (
                    <div className="summary-card">
                      <div className="summary-card__body">
                        {booking.payment_status === "unpaid" ? (
                          <p style={{ fontSize: ".84rem", margin: "0 0 12px" }}>
                            Selesaikan pembayaran sebesar <strong>{rupiah(booking.total)}</strong>{" "}
                            untuk mengunci kursi Anda.
                          </p>
                        ) : (
                          <p style={{ fontSize: ".84rem", margin: "0 0 12px" }}>
                            Bukti pembayaran sedang menunggu verifikasi admin.
                          </p>
                        )}
                        <a
                          className="btn btn--primary btn--block"
                          href={`/konfirmasi-pembayaran?code=${encodeURIComponent(booking.code)}`}
                        >
                          Konfirmasi Pembayaran
                        </a>
                      </div>
                    </div>
                  ) : null}

                  <a
                    className="btn btn--outline btn--block"
                    href={waLink(
                      `Halo Bali Purnama 99, saya ingin menanyakan reservasi ${booking.code}.`
                    )}
                    target="_blank"
                    rel="noopener"
                  >
                    <Icon name="whatsapp" /> Hubungi Admin
                  </a>
                </aside>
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
                <a className="btn btn--outline btn--sm" href="/reservasi">
                  Pesan Tiket Lagi
                </a>
                <a className="btn btn--outline btn--sm" href="/tracking">
                  Cek Resi Paket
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
                  <Icon name="ticket" />
                </span>
                <h3 style={{ fontSize: "1rem" }}>Kode unik</h3>
                <p className="text-muted" style={{ fontSize: ".85rem", margin: 0 }}>
                  Setiap reservasi memiliki kode unik yang dapat dilacak kapan saja.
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
                  <Icon name="wallet" />
                </span>
                <h3 style={{ fontSize: "1rem" }}>Status pembayaran</h3>
                <p className="text-muted" style={{ fontSize: ".85rem", margin: 0 }}>
                  Pantau apakah pembayaran Anda sudah diverifikasi oleh admin.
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
                  <Icon name="clock" />
                </span>
                <h3 style={{ fontSize: "1rem" }}>Detail perjalanan</h3>
                <p className="text-muted" style={{ fontSize: ".85rem", margin: 0 }}>
                  Lihat jadwal, kelas, armada, dan kursi yang Anda pesan.
                </p>
              </div>
            </div>
          )}
        </div>
      </section>
    </>
  );
}
