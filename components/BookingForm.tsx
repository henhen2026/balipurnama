"use client";

import { useActionState } from "react";
import Icon from "./Icon";
import { bookingAction, type ActionState } from "@/app/actions/public";
import { rupiah } from "@/lib/utils";

const initial: ActionState = {};

interface Props {
  schedule: any;
  date: string;
  seats: string[];
  total: number;
  dateLabel: string;
}

export default function BookingForm({ schedule, date, seats, total, dateLabel }: Props) {
  const [state, formAction, pending] = useActionState(bookingAction, initial);
  const values = state.values || {};
  const errors = state.errors || {};
  const seatList = seats.join(", ");

  return (
    <form action={formAction} className="form-grid" id="bookingForm">
      <input type="hidden" name="schedule_id" value={schedule.id} />
      <input type="hidden" name="travel_date" value={date} />
      <input type="hidden" name="seats" value={seats.join(",")} />

      {errors.form ? (
        <div className="alert alert--error">
          <Icon name="alert" /> {errors.form}
        </div>
      ) : null}

      <div className="form-section">
        <h3>Data penumpang utama</h3>
        <p>Nama sesuai identitas yang akan digunakan saat perjalanan.</p>
        <div className="form-grid">
          <div className={`field ${errors.passenger_name ? "has-error" : ""}`}>
            <label htmlFor="passenger-name">Nama lengkap *</label>
            <input
              className="input"
              type="text"
              id="passenger-name"
              name="passenger_name"
              defaultValue={values.passenger_name || ""}
              required
              maxLength={120}
              autoComplete="name"
            />
            {errors.passenger_name ? (
              <span className="field-error">{errors.passenger_name}</span>
            ) : null}
          </div>
          <div className="form-grid form-grid--2">
            <div className={`field ${errors.passenger_phone ? "has-error" : ""}`}>
              <label htmlFor="passenger-phone">Nomor WhatsApp *</label>
              <input
                className="input"
                type="tel"
                id="passenger-phone"
                name="passenger_phone"
                defaultValue={values.passenger_phone || ""}
                required
                maxLength={30}
                autoComplete="tel"
                placeholder="08xxxxxxxxxx"
              />
              {errors.passenger_phone ? (
                <span className="field-error">{errors.passenger_phone}</span>
              ) : null}
            </div>
            <div className={`field ${errors.passenger_email ? "has-error" : ""}`}>
              <label htmlFor="passenger-email">Email (opsional)</label>
              <input
                className="input"
                type="email"
                id="passenger-email"
                name="passenger_email"
                defaultValue={values.passenger_email || ""}
                maxLength={160}
                autoComplete="email"
              />
              {errors.passenger_email ? (
                <span className="field-error">{errors.passenger_email}</span>
              ) : null}
            </div>
          </div>
        </div>
      </div>

      <div className="form-section">
        <h3>Alamat penjemputan &amp; pengantaran</h3>
        <p>Sebutkan alamat selengkap mungkin beserta patokan agar kru mudah menemukan lokasi.</p>
        <div className="form-grid">
          <div className={`field ${errors.pickup_address ? "has-error" : ""}`}>
            <label htmlFor="pickup-address">Alamat penjemputan *</label>
            <textarea
              className="textarea"
              id="pickup-address"
              name="pickup_address"
              rows={3}
              required
              maxLength={400}
              defaultValue={values.pickup_address || ""}
            />
            {errors.pickup_address ? (
              <span className="field-error">{errors.pickup_address}</span>
            ) : null}
          </div>
          <div className={`field ${errors.dropoff_address ? "has-error" : ""}`}>
            <label htmlFor="dropoff-address">Alamat pengantaran *</label>
            <textarea
              className="textarea"
              id="dropoff-address"
              name="dropoff_address"
              rows={3}
              required
              maxLength={400}
              defaultValue={values.dropoff_address || ""}
            />
            {errors.dropoff_address ? (
              <span className="field-error">{errors.dropoff_address}</span>
            ) : null}
          </div>
          <div className="field">
            <label htmlFor="booking-notes">Catatan tambahan</label>
            <textarea
              className="textarea"
              id="booking-notes"
              name="notes"
              rows={2}
              maxLength={500}
              placeholder="Contoh: membawa anak kecil, kursi roda, atau permintaan khusus."
              defaultValue={values.notes || ""}
            />
          </div>
        </div>
      </div>

      <div className="form-section">
        <label className={`checkbox ${errors.agree ? "has-error" : ""}`}>
          <input
            type="checkbox"
            name="agree"
            value="1"
            required
            defaultChecked={Boolean(values.agree)}
          />
          <span>
            Saya telah membaca dan menyetujui{" "}
            <a
              href="/syarat-ketentuan"
              target="_blank"
              rel="noopener"
              style={{ color: "var(--teal)", fontWeight: 700 }}
            >
              syarat &amp; ketentuan
            </a>{" "}
            serta kebijakan pembatalan Bali Purnama 99. Data yang saya isi benar dan dapat
            dipertanggungjawabkan.
          </span>
        </label>
        {errors.agree ? <span className="field-error">{errors.agree}</span> : null}
      </div>

      <div className="form-actions">
        <button className="btn btn--primary btn--lg" type="submit" disabled={pending}>
          {pending ? "Memproses…" : "Buat Reservasi"} <Icon name="arrow-right" />
        </button>
        <a
          className="btn btn--outline"
          href={`/reservasi/kursi?${new URLSearchParams({
            schedule_id: String(schedule.id),
            date,
            passengers: String(seats.length),
          })}`}
        >
          <Icon name="chevron-left" /> Ubah Kursi
        </a>
      </div>
    </form>
  );
}
