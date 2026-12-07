import Icon from "@/components/Icon";
import { getRoutesWithTariffs } from "@/lib/data";
import { rupiah, tomorrowISO } from "@/lib/utils";

export const dynamic = "force-dynamic";

export default async function RoutesPage() {
  const { routes, tariffsByRoute, scheduleMap } = await getRoutesWithTariffs();
  const tomorrow = tomorrowISO();

  return (
    <>
      <section className="page-hero">
        <div className="container">
          <nav className="breadcrumbs">
            <a href="/">Beranda</a>
            <Icon name="chevron-right" />
            <span>Rute</span>
          </nav>
          <h1 className="page-hero__title">Rute &amp; jadwal perjalanan</h1>
          <p className="page-hero__sub">
            Pilih rute, kelas, dan jadwal yang paling sesuai. Semua harga sudah termasuk makan
            malam, snack box, dan biaya penyeberangan ferry.
          </p>
        </div>
      </section>

      <section className="section">
        <div className="container">
          <div className="section-head" data-reveal>
            <span className="eyebrow">Rute Aktif</span>
            <h2>Terhubung langsung, tanpa repot.</h2>
            <p>
              Penjemputan dilakukan di alamat Anda. Daftar area di halaman reservasi hanya patokan
              waktu, bukan titik naik wajib.
            </p>
          </div>

          <div style={{ display: "flex", flexDirection: "column", gap: 24 }}>
            {routes.map((route, index) => {
              const tariffs = tariffsByRoute[route.id] ?? [];
              const times = scheduleMap[route.id] ?? [];
              return (
                <article className="surface" data-reveal={(index % 3) + 1} key={route.id}>
                  <div
                    style={{
                      padding: "24px 26px",
                      borderBottom: "1px solid var(--line)",
                      display: "flex",
                      alignItems: "flex-start",
                      justifyContent: "space-between",
                      gap: 20,
                      flexWrap: "wrap",
                    }}
                  >
                    <div>
                      <div
                        className="route-card__route"
                        style={{ fontSize: "1.2rem", marginBottom: 6 }}
                      >
                        <Icon name="map-pin" /> {route.origin}{" "}
                        <span style={{ color: "var(--muted-2)", fontWeight: 500 }}>→</span>{" "}
                        {route.destination}
                      </div>
                      <div className="route-card__meta">
                        <span>
                          <Icon name="clock" /> ± {Math.round(Number(route.duration_minutes) / 60)} jam
                        </span>
                        <span>
                          <Icon name="route" /> {route.distance_km} km
                        </span>
                        <span>
                          <Icon name="calendar" /> {times.length} jadwal tersedia
                        </span>
                      </div>
                      {route.description ? (
                        <p
                          className="text-muted"
                          style={{ fontSize: ".88rem", margin: "12px 0 0", maxWidth: 620 }}
                        >
                          {route.description}
                        </p>
                      ) : null}
                    </div>
                    <a
                      className="btn btn--primary btn--sm"
                      href={`/reservasi?${new URLSearchParams({
                        origin: route.origin,
                        destination: route.destination,
                        date: tomorrow,
                      })}`}
                    >
                      Cari jadwal <Icon name="arrow-right" />
                    </a>
                  </div>
                  <div className="surface__body">
                    <div className="grid grid--2" style={{ gap: 16 }}>
                      {tariffs.map((tariff: any) => {
                        const facilities = String(tariff.facilities || "")
                          .split(",")
                          .map((f: string) => f.trim())
                          .filter(Boolean);
                        return (
                          <div
                            key={tariff.id}
                            style={{
                              border: "1px solid var(--line)",
                              borderRadius: "var(--radius-sm)",
                              padding: 18,
                              background: "#fbfcfd",
                            }}
                          >
                            <div
                              style={{
                                display: "flex",
                                alignItems: "flex-start",
                                justifyContent: "space-between",
                                gap: 14,
                                flexWrap: "wrap",
                              }}
                            >
                              <div>
                                <span className="badge badge--info">{tariff.class_name}</span>
                                <div
                                  style={{
                                    fontSize: "1.35rem",
                                    fontWeight: 800,
                                    color: "var(--navy)",
                                    marginTop: 10,
                                    letterSpacing: "-.02em",
                                  }}
                                >
                                  {rupiah(tariff.price)}{" "}
                                  <span
                                    style={{
                                      fontSize: ".74rem",
                                      color: "var(--muted-2)",
                                      fontWeight: 500,
                                    }}
                                  >
                                    /kursi
                                  </span>
                                </div>
                              </div>
                              <a
                                className="btn btn--outline btn--sm"
                                href={`/reservasi?${new URLSearchParams({
                                  origin: route.origin,
                                  destination: route.destination,
                                  class_id: String(tariff.class_id),
                                  date: tomorrow,
                                })}`}
                              >
                                Pesan
                              </a>
                            </div>
                            <div style={{ display: "flex", flexWrap: "wrap", gap: 6, marginTop: 12 }}>
                              {facilities.map((facility: string) => (
                                <span
                                  key={facility}
                                  style={{
                                    fontSize: ".7rem",
                                    color: "#547083",
                                    background: "#eef3f5",
                                    borderRadius: 5,
                                    padding: "3px 8px",
                                  }}
                                >
                                  {facility}
                                </span>
                              ))}
                            </div>
                            {times.length ? (
                              <div
                                style={{
                                  marginTop: 12,
                                  paddingTop: 12,
                                  borderTop: "1px dashed var(--line)",
                                  fontSize: ".74rem",
                                  color: "var(--muted)",
                                }}
                              >
                                <strong style={{ color: "var(--navy)" }}>Jam berangkat:</strong>{" "}
                                {times.join(" · ")}
                              </div>
                            ) : null}
                          </div>
                        );
                      })}
                    </div>
                  </div>
                </article>
              );
            })}
          </div>
        </div>
      </section>

      <section className="section section--cream">
        <div className="container">
          <div className="grid grid--3">
            <div className="surface" style={{ padding: 26 }} data-reveal>
              <span
                style={{
                  width: 44,
                  height: 44,
                  borderRadius: 12,
                  background: "var(--teal-soft)",
                  color: "var(--teal)",
                  display: "grid",
                  placeItems: "center",
                  marginBottom: 16,
                }}
              >
                <Icon name="map-pin" />
              </span>
              <h3 style={{ fontSize: "1.05rem" }}>Door to door</h3>
              <p className="text-muted" style={{ fontSize: ".87rem", margin: 0 }}>
                Dijemput dan diantar langsung di alamat Anda, tanpa perlu ke terminal.
              </p>
            </div>
            <div className="surface" style={{ padding: 26 }} data-reveal="2">
              <span
                style={{
                  width: 44,
                  height: 44,
                  borderRadius: 12,
                  background: "var(--gold-soft)",
                  color: "var(--gold-dark)",
                  display: "grid",
                  placeItems: "center",
                  marginBottom: 16,
                }}
              >
                <Icon name="clock" />
              </span>
              <h3 style={{ fontSize: "1.05rem" }}>Jadwal malam</h3>
              <p className="text-muted" style={{ fontSize: ".87rem", margin: 0 }}>
                Berangkat sore–malam agar Anda tiba di tujuan dengan waktu yang efisien.
              </p>
            </div>
            <div className="surface" style={{ padding: 26 }} data-reveal="3">
              <span
                style={{
                  width: 44,
                  height: 44,
                  borderRadius: 12,
                  background: "var(--info-soft)",
                  color: "var(--info)",
                  display: "grid",
                  placeItems: "center",
                  marginBottom: 16,
                }}
              >
                <Icon name="shield" />
              </span>
              <h3 style={{ fontSize: "1.05rem" }}>Aman &amp; berizin</h3>
              <p className="text-muted" style={{ fontSize: ".87rem", margin: 0 }}>
                Armada memiliki izin trayek AJAP, KPS, dan asuransi penumpang.
              </p>
            </div>
          </div>
        </div>
      </section>
    </>
  );
}
