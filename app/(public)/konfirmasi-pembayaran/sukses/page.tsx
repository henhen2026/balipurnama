import Icon from "@/components/Icon";
import { waLink } from "@/lib/utils";

export const dynamic = "force-dynamic";

export default async function PaymentSuccessPage({
  searchParams,
}: {
  searchParams: Promise<Record<string, string | string[] | undefined>>;
}) {
  const params = await searchParams;
  const raw = Array.isArray(params.code) ? params.code[0] : params.code;
  const code = String(raw || "").trim();
  const wa = waLink(
    "Halo Bali Purnama 99, saya sudah mengirim konfirmasi pembayaran untuk kode " + (code || "") + "."
  );

  return (
    <section className="section">
      <div className="container">
        <div className="success-card">
          <div className="success-card__head">
            <div className="success-icon">
              <Icon name="check" />
            </div>
            <h1>Konfirmasi terkirim</h1>
            <p>
              Terima kasih. Bukti pembayaran Anda sudah kami terima dan akan diverifikasi oleh admin.
            </p>
          </div>
          <div className="success-card__body">
            {code ? (
              <div className="code-box">
                <div>
                  <small>Kode reservasi / resi</small>
                  <strong>{code}</strong>
                </div>
                <button type="button" data-copy={code}>
                  <Icon name="download" /> Salin kode
                </button>
              </div>
            ) : null}

            <div className="alert alert--info">
              <Icon name="info" />
              <div>
                Proses verifikasi maksimal <strong>1×24 jam</strong> pada hari kerja. Anda akan
                dihubungi melalui WhatsApp setelah pembayaran diverifikasi.
              </div>
            </div>

            <div className="notice-box" style={{ marginTop: 16 }}>
              <strong>Apa selanjutnya?</strong>
              <br />
              Pantau status reservasi melalui halaman{" "}
              <a href="/lacak" style={{ color: "var(--teal)", fontWeight: 700 }}>
                Lacak Reservasi
              </a>
              , atau cek status paket di{" "}
              <a href="/tracking" style={{ color: "var(--teal)", fontWeight: 700 }}>
                Cek Resi
              </a>
              . Simpan bukti transfer Anda sampai perjalanan selesai.
            </div>

            <div className="success-actions">
              <a
                className="btn btn--primary"
                href={`/lacak${code ? `?code=${encodeURIComponent(code)}` : ""}`}
              >
                Lacak Status <Icon name="arrow-right" />
              </a>
              <a className="btn btn--outline" href={wa} target="_blank" rel="noopener">
                <Icon name="whatsapp" /> Tanya Admin
              </a>
              <a className="btn btn--outline" href="/">
                Kembali ke Beranda
              </a>
            </div>
          </div>
        </div>
      </div>
    </section>
  );
}
