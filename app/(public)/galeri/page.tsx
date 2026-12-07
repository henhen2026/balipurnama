import Icon from "@/components/Icon";
import { getGallery } from "@/lib/data";
import { uploadUrl } from "@/lib/utils";

export const dynamic = "force-dynamic";

export default async function GalleryPage() {
  const images = await getGallery();
  const categories = Array.from(
    new Set(images.map((image: any) => image.category).filter(Boolean))
  ) as string[];
  const filters = ["Semua", ...categories];

  return (
    <>
      <section className="page-hero">
        <div className="container">
          <nav className="breadcrumbs">
            <a href="/">Beranda</a>
            <Icon name="chevron-right" />
            <span>Galeri</span>
          </nav>
          <h1 className="page-hero__title">Galeri perjalanan</h1>
          <p className="page-hero__sub">
            Potret armada, fasilitas, dan momen perjalanan bersama Bali Purnama 99.
          </p>
        </div>
      </section>

      <section className="section">
        <div className="container">
          <div className="filter-pills" data-reveal>
            {filters.map((category, index) => (
              <button
                key={category}
                className={`filter-pill ${index === 0 ? "is-active" : ""}`}
                type="button"
                data-gallery-filter={index === 0 ? "all" : category}
              >
                {category}
              </button>
            ))}
          </div>
          <div className="gallery-grid">
            {images.map((image: any, index: number) => (
              <a
                key={image.id}
                className="gallery-item"
                href={uploadUrl(image.image)}
                target="_blank"
                rel="noopener"
                data-gallery-item={image.category}
                data-reveal={(index % 3) + 1}
              >
                <img src={uploadUrl(image.image)} alt={image.title} loading="lazy" />
                <span className="gallery-item__label">{image.title}</span>
              </a>
            ))}
          </div>
          {!images.length ? (
            <div className="empty-state">
              <h3>Belum ada foto</h3>
              <p>Galeri akan segera diperbarui.</p>
            </div>
          ) : null}
        </div>
      </section>
    </>
  );
}
