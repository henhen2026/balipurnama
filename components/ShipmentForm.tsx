"use client";

import { useActionState } from "react";
import Icon from "./Icon";
import { shipmentAction, type ActionState } from "@/app/actions/public";

const initial: ActionState = {};

interface Props {
  routes: any[];
}

export default function ShipmentForm({ routes }: Props) {
  const [state, formAction, pending] = useActionState(shipmentAction, initial);
  const values = state.values || {};
  const errors = state.errors || {};

  return (
    <form action={formAction} className="form-grid" data-quote-form>
      {errors.form ? (
        <div className="alert alert--error">
          <Icon name="alert" /> {errors.form}
        </div>
      ) : null}

      <div className="form-section">
        <h3 style={{ fontSize: ".9rem" }}>Rute &amp; layanan</h3>
        <div className="form-grid">
          <div className={`field ${errors.route_id ? "has-error" : ""}`}>
            <label htmlFor="pkg-route">Rute pengiriman *</label>
            <select
              className="select"
              id="pkg-route"
              name="route_id"
              required
              defaultValue={values.route_id || ""}
            >
              <option value="">Pilih rute</option>
              {routes.map((route) => (
                <option
                  key={route.id}
                  value={route.id}
                  data-base={route.base_price}
                  data-per-kg={route.price_per_kg}
                  data-min-weight={route.min_weight || 1}
                  data-days={route.estimated_days}
                >
                  {route.origin} → {route.destination}
                </option>
              ))}
            </select>
            {errors.route_id ? <span className="field-error">{errors.route_id}</span> : null}
          </div>
          <div className="form-grid form-grid--2">
            <div className={`field ${errors.weight_kg ? "has-error" : ""}`}>
              <label htmlFor="pkg-weight">Berat paket (kg) *</label>
              <input
                className="input"
                type="number"
                id="pkg-weight"
                name="weight_kg"
                defaultValue={values.weight_kg || "1"}
                min={0.1}
                max={100}
                step={0.1}
                required
              />
              {errors.weight_kg ? <span className="field-error">{errors.weight_kg}</span> : null}
            </div>
            <div className={`field ${errors.service ? "has-error" : ""}`}>
              <label htmlFor="pkg-service">Layanan *</label>
              <select
                className="select"
                id="pkg-service"
                name="service"
                required
                defaultValue={values.service || "reguler"}
              >
                <option value="reguler">Reguler</option>
                <option value="express">Express (+50%)</option>
              </select>
              {errors.service ? <span className="field-error">{errors.service}</span> : null}
            </div>
          </div>
        </div>
        <div className="quote-box">
          <div
            style={{
              display: "flex",
              alignItems: "flex-end",
              justifyContent: "space-between",
              gap: 12,
              flexWrap: "wrap",
            }}
          >
            <div>
              <small>Estimasi biaya</small>
              <strong id="quotePrice">Rp 0</strong>
            </div>
            <div style={{ textAlign: "right" }}>
              <small>Estimasi tiba</small>
              <span id="quoteEta" style={{ fontSize: ".9rem", color: "#fff", display: "block" }}>
                —
              </span>
            </div>
          </div>
          <span id="quoteDetail" style={{ display: "block", marginTop: 8 }}>
            Pilih rute untuk melihat estimasi biaya.
          </span>
        </div>
      </div>

      <div className="form-section">
        <h3 style={{ fontSize: ".9rem" }}>Data pengirim</h3>
        <div className="form-grid">
          <div className="form-grid form-grid--2">
            <div className={`field ${errors.sender_name ? "has-error" : ""}`}>
              <label htmlFor="sender-name">Nama pengirim *</label>
              <input
                className="input"
                type="text"
                id="sender-name"
                name="sender_name"
                defaultValue={values.sender_name || ""}
                required
                maxLength={120}
              />
              {errors.sender_name ? <span className="field-error">{errors.sender_name}</span> : null}
            </div>
            <div className={`field ${errors.sender_phone ? "has-error" : ""}`}>
              <label htmlFor="sender-phone">Telepon pengirim *</label>
              <input
                className="input"
                type="tel"
                id="sender-phone"
                name="sender_phone"
                defaultValue={values.sender_phone || ""}
                required
                maxLength={30}
              />
              {errors.sender_phone ? (
                <span className="field-error">{errors.sender_phone}</span>
              ) : null}
            </div>
          </div>
          <div className={`field ${errors.sender_address ? "has-error" : ""}`}>
            <label htmlFor="sender-address">Alamat pengirim *</label>
            <textarea
              className="textarea"
              id="sender-address"
              name="sender_address"
              rows={2}
              required
              maxLength={400}
              defaultValue={values.sender_address || ""}
            />
            {errors.sender_address ? (
              <span className="field-error">{errors.sender_address}</span>
            ) : null}
          </div>
        </div>
      </div>

      <div className="form-section">
        <h3 style={{ fontSize: ".9rem" }}>Data penerima</h3>
        <div className="form-grid">
          <div className="form-grid form-grid--2">
            <div className={`field ${errors.receiver_name ? "has-error" : ""}`}>
              <label htmlFor="receiver-name">Nama penerima *</label>
              <input
                className="input"
                type="text"
                id="receiver-name"
                name="receiver_name"
                defaultValue={values.receiver_name || ""}
                required
                maxLength={120}
              />
              {errors.receiver_name ? (
                <span className="field-error">{errors.receiver_name}</span>
              ) : null}
            </div>
            <div className={`field ${errors.receiver_phone ? "has-error" : ""}`}>
              <label htmlFor="receiver-phone">Telepon penerima *</label>
              <input
                className="input"
                type="tel"
                id="receiver-phone"
                name="receiver_phone"
                defaultValue={values.receiver_phone || ""}
                required
                maxLength={30}
              />
              {errors.receiver_phone ? (
                <span className="field-error">{errors.receiver_phone}</span>
              ) : null}
            </div>
          </div>
          <div className={`field ${errors.receiver_address ? "has-error" : ""}`}>
            <label htmlFor="receiver-address">Alamat penerima *</label>
            <textarea
              className="textarea"
              id="receiver-address"
              name="receiver_address"
              rows={2}
              required
              maxLength={400}
              defaultValue={values.receiver_address || ""}
            />
            {errors.receiver_address ? (
              <span className="field-error">{errors.receiver_address}</span>
            ) : null}
          </div>
        </div>
      </div>

      <div className="form-section">
        <h3 style={{ fontSize: ".9rem" }}>Detail barang</h3>
        <div className="form-grid">
          <div className={`field ${errors.item_description ? "has-error" : ""}`}>
            <label htmlFor="item-desc">Deskripsi barang *</label>
            <textarea
              className="textarea"
              id="item-desc"
              name="item_description"
              rows={2}
              required
              maxLength={400}
              placeholder="Contoh: oleh-oleh kering, pakaian, dokumen."
              defaultValue={values.item_description || ""}
            />
            {errors.item_description ? (
              <span className="field-error">{errors.item_description}</span>
            ) : null}
          </div>
          <div className="form-grid form-grid--2">
            <div className={`field ${errors.declared_value ? "has-error" : ""}`}>
              <label htmlFor="declared-value">Nilai barang (opsional)</label>
              <input
                className="input"
                type="number"
                id="declared-value"
                name="declared_value"
                defaultValue={values.declared_value || ""}
                min={0}
                max={100000000}
              />
              {errors.declared_value ? (
                <span className="field-error">{errors.declared_value}</span>
              ) : null}
            </div>
            <div className="field">
              <label htmlFor="pkg-notes">Catatan</label>
              <input
                className="input"
                type="text"
                id="pkg-notes"
                name="notes"
                defaultValue={values.notes || ""}
                maxLength={500}
                placeholder="Fragile, jangan dibalik, dll."
              />
            </div>
          </div>
        </div>
      </div>

      <button className="btn btn--primary btn--block btn--lg" type="submit" disabled={pending}>
        <Icon name="package" /> {pending ? "Memproses…" : "Buat Pengiriman"}
      </button>
      <p
        className="text-muted"
        style={{ fontSize: ".72rem", margin: 0, textAlign: "center" }}
      >
        Biaya final dikonfirmasi setelah penimbangan di kantor. Barang terlarang tidak dilayani.
      </p>
    </form>
  );
}
