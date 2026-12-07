import Icon from "@/components/Icon";
import StatusBadge from "@/components/StatusBadge";
import Pagination from "@/components/admin/Pagination";
import Flash from "@/components/Flash";
import { q, scalar } from "@/lib/db";
import { excerptText, tanggalWaktu } from "@/lib/utils";

export const dynamic = "force-dynamic";

const STATUS_OPTIONS: [string, string][] = [
  ["", "Semua status"],
  ["new", "Baru"],
  ["read", "Dibaca"],
  ["replied", "Dibalas"],
];

export default async function AdminMessagesPage({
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
  if (["new", "read", "replied"].includes(status)) {
    params.push(status);
    where.push(`status = $${params.length}`);
  }
  if (search) {
    params.push(`%${search}%`, `%${search}%`, `%${search}%`, `%${search}%`);
    where.push(
      `(name ILIKE $${params.length - 3} OR email ILIKE $${params.length - 2} OR phone ILIKE $${params.length - 1} OR subject ILIKE $${params.length})`
    );
  }
  const whereSql = where.join(" AND ");

  const total = Number(
    (await scalar<number>(`SELECT COUNT(*)::int FROM messages WHERE ${whereSql}`, params)) || 0
  );
  const perPage = 20;
  const pages = Math.max(1, Math.ceil(total / perPage));
  const page = Math.max(1, Math.min(pages, pageParam));

  const messages = await q<any>(
    `SELECT * FROM messages WHERE ${whereSql} ORDER BY id DESC LIMIT ${perPage} OFFSET ${(page - 1) * perPage}`,
    params
  );

  return (
    <>
      <Flash message={msg} type="success" />
      <Flash message={err} type="error" />

      <div className="page-head">
        <div>
          <h1>Pesan masuk</h1>
          <p>{total.toLocaleString("id-ID")} pesan ditemukan.</p>
        </div>
      </div>

      <div className="panel">
        <div className="panel__body">
          <form className="filter-bar" action="/admin/pesan" method="get">
            <div className="field field--grow">
              <label htmlFor="f-q">Cari</label>
              <input
                className="input"
                type="text"
                id="f-q"
                name="q"
                defaultValue={search}
                placeholder="Nama, email, telepon, atau subjek"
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
              <a className="btn btn--outline" href="/admin/pesan">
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
                  <th>Pengirim</th>
                  <th>Subjek</th>
                  <th>Pesan</th>
                  <th>Status</th>
                  <th>Tanggal</th>
                  <th />
                </tr>
              </thead>
              <tbody>
                {!messages.length ? (
                  <tr>
                    <td colSpan={6}>
                      <div className="empty-state">
                        <p>Tidak ada pesan yang sesuai filter.</p>
                      </div>
                    </td>
                  </tr>
                ) : null}
                {messages.map((message) => (
                  <tr key={message.id}>
                    <td>
                      <strong>{message.name}</strong>
                      <span className="cell-sub">{message.email || message.phone}</span>
                    </td>
                    <td>{message.subject || "-"}</td>
                    <td style={{ maxWidth: 320 }}>{excerptText(message.message, 80)}</td>
                    <td>
                      <StatusBadge status={message.status} />
                    </td>
                    <td>{tanggalWaktu(message.created_at)}</td>
                    <td style={{ textAlign: "right" }}>
                      <a className="btn btn--outline btn--sm" href={`/admin/pesan/${message.id}`}>
                        Buka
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
            path="/admin/pesan"
            params={{ ...(search ? { q: search } : {}), ...(status ? { status } : {}) }}
          />
        </div>
      </div>
    </>
  );
}
