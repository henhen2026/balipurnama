import { notFound } from "next/navigation";
import Icon from "@/components/Icon";
import StatusBadge from "@/components/StatusBadge";
import Flash from "@/components/Flash";
import { one, q } from "@/lib/db";
import { shipmentEventAction, shipmentUpdateAction } from "@/app/actions/admin";
import { formatWeight, rupiah, tanggalWaktu, waLink } from "@/lib/utils";

export const dynamic = "force-dynamic";

const STATUSES = ["received", "in_transit", "arrived", "out_for_delivery", "delivered", "cancelled"];
const STATUS_LABELS: Record<string, string> = {
  received: "Diterima di kantor",
  in_transit: "Dalam perjalanan",
  arrived: "Tiba di tujuan",
  out_for_delivery: "Sedang diantar",
  delivered: "Terkirim",
  cancelled: "Dibatalkan",
};

export default async function AdminShipmentDetailPage({
  params,
  searchParams,
}: {
  params: Promise<{ id: string }>;
  searchParams: Promise<Record<string, string | string[] | undefined>>;
}) {
  const { id } = await params;
  const sp = await searchParams;
  const get = (key: string) => String((Array.isArray(sp[key]) ? (sp[key] as string[])[0] : sp[key]) || "");

  const shipment = await one<any>(
    `SELECT sh.*, r.origin, r.destination FROM shipments sh LEFT JOIN routes r ON r.id = sh.route_id WHERE sh.id = $1`,
    [Number(id)]
  );
  if (!shipment) notFound();

  const events = await q<any>(
    `SELECT e.*, a.name AS admin_name FROM shipment_events e LEFT JOIN admins a ON a.id = e.created_by
     WHERE e.shipment_id = $1 ORDER BY e.occurred_at DESC, e.id DESC`,
    [Number(id)]
  );
  const payments = await q<any>(
    `SELECT * FROM payments WHERE reference_type = 'shipment' AND reference_id = $1 ORDER BY id DESC`,
    [Number(id)]
  );

  const waMessage = `Halo ${shipment.receiver_name}, kami dari Bali Purnama Express.\n\nResi: ${shipment.tracking_code}\nStatus: ${STATUS_LABELS[shipment.status] || shipment.status}\n${shipment.origin ? `Rute: ${shipment.origin} → ${shipment.destination}\n` : ""}\nTerima kasih.`;
  const nowLocal = new Date(new Date().getTime() - new Date().getTimezoneOffset() * 60000)
    .toISOString()
    .slice(0, 16);

  return (
    <>
      <Flash message={get("ok")} type="success" />
      <Flash message={get("err")} type="error" />

      <div className="page-head">
        <div>
          <a className="link-arrow" href="/admin/pengiriman" style={{ marginBottom: 8 }}>
            <Icon name="chevron-left" /> Semua pengiriman
          </a>
          <h1 style={{ fontSize: "1.35rem" }}>{shipment.tracking_code}</h1>
          <p>
            {shipment.sender_name} → {shipment.receiver_name} · {tanggalWaktu(shipment.created_at)}
          </p>
        </div>
        <div className="page-head__actions">
          <StatusBadge status={shipment.status} />
          <StatusBadge status={shipment.payment_status} />
          <a
            className="btn btn--outline btn--sm"
            href={`/tracking?code=${encodeURIComponent(shipment.tracking_code)}`}
            target="_blank"
            rel="noopener"
          >
            <Icon name="eye" /> Halaman Tracking
          </a>
          <a
            className="btn btn--outline btn--sm"
            href={waLink(waMessage, shipment.receiver_phone)}
            target="_blank"
            rel="noopener"
          >
            <Icon name="whatsapp" /> WhatsApp
          </a>
        </div>
      </div>

      <div className="detail-grid">
        <div>
          <div className="panel">
            <div className="panel__head">
              <h2>Detail paket</h2>
            </div>
            <div className="panel__body">
              <div className="detail-list">
                <div className="detail-row">
                  <span>Resi</span>
                  <strong className="cell-mono">{shipment.tracking_code}</strong>
                </div>
                <div className="detail-row">
                  <span>Rute</span>
                  <strong>
                    {shipment.origin || "-"} → {shipment.destination || "-"}
                  </strong>
                </div>
                <div className="detail-row">
                  <span>Layanan</span>
                  <strong>{shipment.service === "express" ? "Express (+50%)" : "Reguler"}</strong>
                </div>
                <div className="detail-row">
                  <span>Berat</span>
                  <strong>{formatWeight(shipment.weight_kg)} kg</strong>
                </div>
                <div className="detail-row">
                  <span>Barang</span>
                  <strong style={{ maxWidth: "60%" }}>{shipment.item_description}</strong>
                </div>
                <div className="detail-row">
                  <span>Nilai barang</span>
                  <strong>{shipment.declared_value ? rupiah(shipment.declared_value) : "-"}</strong>
                </div>
                <div className="detail-row">
                  <span>Biaya</span>
                  <strong>{rupiah(shipment.cost)}</strong>
                </div>
                <div className="detail-row">
                  <span>Catatan</span>
                  <strong style={{ maxWidth: "60%" }}>{shipment.notes || "-"}</strong>
                </div>
              </div>
            </div>
          </div>

          <div className="panel">
            <div className="panel__head">
              <h2>Pengirim &amp; penerima</h2>
            </div>
            <div className="panel__body">
              <div className="grid grid--2" style={{ gap: 24 }}>
                <div>
                  <div className="label" style={{ marginBottom: 10 }}>
                    Pengirim
                  </div>
                  <div className="detail-list">
                    <div className="detail-row">
                      <span>Nama</span>
                      <strong>{shipment.sender_name}</strong>
                    </div>
                    <div className="detail-row">
                      <span>Telepon</span>
                      <strong>{shipment.sender_phone}</strong>
                    </div>
                    <div className="detail-row">
                      <span>Alamat</span>
                      <strong style={{ maxWidth: "60%" }}>{shipment.sender_address || "-"}</strong>
                    </div>
                  </div>
                </div>
                <div>
                  <div className="label" style={{ marginBottom: 10 }}>
                    Penerima
                  </div>
                  <div className="detail-list">
                    <div className="detail-row">
                      <span>Nama</span>
                      <strong>{shipment.receiver_name}</strong>
                    </div>
                    <div className="detail-row">
                      <span>Telepon</span>
                      <strong>{shipment.receiver_phone}</strong>
                    </div>
                    <div className="detail-row">
                      <span>Alamat</span>
                      <strong style={{ maxWidth: "60%" }}>{shipment.receiver_address || "-"}</strong>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div className="panel">
            <div className="panel__head">
              <div>
                <h2>Riwayat perjalanan</h2>
                <p>{events.length} pembaruan status</p>
              </div>
            </div>
            <div className="panel__body">
              {events.length ? (
                <div className="timeline">
                  {events.map((event: any, index: number) => (
                    <div className={`timeline-item ${index === 0 ? "is-active" : "is-done"}`} key={event.id}>
                      <strong>
                        {STATUS_LABELS[event.status] ||
                          String(event.status)
                            .replace(/_/g, " ")
                            .replace(/\b\w/g, (c: string) => c.toUpperCase())}
                      </strong>
                      <span>
                        {tanggalWaktu(event.occurred_at)}
                        {event.location ? ` · ${event.location}` : ""}
                        {event.admin_name ? ` · oleh ${event.admin_name}` : ""}
                      </span>
                      {event.description ? <p>{event.description}</p> : null}
                    </div>
                  ))}
                </div>
              ) : (
                <div className="empty-state" style={{ padding: 26 }}>
                  <p>Belum ada riwayat.</p>
                </div>
              )}
            </div>
          </div>

          <div className="panel">
            <div className="panel__head">
              <h2>Pembayaran</h2>
            </div>
            <div className="panel__body panel__body--flush">
              <div className="table-wrap">
                <table className="data-table">
                  <thead>
                    <tr>
                      <th>Tanggal</th>
                      <th>Pembayar</th>
                      <th>Jumlah</th>
                      <th>Status</th>
                      <th />
                    </tr>
                  </thead>
                  <tbody>
                    {!payments.length ? (
                      <tr>
                        <td colSpan={5}>
                          <div className="empty-state" style={{ padding: 26 }}>
                            <p>Belum ada pembayaran.</p>
                          </div>
                        </td>
                      </tr>
                    ) : null}
                    {payments.map((payment) => (
                      <tr key={payment.id}>
                        <td>{tanggalWaktu(payment.created_at)}</td>
                        <td>
                          {payment.payer_name}
                          <span className="cell-sub">
                            {String(payment.method).charAt(0).toUpperCase() + String(payment.method).slice(1)}
                          </span>
                        </td>
                        <td>
                          <strong>{rupiah(payment.amount)}</strong>
                        </td>
                        <td>
                          <StatusBadge status={payment.status} />
                        </td>
                        <td style={{ textAlign: "right" }}>
                          <a className="icon-btn" href={`/admin/pembayaran/${payment.id}`} aria-label="Tinjau">
                            <Icon name="eye" />
                          </a>
                        </td>
                      </tr>
                    ))}
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>

        <div>
          <div className="panel">
            <div className="panel__head">
              <h2>Perbarui status</h2>
            </div>
            <div className="panel__body">
              <form action={shipmentEventAction} className="form-grid">
                <input type="hidden" name="id" value={shipment.id} />
                <div className="field">
                  <label htmlFor="ev-status">Status baru *</label>
                  <select className="select" id="ev-status" name="status" required defaultValue={shipment.status}>
                    {STATUSES.map((status) => (
                      <option key={status} value={status}>
                        {STATUS_LABELS[status]}
                      </option>
                    ))}
                  </select>
                </div>
                <div className="field">
                  <label htmlFor="ev-location">Lokasi</label>
                  <input
                    className="input"
                    type="text"
                    id="ev-location"
                    name="location"
                    defaultValue={shipment.destination || ""}
                    maxLength={160}
                    placeholder="Contoh: Kantor Denpasar"
                  />
                </div>
                <div className="field">
                  <label htmlFor="ev-description">Keterangan *</label>
                  <textarea
                    className="textarea"
                    id="ev-description"
                    name="description"
                    rows={3}
                    required
                    maxLength={500}
                    placeholder="Contoh: Paket tiba di kantor tujuan dan siap diantar."
                  />
                </div>
                <div className="field">
                  <label htmlFor="ev-time">Waktu kejadian</label>
                  <input
                    className="input"
                    type="datetime-local"
                    id="ev-time"
                    name="occurred_at"
                    defaultValue={nowLocal}
                  />
                </div>
                <button className="btn btn--teal btn--block" type="submit">
                  <Icon name="check" /> Simpan Status
                </button>
              </form>
            </div>
          </div>

          <div className="panel">
            <div className="panel__head">
              <h2>Edit data paket</h2>
            </div>
            <div className="panel__body">
              <form action={shipmentUpdateAction} className="form-grid">
                <input type="hidden" name="id" value={shipment.id} />
                <div className="field">
                  <label htmlFor="ed-receiver">Nama penerima *</label>
                  <input
                    className="input"
                    type="text"
                    id="ed-receiver"
                    name="receiver_name"
                    defaultValue={shipment.receiver_name}
                    required
                    maxLength={120}
                  />
                </div>
                <div className="field">
                  <label htmlFor="ed-phone">Telepon penerima *</label>
                  <input
                    className="input"
                    type="tel"
                    id="ed-phone"
                    name="receiver_phone"
                    defaultValue={shipment.receiver_phone}
                    required
                    maxLength={30}
                  />
                </div>
                <div className="field">
                  <label htmlFor="ed-address">Alamat penerima *</label>
                  <textarea
                    className="textarea"
                    id="ed-address"
                    name="receiver_address"
                    rows={2}
                    required
                    maxLength={400}
                    defaultValue={shipment.receiver_address}
                  />
                </div>
                <div className="field">
                  <label htmlFor="ed-item">Deskripsi barang *</label>
                  <textarea
                    className="textarea"
                    id="ed-item"
                    name="item_description"
                    rows={2}
                    required
                    maxLength={400}
                    defaultValue={shipment.item_description}
                  />
                </div>
                <div className="form-grid form-grid--2">
                  <div className="field">
                    <label htmlFor="ed-weight">Berat (kg) *</label>
                    <input
                      className="input"
                      type="number"
                      id="ed-weight"
                      name="weight_kg"
                      defaultValue={shipment.weight_kg}
                      min={0.1}
                      max={100}
                      step={0.1}
                      required
                    />
                  </div>
                  <div className="field">
                    <label htmlFor="ed-cost">Biaya (Rp) *</label>
                    <input
                      className="input"
                      type="number"
                      id="ed-cost"
                      name="cost"
                      defaultValue={shipment.cost}
                      min={0}
                      required
                    />
                  </div>
                </div>
                <div className="field">
                  <label htmlFor="ed-notes">Catatan</label>
                  <textarea
                    className="textarea"
                    id="ed-notes"
                    name="notes"
                    rows={2}
                    maxLength={500}
                    defaultValue={shipment.notes || ""}
                  />
                </div>
                <button className="btn btn--primary btn--block" type="submit">
                  <Icon name="edit" /> Simpan Perubahan
                </button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </>
  );
}
