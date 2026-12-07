import Icon from "@/components/Icon";
import StatusBadge from "@/components/StatusBadge";
import Flash from "@/components/Flash";
import { requireAdmin } from "@/lib/auth";
import { one } from "@/lib/db";
import { passwordAction, profileAction } from "@/app/actions/admin";
import { tanggalWaktu } from "@/lib/utils";

export const dynamic = "force-dynamic";

export default async function AdminProfilePage({
  searchParams,
}: {
  searchParams: Promise<Record<string, string | string[] | undefined>>;
}) {
  const session = await requireAdmin();
  const sp = await searchParams;
  const get = (key: string) => String((Array.isArray(sp[key]) ? (sp[key] as string[])[0] : sp[key]) || "");
  const user = await one<any>("SELECT * FROM admins WHERE id = $1", [session.id]);
  if (!user) return null;

  return (
    <>
      <Flash message={get("ok")} type="success" />
      <Flash message={get("err")} type="error" />

      <div className="page-head">
        <div>
          <h1>Profil Saya</h1>
          <p>Perbarui informasi akun dan kata sandi Anda.</p>
        </div>
      </div>

      <div className="detail-grid">
        <div>
          <form className="admin-form" action={profileAction}>
            <div className="panel">
              <div className="panel__head">
                <div>
                  <h2>Informasi Akun</h2>
                  <p>Nama dan email yang digunakan untuk masuk.</p>
                </div>
              </div>
              <div className="panel__body">
                <div className="form-grid form-grid--2">
                  <div className="field">
                    <label htmlFor="name">Nama lengkap</label>
                    <input className="input" type="text" id="name" name="name" defaultValue={user.name} required />
                  </div>
                  <div className="field">
                    <label htmlFor="email">Email</label>
                    <input
                      className="input"
                      type="email"
                      id="email"
                      name="email"
                      defaultValue={user.email}
                      required
                    />
                  </div>
                </div>
                <div style={{ display: "flex", gap: 12, marginTop: 20 }}>
                  <button className="btn btn--primary" type="submit">
                    <Icon name="check" /> Simpan Profil
                  </button>
                </div>
              </div>
            </div>
          </form>

          <form className="admin-form" action={passwordAction} style={{ marginTop: 20 }}>
            <div className="panel">
              <div className="panel__head">
                <div>
                  <h2>Ganti Kata Sandi</h2>
                  <p>Gunakan minimal 8 karakter yang sulit ditebak.</p>
                </div>
              </div>
              <div className="panel__body">
                <div className="form-grid">
                  <div className="field">
                    <label htmlFor="current_password">Kata sandi saat ini</label>
                    <input
                      className="input"
                      type="password"
                      id="current_password"
                      name="current_password"
                      autoComplete="current-password"
                      required
                    />
                  </div>
                  <div className="form-grid form-grid--2">
                    <div className="field">
                      <label htmlFor="password">Kata sandi baru</label>
                      <input
                        className="input"
                        type="password"
                        id="password"
                        name="password"
                        autoComplete="new-password"
                        minLength={8}
                        required
                      />
                    </div>
                    <div className="field">
                      <label htmlFor="password_confirmation">Ulangi kata sandi baru</label>
                      <input
                        className="input"
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        autoComplete="new-password"
                        minLength={8}
                        required
                      />
                    </div>
                  </div>
                </div>
                <div style={{ display: "flex", gap: 12, marginTop: 20 }}>
                  <button className="btn btn--primary" type="submit">
                    <Icon name="shield" /> Perbarui Kata Sandi
                  </button>
                </div>
              </div>
            </div>
          </form>
        </div>

        <div>
          <div className="panel">
            <div className="panel__head">
              <h2>Ringkasan Akun</h2>
            </div>
            <div className="panel__body">
              <div className="detail-list">
                <div className="detail-row">
                  <span>Nama</span>
                  <strong>{user.name}</strong>
                </div>
                <div className="detail-row">
                  <span>Email</span>
                  <strong>{user.email}</strong>
                </div>
                <div className="detail-row">
                  <span>Peran</span>
                  <strong>{String(user.role).charAt(0).toUpperCase() + String(user.role).slice(1)}</strong>
                </div>
                <div className="detail-row">
                  <span>Status</span>
                  <strong>
                    <StatusBadge status={user.is_active ? "active" : "inactive"} />
                  </strong>
                </div>
                <div className="detail-row">
                  <span>Login terakhir</span>
                  <strong>{tanggalWaktu(user.last_login_at)}</strong>
                </div>
              </div>
            </div>
          </div>

          <div className="panel">
            <div className="panel__head">
              <h2>Keamanan</h2>
            </div>
            <div className="panel__body">
              <div className="notice-box">
                Jangan bagikan kata sandi kepada siapa pun. Jika mencurigai akses tidak sah, segera
                ganti kata sandi dan periksa log aktivitas.
              </div>
            </div>
          </div>
        </div>
      </div>
    </>
  );
}
