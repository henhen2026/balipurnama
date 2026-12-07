import { notFound } from "next/navigation";
import Icon from "@/components/Icon";
import { getPublishedPost, getRelatedPosts } from "@/lib/data";
import { getSettings } from "@/lib/settings";
import { excerptText, tanggal, uploadUrl } from "@/lib/utils";

export const dynamic = "force-dynamic";

export default async function BlogPostPage({ params }: { params: Promise<{ slug: string }> }) {
  const { slug } = await params;
  const [post, settings] = await Promise.all([getPublishedPost(slug), getSettings()]);
  if (!post) notFound();
  const related = await getRelatedPosts(Number(post.id));

  const shareUrl = `/blog/${post.slug}`;
  const waShare = `https://wa.me/?text=${encodeURIComponent(post.title + " — " + settings.site_name)}%20${encodeURIComponent(shareUrl)}`;

  return (
    <>
      <section className="page-hero">
        <div className="container container--narrow">
          <nav className="breadcrumbs">
            <a href="/">Beranda</a>
            <Icon name="chevron-right" />
            <a href="/blog">Blog</a>
            <Icon name="chevron-right" />
            <span>{excerptText(post.title, 40)}</span>
          </nav>
          <span className="badge badge--info" style={{ marginBottom: 14 }}>
            {post.category || "Artikel"}
          </span>
          <h1 className="page-hero__title" style={{ fontSize: "clamp(1.9rem,3.6vw,2.9rem)" }}>
            {post.title}
          </h1>
          <p
            className="page-hero__sub"
            style={{ display: "flex", alignItems: "center", gap: 14, flexWrap: "wrap" }}
          >
            <span>
              <Icon name="calendar" /> {tanggal(post.published_at)}
            </span>
            <span>
              <Icon name="user" /> {post.author || "Admin"}
            </span>
          </p>
        </div>
      </section>

      <section className="section">
        <div className="container container--narrow">
          {post.image ? (
            <img
              src={uploadUrl(post.image)}
              alt={post.title}
              style={{
                width: "100%",
                borderRadius: "var(--radius-lg)",
                marginBottom: 32,
                aspectRatio: "16/9",
                objectFit: "cover",
              }}
              fetchPriority="high"
            />
          ) : null}

          <div className="surface">
            <div className="surface__body prose">
              {post.excerpt ? (
                <>
                  <p
                    style={{
                      fontSize: "1.08rem",
                      color: "var(--navy)",
                      fontWeight: 500,
                      lineHeight: 1.7,
                    }}
                  >
                    {post.excerpt}
                  </p>
                  <hr />
                </>
              ) : null}
              <div dangerouslySetInnerHTML={{ __html: post.content || "" }} />
            </div>
          </div>

          <div
            style={{
              display: "flex",
              alignItems: "center",
              justifyContent: "space-between",
              gap: 14,
              flexWrap: "wrap",
              marginTop: 24,
            }}
          >
            <a className="btn btn--outline btn--sm" href="/blog">
              <Icon name="chevron-left" /> Semua Artikel
            </a>
            <div style={{ display: "flex", gap: 8, alignItems: "center" }}>
              <span className="text-muted" style={{ fontSize: ".8rem" }}>
                Bagikan:
              </span>
              <a
                className="icon-btn"
                href={waShare}
                target="_blank"
                rel="noopener"
                aria-label="Bagikan via WhatsApp"
              >
                <Icon name="whatsapp" />
              </a>
              <button className="icon-btn" type="button" data-copy={shareUrl} aria-label="Salin tautan">
                <Icon name="download" />
              </button>
            </div>
          </div>

          {related.length ? (
            <div style={{ marginTop: 56 }}>
              <h2 style={{ fontSize: "1.4rem", marginBottom: 20 }}>Artikel lainnya</h2>
              <div className="blog-grid">
                {related.map((item: any, index: number) => (
                  <article className="post-card" data-reveal={(index % 3) + 1} key={item.id}>
                    <a className="post-card__media" href={`/blog/${item.slug}`}>
                      <img src={uploadUrl(item.image)} alt={item.title} loading="lazy" />
                    </a>
                    <div className="post-card__body">
                      <div className="post-card__meta">
                        <span className="badge badge--info">{item.category || "Artikel"}</span>
                        <span>{tanggal(item.published_at)}</span>
                      </div>
                      <h3>
                        <a href={`/blog/${item.slug}`}>{item.title}</a>
                      </h3>
                      <a className="link-arrow" href={`/blog/${item.slug}`}>
                        Baca <Icon name="arrow-right" />
                      </a>
                    </div>
                  </article>
                ))}
              </div>
            </div>
          ) : null}
        </div>
      </section>
    </>
  );
}
