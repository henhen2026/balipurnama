import Icon from "@/components/Icon";
import Flash from "@/components/Flash";
import { getSettings } from "@/lib/settings";
import { settingsAction } from "@/app/actions/admin";
import { uploadUrl } from "@/lib/utils";

export const dynamic = "force-dynamic";

function Field({
  id,
  label,
  value,
  hint,
  type = "text",
  full = false,
  rows,
  required = false,
}: {
  id: string;
  label: string;
  value: string;
  hint?: string;
  type?: "text" | "email" | "url" | "textarea";
  full?: boolean;
  rows?: number;
  required?: boolean;
}) {
  return (
    <div className={`field ${full ? "field--full" : ""}`}>
      <label htmlFor={id}>{label}</label>
      {type === "textarea" ? (
        <textarea
          className="textarea"
          id={id}
          name={id}
          rows={rows || 3}
          defaultValue={value}
          required={required}
        />
      ) : (
        <input
          className="input"
          type={type}
          id={id}
          name={id}
          defaultValue={value}
          required={required}
        />
      )}
      {hint ? <span className="hint">{hint}</span> : null}
    </div>
  );
}

export default async function AdminSettingsPage({
  searchParams,
}: {
  searchParams: Promise<Record<string, string | string[] | undefined>>;
}) {
  const sp = await searchParams;
  const get = (key: string) => String((Array.isArray(sp[key]) ? (sp[key] as string[])[0] : sp[key]) || "");
  const settings = await getSettings();
  const s = (key: string, fallback = "") => settings[key] ?? fallback;

  return (
    <>
      <Flash message={get("ok")} type="success" />
      <Flash message={get("err")} type="error" />

      <div className="page-head">
        <div>
          <h1>Pengaturan Website</h1>
          <p>Kelola identitas, kontak, konten beranda, rekening pembayaran, dan status situs.</p>
        </div>
        <div className="page-head__actions">
          <a className="btn btn--outline btn--sm" href="/" target="_blank" rel="noopener">
            <Icon name="globe" /> Lihat Website
          </a>
        </div>
      </div>

      <form className="admin-form" action={settingsAction} encType="multipart/form-data">
        <div className="panel">
          <div className="panel__head">
            <div>
              <h2>Identitas Situs</h2>
              <p>Nama, tagline, dan deskripsi yang tampil di mesin pencari.</p>
            </div>
          </div>
          <div className="panel__body">
            <div className="form-section">
              <div className="form-grid form-grid--2">
                <Field id="site_name" label="Nama situs" value={s("site_name")} required />
                <Field id="site_tagline" label="Tagline" value={s("site_tagline")} />
                <Field id="email" label="Email resmi" type="email" value={s("email")} />
                <Field id="operating_hours" label="Jam operasional" value={s("operating_hours")} />
                <Field
                  id="site_description"
                  label="Deskripsi situs"
                  type="textarea"
                  value={s("site_description")}
                  full
                  hint="Dipakai untuk meta description dan cuplikan di mesin pencari."
                />
                <Field
                  id="meta_keywords"
                  label="Kata kunci SEO"
                  value={s("meta_keywords")}
                  full
                  hint="Pisahkan dengan koma."
                />
                <Field id="footer_note" label="Catatan footer" value={s("footer_note")} full />
              </div>
            </div>
          </div>
        </div>

        <div className="panel" style={{ marginTop: 20 }}>
          <div className="panel__head">
            <div>
              <h2>Kontak &amp; Alamat</h2>
              <p>Nomor telepon, WhatsApp, dan alamat kantor.</p>
            </div>
          </div>
          <div className="panel__body">
            <div className="form-section">
              <div className="form-grid form-grid--2">
                <Field id="phone_primary" label="Telepon utama" value={s("phone_primary")} />
                <Field id="phone_secondary" label="Telepon sekunder" value={s("phone_secondary")} />
                <Field id="phone_office" label="Telepon kantor" value={s("phone_office")} />
                <Field
                  id="whatsapp"
                  label="Nomor WhatsApp"
                  value={s("whatsapp")}
                  hint="Gunakan format internasional tanpa tanda +, contoh 6281234567890."
                />
                <Field
                  id="address_denpasar"
                  label="Alamat kantor Denpasar"
                  type="textarea"
                  rows={2}
                  value={s("address_denpasar")}
                  full
                />
                <Field
                  id="address_surabaya"
                  label="Alamat kantor Surabaya"
                  type="textarea"
                  rows={2}
                  value={s("address_surabaya")}
                  full
                />
                <Field
                  id="maps_denpasar"
                  label="Link Google Maps Denpasar"
                  value={s("maps_denpasar")}
                  hint="https://maps.app.goo.gl/..."
                />
                <Field
                  id="maps_surabaya"
                  label="Link Google Maps Surabaya"
                  value={s("maps_surabaya")}
                  hint="https://maps.app.goo.gl/..."
                />
              </div>
            </div>
          </div>
        </div>

        <div className="panel" style={{ marginTop: 20 }}>
          <div className="panel__head">
            <div>
              <h2>Media Sosial</h2>
              <p>Tautan akun resmi yang tampil di footer.</p>
            </div>
          </div>
          <div className="panel__body">
            <div className="form-section">
              <div className="form-grid form-grid--2">
                <Field id="facebook" label="Facebook" type="url" value={s("facebook")} />
                <Field id="instagram" label="Instagram" type="url" value={s("instagram")} />
                <Field id="tiktok" label="TikTok" type="url" value={s("tiktok")} />
                <Field id="youtube" label="YouTube" type="url" value={s("youtube")} />
              </div>
            </div>
          </div>
        </div>

        <div className="panel" style={{ marginTop: 20 }}>
          <div className="panel__head">
            <div>
              <h2>Beranda &amp; Tentang Kami</h2>
              <p>Konten utama yang dilihat pengunjung pertama kali.</p>
            </div>
          </div>
          <div className="panel__body">
            <div className="form-section">
              <div className="form-grid">
                <Field id="hero_eyebrow" label="Teks kecil di atas judul hero" value={s("hero_eyebrow")} />
                <Field
                  id="hero_title"
                  label="Judul hero"
                  type="textarea"
                  rows={2}
                  value={s("hero_title")}
                  hint="Mendukung tag <br> untuk memecah baris."
                />
                <Field
                  id="hero_subtitle"
                  label="Subjudul hero"
                  type="textarea"
                  rows={2}
                  value={s("hero_subtitle")}
                />
                <div className="field">
                  <label htmlFor="hero_image_file">Gambar hero</label>
                  <div style={{ display: "flex", alignItems: "center", gap: 16, flexWrap: "wrap" }}>
                    {/* eslint-disable-next-line @next/next/no-img-element */}
                    <img
                      src={uploadUrl(s("hero_image"))}
                      alt="Gambar hero saat ini"
                      style={{ width: 180, height: 110, objectFit: "cover", borderRadius: 10, border: "1px solid var(--line)" }}
                    />
                    <div style={{ flex: 1, minWidth: 200 }}>
                      <input className="input" type="file" id="hero_image_file" name="hero_image_file" accept="image/*" />
                      <span className="hint">
                        Biarkan kosong jika tidak ingin mengganti. Rasio ideal 16:9, maksimal 4 MB.
                      </span>
                    </div>
                  </div>
                </div>
                <Field id="about_title" label="Judul bagian tentang" value={s("about_title")} />
                <Field
                  id="about_text"
                  label="Paragraf pertama tentang"
                  type="textarea"
                  rows={4}
                  value={s("about_text")}
                />
                <Field
                  id="about_text_2"
                  label="Paragraf kedua tentang"
                  type="textarea"
                  rows={4}
                  value={s("about_text_2")}
                />
              </div>
            </div>
          </div>
        </div>

        <div className="panel" style={{ marginTop: 20 }}>
          <div className="panel__head">
            <div>
              <h2>Pembayaran</h2>
              <p>Rekening bank dan catatan pembayaran untuk pelanggan.</p>
            </div>
          </div>
          <div className="panel__body">
            <div className="form-section">
              <div className="form-grid form-grid--2">
                <Field id="bank_name" label="Nama bank utama" value={s("bank_name")} />
                <Field id="bank_number" label="Nomor rekening utama" value={s("bank_number")} />
                <Field id="bank_holder" label="Nama pemilik rekening" value={s("bank_holder")} />
                <Field id="invoice_prefix" label="Prefix kode invoice" value={s("invoice_prefix")} />
                <Field id="bank2_name" label="Nama bank alternatif" value={s("bank2_name")} />
                <Field id="bank2_number" label="Nomor rekening alternatif" value={s("bank2_number")} />
                <Field id="bank2_holder" label="Pemilik rekening alternatif" value={s("bank2_holder")} />
                <Field id="tracking_prefix" label="Prefix resi paket" value={s("tracking_prefix")} />
                <Field
                  id="payment_note"
                  label="Catatan pembayaran"
                  type="textarea"
                  value={s("payment_note")}
                  full
                />
                <Field
                  id="booking_terms"
                  label="Syarat &amp; ketentuan pemesanan"
                  type="textarea"
                  rows={4}
                  value={s("booking_terms")}
                  full
                />
              </div>
            </div>
          </div>
        </div>

        <div className="panel" style={{ marginTop: 20 }}>
          <div className="panel__head">
            <div>
              <h2>Sistem</h2>
              <p>Kontrol teknis dan mode perawatan.</p>
            </div>
          </div>
          <div className="panel__body">
            <div className="form-section">
              <div className="form-grid form-grid--2">
                <div className="field">
                  <label className="switch">
                    <input type="checkbox" name="maintenance" value="1" defaultChecked={s("maintenance") === "1"} />
                    <span className="switch__track" />
                    <span>Mode perawatan</span>
                  </label>
                  <span className="hint">
                    Saat aktif, pengunjung akan melihat halaman pemberitahuan. Dashboard admin tetap
                    dapat diakses.
                  </span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div style={{ display: "flex", gap: 12, marginTop: 24 }}>
          <button className="btn btn--primary" type="submit">
            <Icon name="check" /> Simpan Pengaturan
          </button>
          <a className="btn btn--outline" href="/admin">
            Batal
          </a>
        </div>
      </form>
    </>
  );
}
