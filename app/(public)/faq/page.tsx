import Icon from "@/components/Icon";
import { getActiveFaqs } from "@/lib/data";
import { waLink } from "@/lib/utils";

export const dynamic = "force-dynamic";

export default async function FaqPage() {
  const faqs = await getActiveFaqs();
  const wa = waLink("Halo Bali Purnama 99, saya ingin bertanya.");

  const grouped: Record<string, any[]> = {};
  for (const faq of faqs) {
    const key = faq.category || "Umum";
    (grouped[key] ||= []).push(faq);
  }

  return (
    <>
      <section className="page-hero">
        <div className="container">
          <nav className="breadcrumbs">
            <a href="/">Beranda</a>
            <Icon name="chevron-right" />
            <span>FAQ</span>
          </nav>
          <h1 className="page-hero__title">Panduan &amp; pertanyaan</h1>
          <p className="page-hero__sub">
            Jawaban untuk hal-hal yang paling sering ditanyakan seputar pemesanan, penjemputan,
            pembayaran, dan pengiriman.
          </p>
        </div>
      </section>

      <section className="section">
        <div className="container container--narrow">
          {Object.entries(grouped).map(([category, items]) => (
            <div key={category} style={{ marginBottom: 38 }} data-reveal>
              <h2
                style={{
                  fontSize: "1.2rem",
                  marginBottom: 16,
                  display: "flex",
                  alignItems: "center",
                  gap: 9,
                }}
              >
                <span
                  style={{
                    width: 26,
                    height: 2,
                    background: "var(--gold)",
                    display: "inline-block",
                  }}
                />
                {category}
              </h2>
              <div className="faq-list">
                {items.map((faq) => (
                  <details className="faq-item" key={faq.id}>
                    <summary>
                      {faq.question} <Icon name="chevron-down" />
                    </summary>
                    <div className="faq-item__body">
                      <p style={{ whiteSpace: "pre-line" }}>{faq.answer}</p>
                    </div>
                  </details>
                ))}
              </div>
            </div>
          ))}

          <div className="cta-band" style={{ marginTop: 20 }} data-reveal>
            <div>
              <h2 style={{ fontSize: "1.6rem" }}>Masih ada pertanyaan?</h2>
              <p>Tim kami tersedia setiap hari untuk membantu perencanaan perjalanan Anda.</p>
            </div>
            <div className="cta-band__actions">
              <a className="btn btn--gold" href={wa} target="_blank" rel="noopener">
                <Icon name="whatsapp" /> Chat WhatsApp
              </a>
            </div>
          </div>
        </div>
      </section>
    </>
  );
}
