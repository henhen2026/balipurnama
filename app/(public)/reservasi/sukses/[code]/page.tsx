import { notFound } from "next/navigation";
import Icon from "@/components/Icon";
import StatusBadge from "@/components/StatusBadge";
import { findBookingByCode } from "@/lib/data";
import { getSettings } from "@/lib/settings";
import { rupiah, tanggal, waLink } from "@/lib/utils";

export const dynamic = "force-dynamic";

export default async function BookingSuccessPage({
  params,
}: {
  params: Promise<{ code: string }>;
}) {
  const { code } = await params;
  const [booking, settings] = await Promise.all([
    findBookingByCode(decodeURIComponent(code)),
    getSettings(),
  ]);
  if (!booking) notFound();

  const hasSecondBank = Boolean(settings.bank2_name && settings.bank2_number);
  const paymentLink = `/konfirmasi-pembayaran?code=${encodeURIComponent(booking.code)}`;
  const waMessage = `Halo Bali Purnama 99, saya telah melakukan reservasi tiket.

Kode: ${booking.code}
Nama: ${booking.passenger_name}
Rute: ${booking.origin} - ${booking.destination}
Tanggal: ${tanggal(booking.travel_date, true)}
Jam: ${booking.departure_time}
Kursi: ${booking.seat_numbers}
Total: ${rupiah(booking.total)}

Mohon konfirmasi reservasi saya. Terima kasih.`;

  return (
    <>
      <section className="section" style={{ paddingTop: 44 }}>
        <div className="container">
          <div className="success-card">
            <div className="success-card__head">
              <div className="success-icon">
                <Icon name="check" />
              </div>
              <h1>Reservasi berhasil dibuat</h1>
              <p>
                Terima kasih, {booking.passenger_name}. Simpan kode reservasi Anda dan selesaikan
                pembayaran.
              </p>
            </div>
            <div className="success-card__body">
              <div className="code-box">
                <div>
                  <small>Kode reservasi</small>
                  <strong>{booking.code}</strong>
                </div>
                <button type="button" data-copy={booking.code}>
                  <Icon name="download" /> Salin kode
                </button>
              </div>

              <div className="info-list">
                <div className="info-row">
                  <span>Status reservasi</span>
                  <strong>
                    <StatusBadge status={booking.status} />
                  </strong>
                </div>
                <div className="info-row">
                  <span>Status pembayaran</span>
                  <strong>
                    <StatusBadge status={booking.payment_status} />
                  </strong>
                </div>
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
                  <span>Kelas &amp; armada</span>
                  <strong>
                    {booking.class_name} · {booking.fleet_name}
                  </strong>
                </div>
                <div className="info-row">
                  <span>Kursi</span>
                  <strong>
                    {booking.seat_numbers} ({booking.seats_count} kursi)
                  </strong>
                </div>
                <div className="info-row">
                  <span>Total pembayaran</span>
                  <strong>{rupiah(booking.total)}</strong>
                </div>
                <div className="info-row">
                  <span>Penjemputan</span>
                  <strong style={{ maxWidth: "60%" }}>{booking.pickup_address}</strong>
                </div>
                <div className="info-row">
                  <span>Pengantaran</span>
                  <strong style={{ maxWidth: "60%" }}>{booking.dropoff_address}</strong>
                </div>
              </div>

              <div className="payment-instructions">
                <h3>
                  <Icon name="wallet" /> Instruksi pembayaran
                </h3>
                <p className="text-muted" style={{ fontSize: ".86rem" }}>
                  Silakan transfer sebesar{" "}
                  <strong style={{ color: "var(--navy)" }}>{rupiah(booking.total)}</strong> ke
                  rekening berikut, lalu unggah bukti pembayaran.
                </p>
                <div className="bank-line">
                  <div>
                    <strong>
                      {settings.bank_name || "BCA"} · {settings.bank_number}
                    </strong>
                    <br />
                    <span className="text-muted" style={{ fontSize: ".78rem" }}>
                      a.n. {settings.bank_holder}
                    </span>
                  </div>
                  <button
                    className="btn btn--outline btn--sm"
                    type="button"
                    data-copy={settings.bank_number}
                  >
                    Salin
                  </button>
                </div>
                {hasSecondBank ? (
                  <div className="bank-line" style={{ borderTop: "1px dashed var(--line)" }}>
                    <div>
                      <strong>
                        {settings.bank2_name} · {settings.bank2_number}
                      </strong>
                      <br />
                      <span className="text-muted" style={{ fontSize: ".78rem" }}>
                        a.n. {settings.bank2_holder}
                      </span>
                    </div>
                    <button
                      className="btn btn--outline btn--sm"
                      type="button"
                      data-copy={settings.bank2_number}
                    >
                      Salin
                    </button>
                  </div>
                ) : null}
                <p className="text-muted" style={{ fontSize: ".78rem", margin: "12px 0 0" }}>
                  Cantumkan kode <strong>{booking.code}</strong> pada berita transfer agar proses
                  verifikasi lebih cepat.
                </p>
              </div>

              <div className="success-actions">
                <a className="btn btn--primary" href={paymentLink}>
                  Konfirmasi Pembayaran <Icon name="arrow-right" />
                </a>
                <a
                  className="btn btn--outline"
                  href={waLink(waMessage)}
                  target="_blank"
                  rel="noopener"
                >
                  <Icon name="whatsapp" /> Kirim ke WhatsApp
                </a>
                <button className="btn btn--outline" type="button" data-print>
                  <Icon name="print" /> Cetak
                </button>
              </div>

              <div className="notice-box no-print" style={{ marginTop: 20 }}>
                <strong>Penting:</strong> Kursi Anda ditahan sementara. Jika pembayaran tidak
                dikonfirmasi dalam batas waktu yang ditentukan, reservasi dapat dibatalkan otomatis.
                Pantau status melalui halaman{" "}
                <a
                  href={`/lacak?code=${encodeURIComponent(booking.code)}`}
                  style={{ color: "var(--teal)", fontWeight: 700 }}
                >
                  Lacak Reservasi
                </a>
                .
              </div>
            </div>
          </div>

          <div
            style={{
              display: "flex",
              gap: 10,
              justifyContent: "center",
              flexWrap: "wrap",
              marginTop: 24,
            }}
            className="no-print"
          >
            <a
              className="btn btn--outline btn--sm"
              href={`/lacak?code=${encodeURIComponent(booking.code)}`}
            >
              Lacak Reservasi
            </a>
            <a className="btn btn--outline btn--sm" href="/reservasi">
              Pesan Tiket Lain
            </a>
            <a className="btn btn--outline btn--sm" href="/">
              Kembali ke Beranda
            </a>
          </div>
        </div>
      </section>
    </>
  );
}
