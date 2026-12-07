"use client";

import Icon from "@/components/Icon";

export default function ErrorPage({
  error,
  reset,
}: {
  error: Error & { digest?: string };
  reset: () => void;
}) {
  return (
    <section
      className="section"
      style={{ minHeight: "60vh", display: "grid", placeItems: "center" }}
    >
      <div className="container">
        <div
          className="surface"
          style={{ maxWidth: 640, margin: "0 auto", textAlign: "center", padding: "56px 32px" }}
        >
          <div
            style={{
              fontFamily: "var(--font-display)",
              fontSize: "clamp(4rem,12vw,6rem)",
              lineHeight: 1,
              color: "var(--navy)",
              fontWeight: 500,
              letterSpacing: "-.04em",
            }}
          >
            500
          </div>
          <h1 style={{ fontSize: "1.5rem", margin: "14px 0 10px" }}>Terjadi kesalahan</h1>
          <p
            className="text-muted"
            style={{ fontSize: ".92rem", maxWidth: 440, margin: "0 auto 26px" }}
          >
            Terjadi kesalahan saat memuat halaman. Silakan coba beberapa saat lagi.
          </p>
          <div style={{ display: "flex", gap: 10, justifyContent: "center", flexWrap: "wrap" }}>
            <button className="btn btn--primary" type="button" onClick={() => reset()}>
              Coba Lagi <Icon name="arrow-right" />
            </button>
            <a className="btn btn--outline" href="/">
              Kembali ke Beranda
            </a>
          </div>
        </div>
      </div>
    </section>
  );
}
