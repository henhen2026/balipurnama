import { redirect } from "next/navigation";
import Icon from "@/components/Icon";
import BookingForm from "@/components/BookingForm";
import { findSchedule, getBookedSeats } from "@/lib/data";
import { parseSeats, rupiah, tanggal, todayISO } from "@/lib/utils";

export const dynamic = "force-dynamic";

export default async function PassengerDataPage({
  searchParams,
}: {
  searchParams: Promise<Record<string, string | string[] | undefined>>;
}) {
  const params = await searchParams;
  const str = (key: string) =>
    Array.isArray(params[key]) ? String(params[key][0]) : String(params[key] || "");
  const scheduleId = Number(str("schedule_id") || 0);
  const date = str("date");
  const seats = parseSeats(str("seats"));

  const schedule = scheduleId ? await findSchedule(scheduleId) : null;
  if (!schedule || !/^\d{4}-\d{2}-\d{2}$/.test(date) || date < todayISO() || !seats.length) {
    redirect("/reservasi");
  }
  if (seats.length > 10) {
    redirect(
      `/reservasi/kursi?${new URLSearchParams({
        schedule_id: String(scheduleId),
        date,
        passengers: "1",
      })}`
    );
  }
  for (const seat of seats) {
    if (Number(seat) < 1 || Number(seat) > Number(schedule.capacity)) {
      redirect(
        `/reservasi/kursi?${new URLSearchParams({
          schedule_id: String(scheduleId),
          date,
          passengers: String(seats.length),
        })}`
      );
    }
  }
  const taken = await getBookedSeats(scheduleId, date);
  if (seats.some((seat) => taken.includes(seat))) {
    redirect(
      `/reservasi/kursi?${new URLSearchParams({
        schedule_id: String(scheduleId),
        date,
        passengers: String(seats.length),
      })}`
    );
  }

  const total = Number(schedule.price) * seats.length;

  return (
    <>
      <section className="page-hero">
        <div className="container">
          <nav className="breadcrumbs">
            <a href="/">Beranda</a>
            <Icon name="chevron-right" />
            <a href="/reservasi">Reservasi</a>
            <Icon name="chevron-right" />
            <span>Data Penumpang</span>
          </nav>
          <h1 className="page-hero__title">Data penumpang</h1>
          <p className="page-hero__sub">
            Lengkapi data dengan benar. Informasi penjemputan dan konfirmasi akan dikirim melalui
            WhatsApp.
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
            <span className="step is-done">
              <span className="step__dot">
                <Icon name="check" />
              </span>{" "}
              Pilih kursi
            </span>
            <span className="step__line" />
            <span className="step is-active">
              <span className="step__dot">3</span> Data penumpang
            </span>
            <span className="step__line" />
            <span className="step">
              <span className="step__dot">4</span> Selesai
            </span>
          </div>

          <div className="booking-layout">
            <div>
              <div className="surface">
                <div className="surface__head">
                  <div>
                    <h3>Informasi kontak &amp; penjemputan</h3>
                    <p className="text-muted" style={{ fontSize: ".78rem", margin: "4px 0 0" }}>
                      Kolom bertanda * wajib diisi.
                    </p>
                  </div>
                </div>
                <div className="surface__body">
                  <BookingForm
                    schedule={schedule}
                    date={date}
                    seats={seats}
                    total={total}
                    dateLabel={tanggal(date, true)}
                  />
                </div>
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
                      <strong>{tanggal(date, true)}</strong>
                    </div>
                    <div className="info-row">
                      <span>Kelas</span>
                      <strong>{schedule.class_name}</strong>
                    </div>
                    <div className="info-row">
                      <span>Armada</span>
                      <strong>{schedule.fleet_name}</strong>
                    </div>
                    <div className="info-row">
                      <span>Kursi</span>
                      <strong>{seats.join(", ")}</strong>
                    </div>
                    <div className="info-row">
                      <span>Harga / kursi</span>
                      <strong>{rupiah(schedule.price)}</strong>
                    </div>
                    <div className="info-row">
                      <span>Jumlah kursi</span>
                      <strong>{seats.length} kursi</strong>
                    </div>
                  </div>
                </div>
                <div className="summary-card__foot">
                  <div className="summary-total">
                    <span>Total pembayaran</span>
                    <strong>{rupiah(total)}</strong>
                  </div>
                  <p className="text-muted" style={{ fontSize: ".72rem", margin: "10px 0 0" }}>
                    Harga sudah termasuk makan, snack, dan biaya ferry.
                  </p>
                </div>
              </div>
              <div className="notice-box" style={{ fontSize: ".8rem" }}>
                Reservasi akan berstatus <strong>menunggu pembayaran</strong>. Selesaikan pembayaran
                dan unggah bukti transfer agar kursi Anda terkonfirmasi.
              </div>
            </aside>
          </div>
        </div>
      </section>
    </>
  );
}
