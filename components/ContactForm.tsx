"use client";

import { useActionState } from "react";
import Icon from "./Icon";
import { contactAction, type ActionState } from "@/app/actions/public";

const initial: ActionState = {};

export default function ContactForm({ subjects }: { subjects: string[] }) {
  const [state, formAction, pending] = useActionState(contactAction, initial);
  const values = state.values || {};
  const errors = state.errors || {};

  return (
    <form action={formAction} className="form-grid">
      <input
        type="text"
        name="website"
        defaultValue=""
        style={{ display: "none" }}
        tabIndex={-1}
        autoComplete="off"
        aria-hidden="true"
      />
      {state.message ? (
        <div className="alert alert--success">
          <Icon name="check" /> {state.message}
        </div>
      ) : null}
      {errors.form ? (
        <div className="alert alert--error">
          <Icon name="alert" /> {errors.form}
        </div>
      ) : null}
      <div className="form-grid form-grid--2">
        <div className="field">
          <label htmlFor="contact-name">Nama lengkap *</label>
          <input
            className="input"
            type="text"
            id="contact-name"
            name="name"
            defaultValue={values.name || ""}
            required
            maxLength={120}
          />
          {errors.name ? <small className="field-error">{errors.name}</small> : null}
        </div>
        <div className="field">
          <label htmlFor="contact-phone">Nomor WhatsApp *</label>
          <input
            className="input"
            type="tel"
            id="contact-phone"
            name="phone"
            defaultValue={values.phone || ""}
            required
            maxLength={30}
          />
          {errors.phone ? <small className="field-error">{errors.phone}</small> : null}
        </div>
      </div>
      <div className="field">
        <label htmlFor="contact-email">Email *</label>
        <input
          className="input"
          type="email"
          id="contact-email"
          name="email"
          defaultValue={values.email || ""}
          required
          maxLength={160}
        />
        {errors.email ? <small className="field-error">{errors.email}</small> : null}
      </div>
      <div className="field">
        <label htmlFor="contact-subject">Subjek *</label>
        <select
          className="select"
          id="contact-subject"
          name="subject"
          required
          defaultValue={values.subject || subjects[0]}
        >
          {subjects.map((subject) => (
            <option key={subject} value={subject}>
              {subject}
            </option>
          ))}
        </select>
        {errors.subject ? <small className="field-error">{errors.subject}</small> : null}
      </div>
      <div className="field">
        <label htmlFor="contact-message">Pesan *</label>
        <textarea
          className="textarea"
          id="contact-message"
          name="message"
          rows={5}
          required
          maxLength={3000}
          defaultValue={values.message || ""}
        />
        {errors.message ? <small className="field-error">{errors.message}</small> : null}
      </div>
      <button className="btn btn--primary btn--block" type="submit" disabled={pending}>
        {pending ? "Mengirim…" : "Kirim Pesan"} <Icon name="arrow-right" />
      </button>
    </form>
  );
}
