import { notFound } from "next/navigation";
import Icon from "@/components/Icon";
import StatusBadge from "@/components/StatusBadge";
import Flash from "@/components/Flash";
import Pagination from "@/components/admin/Pagination";
import { q, scalar } from "@/lib/db";
import { requireAdmin } from "@/lib/auth";
import { RESOURCES, isResource, type ResourceColumn } from "@/lib/resources";
import { getOptionMaps, hydrateRows } from "@/lib/admin-data";
import { crudDeleteAction } from "@/app/actions/admin";
import { formatWeight, rupiah, tanggalWaktu, uploadUrl } from "@/lib/utils";

export const dynamic = "force-dynamic";

function renderCell(column: ResourceColumn, row: any) {
  const value = row[column.key];
  switch (column.format) {
    case "image":
      return value ? (
        // eslint-disable-next-line @next/next/no-img-element
        <img className="data-table__thumb" src={uploadUrl(value)} alt="" loading="lazy" />
      ) : (
        <span className="cell-sub">—</span>
      );
    case "bool":
      return <StatusBadge status={value ? "active" : "inactive"} />;
    case "badge":
      return value ? <StatusBadge status={String(value)} /> : <span className="cell-sub">—</span>;
    case "money":
      return value !== null && value !== "" && Number(value) > 0 ? (
        <strong>{rupiah(value)}</strong>
      ) : (
        <span className="cell-sub">—</span>
      );
    case "km":
      return value !== null && value !== "" ? `${Number(value).toLocaleString("id-ID")} km` : <span className="cell-sub">—</span>;
    case "minutes": {
      if (value === null || value === "") return <span className="cell-sub">—</span>;
      const minutes = Number(value);
      const hours = Math.floor(minutes / 60);
      const rest = minutes % 60;
      return hours > 0 ? `${hours} j${rest > 0 ? ` ${rest} m` : ""}` : `${minutes} m`;
    }
    case "kg":
      return value !== null && value !== "" ? `${formatWeight(value)} kg` : <span className="cell-sub">—</span>;
    case "datetime":
      return tanggalWaktu(value);
    case "rating": {
      const rating = Number(value) || 0;
      return (
        <>
          {[1, 2, 3, 4, 5].map((i) => (
            <span key={i} style={{ color: i <= rating ? "#d5a253" : "#dbe3e8" }}>
              ★
            </span>
          ))}
          <span className="cell-sub">{rating}/5</span>
        </>
      );
    }
    default:
      return value === null || value === undefined || value === "" ? (
        <span className="cell-sub">—</span>
      ) : (
        String(value)
      );
  }
}

export default async function ResourceListPage({
  params,
  searchParams,
}: {
  params: Promise<{ resource: string }>;
  searchParams: Promise<Record<string, string | string[] | undefined>>;
}) {
  const { resource } = await params;
  if (!isResource(resource)) notFound();
  const config = RESOURCES[resource];
  const session = await requireAdmin();
  if (config.superadminOnly && session.role !== "superadmin") notFound();

  const sp = await searchParams;
  const get = (key: string) => String((Array.isArray(sp[key]) ? (sp[key] as string[])[0] : sp[key]) || "").trim();
  const msg = get("ok");
  const err = get("err");
  const search = get("q");
  const pageParam = Number(get("page") || 1) || 1;

  const where: string[] = ["1=1"];
  const queryParams: any[] = [];
  if (search && config.search.length) {
    const clauses = config.search.map((column) => {
      queryParams.push(`%${search}%`);
      return `"${column}" ILIKE $${queryParams.length}`;
    });
    where.push(`(${clauses.join(" OR ")})`);
  }
  const whereSql = where.join(" AND ");

  const total = Number(
    (await scalar<number>(`SELECT COUNT(*)::int FROM "${config.table}" WHERE ${whereSql}`, queryParams)) || 0
  );
  const perPage = 20;
  const pages = Math.max(1, Math.ceil(total / perPage));
  const page = Math.max(1, Math.min(pages, pageParam));

  let rows = await q<any>(
    `SELECT * FROM "${config.table}" WHERE ${whereSql} ORDER BY ${config.order} LIMIT ${perPage} OFFSET ${(page - 1) * perPage}`,
    queryParams
  );
  if (["armada", "jadwal", "tarif", "tarif-paket"].includes(resource)) {
    rows = hydrateRows(resource, rows, await getOptionMaps());
  }

  const base = `/admin/${resource}`;

  return (
    <>
      <Flash message={msg} type="success" />
      <Flash message={err} type="error" />

      <div className="page-head">
        <div>
          <h1>{config.title}</h1>
          <p>
            {config.description} · {total.toLocaleString("id-ID")} data.
          </p>
        </div>
        <div className="page-head__actions">
          <a className="btn btn--primary btn--sm" href={`${base}/baru`}>
            <Icon name="plus" /> Tambah {config.singular}
          </a>
        </div>
      </div>

      {config.search.length ? (
        <div className="panel">
          <div className="panel__body">
            <form className="filter-bar" action={base} method="get">
              <div className="field field--grow">
                <label htmlFor="f-q">Cari</label>
                <input
                  className="input"
                  type="text"
                  id="f-q"
                  name="q"
                  defaultValue={search}
                  placeholder={`Cari ${config.singular.toLowerCase()}...`}
                />
              </div>
              <button className="btn btn--primary" type="submit">
                <Icon name="search" /> Cari
              </button>
              {search ? (
                <a className="btn btn--outline" href={base}>
                  Reset
                </a>
              ) : null}
            </form>
          </div>
        </div>
      ) : null}

      <div className="panel" style={{ marginTop: config.search.length ? 20 : 0 }}>
        <div className="panel__body panel__body--flush">
          <div className="table-wrap">
            <table className="data-table">
              <thead>
                <tr>
                  {config.list.map((column) => (
                    <th key={column.key}>{column.label}</th>
                  ))}
                  <th style={{ textAlign: "right" }}>Aksi</th>
                </tr>
              </thead>
              <tbody>
                {!rows.length ? (
                  <tr>
                    <td colSpan={config.list.length + 1}>
                      <div className="empty-state">
                        <h3>{search ? "Tidak ditemukan" : "Belum ada data"}</h3>
                        <p>
                          {search
                            ? "Coba kata kunci lain atau reset pencarian."
                            : `Tambahkan ${config.singular.toLowerCase()} pertama untuk mulai.`}
                        </p>
                      </div>
                    </td>
                  </tr>
                ) : null}
                {rows.map((row) => (
                  <tr key={row.id}>
                    {config.list.map((column) => (
                      <td key={column.key}>{renderCell(column, row)}</td>
                    ))}
                    <td>
                      <div style={{ display: "flex", gap: 6, justifyContent: "flex-end", alignItems: "center" }}>
                        <a className="icon-btn" href={`${base}/${row.id}/edit`} aria-label="Edit">
                          <Icon name="edit" />
                        </a>
                        <form
                          action={crudDeleteAction}
                          data-confirm={`Hapus ${config.singular.toLowerCase()} ini? Tindakan ini tidak dapat dibatalkan.`}
                        >
                          <input type="hidden" name="resource" value={resource} />
                          <input type="hidden" name="id" value={row.id} />
                          <button className="icon-btn icon-btn--danger" type="submit" aria-label="Hapus">
                            <Icon name="trash" />
                          </button>
                        </form>
                      </div>
                    </td>
                  </tr>
                ))}
              </tbody>
            </table>
          </div>
          <Pagination page={page} pages={pages} path={base} params={search ? { q: search } : {}} />
        </div>
      </div>
    </>
  );
}
