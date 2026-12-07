import Icon from "@/components/Icon";
import StatusBadge from "@/components/StatusBadge";
import Pagination from "@/components/admin/Pagination";
import Flash from "@/components/Flash";
import { q, scalar } from "@/lib/db";
import { formatWeight, rupiah, tanggal } from "@/lib/utils";

export const dynamic = "force-dynamic";

const STATUS_OPTIONS: [string, string][] = [
  ["", "Semua status"],
  ["received", "Diterima"],
  ["in_transit", "Dalam perjalanan"],
  ["arrived", "Tiba"],
  ["out_for_delivery", "Sedang diantar"],
  ["delivered", "Terkirim"],
  ["cancelled", "Dibatalkan"],
];
const PAYMENT_OPTIONS: [string, string][] = [
  ["", "Semua pembayaran"],
  ["unpaid", "Belum dibayar"],
  ["waiting", "Menunggu verifikasi"],
  ["paid", "Lunas"],
];

export default async function AdminShipmentsPage({
  searchParams,
}: {
  searchParams: Promise<Record<string, string | string[] | undefined>>;
}) {
  const sp = await searchParams;
  const get = (key: string) => String((Array.isArray(sp[key]) ? (sp[key] as string[])[0] : sp[key]) || "").trim();
  const msg = get("ok");
  const err = get("err");
  const search = get("q");
  const status = get("status");
  const payment = get("payment");
  const pageParam = Number(get("page") || 1) || 1;

  const where: string[] = ["1=1"];
  const params: any[] = [];
  if (search) {
    params.push(`%${search}%`, `%${search}%`, `%${search}%`, `%${search}%`);
    where.push(
      `(sh.tracking_code ILIKE $${params.length - 3} OR sh.sender_name ILIKE $${params.length - 2} OR sh.receiver_name ILIKE $${params.length - 1} OR sh.receiver_phone ILIKE $${params.length})`
    );
  }
  if (["received", "in_transit", "arrived", "out_for_delivery", "delivered", "cancelled"].includes(status)) {
    params.push(status);
    where.push(`sh.status = $${params.length}`);
  }
  if (["unpaid", "waiting", "paid"].includes(payment)) {
    params.push(payment);
    where.push(`sh.payment_status = $${params.length}`);
  }
  const whereSql = where.join(" AND ");

  const total = Number(
    (await scalar<number>(`SELECT COUNT(*)::int FROM shipments sh WHERE ${whereSql}`, params)) || 0
  );
  const perPage = 20;
  const pages = Math.max(1, Math.ceil(total / perPage));
  const page = Math.max(1, Math.min(pages, pageParam));

  const shipments = await q<any>(
    `SELECT sh.*, r.origin, r.destination FROM shipments sh
     LEFT JOIN routes r ON r.id = sh.route_id
     WHERE ${whereSql} ORDER BY sh.id DESC LIMIT ${perPage} OFFSET ${(page - 1) * perPage}`,
    params
  );

  return (
    <>
      <Flash message={msg} type="success" />
      <Flash message={err} type="error" />

      <div className="page-head">
        <div>
          <h1>Pengiriman paket</h1>
          <p>{total.toLocaleString("id-ID")} pengiriman ditemukan.</p>
        </div>
      </div>

      <div className="panel">
        <div className="panel__body">
          <form className="filter-bar" action="/admin/pengiriman" method="get">
            <div className="field field--grow">
              <label htmlFor="f-q">Cari</label>
              <input
                className="input"
                type="text"
                id="f-q"
                name="q"
                defaultValue={search}
                placeholder="Resi, pengirim, penerima, atau telepon"
              />
            </div>
            <div className="field">
              <label htmlFor="f-status">Status</label>
              <select className="select" id="f-status" name="status" defaultValue={status}>
                {STATUS_OPTIONS.map(([value, label]) => (
                  <option key={value} value={value}>
                    {label}
                  </option>
                ))}
              </select>
            </div>
            <div className="field">
              <label htmlFor="f-payment">Pembayaran</label>
              <select className="select" id="f-payment" name="payment" defaultValue={payment}>
                {PAYMENT_OPTIONS.map(([value, label]) => (
                  <option key={value} value={value}>
                    {label}
                  </option>
                ))}
              </select>
            </div>
            <button className="btn btn--primary" type="submit">
              <Icon name="filter" /> Filter
            </button>
            {search || status || payment ? (
              <a className="btn btn--outline" href="/admin/pengiriman">
                Reset
              </a>
            ) : null}
          </form>
        </div>
      </div>

      <div className="panel" style={{ marginTop: 20 }}>
        <div className="panel__body panel__body--flush">
          <div className="table-wrap">
            <table className="data-table">
              <thead>
                <tr>
                  <th>Resi / Penerima</th>
                  <th>Rute</th>
                  <th>Berat</th>
                  <th>Biaya</th>
                  <th>Status</th>
                  <th>Dibuat</th>
                  <th />
                </tr>
              </thead>
              <tbody>
                {!shipments.length ? (
                  <tr>
                    <td colSpan={7}>
                      <div className="empty-state">
                        <p>Tidak ada pengiriman yang sesuai filter.</p>
                      </div>
                    </td>
                  </tr>
                ) : null}
                {shipments.map((shipment) => (
                  <tr key={shipment.id}>
                    <td>
                      <strong className="cell-mono">{shipment.tracking_code}</strong>
                      <span className="cell-sub">
                        {shipment.receiver_name} · {shipment.receiver_phone}
                      </span>
                    </td>
                    <td>
                      {shipment.origin || "-"} → {shipment.destination || "-"}
                      <span className="cell-sub">
                        {shipment.service === "express" ? "Express" : "Reguler"}
                      </span>
                    </td>
                    <td>{formatWeight(shipment.weight_kg)} kg</td>
                    <td>
                      <strong>{rupiah(shipment.cost)}</strong>
                      <span className="cell-sub">
                        <StatusBadge status={shipment.payment_status} />
                      </span>
                    </td>
                    <td>
                      <StatusBadge status={shipment.status} />
                    </td>
                    <td>{tanggal(shipment.created_at)}</td>
                    <td style={{ textAlign: "right" }}>
                      <a className="icon-btn" href={`/admin/pengiriman/${shipment.id}`} aria-label="Detail pengiriman">
                        <Icon name="eye" />
                      </a>
                    </td>
                  </tr>
                ))}
              </tbody>
            </table>
          </div>
          <Pagination
            page={page}
            pages={pages}
            path="/admin/pengiriman"
            params={{
              ...(search ? { q: search } : {}),
              ...(status ? { status } : {}),
              ...(payment ? { payment } : {}),
            }}
          />
        </div>
      </div>
    </>
  );
}
