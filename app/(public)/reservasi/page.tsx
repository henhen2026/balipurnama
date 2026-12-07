import Icon from "@/components/Icon";
import { getActiveClasses, getDestinations, getOrigins, searchSchedules } from "@/lib/data";
import { rupiah, tanggal, todayISO, tomorrowISO, waLink } from "@/lib/utils";

export const dynamic = "force-dynamic";

function normalizeDate(value?: string): string {
  if (value && /^\d{4}-\d{2}-\d{2}$/.test(value) && !isNaN(new Date(value).getTime())) {
    return value < todayISO() ? tomorrowISO() : value;
  }
  return tomorrowISO();
}

export default async function ReservationPage({
  searchParams,
}: {
  searchParams: Promise<Record<string, string | string[] | undefined>>;
}) {
  const params = await searchParams;
  const str = (key: string) => (Array.isArray(params[key]) ? String(params[key][0]) : String(params[key] || ""));
  const origin = str("origin").trim();
  const destination = str("destination").trim();
  const classId = Number(str("class_id") || 0) || 0;
  const passengers = Math.max(1, Math.min(10, Number(str("passengers") || 1) || 1));
  const date = normalizeDate(str("date"));

  const [origins, destinations, classes] = await Promise.all([
    getOrigins(),
    getDestinations(),
    getActiveClasses(),
  ]);

  const searched = origin !== "" && destination !== "";
  const results = searched ? await searchSchedules(origin, destination, date, classId, passengers) : [];
  const availableCount = results.filter((r) => !r.sold_out).length;
  const wa = waLink("Halo Bali Purnama 99, saya ingin menanyakan jadwal travel.");

  const currentQuery = new URLSearchParams({
    origin,
    destination,
    date,
    passengers: String(passengers),
  });

  return (
    <>
      <section className="page-hero">
        <div className="container">
          <nav className="breadcrumbs">
            <a href="/">Beranda</a>
            <Icon name="chevron-right" />
            <span>Reservasi</span>
          </nav>
          <h1 className="page-hero__title">Pesan tiket travel</h1>
          <p className="page-hero__sub">
            Pilih rute, tanggal, dan kelas perjalanan. Kursi favorit Anda bisa dipilih pada langkah
            berikutnya.
          </p>
        </div>
      </section>

      <section className="section" style={{ paddingTop: 44 }}>
        <div className="container">
          <div className="steps">
            <span className="step is-active">
              <span className="step__dot">1</span> Pilih jadwal
            </span>
            <span className="step__line" />
            <span className="step">
              <span className="step__dot">2</span> Pilih kursi
            </span>
            <span className="step__line" />
            <span className="step">
              <span className="step__dot">3</span> Data penumpang
            </span>
            <span className="step__line" />
            <span className="step">
              <span className="step__dot">4</span> Selesai
            </span>
          </div>

          <div className="search-panel">
            <form action="/reservasi" method="get" className="search-panel__grid">
              <div className="field">
                <label htmlFor="book-origin">Dari</label>
                <select
                  className="select"
                  id="book-origin"
                  name="origin"
                  data-route-source
                  required
                  defaultValue={origin}
                >
                  <option value="">Pilih kota asal</option>
                  {origins.map((item) => (
                    <option key={item} value={item}>
                      {item}
                    </option>
                  ))}
                </select>
              </div>
              <div className="field">
                <label htmlFor="book-destination">Ke</label>
                <select
                  className="select"
                  id="book-destination"
                  name="destination"
                  required
                  defaultValue={destination}
                >
                  <option value="">Pilih kota tujuan</option>
                  {destinations.map((item) => (
                    <option key={item} value={item}>
                      {item}
                    </option>
                  ))}
                </select>
              </div>
              <div className="field">
                <label htmlFor="book-date">Tanggal berangkat</label>
                <input
                  className="input"
                  type="date"
                  id="book-date"
                  name="date"
                  min={todayISO()}
                  defaultValue={date || tomorrowISO()}
                  required
                />
              </div>
              <div className="field">
                <label htmlFor="book-passengers">Penumpang</label>
                <select
                  className="select"
                  id="book-passengers"
                  name="passengers"
                  defaultValue={String(passengers)}
                >
                  {Array.from({ length: 10 }, (_, i) => i + 1).map((i) => (
                    <option key={i} value={i}>
                      {i} orang
                    </option>
                  ))}
                </select>
              </div>
              <button className="btn btn--primary" type="submit">
                <Icon name="search" /> Cari
              </button>
              {classId > 0 ? <input type="hidden" name="class_id" value={classId} /> : null}
            </form>
            {classes.length ? (
              <div className="filter-pills" style={{ margin: "16px 0 0" }}>
                <a
                  className={`filter-pill ${classId === 0 ? "is-active" : ""}`}
                  href={`/reservasi?${currentQuery}`}
                >
                  Semua kelas
                </a>
                {classes.map((cls: any) => {
                  const query = new URLSearchParams(currentQuery);
                  query.set("class_id", String(cls.id));
                  return (
                    <a
                      key={cls.id}
                      className={`filter-pill ${classId === Number(cls.id) ? "is-active" : ""}`}
                      href={`/reservasi?${query}`}
                    >
                      {cls.name}
                    </a>
                  );
                })}
              </div>
            ) : null}
          </div>

          {searched ? (
            <>
              <div className="results-head">
                <div>
                  <h2>
                    {origin} → {destination}
                  </h2>
                  <p>
                    {tanggal(date, true)} · {passengers} penumpang · {availableCount} jadwal tersedia
                  </p>
                </div>
                <a className="link-arrow" href="/rute">
                  Lihat semua rute <Icon name="arrow-right" />
                </a>
              </div>

              {!results.length ? (
                <div className="surface">
                  <div className="empty-state">
                    <Icon name="calendar" />
                    <h3>Tidak ada jadwal untuk rute ini</h3>
                    <p>
                      Belum ada jadwal aktif untuk rute dan tanggal yang dipilih. Silakan coba
                      tanggal lain atau hubungi tim kami untuk bantuan.
                    </p>
                    <div
                      style={{
                        display: "flex",
                        gap: 10,
                        justifyContent: "center",
                        flexWrap: "wrap",
                        marginTop: 16,
                      }}
                    >
                      <a className="btn btn--outline btn--sm" href="/reservasi">
                        Ubah Pencarian
                      </a>
                      <a
                        className="btn btn--primary btn--sm"
                        href={wa}
                        target="_blank"
                        rel="noopener"
                      >
                        <Icon name="whatsapp" /> Tanya Jadwal
                      </a>
                    </div>
                  </div>
                </div>
              ) : (
                <div className="schedule-list">
                  {results.map((schedule, index) => (
                    <article
                      className={`schedule-card ${!schedule.enough ? "is-disabled" : ""}`}
                      data-reveal={(index % 3) + 1}
                      key={schedule.id}
                    >
                      <div className="schedule-card__time">
                        <strong>{String(schedule.departure_time).slice(0, 5)}</strong>
                        <span>Berangkat</span>
                        {schedule.arrival_time ? (
                          <div style={{ marginTop: 8, fontSize: ".78rem", color: "var(--muted)" }}>
                            Tiba ± {String(schedule.arrival_time).slice(0, 5)}
                          </div>
                        ) : null}
                      </div>
                      <div className="schedule-card__body">
                        <div className="schedule-card__route">
                          <Icon name="map-pin" /> {schedule.origin}{" "}
                          <span style={{ color: "var(--muted-2)", fontWeight: 500 }}>→</span>{" "}
                          {schedule.destination}
                        </div>
                        <div style={{ fontSize: ".82rem", color: "var(--muted)" }}>
                          {schedule.class_name} · {schedule.fleet_name} ({schedule.plate_number})
                        </div>
                        <div className="schedule-card__meta">
                          <span>
                            <Icon name="clock" /> ±{" "}
                            {Math.round(Number(schedule.duration_minutes) / 60)} jam
                          </span>
                          <span>
                            <Icon name="route" /> {schedule.distance_km} km
                          </span>
                          <span>
                            <Icon name="users" /> {schedule.capacity} kursi
                          </span>
                          {schedule.sold_out ? (
                            <span className="low">
                              <Icon name="alert" /> Kursi habis
                            </span>
                          ) : !schedule.enough ? (
                            <span className="low">
                              <Icon name="alert" /> Sisa {schedule.remaining} kursi
                            </span>
                          ) : (
                            <span>
                              <Icon name="check" /> Sisa {schedule.remaining} kursi
                            </span>
                          )}
                        </div>
                      </div>
                      <div className="schedule-card__action">
                        <div className="schedule-card__price">
                          <strong>{rupiah(schedule.price)}</strong>
                          <span>/kursi</span>
                        </div>
                        {schedule.enough ? (
                          <a
                            className="btn btn--primary btn--sm"
                            href={`/reservasi/kursi?${new URLSearchParams({
                              schedule_id: String(schedule.id),
                              date,
                              passengers: String(passengers),
                            })}`}
                          >
                            Pilih Kursi <Icon name="arrow-right" />
                          </a>
                        ) : (
                          <button
                            className="btn btn--outline btn--sm"
                            type="button"
                            disabled
                            style={{ opacity: 0.6, cursor: "not-allowed" }}
                          >
                            Tidak tersedia
                          </button>
                        )}
                      </div>
                    </article>
                  ))}
                </div>
              )}
            </>
          ) : (
            <div className="grid grid--3" style={{ marginTop: 8 }}>
              <div className="surface" style={{ padding: 24 }} data-reveal>
                <span
                  style={{
                    width: 42,
                    height: 42,
                    borderRadius: 11,
                    background: "var(--teal-soft)",
                    color: "var(--teal)",
                    display: "grid",
                    placeItems: "center",
                    marginBottom: 14,
                  }}
                >
                  <Icon name="search" />
                </span>
                <h3 style={{ fontSize: "1rem" }}>1. Cari jadwal</h3>
                <p className="text-muted" style={{ fontSize: ".85rem", margin: 0 }}>
                  Pilih kota asal, tujuan, dan tanggal keberangkatan Anda.
                </p>
              </div>
              <div className="surface" style={{ padding: 24 }} data-reveal="2">
                <span
                  style={{
                    width: 42,
                    height: 42,
                    borderRadius: 11,
                    background: "var(--gold-soft)",
                    color: "var(--gold-dark)",
                    display: "grid",
                    placeItems: "center",
                    marginBottom: 14,
                  }}
                >
                  <Icon name="ticket" />
                </span>
                <h3 style={{ fontSize: "1rem" }}>2. Pilih kursi</h3>
                <p className="text-muted" style={{ fontSize: ".85rem", margin: 0 }}>
                  Tentukan nomor kursi favorit Anda pada denah kendaraan.
                </p>
              </div>
              <div className="surface" style={{ padding: 24 }} data-reveal="3">
                <span
                  style={{
                    width: 42,
                    height: 42,
                    borderRadius: 11,
                    background: "var(--info-soft)",
                    color: "var(--info)",
                    display: "grid",
                    placeItems: "center",
                    marginBottom: 14,
                  }}
                >
                  <Icon name="check" />
                </span>
                <h3 style={{ fontSize: "1rem" }}>3. Konfirmasi</h3>
                <p className="text-muted" style={{ fontSize: ".85rem", margin: 0 }}>
                  Lengkapi data penumpang dan selesaikan pembayaran.
                </p>
              </div>
            </div>
          )}
        </div>
      </section>
    </>
  );
}
