import { redirect } from "next/navigation";
import Icon from "@/components/Icon";
import { findSchedule, getBookedSeats } from "@/lib/data";
import { rupiah, seatGroups, tanggal, todayISO } from "@/lib/utils";

export const dynamic = "force-dynamic";

export default async function SeatsPage({
  searchParams,
}: {
  searchParams: Promise<Record<string, string | string[] | undefined>>;
}) {
  const params = await searchParams;
  const str = (key: string) =>
    Array.isArray(params[key]) ? String(params[key][0]) : String(params[key] || "");
  const scheduleId = Number(str("schedule_id") || 0);
  const date = str("date");
  const passengers = Math.max(1, Math.min(10, Number(str("passengers") || 1) || 1));

  const schedule = scheduleId ? await findSchedule(scheduleId) : null;
  if (!schedule) redirect("/reservasi");
  if (!/^\d{4}-\d{2}-\d{2}$/.test(date) || date < todayISO()) redirect("/reservasi");

  const bookedSeats = await getBookedSeats(scheduleId, date);
  const remaining = Math.max(0, Number(schedule.capacity) - bookedSeats.length);
  if (passengers > remaining) {
    redirect(
      `/reservasi?${new URLSearchParams({
        origin: schedule.origin,
        destination: schedule.destination,
        date,
        class_id: String(schedule.class_id),
        passengers: String(passengers),
      })}`
    );
  }

  const groups = seatGroups(String(schedule.layout), Number(schedule.capacity));
  const bookedLookup = new Set(bookedSeats.map(String));
  const baseUrl = `/reservasi/data?${new URLSearchParams({
    schedule_id: String(schedule.id),
    date,
    passengers: String(passengers),
  })}`;
  const backUrl = `/reservasi?${new URLSearchParams({
    origin: schedule.origin,
    destination: schedule.destination,
    date,
    passengers: String(passengers),
    class_id: String(schedule.class_id),
  })}`;

  const renderSeat = (seat: string) => {
    const isBooked = bookedLookup.has(seat);
    return (
      <button
        key={seat}
        className={`seat ${isBooked ? "is-booked" : ""}`}
        type="button"
        data-seat={seat}
        disabled={isBooked}
        aria-disabled={isBooked ? "true" : undefined}
        aria-pressed={isBooked ? undefined : "false"}
        aria-label={`Kursi ${seat}${isBooked ? " sudah terisi" : ""}`}
      >
        {seat}
      </button>
    );
  };

  return (
    <>
      <section className="page-hero">
        <div className="container">
          <nav className="breadcrumbs">
            <a href="/">Beranda</a>
            <Icon name="chevron-right" />
            <a href="/reservasi">Reservasi</a>
            <Icon name="chevron-right" />
            <span>Pilih Kursi</span>
          </nav>
          <h1 className="page-hero__title">Pilih kursi Anda</h1>
          <p className="page-hero__sub">
            Pilih {passengers} kursi pada denah di bawah. Kursi yang sudah terisi tidak dapat
            dipilih.
          </p>
        </div>
      </section>

      <section className="section" style={{ paddingTop: 44 }}>
        <div className="container">
          <div className="steps">
            <span className="step is-done">
              <span className="step__dot">
                <Icon name="check" />
              </span>{" "}
              Pilih jadwal
            </span>
            <span className="step__line" />
            <span className="step is-active">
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

          <div className="seat-layout">
            <div>
              <div className="surface" style={{ marginBottom: 20 }}>
                <div
                  className="surface__body"
                  style={{
                    display: "flex",
                    alignItems: "center",
                    justifyContent: "space-between",
                    gap: 16,
                    flexWrap: "wrap",
                  }}
                >
                  <div>
                    <strong style={{ fontSize: "1rem", color: "var(--navy)" }}>
                      {schedule.origin} → {schedule.destination}
                    </strong>
                    <div className="text-muted" style={{ fontSize: ".82rem", marginTop: 3 }}>
                      {tanggal(date, true)} · {String(schedule.departure_time).slice(0, 5)} ·{" "}
                      {schedule.class_name}
                    </div>
                  </div>
                  <div style={{ textAlign: "right" }}>
                    <span className="badge badge--info">{schedule.fleet_name}</span>
                    <div className="text-muted" style={{ fontSize: ".76rem", marginTop: 4 }}>
                      {schedule.plate_number} · {schedule.capacity} kursi
                    </div>
                  </div>
                </div>
              </div>

              <div
                className="bus"
                data-seat-map
                data-required={passengers}
                data-price={Number(schedule.price)}
                data-schedule={schedule.id}
                data-date={date}
              >
                <div className="bus__front">
                  <span className="bus__driver">
                    <Icon name="user" /> Driver
                  </span>
                  <span className="bus__door">Pintu</span>
                  <span className="bus__wheel">
                    <Icon name="settings" />
                  </span>
                </div>
                <div className="bus__rows">
                  {groups.map((group, index) => (
                    <div className="bus__row" key={index}>
                      <div className="bus__side">{group.left.map(renderSeat)}</div>
                      <span className="bus__aisle" />
                      <div className="bus__side">{group.right.map(renderSeat)}</div>
                    </div>
                  ))}
                </div>
                <div className="seat-legend">
                  <span>
                    <i /> Tersedia
                  </span>
                  <span>
                    <i className="is-selected" /> Dipilih
                  </span>
                  <span>
                    <i className="is-booked" /> Terisi
                  </span>
                </div>
                <p className="selection-note" id="seatNote">
                  Pilih <strong>{passengers}</strong> kursi untuk melanjutkan.
                </p>
              </div>
            </div>

            <aside className="booking-sidebar">
              <div className="summary-card">
                <div className="summary-card__head">
                  <h3>Ringkasan perjalanan</h3>
                </div>
                <div className="summary-card__body">
                  <div className="summary-route">
                    <span className="summary-route__dot" />
                    <div>
                      <strong>{schedule.origin}</strong>
                      <small>Berangkat {String(schedule.departure_time).slice(0, 5)}</small>
                    </div>
                    <span className="summary-route__line" />
                    <span className="summary-route__dot" />
                    <div style={{ textAlign: "right" }}>
                      <strong>{schedule.destination}</strong>
                      <small>
                        {schedule.arrival_time
                          ? `Tiba ± ${String(schedule.arrival_time).slice(0, 5)}`
                          : "Estimasi menyusul"}
                      </small>
                    </div>
                  </div>
                  <div className="info-list">
                    <div className="info-row">
                      <span>Tanggal</span>
                      <strong>{tanggal(date)}</strong>
                    </div>
                    <div className="info-row">
                      <span>Kelas</span>
                      <strong>{schedule.class_name}</strong>
                    </div>
                    <div className="info-row">
                      <span>Kursi dipilih</span>
                      <strong id="selectedSeats">Belum dipilih</strong>
                    </div>
                    <div className="info-row">
                      <span>Jumlah</span>
                      <strong>
                        <span id="seatCount">0</span> kursi
                      </strong>
                    </div>
                    <div className="info-row">
                      <span>Harga / kursi</span>
                      <strong>{rupiah(schedule.price)}</strong>
                    </div>
                  </div>
                </div>
                <div className="summary-card__foot">
                  <div className="summary-total">
                    <span>Total sementara</span>
                    <strong id="summaryTotal">Rp 0</strong>
                  </div>
                </div>
              </div>

              <div className="summary-card">
                <div className="summary-card__body">
                  <a
                    className="btn btn--primary btn--block is-disabled"
                    id="continueBooking"
                    href="#"
                    data-base={baseUrl}
                    aria-disabled="true"
                    style={{ opacity: 0.6 }}
                  >
                    Lanjut Isi Data <Icon name="arrow-right" />
                  </a>
                  <a
                    className="btn btn--outline btn--block"
                    href={backUrl}
                    style={{ marginTop: 10 }}
                  >
                    <Icon name="chevron-left" /> Ubah Jadwal
                  </a>
                </div>
              </div>
            </aside>
          </div>
        </div>
      </section>
    </>
  );
}
