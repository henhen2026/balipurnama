import Icon from "@/components/Icon";

export default function NotFound() {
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
            404
          </div>
          <h1 style={{ fontSize: "1.5rem", margin: "14px 0 10px" }}>Halaman tidak ditemukan</h1>
          <p
            className="text-muted"
            style={{ fontSize: ".92rem", maxWidth: 440, margin: "0 auto 26px" }}
          >
            Halaman yang Anda cari tidak tersedia atau telah dipindahkan.
          </p>
          <div style={{ display: "flex", gap: 10, justifyContent: "center", flexWrap: "wrap" }}>
            <a className="btn btn--primary" href="/">
              Kembali ke Beranda <Icon name="arrow-right" />
            </a>
            <a className="btn btn--outline" href="/kontak">
              Hubungi Kami
            </a>
          </div>
        </div>
      </div>
    </section>
  );
}
