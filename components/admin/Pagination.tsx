import Icon from "@/components/Icon";

interface Props {
  page: number;
  pages: number;
  path: string;
  params?: Record<string, string>;
}

export default function Pagination({ page, pages, path, params = {} }: Props) {
  if (pages <= 1) return null;

  const href = (target: number) => {
    const query = new URLSearchParams(params);
    if (target > 1) query.set("page", String(target));
    const qs = query.toString();
    return qs ? `${path}?${qs}` : path;
  };

  const start = Math.max(1, page - 2);
  const end = Math.min(pages, page + 2);

  return (
    <div className="pagination">
      <span className="pagination__info">
        Halaman {page} dari {pages}
      </span>
      <div className="pagination__links">
        {page > 1 ? (
          <a className="page-link" href={href(page - 1)} aria-label="Sebelumnya">
            <Icon name="chevron-left" />
          </a>
        ) : null}
        {start > 1 ? (
          <>
            <a className="page-link" href={href(1)}>
              1
            </a>
            {start > 2 ? (
              <span className="page-link" style={{ border: 0, background: "none" }}>
                …
              </span>
            ) : null}
          </>
        ) : null}
        {Array.from({ length: end - start + 1 }, (_, i) => start + i).map((i) => (
          <a key={i} className={`page-link ${i === page ? "is-active" : ""}`} href={href(i)}>
            {i}
          </a>
        ))}
        {end < pages ? (
          <>
            {end < pages - 1 ? (
              <span className="page-link" style={{ border: 0, background: "none" }}>
                …
              </span>
            ) : null}
            <a className="page-link" href={href(pages)}>
              {pages}
            </a>
          </>
        ) : null}
        {page < pages ? (
          <a className="page-link" href={href(page + 1)} aria-label="Berikutnya">
            <Icon name="chevron-right" />
          </a>
        ) : null}
      </div>
    </div>
  );
}
