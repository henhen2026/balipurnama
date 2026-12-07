import Icon from "@/components/Icon";
import PaymentForm from "@/components/PaymentForm";
import { findPaymentReference } from "@/lib/data";
import { getSettings } from "@/lib/settings";

export const dynamic = "force-dynamic";

export default async function PaymentPage({
  searchParams,
}: {
  searchParams: Promise<Record<string, string | string[] | undefined>>;
}) {
  const params = await searchParams;
  const raw = Array.isArray(params.code) ? params.code[0] : params.code;
  const code = String(raw || "").trim().toUpperCase();
  const [settings, reference] = await Promise.all([
    getSettings(),
    code ? findPaymentReference(code) : Promise.resolve(null),
  ]);
  const hasSecondBank = Boolean(settings.bank2_name && settings.bank2_number);

  return (
    <>
      <section className="page-hero">
        <div className="container">
          <nav className="breadcrumbs">
            <a href="/">Beranda</a>
            <Icon name="chevron-right" />
            <span>Konfirmasi Pembayaran</span>
          </nav>
          <h1 className="page-hero__title">Konfirmasi pembayaran</h1>
          <p className="page-hero__sub">
            Sudah transfer? Unggah bukti pembayaran Anda agar reservasi tiket atau pengiriman paket
            segera kami verifikasi.
          </p>
        </div>
      </section>

      <section className="section">
        <div className="container">
          <div className="payment-layout">
            <div>
              <div className="bank-card" data-reveal>
                <div className="bank-card__label">Transfer ke rekening</div>
                <div className="bank-card__name">{settings.bank_name || "BCA"}</div>
                <div className="bank-card__number">{settings.bank_number}</div>
                <div className="bank-card__holder">a.n. {settings.bank_holder}</div>
                {hasSecondBank ? (
                  <div
                    style={{
                      marginTop: 20,
                      paddingTop: 16,
                      borderTop: "1px solid rgba(255,255,255,.14)",
                    }}
                  >
                    <div className="bank-card__name">{settings.bank2_name}</div>
                    <div className="bank-card__number" style={{ fontSize: "1.3rem" }}>
                      {settings.bank2_number}
                    </div>
                    <div className="bank-card__holder">a.n. {settings.bank2_holder}</div>
                  </div>
                ) : null}
                <div className="bank-card__note">{settings.payment_note}</div>
              </div>

              <div className="surface" style={{ marginTop: 20 }} data-reveal="2">
                <div className="surface__head">
                  <h3>
                    <Icon name="info" /> Panduan pembayaran
                  </h3>
                </div>
                <div className="surface__body">
                  <ol className="legal-list">
                    <li>
                      Transfer sesuai nominal total ke rekening di samping. Cantumkan kode
                      reservasi/resi pada berita transfer bila memungkinkan.
                    </li>
                    <li>
                      Isi formulir konfirmasi dengan kode reservasi atau resi yang benar, lalu unggah
                      bukti transfer (foto atau PDF).
                    </li>
                    <li>
                      Tim kami akan memverifikasi maksimal 1×24 jam pada hari kerja. Status dapat Anda
                      pantau melalui halaman lacak.
                    </li>
                    <li>
                      Simpan bukti transfer sampai perjalanan atau pengiriman selesai sebagai
                      cadangan.
                    </li>
                  </ol>
                </div>
              </div>
            </div>

            <div className="surface" data-reveal="2">
              <div className="surface__head">
                <div>
                  <h3>Formulir konfirmasi</h3>
                  <p className="text-muted" style={{ fontSize: ".78rem", margin: "4px 0 0" }}>
                    Isi data sesuai bukti transfer Anda.
                  </p>
                </div>
              </div>
              <div className="surface__body">
                <PaymentForm
                  code={code}
                  reference={
                    reference
                      ? { label: reference.label, total: reference.total, code: reference.code }
                      : null
                  }
                />
              </div>
            </div>
          </div>
        </div>
      </section>
    </>
  );
}
