import { redirect } from "next/navigation";
import Icon from "@/components/Icon";
import Brand from "@/components/Brand";
import Flash from "@/components/Flash";
import { getSession } from "@/lib/auth";
import { loginAction } from "@/app/actions/admin";
import { getSettings } from "@/lib/settings";

export const dynamic = "force-dynamic";

export const metadata = {
  title: "Masuk Dashboard — Bali Purnama 99",
  robots: { index: false, follow: false },
};

export default async function AdminLoginPage({
  searchParams,
}: {
  searchParams: Promise<Record<string, string | string[] | undefined>>;
}) {
  const session = await getSession();
  if (session) redirect("/admin");

  const params = await searchParams;
  const next = Array.isArray(params.next) ? params.next[0] : params.next;
  const err = Array.isArray(params.err) ? params.err[0] : params.err;
  const settings = await getSettings();

  return (
    <div className="auth-split">
      <div className="auth-visual">
        <img src="/assets/images/sliders/hero-comfort.jpg" alt="Bali Purnama 99" />
        <a className="brand" href="/">
          <Brand tagline="Admin Panel" />
        </a>
        <div className="auth-visual__quote">
          <h2>Kelola perjalanan, satu dashboard.</h2>
          <p>
            Reservasi, pembayaran, pengiriman paket, pelanggan, dan konten website — semuanya dalam
            satu tempat.
          </p>
        </div>
        <div style={{ fontSize: ".8rem", color: "#8fa6b6" }}>
          © {new Date().getFullYear()} {settings.site_name}
        </div>
      </div>

      <div className="auth-panel">
        <div className="auth-card">
          <span className="badge badge--info" style={{ marginBottom: 16 }}>
            Area Admin
          </span>
          <h1>Selamat datang</h1>
          <p>Masuk untuk mengelola website dan operasional.</p>
          <Flash message={err} type="error" />
          <form action={loginAction}>
            {next ? <input type="hidden" name="next" value={next} /> : null}
            <div className="field">
              <label htmlFor="admin-email">Email</label>
              <input
                className="input"
                type="email"
                id="admin-email"
                name="email"
                required
                autoFocus
                autoComplete="username"
              />
            </div>
            <div className="field" style={{ marginTop: 16 }}>
              <label htmlFor="admin-password">Kata sandi</label>
              <div className="input-group">
                <Icon name="shield" />
                <input
                  className="input"
                  type="password"
                  id="admin-password"
                  name="password"
                  required
                  autoComplete="current-password"
                />
              </div>
            </div>
            <button className="btn btn--primary btn--block" type="submit">
              Masuk Dashboard <Icon name="arrow-right" />
            </button>
          </form>
          <a className="auth-back" href="/">
            <Icon name="chevron-left" /> Kembali ke website
          </a>
        </div>
      </div>
    </div>
  );
}
