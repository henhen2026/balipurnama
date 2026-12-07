"use client";

import { useActionState } from "react";
import Icon from "./Icon";
import { paymentAction, type ActionState } from "@/app/actions/public";
import { rupiah } from "@/lib/utils";

const initial: ActionState = {};

interface Props {
  code: string;
  reference: { label: string; total: number; code: string } | null;
}

export default function PaymentForm({ code, reference }: Props) {
  const [state, formAction, pending] = useActionState(paymentAction, initial);
  const values = state.values || {};
  const errors = state.errors || {};

  return (
    <form action={formAction} className="form-grid" encType="multipart/form-data">
      {reference ? (
        <div className="notice-box" style={{ marginBottom: 20 }}>
          <strong>{reference.label}</strong>
          <br />
          Total tagihan: <strong>{rupiah(reference.total)}</strong>
        </div>
      ) : code ? (
        <div className="alert alert--warning" style={{ marginBottom: 20 }}>
          <Icon name="alert" />
          <div>
            Kode <strong>{code}</strong> belum ditemukan. Periksa kembali atau tetap isi formulir
            &mdash; admin akan mencocokkan secara manual.
          </div>
        </div>
      ) : null}

      {errors.form ? (
        <div className="alert alert--error">
          <Icon name="alert" /> {errors.form}
        </div>
      ) : null}

      <div className={`field ${errors.code ? "has-error" : ""}`}>
        <label htmlFor="pay-code">Kode reservasi / resi *</label>
        <input
          className="input"
          type="text"
          id="pay-code"
          name="code"
          defaultValue={values.code || code || reference?.code || ""}
          placeholder="BP-240101-A1B2C3 / BPE-240101-A1B2C3"
          required
          maxLength={40}
          autoComplete="off"
        />
        {errors.code ? <span className="field-error">{errors.code}</span> : null}
      </div>
      <div className="form-grid form-grid--2">
        <div className={`field ${errors.payer_name ? "has-error" : ""}`}>
          <label htmlFor="pay-name">Nama pemilik rekening *</label>
          <input
            className="input"
            type="text"
            id="pay-name"
            name="payer_name"
            defaultValue={values.payer_name || ""}
            required
            maxLength={120}
          />
          {errors.payer_name ? <span className="field-error">{errors.payer_name}</span> : null}
        </div>
        <div className={`field ${errors.payer_phone ? "has-error" : ""}`}>
          <label htmlFor="pay-phone">Nomor WhatsApp *</label>
          <input
            className="input"
            type="tel"
            id="pay-phone"
            name="payer_phone"
            defaultValue={values.payer_phone || ""}
            required
            maxLength={30}
          />
          {errors.payer_phone ? <span className="field-error">{errors.payer_phone}</span> : null}
        </div>
      </div>
      <div className="form-grid form-grid--2">
        <div className={`field ${errors.amount ? "has-error" : ""}`}>
          <label htmlFor="pay-amount">Jumlah transfer (Rp) *</label>
          <input
            className="input"
            type="number"
            id="pay-amount"
            name="amount"
            defaultValue={values.amount || (reference?.total ?? "")}
            min={1}
            required
          />
          {errors.amount ? <span className="field-error">{errors.amount}</span> : null}
        </div>
        <div className={`field ${errors.method ? "has-error" : ""}`}>
          <label htmlFor="pay-method">Metode *</label>
          <select
            className="select"
            id="pay-method"
            name="method"
            required
            defaultValue={values.method || "transfer"}
          >
            <option value="transfer">Transfer bank</option>
            <option value="ewallet">E-wallet</option>
            <option value="cash">Tunai</option>
          </select>
          {errors.method ? <span className="field-error">{errors.method}</span> : null}
        </div>
      </div>
      <div className={`field ${errors.proof ? "has-error" : ""}`}>
        <label htmlFor="pay-proof">
          Bukti pembayaran (JPG, PNG, WEBP, PDF &mdash; maks. 5 MB)
        </label>
        <input
          className="input"
          type="file"
          id="pay-proof"
          name="proof"
          accept="image/jpeg,image/png,image/webp,application/pdf"
        />
        <span className="hint">
          Untuk metode tunai, unggah tanda terima bila ada. Untuk transfer, bukti wajib
          dilampirkan.
        </span>
        {errors.proof ? <span className="field-error">{errors.proof}</span> : null}
      </div>
      <div className="field">
        <label htmlFor="pay-note">Catatan tambahan</label>
        <textarea
          className="textarea"
          id="pay-note"
          name="note"
          rows={3}
          maxLength={500}
          defaultValue={values.note || ""}
        />
      </div>
      <button className="btn btn--primary btn--block" type="submit" disabled={pending}>
        <Icon name="upload" /> {pending ? "Mengirim…" : "Kirim Konfirmasi"}
      </button>
    </form>
  );
}
