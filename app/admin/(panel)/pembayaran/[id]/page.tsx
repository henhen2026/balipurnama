import { notFound } from "next/navigation";
import Icon from "@/components/Icon";
import StatusBadge from "@/components/StatusBadge";
import Flash from "@/components/Flash";
import { one } from "@/lib/db";
import { paymentRejectAction, paymentVerifyAction } from "@/app/actions/admin";
import { formatWeight, rupiah, tanggal, tanggalWaktu, uploadUrl } from "@/lib/utils";

export const dynamic = "force-dynamic";

export default async function AdminPaymentDetailPage({
  params,
  searchParams,
}: {
  params: Promise<{ id: string }>;
  searchParams: Promise<Record<string, string | string[] | undefined>>;
}) {
  const { id } = await params;
  const sp = await searchParams;
  const get = (key: string) => String((Array.isArray(sp[key]) ? (sp[key] as string[])[0] : sp[key]) || "");

  const payment = await one<any>(
    `SELECT p.*, a.name AS verifier FROM payments p LEFT JOIN admins a ON a.id = p.verified_by WHERE p.id = $1`,
    [Number(id)]
  );
  if (!payment) notFound();

  const isBooking = payment.reference_type === "booking";
  let reference: any = null;
  if (isBooking) {
    reference = await one<any>(
      `SELECT b.*, r.origin, r.destination, s.departure_time, c.name AS class_name
       FROM bookings b JOIN schedules s ON s.id = b.schedule_id
       JOIN routes r ON r.id = s.route_id JOIN classes c ON c.id = s.class_id
       WHERE b.id = $1`,
      [Number(payment.reference_id)]
    );
  } else {
    reference = await one<any>(
      `SELECT sh.*, r.origin, r.destination FROM shipments sh LEFT JOIN routes r ON r.id = sh.route_id WHERE sh.id = $1`,
      [Number(payment.reference_id)]
    );
  }

  const proof = String(payment.proof_file || "");
  const isImage = /^(data:image|.*\.(jpg|jpeg|png|webp|gif))/i.test(proof);

  return (
    <>
      <Flash message={get("ok")} type="success" />
      <Flash message={get("err")} type="error" />

      <div className="page-head">
        <div>
          <a className="link-arrow" href="/admin/pembayaran" style={{ marginBottom: 8 }}>
            <Icon name="chevron-left" /> Semua pembayaran
          </a>
          <h1 style={{ fontSize: "1.35rem" }}>{payment.reference_code}</h1>
          <p>
            Dikirim {tanggalWaktu(payment.created_at)} oleh {payment.payer_name}
          </p>
        </div>
        <div className="page-head__actions">
          <StatusBadge status={payment.status} />
          {reference ? (
            <a
              className="btn btn--outline btn--sm"
              href={`/admin/${isBooking ? "reservasi" : "pengiriman"}/${reference.id}`}
            >
              Lihat {isBooking ? "Reservasi" : "Pengiriman"}
            </a>
          ) : null}
        </div>
      </div>

      <div className="detail-grid">
        <div>
          <div className="panel">
            <div className="panel__head">
              <h2>Detail pembayaran</h2>
            </div>
            <div className="panel__body">
              <div className="detail-list">
                <div className="detail-row">
                  <span>Kode referensi</span>
                  <strong className="cell-mono">{payment.reference_code}</strong>
                </div>
                <div className="detail-row">
                  <span>Jenis</span>
                  <strong>{isBooking ? "Reservasi tiket" : "Pengiriman paket"}</strong>
                </div>
                <div className="detail-row">
                  <span>Nama pembayar</span>
                  <strong>{payment.payer_name}</strong>
                </div>
                <div className="detail-row">
                  <span>Telepon</span>
                  <strong>{payment.payer_phone}</strong>
                </div>
                <div className="detail-row">
                  <span>Jumlah transfer</span>
                  <strong>{rupiah(payment.amount)}</strong>
                </div>
                <div className="detail-row">
                  <span>Metode</span>
                  <strong>{String(payment.method).charAt(0).toUpperCase() + String(payment.method).slice(1)}</strong>
                </div>
                <div className="detail-row">
                  <span>Status</span>
                  <strong>
                    <StatusBadge status={payment.status} />
                  </strong>
                </div>
                {payment.verifier ? (
                  <div className="detail-row">
                    <span>Diverifikasi oleh</span>
                    <strong>
                      {payment.verifier} · {tanggalWaktu(payment.verified_at)}
                    </strong>
                  </div>
                ) : null}
                {payment.admin_note ? (
                  <div className="detail-row">
                    <span>Catatan admin</span>
                    <strong style={{ maxWidth: "60%" }}>{payment.admin_note}</strong>
                  </div>
                ) : null}
              </div>
            </div>
          </div>

          <div className="panel">
            <div className="panel__head">
              <div>
                <h2>Bukti pembayaran</h2>
                <p>Periksa kesesuaian nominal dan rekening tujuan.</p>
              </div>
              {payment.proof_file ? (
                <a
                  className="btn btn--outline btn--sm"
                  href={uploadUrl(payment.proof_file)}
                  target="_blank"
                  rel="noopener"
                >
                  <Icon name="download" /> Buka berkas
                </a>
              ) : null}
            </div>
            <div className="panel__body">
              {!payment.proof_file ? (
                <div className="empty-state" style={{ padding: 30 }}>
                  <Icon name="image" />
                  <p>Pembayaran ini tidak menyertakan bukti berkas (mis. tunai).</p>
                </div>
              ) : isImage ? (
                <a href={uploadUrl(payment.proof_file)} target="_blank" rel="noopener">
                  {/* eslint-disable-next-line @next/next/no-img-element */}
                  <img
                    src={uploadUrl(payment.proof_file)}
                    alt={`Bukti pembayaran ${payment.reference_code}`}
                    style={{
                      width: "100%",
                      borderRadius: "var(--radius-sm)",
                      border: "1px solid var(--line)",
                      maxHeight: 600,
                      objectFit: "contain",
                      background: "#f7f9fa",
                    }}
                  />
                </a>
              ) : (
                <div className="notice-box">
                  Bukti pembayaran berupa dokumen PDF. Klik tombol &ldquo;Buka berkas&rdquo; di atas
                  untuk melihatnya.
                </div>
              )}
            </div>
          </div>

          {reference ? (
            <div className="panel">
              <div className="panel__head">
                <h2>Referensi terkait</h2>
              </div>
              <div className="panel__body">
                <div className="detail-list">
                  {isBooking ? (
                    <>
                      <div className="detail-row">
                        <span>Rute</span>
                        <strong>
                          {reference.origin} → {reference.destination}
                        </strong>
                      </div>
                      <div className="detail-row">
                        <span>Penumpang</span>
                        <strong>{reference.passenger_name}</strong>
                      </div>
                      <div className="detail-row">
                        <span>Keberangkatan</span>
                        <strong>
                          {tanggal(reference.travel_date, true)} ·{" "}
                          {String(reference.departure_time).slice(0, 5)}
                        </strong>
                      </div>
                      <div className="detail-row">
                        <span>Kursi</span>
                        <strong>{reference.seat_numbers}</strong>
                      </div>
                      <div className="detail-row">
                        <span>Total tagihan</span>
                        <strong>{rupiah(reference.total)}</strong>
                      </div>
                    </>
                  ) : (
                    <>
                      <div className="detail-row">
                        <span>Rute</span>
                        <strong>
                          {reference.origin || "-"} → {reference.destination || "-"}
                        </strong>
                      </div>
                      <div className="detail-row">
                        <span>Pengirim</span>
                        <strong>{reference.sender_name}</strong>
                      </div>
                      <div className="detail-row">
                        <span>Penerima</span>
                        <strong>
                          {reference.receiver_name} · {reference.receiver_phone}
                        </strong>
                      </div>
                      <div className="detail-row">
                        <span>Berat</span>
                        <strong>{formatWeight(reference.weight_kg)} kg</strong>
                      </div>
                      <div className="detail-row">
                        <span>Total tagihan</span>
                        <strong>{rupiah(reference.cost)}</strong>
                      </div>
                    </>
                  )}
                </div>
              </div>
            </div>
          ) : null}
        </div>

        <div>
          {payment.status === "waiting" ? (
            <div className="panel">
              <div className="panel__head">
                <h2>Verifikasi</h2>
              </div>
              <div className="panel__body">
                <p className="text-muted" style={{ fontSize: ".82rem" }}>
                  Pastikan dana sudah masuk sebelum memverifikasi. Verifikasi akan menandai reservasi
                  lunas dan terkonfirmasi.
                </p>
                <form
                  action={paymentVerifyAction}
                  data-confirm="Verifikasi pembayaran ini sebagai sah?"
                  style={{ marginBottom: 12 }}
                >
                  <input type="hidden" name="id" value={payment.id} />
                  <button className="btn btn--teal btn--block" type="submit">
                    <Icon name="check" /> Verifikasi Pembayaran
                  </button>
                </form>
                <form action={paymentRejectAction} data-confirm="Tolak pembayaran ini?">
                  <input type="hidden" name="id" value={payment.id} />
                  <div className="field" style={{ marginBottom: 10 }}>
                    <label htmlFor="admin-note">Alasan penolakan</label>
                    <textarea
                      className="textarea"
                      id="admin-note"
                      name="admin_note"
                      rows={3}
                      maxLength={500}
                      placeholder="Contoh: nominal tidak sesuai, bukti tidak terbaca."
                    />
                  </div>
                  <button className="btn btn--danger btn--block" type="submit">
                    <Icon name="x" /> Tolak Pembayaran
                  </button>
                </form>
              </div>
            </div>
          ) : (
            <div className="panel">
              <div className="panel__head">
                <h2>Status peninjauan</h2>
              </div>
              <div className="panel__body">
                <p className="text-muted" style={{ fontSize: ".84rem" }}>
                  Pembayaran ini telah {payment.status === "verified" ? "diverifikasi" : "ditolak"}
                  {payment.verifier ? ` oleh ${payment.verifier}` : ""}.
                </p>
                {payment.status === "rejected" ? (
                  <div className="alert alert--danger" style={{ fontSize: ".8rem" }}>
                    <Icon name="alert" />
                    <div>Pelanggan dapat mengirim ulang bukti pembayaran baru.</div>
                  </div>
                ) : null}
              </div>
            </div>
          )}

          <div className="panel">
            <div className="panel__head">
              <h2>Informasi</h2>
            </div>
            <div className="panel__body">
              <div className="detail-list">
                <div className="detail-row">
                  <span>Dibuat</span>
                  <strong>{tanggalWaktu(payment.created_at)}</strong>
                </div>
                <div className="detail-row">
                  <span>ID pembayaran</span>
                  <strong>#{payment.id}</strong>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </>
  );
}
