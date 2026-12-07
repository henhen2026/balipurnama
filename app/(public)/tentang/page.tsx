import Icon from "@/components/Icon";
import { getActiveClasses } from "@/lib/data";
import { getSettings } from "@/lib/settings";
import { asset, uploadUrl, waLink } from "@/lib/utils";

export const dynamic = "force-dynamic";

export default async function AboutPage() {
  const [settings, classes] = await Promise.all([getSettings(), getActiveClasses()]);
  const wa = waLink("Halo Bali Purnama 99, saya ingin bertanya tentang perusahaan.");

  return (
    <>
      <section className="page-hero">
        <div className="container">
          <nav className="breadcrumbs">
            <a href="/">Beranda</a>
            <Icon name="chevron-right" />
            <span>Tentang Kami</span>
          </nav>
          <h1 className="page-hero__title">Tentang Bali Purnama 99</h1>
          <p className="page-hero__sub">
            Melayani perjalanan antar provinsi sejak 2009 dengan standar keselamatan, kenyamanan,
            dan ketepatan waktu.
          </p>
        </div>
      </section>

      <section className="section">
        <div className="container">
          <div className="split">
            <div className="split__media" data-reveal>
              <img src={asset("assets/images/pages/about.jpg")} alt="Bali Purnama 99" loading="lazy" />
              <div className="split__badge">
                <Icon name="shield" />
                <div>
                  <strong>Izin Trayek AJAP</strong>
                  <span>Dirjen Perhubungan Darat</span>
                </div>
              </div>
            </div>
            <div className="split__content" data-reveal="2">
              <span className="eyebrow">Sejak 2009</span>
              <h2 className="split__title">{settings.about_title}</h2>
              <p className="split__lead">{settings.about_text}</p>
              <p style={{ fontSize: ".9rem", color: "var(--muted)", lineHeight: 1.8 }}>
                {settings.about_text_2}
              </p>
              <div className="about-stats" style={{ marginTop: 28 }}>
                <div className="about-stat">
                  <strong>15+</strong>
                  <span>Tahun pengalaman</span>
                </div>
                <div className="about-stat">
                  <strong>25rb+</strong>
                  <span>Penumpang</span>
                </div>
                <div className="about-stat">
                  <strong>6</strong>
                  <span>Rute aktif</span>
                </div>
                <div className="about-stat">
                  <strong>24/7</strong>
                  <span>Layanan</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section className="section section--cream">
        <div className="container">
          <div className="section-head section-head--center" data-reveal>
            <span className="eyebrow">Armada</span>
            <h2>Pilihan kelas untuk setiap kebutuhan.</h2>
          </div>
          <div className="fleet-grid">
            {classes.map((cls: any, index: number) => {
              const facilities = String(cls.facilities || "")
                .split(",")
                .map((f: string) => f.trim())
                .filter(Boolean)
                .slice(0, 4);
              return (
                <article className="fleet-card" data-reveal={index + 1} key={cls.id}>
                  <div className="fleet-card__media">
                    <img src={uploadUrl(cls.image)} alt={cls.name} loading="lazy" />
                    <span className="fleet-card__tag">{cls.seat_capacity} kursi</span>
                  </div>
                  <div className="fleet-card__body">
                    <h3>{cls.name}</h3>
                    <p>{cls.description}</p>
                    <div className="fleet-card__meta">
                      {facilities.map((facility: string) => (
                        <span key={facility}>
                          <Icon name="check" /> {facility}
                        </span>
                      ))}
                    </div>
                    <div className="fleet-card__foot">
                      <a className="link-arrow" href="/reservasi">
                        Pesan kelas ini <Icon name="arrow-right" />
                      </a>
                    </div>
                  </div>
                </article>
              );
            })}
          </div>
        </div>
      </section>

      <section className="section">
        <div className="container container--narrow">
          <div className="section-head section-head--center" data-reveal>
            <span className="eyebrow">Legalitas</span>
            <h2>Beroperasi dengan izin resmi.</h2>
          </div>
          <div className="surface" style={{ padding: 30 }} data-reveal>
            <blockquote
              style={{
                margin: 0,
                fontFamily: "var(--font-display)",
                fontSize: "1.15rem",
                lineHeight: 1.65,
                color: "var(--navy)",
                fontStyle: "italic",
              }}
            >
              “Berdasarkan Surat Keputusan Direktur Jenderal Perhubungan Darat nomor
              SK.516/AJ.204/DJPD/51010, PT. Bali Purnama Sembilan Sembilan dilengkapi Izin Trayek
              AJAP (Antar Jemput Antar Provinsi). Setiap unit kendaraan dilengkapi Kartu Pengawasan
              (KPS) dari Dirjen Perhubungan Darat.”
            </blockquote>
            <div className="grid grid--3 mt-32">
              <div className="contact-line">
                <Icon name="shield" />
                <div>
                  <strong>Izin Trayek</strong>AJAP Resmi
                </div>
              </div>
              <div className="contact-line">
                <Icon name="check" />
                <div>
                  <strong>KPS</strong>Kartu Pengawasan
                </div>
              </div>
              <div className="contact-line">
                <Icon name="users" />
                <div>
                  <strong>Asuransi</strong>Perlindungan penumpang
                </div>
              </div>
            </div>
          </div>
          <div className="center mt-32">
            <a className="btn btn--primary" href={wa} target="_blank" rel="noopener">
              <Icon name="whatsapp" /> Hubungi Tim Kami
            </a>
          </div>
        </div>
      </section>
    </>
  );
}
