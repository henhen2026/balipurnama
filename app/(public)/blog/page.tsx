import Icon from "@/components/Icon";
import { getBlogPage } from "@/lib/data";
import { excerptText, tanggal, uploadUrl } from "@/lib/utils";

export const dynamic = "force-dynamic";

function Pagination({ page, pages }: { page: number; pages: number }) {
  if (pages <= 1) return null;
  const windowSize = 2;
  const start = Math.max(1, page - windowSize);
  const end = Math.min(pages, page + windowSize);
  return (
    <div className="pagination">
      <span className="pagination__info">
        Halaman {page} dari {pages}
      </span>
      <div className="pagination__links">
        {page > 1 ? (
          <a className="page-link" href={`/blog?page=${page - 1}`} aria-label="Sebelumnya">
            <Icon name="chevron-left" />
          </a>
        ) : null}
        {start > 1 ? (
          <>
            <a className="page-link" href="/blog?page=1">
              1
            </a>
            {start > 2 ? <span className="page-link" style={{ border: 0, background: "none" }}>…</span> : null}
          </>
        ) : null}
        {Array.from({ length: end - start + 1 }, (_, i) => start + i).map((i) => (
          <a key={i} className={`page-link ${i === page ? "is-active" : ""}`} href={`/blog?page=${i}`}>
            {i}
          </a>
        ))}
        {end < pages ? (
          <>
            {end < pages - 1 ? <span className="page-link" style={{ border: 0, background: "none" }}>…</span> : null}
            <a className="page-link" href={`/blog?page=${pages}`}>
              {pages}
            </a>
          </>
        ) : null}
        {page < pages ? (
          <a className="page-link" href={`/blog?page=${page + 1}`} aria-label="Berikutnya">
            <Icon name="chevron-right" />
          </a>
        ) : null}
      </div>
    </div>
  );
}

export default async function BlogPage({
  searchParams,
}: {
  searchParams: Promise<{ page?: string }>;
}) {
  const params = await searchParams;
  const { posts, page, pages } = await getBlogPage(Math.max(1, Number(params.page || 1)));

  return (
    <>
      <section className="page-hero">
        <div className="container">
          <nav className="breadcrumbs">
            <a href="/">Beranda</a>
            <Icon name="chevron-right" />
            <span>Blog</span>
          </nav>
          <h1 className="page-hero__title">Berita &amp; panduan perjalanan</h1>
          <p className="page-hero__sub">
            Informasi layanan, tips perjalanan lintas pulau, dan kabar terbaru dari Bali Purnama 99.
          </p>
        </div>
      </section>

      <section className="section">
        <div className="container">
          {!posts.length ? (
            <div className="surface">
              <div className="empty-state">
                <Icon name="edit" />
                <h3>Belum ada artikel</h3>
                <p>
                  Artikel dan berita akan segera hadir. Sementara itu, silakan jelajahi layanan
                  kami.
                </p>
                <a className="btn btn--primary btn--sm" href="/reservasi" style={{ marginTop: 16 }}>
                  Pesan Tiket
                </a>
              </div>
            </div>
          ) : (
            <>
              <div className="blog-grid">
                {posts.map((post: any, index: number) => (
                  <article className="post-card" data-reveal={(index % 3) + 1} key={post.id}>
                    <a className="post-card__media" href={`/blog/${post.slug}`}>
                      <img src={uploadUrl(post.image)} alt={post.title} loading="lazy" />
                    </a>
                    <div className="post-card__body">
                      <div className="post-card__meta">
                        <span className="badge badge--info">{post.category || "Artikel"}</span>
                        <span>{tanggal(post.published_at)}</span>
                      </div>
                      <h3>
                        <a href={`/blog/${post.slug}`}>{post.title}</a>
                      </h3>
                      <p>{excerptText(post.excerpt || post.content, 120)}</p>
                      <a className="link-arrow" href={`/blog/${post.slug}`}>
                        Baca selengkapnya <Icon name="arrow-right" />
                      </a>
                    </div>
                  </article>
                ))}
              </div>
              <Pagination page={page} pages={pages} />
            </>
          )}
        </div>
      </section>

      <section className="section section--cream section--tight">
        <div className="container">
          <div className="cta-band">
            <div>
              <span className="eyebrow" style={{ color: "var(--gold)" }}>
                Siap Berangkat?
              </span>
              <h2>Rencanakan perjalanan Anda.</h2>
              <p>
                Pesan tiket travel antar provinsi secara online, atau kirim paket dengan tracking
                resi.
              </p>
            </div>
            <div className="cta-band__actions">
              <a className="btn btn--gold" href="/reservasi">
                Pesan Tiket <Icon name="arrow-right" />
              </a>
              <a className="btn btn--ghost-light" href="/kirim-paket">
                <Icon name="package" /> Kirim Paket
              </a>
            </div>
          </div>
        </div>
      </section>
    </>
  );
}
