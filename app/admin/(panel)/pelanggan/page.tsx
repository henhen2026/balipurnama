import Icon from "@/components/Icon";
import Pagination from "@/components/admin/Pagination";
import { one, q, scalar } from "@/lib/db";
import { excerptText, rupiah, tanggal, waLink } from "@/lib/utils";

export const dynamic = "force-dynamic";

export default async function AdminCustomersPage({
  searchParams,
}: {
  searchParams: Promise<Record<string, string | string[] | undefined>>;
}) {
  const sp = await searchParams;
  const get = (key: string) => String((Array.isArray(sp[key]) ? (sp[key] as string[])[0] : sp[key]) || "").trim();
  const search = get("q");
  const pageParam = Number(get("page") || 1) || 1;

  const where = search ? "(c.name ILIKE $1 OR c.phone ILIKE $1 OR c.email ILIKE $1)" : "1=1";
  const params: any[] = search ? [`%${search}%`] : [];
  const total = Number(
    (await scalar<number>(`SELECT COUNT(*)::int FROM customers c WHERE ${where}`, params)) || 0
  );
  const perPage = 25;
  const pages = Math.max(1, Math.ceil(total / perPage));
  const page = Math.max(1, Math.min(pages, pageParam));

  const customers = await q<any>(
    `SELECT c.*,
            COUNT(b.id)::int AS booking_count,
            COALESCE(SUM(CASE WHEN b.status NOT IN ('cancelled','expired') THEN b.total ELSE 0 END), 0)::int AS total_spend,
            MAX(b.travel_date) AS last_trip
     FROM customers c
     LEFT JOIN bookings b ON b.customer_id = c.id
     WHERE ${where}
     GROUP BY c.id
     ORDER BY c.id DESC
     LIMIT ${perPage} OFFSET ${(page - 1) * perPage}`,
    params
  );

  return (
    <>
      <div className="page-head">
        <div>
          <h1>Pelanggan</h1>
          <p>{total.toLocaleString("id-ID")} pelanggan terdaftar dari reservasi.</p>
        </div>
      </div>

      <div className="panel">
        <div className="panel__body">
          <form className="filter-bar" action="/admin/pelanggan" method="get">
            <div className="field field--grow">
              <label htmlFor="f-q">Cari pelanggan</label>
              <input
                className="input"
                type="text"
                id="f-q"
                name="q"
                defaultValue={search}
                placeholder="Nama, telepon, atau email"
              />
            </div>
            <button className="btn btn--primary" type="submit">
              <Icon name="search" /> Cari
            </button>
            {search ? (
              <a className="btn btn--outline" href="/admin/pelanggan">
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
                  <th>Pelanggan</th>
                  <th>Kontak</th>
                  <th>Alamat</th>
                  <th>Reservasi</th>
                  <th>Total belanja</th>
                  <th>Perjalanan terakhir</th>
                  <th>Bergabung</th>
                  <th />
                </tr>
              </thead>
              <tbody>
                {!customers.length ? (
                  <tr>
                    <td colSpan={8}>
                      <div className="empty-state">
                        <p>Belum ada pelanggan.</p>
                      </div>
                    </td>
                  </tr>
                ) : null}
                {customers.map((customer) => (
                  <tr key={customer.id}>
                    <td>
                      <strong>{customer.name}</strong>
                      <span className="cell-sub">#{customer.id}</span>
                    </td>
                    <td>
                      {customer.phone}
                      <span className="cell-sub">{customer.email || "-"}</span>
                    </td>
                    <td style={{ maxWidth: 240 }}>{excerptText(customer.address, 60) || "-"}</td>
                    <td>
                      <strong>{customer.booking_count}</strong> reservasi
                    </td>
                    <td>
                      <strong>{rupiah(customer.total_spend)}</strong>
                    </td>
                    <td>{customer.last_trip ? tanggal(customer.last_trip) : "-"}</td>
                    <td>{tanggal(customer.created_at)}</td>
                    <td style={{ textAlign: "right" }}>
                      <a
                        className="icon-btn"
                        href={waLink(`Halo ${customer.name}, kami dari Bali Purnama 99.`)}
                        target="_blank"
                        rel="noopener"
                        aria-label="WhatsApp"
                      >
                        <Icon name="whatsapp" />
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
            path="/admin/pelanggan"
            params={search ? { q: search } : {}}
          />
        </div>
      </div>
    </>
  );
}
