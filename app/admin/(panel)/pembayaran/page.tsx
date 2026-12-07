import Icon from "@/components/Icon";
import StatusBadge from "@/components/StatusBadge";
import Pagination from "@/components/admin/Pagination";
import Flash from "@/components/Flash";
import { q, scalar } from "@/lib/db";
import { rupiah, tanggalWaktu, uploadUrl } from "@/lib/utils";

export const dynamic = "force-dynamic";

const STATUS_OPTIONS: [string, string][] = [
  ["", "Semua status"],
  ["waiting", "Menunggu verifikasi"],
  ["verified", "Terverifikasi"],
  ["rejected", "Ditolak"],
];

export default async function AdminPaymentsPage({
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
  const pageParam = Number(get("page") || 1) || 1;

  const where: string[] = ["1=1"];
  const params: any[] = [];
  if (["waiting", "verified", "rejected"].includes(status)) {
    params.push(status);
    where.push(`p.status = $${params.length}`);
  }
  if (search) {
    params.push(`%${search}%`, `%${search}%`, `%${search}%`);
    where.push(
      `(p.reference_code ILIKE $${params.length - 2} OR p.payer_name ILIKE $${params.length - 1} OR p.payer_phone ILIKE $${params.length})`
    );
  }
  const whereSql = where.join(" AND ");

  const total = Number(
    (await scalar<number>(`SELECT COUNT(*)::int FROM payments p WHERE ${whereSql}`, params)) || 0
  );
  const perPage = 20;
  const pages = Math.max(1, Math.ceil(total / perPage));
  const page = Math.max(1, Math.min(pages, pageParam));

  const payments = await q<any>(
    `SELECT p.*, a.name AS verifier FROM payments p LEFT JOIN admins a ON a.id = p.verified_by
     WHERE ${whereSql} ORDER BY p.id DESC LIMIT ${perPage} OFFSET ${(page - 1) * perPage}`,
    params
  );

  return (
    <>
      <Flash message={msg} type="success" />
      <Flash message={err} type="error" />

      <div className="page-head">
        <div>
          <h1>Pembayaran</h1>
          <p>{total.toLocaleString("id-ID")} pembayaran ditemukan.</p>
        </div>
      </div>

      <div className="panel">
        <div className="panel__body">
          <form className="filter-bar" action="/admin/pembayaran" method="get">
            <div className="field field--grow">
              <label htmlFor="f-q">Cari</label>
              <input
                className="input"
                type="text"
                id="f-q"
                name="q"
                defaultValue={search}
                placeholder="Kode referensi, nama, atau telepon"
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
            <button className="btn btn--primary" type="submit">
              <Icon name="filter" /> Filter
            </button>
            {search || status ? (
              <a className="btn btn--outline" href="/admin/pembayaran">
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
                  <th>Kode referensi</th>
                  <th>Pembayar</th>
                  <th>Jumlah</th>
                  <th>Metode</th>
                  <th>Bukti</th>
                  <th>Status</th>
                  <th>Tanggal</th>
                  <th />
                </tr>
              </thead>
              <tbody>
                {!payments.length ? (
                  <tr>
                    <td colSpan={8}>
                      <div className="empty-state">
                        <p>Tidak ada pembayaran yang sesuai filter.</p>
                      </div>
                    </td>
                  </tr>
                ) : null}
                {payments.map((payment) => (
                  <tr key={payment.id}>
                    <td>
                      <strong className="cell-mono">{payment.reference_code}</strong>
                      <span className="cell-sub">
                        {payment.reference_type === "booking" ? "Reservasi tiket" : "Pengiriman paket"}
                      </span>
                    </td>
                    <td>
                      {payment.payer_name}
                      <span className="cell-sub">{payment.payer_phone}</span>
                    </td>
                    <td>
                      <strong>{rupiah(payment.amount)}</strong>
                    </td>
                    <td>{String(payment.method).charAt(0).toUpperCase() + String(payment.method).slice(1)}</td>
                    <td>
                      {payment.proof_file ? (
                        <a
                          className="badge badge--info"
                          href={uploadUrl(payment.proof_file)}
                          target="_blank"
                          rel="noopener"
                        >
                          <Icon name="eye" /> Lihat
                        </a>
                      ) : (
                        <span className="text-muted" style={{ fontSize: ".76rem" }}>
                          -
                        </span>
                      )}
                    </td>
                    <td>
                      <StatusBadge status={payment.status} />
                      {payment.verifier ? <span className="cell-sub">oleh {payment.verifier}</span> : null}
                    </td>
                    <td>{tanggalWaktu(payment.created_at)}</td>
                    <td style={{ textAlign: "right" }}>
                      <a className="btn btn--outline btn--sm" href={`/admin/pembayaran/${payment.id}`}>
                        Tinjau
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
            path="/admin/pembayaran"
            params={{ ...(search ? { q: search } : {}), ...(status ? { status } : {}) }}
          />
        </div>
      </div>
    </>
  );
}
