import Icon from "@/components/Icon";
import { getSettings } from "@/lib/settings";
import {
  getHomeRoutes, getActiveClasses, getPublishedPosts, getActiveTestimonials, getActiveFaqs,
  getOrigins, getDestinations,
} from "@/lib/data";
import { asset, excerptText, rupiah, tanggal, todayISO, tomorrowISO, uploadUrl, waLink } from "@/lib/utils";

export const dynamic = "force-dynamic";

const FACILITIES: [string, string][] = [
  ["24jam.png", "Layanan Online 24 Jam"],
  ["mobil.png", "Armada Terbaru"],
  ["reclining.png", "Reclining Seat"],
  ["ac.png", "AC Ducting per Seat"],
  ["led.png", "LED TV"],
  ["bantal.png", "Bantal & Selimut"],
  ["makan.png", "Makan Malam Prasmanan"],
  ["snack.png", "Snack Box"],
];

const CLASS_PRICE: Record<string, string> = {
  "royal-class": "Rp 350.000",
  "comfort-class": "Rp 270.000",
  "signature-class": "Rp 150.000",
};

export default async function HomePage() {
  const [settings, routes, classes, posts, testimonials, faqs, origins, destinations] = await Promise.all([
    getSettings(), getHomeRoutes(), getActiveClasses(), getPublishedPosts(3),
    getActiveTestimonials(6), getActiveFaqs(6), getOrigins(), getDestinations(),
  ]);
  const tomorrow = tomorrowISO();
  const today = todayISO();
  const waGeneral = waLink("Halo Bali Purnama 99, saya ingin bertanya mengenai layanan Anda.");

  return (
    <>
      <section className="hero">
        <div className="hero__media">
          {/* eslint-disable-next-line @next/next/no-img-element */}
          <img src={uploadUrl(settings.hero_image)} alt="Armada Bali Purnama 99" fetchPriority="high" />
        </div>
        <div className="hero__overlay" />
        <div className="container hero__inner">
          <div className="hero__copy">
            <span className="hero__eyebrow"><Icon name="shield" /> {settings.hero_eyebrow}</span>
            <h1 className="hero__title" dangerouslySetInnerHTML={{ __html: settings.hero_title }} />
            <p className="hero__sub">{settings.hero_subtitle}</p>
            <div className="hero__chips">
              <span className="chip"><Icon name="star" /> 4.8/5 dari pelanggan</span>
              <span className="chip"><Icon name="shield" /> Izin Trayek AJAP Resmi</span>
              <span className="chip"><Icon name="clock" /> Antar jemput door-to-door</span>
            </div>
            <div className="hero__stats">
              <div className="hero__stat"><strong>15+</strong><span>Tahun Melayani</span></div>
              <div className="hero__stat"><strong>25rb+</strong><span>Penumpang</span></div>
              <div className="hero__stat"><strong>6</strong><span>Rute Aktif</span></div>
              <div className="hero__stat"><strong>24/7</strong><span>Pemesanan</span></div>
            </div>
          </div>
        </div>
      </section>

      <div className="container" style={{ position: "relative", zIndex: 5 }}>
        <div className="search-card" data-reveal>
          <div className="search-card__head">
            <div className="search-card__title"><Icon name="ticket" /> Cari & pesan tiket travel</div>
            <span className="search-card__note">Harga transparan · Konfirmasi cepat</span>
          </div>
          <form action="/reservasi" method="get" className="search-card__grid">
            <div className="field">
              <label htmlFor="home-origin">Dari</label>
              <select className="select" id="home-origin" name="origin" data-route-source required defaultValue="">
                <option value="">Pilih kota asal</option>
                {origins.map((o) => <option key={o} value={o}>{o}</option>)}
              </select>
            </div>
            <button className="search-card__swap" type="button" aria-label="Tukar asal dan tujuan" title="Tukar asal & tujuan"><Icon name="arrow-right" /></button>
            <div className="field">
              <label htmlFor="home-destination">Ke</label>
              <select className="select" id="home-destination" name="destination" required defaultValue="">
                <option value="">Pilih kota tujuan</option>
                {destinations.map((d) => <option key={d} value={d}>{d}</option>)}
              </select>
            </div>
            <div className="field field--date">
              <label htmlFor="home-date">Tanggal</label>
              <input className="input" type="date" id="home-date" name="date" min={today} defaultValue={tomorrow} required />
            </div>
            <div className="field field--passengers">
              <label htmlFor="home-passengers">Penumpang</label>
              <select className="select" id="home-passengers" name="passengers" defaultValue="1">
                {Array.from({ length: 8 }, (_, i) => i + 1).map((n) => <option key={n} value={n}>{n} orang</option>)}
              </select>
            </div>
            <button className="btn btn--primary" type="submit"><Icon name="search" /> Cari Tiket</button>
          </form>
          <div className="trust-bar">
            <div className="trust-item"><Icon name="shield" /><div><strong>Aman & Berasuransi</strong><span>Armada berizin resmi</span></div></div>
            <div className="trust-item"><Icon name="map-pin" /><div><strong>Jemput di Alamat</strong><span>Tanpa ke terminal</span></div></div>
            <div className="trust-item"><Icon name="sparkles" /><div><strong>Fasilitas Premium</strong><span>Makan, snack, selimut</span></div></div>
            <div className="trust-item"><Icon name="phone" /><div><strong>Layanan 24 Jam</strong><span>Tim siap membantu</span></div></div>
          </div>
        </div>
      </div>

      <section className="section">
        <div className="container">
          <div className="section-head section-head--center" data-reveal>
            <span className="eyebrow">Layanan Kami</span>
            <h2>Satu solusi untuk setiap perjalanan.</h2>
            <p>Dari tiket travel antar provinsi hingga pengiriman paket kilat, semuanya bisa dipesan dalam satu platform.</p>
          </div>
          <div className="service-grid">
            <a className="service-card" href="/reservasi" data-reveal>
              <img src={asset("assets/images/sliders/hero-travel.jpg")} alt="Tiket travel Bali Purnama 99" loading="lazy" />
              <div className="service-card__body">
                <span className="service-card__tag"><Icon name="ticket" /> Travel Reguler</span>
                <h3>Tiket Travel Antar Provinsi</h3>
                <p>Rute Surabaya–Denpasar, Denpasar–Malang, dan Bali Utara dengan penjemputan langsung ke alamat Anda.</p>
                <span className="service-card__link">Pesan tiket <Icon name="arrow-right" /></span>
              </div>
            </a>
            <a className="service-card" href="/rute" data-reveal="2">
              <img src={asset("assets/images/fleet/royal.jpg")} alt="Royal Class Bali Purnama 99" loading="lazy" />
              <div className="service-card__body">
                <span className="service-card__tag"><Icon name="sparkles" /> Premium</span>
                <h3>Royal & Signature Class</h3>
                <p>Kabin lega dengan 9–14 kursi, reclining seat, dan fasilitas lengkap untuk perjalanan yang lebih tenang.</p>
                <span className="service-card__link">Lihat kelas <Icon name="arrow-right" /></span>
              </div>
            </a>
            <a className="service-card" href="/kirim-paket" data-reveal="3">
              <img src={asset("assets/images/fleet/express.jpg")} alt="Bali Purnama Express" loading="lazy" />
              <div className="service-card__body">
                <span className="service-card__tag"><Icon name="package" /> Express</span>
                <h3>Kirim Paket Satu Malam</h3>
                <p>Bali Purnama Express mengantar paket Surabaya–Bali dan sebaliknya dengan tracking resi online.</p>
                <span className="service-card__link">Kirim paket <Icon name="arrow-right" /></span>
              </div>
            </a>
          </div>
        </div>
      </section>

      <section className="section section--cream">
        <div className="container">
          <div className="section-head" data-reveal>
            <span className="eyebrow">Armada Kami</span>
            <h2>Kendaraan terbaru, kenyamanan yang terukur.</h2>
            <p>Setiap unit dirawat berkala, dilengkapi izin trayek, KPS, dan asuransi penumpang.</p>
          </div>
          <div className="fleet-grid">
            {classes.map((cls: any, index: number) => (
              <article className="fleet-card" data-reveal={index + 1} key={cls.id}>
                <div className="fleet-card__media">
                  <img src={uploadUrl(cls.image)} alt={cls.name} loading="lazy" />
                  <span className="fleet-card__tag">{cls.name}</span>
                </div>
                <div className="fleet-card__body">
                  <h3>{cls.name}</h3>
                  <p>{excerptText(cls.description, 150)}</p>
                  <div className="fleet-card__meta">
                    <span><Icon name="users" /> {cls.seat_capacity} kursi</span>
                    <span><Icon name="sparkles" /> AC ducting</span>
                    <span><Icon name="shield" /> Asuransi</span>
                  </div>
                  <div className="fleet-card__foot">
                    <div className="fleet-card__price">
                      <small>Mulai dari</small>
                      <strong>{CLASS_PRICE[cls.slug] || rupiah(150000)}</strong>
                    </div>
                    <a className="btn btn--outline btn--sm" href="/rute">Detail <Icon name="arrow-right" /></a>
                  </div>
                </div>
              </article>
            ))}
          </div>
        </div>
      </section>

      <section className="section">
        <div className="container">
          <div className="split">
            <div className="split__media" data-reveal>
              <img src={asset("assets/images/pages/about.jpg")} alt="Perjalanan bersama Bali Purnama 99" loading="lazy" />
              <div className="split__badge">
                <Icon name="shield" />
                <div><strong>Izin Trayek AJAP</strong><span>SK.516/AJ.204/DJPD/51010</span></div>
              </div>
            </div>
            <div className="split__content" data-reveal="2">
              <span className="eyebrow">Kenapa Memilih Kami</span>
              <h2 className="split__title">Perjalanan yang <em>tenang</em>, dari pintu ke pintu.</h2>
              <p className="split__lead">Kami memahami bahwa waktu dan kenyamanan Anda berharga. Karena itu setiap detail perjalanan kami rancang agar terasa mudah, aman, dan menyenangkan.</p>
              <div className="feature-list">
                <div className="feature-item">
                  <span className="feature-item__num">01</span>
                  <div><strong>Aman & berasuransi</strong><p>Armada Isuzu Elf dan Hiace terbaru dengan izin trayek lengkap, KPS, serta asuransi penumpang.</p></div>
                </div>
                <div className="feature-item">
                  <span className="feature-item__num">02</span>
                  <div><strong>Nyaman sepanjang jalan</strong><p>Reclining seat, AC ducting per seat, selimut, bantal, LED TV, makan malam prasmanan, dan snack box.</p></div>
                </div>
                <div className="feature-item">
                  <span className="feature-item__num">03</span>
                  <div><strong>Ekonomis & tepat waktu</strong><p>Penjemputan langsung di alamat Anda dengan harga bersaing dan jadwal yang dapat diandalkan.</p></div>
                </div>
              </div>
              <a className="btn btn--primary" href="/tentang">Tentang Bali Purnama 99 <Icon name="arrow-right" /></a>
            </div>
          </div>
        </div>
      </section>

      <section className="section section--cream">
        <div className="container">
          <div className="section-head" data-reveal>
            <span className="eyebrow">Rute Populer</span>
            <h2>Terhubung ke kota yang Anda tuju.</h2>
            <p>Harga sudah termasuk makan, snack box, dan biaya penyeberangan ferry.</p>
          </div>
          <div className="route-grid">
            {routes.map((route, index) => {
              const query = new URLSearchParams({ origin: route.origin, destination: route.destination, date: tomorrow });
              return (
                <a className="route-card" key={route.id} href={`/reservasi?${query}`} data-reveal={(index % 3) + 1}>
                  <div className="route-card__top">
                    <div className="route-card__route"><Icon name="map-pin" /> {route.origin} → {route.destination}</div>
                  </div>
                  <div className="route-card__meta">
                    <span><Icon name="clock" /> ± {Math.round(Number(route.duration_minutes) / 60)} jam</span>
                    <span><Icon name="route" /> {route.distance_km} km</span>
                    <span><Icon name="calendar" /> {route.schedule_count} jadwal</span>
                  </div>
                  <div className="route-card__foot">
                    <div className="route-card__price">
                      <small>Mulai dari</small>
                      <strong>{rupiah(route.min_price)}</strong>
                      <span>/kursi</span>
                    </div>
                    <span className="route-card__arrow"><Icon name="arrow-right" /></span>
                  </div>
                </a>
              );
            })}
          </div>
        </div>
      </section>

      <section className="section">
        <div className="container">
          <div className="section-head section-head--center" data-reveal>
            <span className="eyebrow">Fasilitas</span>
            <h2>Semua yang Anda butuhkan di perjalanan.</h2>
          </div>
          <div className="facility-grid">
            {FACILITIES.map(([image, label], index) => (
              <div className="facility" data-reveal={(index % 4) + 1} key={image}>
                <img src={asset(`assets/images/facilities/${image}`)} alt={label} loading="lazy" />
                <span>{label}</span>
              </div>
            ))}
          </div>
        </div>
      </section>

      <section className="section section--cream">
        <div className="container">
          <div className="section-head section-head--center" data-reveal>
            <span className="eyebrow">Testimoni</span>
            <h2>Cerita dari penumpang kami.</h2>
            <p>Kepercayaan Anda adalah alasan kami terus meningkatkan layanan.</p>
          </div>
          <div className="testimonial-grid">
            {testimonials.map((item: any, index: number) => (
              <article className="testimonial" data-reveal={(index % 3) + 1} key={item.id}>
                <div className="testimonial__quote">“</div>
                <div className="stars">{Array.from({ length: 5 }, (_, i) => <Icon name="star" key={i} />)}</div>
                <p>{item.content}</p>
                <div className="testimonial__author">
                  <span className="testimonial__avatar">{String(item.name).charAt(0).toUpperCase()}</span>
                  <div><strong>{item.name}</strong><span>{item.role}</span></div>
                </div>
              </article>
            ))}
          </div>
        </div>
      </section>

      <section className="section">
        <div className="container">
          <div className="section-head" data-reveal>
            <span className="eyebrow">Informasi</span>
            <h2>Berita & panduan perjalanan.</h2>
          </div>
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
                  <h3><a href={`/blog/${post.slug}`}>{post.title}</a></h3>
                  <p>{excerptText(post.excerpt || post.content, 110)}</p>
                  <a className="link-arrow" href={`/blog/${post.slug}`}>Baca selengkapnya <Icon name="arrow-right" /></a>
                </div>
              </article>
            ))}
          </div>
        </div>
      </section>

      <section className="section section--cream">
        <div className="container">
          <div className="grid grid--2" style={{ alignItems: "start", gap: 48 }}>
            <div data-reveal>
              <span className="eyebrow">Panduan & Pertanyaan</span>
              <h2 style={{ fontFamily: "var(--font-display)", fontWeight: 500, fontSize: "clamp(1.8rem,3vw,2.6rem)" }}>Hal yang sering ditanyakan.</h2>
              <p className="text-muted" style={{ maxWidth: 420 }}>Belum menemukan jawaban? Tim kami siap membantu melalui WhatsApp atau telepon setiap hari.</p>
              <a className="btn btn--primary" href="/faq">Lihat semua FAQ <Icon name="arrow-right" /></a>
            </div>
            <div className="faq-list" data-reveal="2">
              {faqs.map((faq: any) => (
                <details className="faq-item" key={faq.id}>
                  <summary>{faq.question} <Icon name="chevron-down" /></summary>
                  <div className="faq-item__body"><p>{faq.answer}</p></div>
                </details>
              ))}
            </div>
          </div>
        </div>
      </section>

      <section className="section">
        <div className="container">
          <div className="cta-band" data-reveal>
            <div>
              <span className="eyebrow" style={{ color: "var(--gold)" }}>Siap Berangkat?</span>
              <h2>Rencanakan perjalanan Anda hari ini.</h2>
              <p>Pesan tiket secara online dalam beberapa menit, atau hubungi tim kami untuk kebutuhan charter dan pengiriman paket.</p>
            </div>
            <div className="cta-band__actions">
              <a className="btn btn--gold btn--lg" href="/reservasi">Pesan Tiket <Icon name="arrow-right" /></a>
              <a className="btn btn--ghost-light" href={waGeneral} target="_blank" rel="noopener"><Icon name="whatsapp" /> Chat WhatsApp</a>
            </div>
          </div>
        </div>
      </section>
    </>
  );
}
