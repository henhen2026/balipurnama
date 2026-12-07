import Icon from "@/components/Icon";
import type { ResourceConfig, ResourceField } from "@/lib/resources";
import type { OptionMaps } from "@/lib/admin-data";
import { crudDeleteAction, crudSaveAction } from "@/app/actions/admin";
import { uploadUrl } from "@/lib/utils";

interface Props {
  resource: string;
  config: ResourceConfig;
  record: any | null;
  maps: OptionMaps;
}

function optionsFor(field: ResourceField, maps: OptionMaps) {
  if (field.options) return Object.entries(field.options).map(([value, label]) => ({ value, label }));
  if (field.optionsSource) return maps[field.optionsSource];
  return [];
}

function initialValue(field: ResourceField, record: any | null) {
  if (record && record[field.key] !== undefined && record[field.key] !== null) return record[field.key];
  if (field.default !== undefined) return field.default;
  return "";
}

export default function ResourceForm({ resource, config, record, maps }: Props) {
  const isEdit = Boolean(record);
  const base = `/admin/${resource}`;
  const action = crudSaveAction;

  return (
    <>
      <div className="page-head">
        <div>
          <a className="link-arrow" href={base} style={{ marginBottom: 8 }}>
            <Icon name="chevron-left" /> Semua {config.title}
          </a>
          <h1 style={{ fontSize: "1.35rem" }}>
            {isEdit ? "Edit" : "Tambah"} {config.singular}
          </h1>
          <p>{config.description}</p>
        </div>
        {isEdit ? (
          <div className="page-head__actions">
            <span className="cell-sub">ID #{record.id}</span>
          </div>
        ) : null}
      </div>

      <form className="admin-form" action={action} encType="multipart/form-data">
        <input type="hidden" name="resource" value={resource} />
        {isEdit ? <input type="hidden" name="id" value={record.id} /> : null}

        <div className="panel">
          <div className="panel__body">
            <div className="form-section">
              <div className="form-grid form-grid--2">
                {config.fields.map((field) => {
                  const value = initialValue(field, record);
                  const full = ["textarea", "image"].includes(field.type) || ["content", "answer"].includes(field.key);
                  const id = `f_${field.key}`;
                  return (
                    <div className={`field ${full ? "field--full" : ""}`} key={field.key}>
                      {field.type === "checkbox" ? (
                        <label className="switch">
                          <input
                            type="checkbox"
                            id={id}
                            name={field.key}
                            value="1"
                            defaultChecked={Boolean(value)}
                          />
                          <span className="switch__track" />
                          <span>{field.label}</span>
                        </label>
                      ) : (
                        <>
                          <label htmlFor={id}>
                            {field.label}
                            {field.required || (field.requiredOnCreate && !isEdit) ? (
                              <span style={{ color: "var(--danger)" }}> *</span>
                            ) : null}
                          </label>

                          {field.type === "textarea" ? (
                            <textarea
                              className="textarea"
                              id={id}
                              name={field.key}
                              rows={field.rows || 4}
                              defaultValue={String(value)}
                              required={Boolean(field.required)}
                            />
                          ) : field.type === "select" ? (
                            <select
                              className="select"
                              id={id}
                              name={field.key}
                              defaultValue={String(value)}
                              required={Boolean(field.required)}
                            >
                              {!field.required ? <option value="">— Pilih {field.label.toLowerCase()} —</option> : null}
                              {optionsFor(field, maps).map((option) => (
                                <option key={option.value} value={option.value}>
                                  {option.label}
                                </option>
                              ))}
                            </select>
                          ) : field.type === "image" ? (
                            <div style={{ display: "flex", alignItems: "center", gap: 16, flexWrap: "wrap" }}>
                              {/* eslint-disable-next-line @next/next/no-img-element */}
                              <img
                                src={uploadUrl(isEdit ? record[field.key] : "")}
                                alt={`Pratinjau ${field.label}`}
                                style={{
                                  width: 150,
                                  height: 100,
                                  objectFit: "cover",
                                  borderRadius: 10,
                                  border: "1px solid var(--line)",
                                }}
                              />
                              <div style={{ flex: 1, minWidth: 220 }}>
                                <input
                                  className="input"
                                  type="file"
                                  id={id}
                                  name={field.key}
                                  accept="image/jpeg,image/png,image/webp,image/gif"
                                />
                                {isEdit ? (
                                  <span className="hint">Biarkan kosong jika tidak ingin mengganti gambar.</span>
                                ) : null}
                              </div>
                            </div>
                          ) : field.type === "password" ? (
                            <input
                              className="input"
                              type="password"
                              id={id}
                              name={field.key}
                              autoComplete="new-password"
                              required={Boolean(field.requiredOnCreate && !isEdit)}
                              minLength={8}
                            />
                          ) : field.type === "number" ? (
                            <input
                              className="input"
                              type="number"
                              id={id}
                              name={field.key}
                              defaultValue={String(value)}
                              required={Boolean(field.required)}
                            />
                          ) : field.type === "time" ? (
                            <input
                              className="input"
                              type="time"
                              id={id}
                              name={field.key}
                              defaultValue={String(value).slice(0, 5)}
                              required={Boolean(field.required)}
                            />
                          ) : field.type === "datetime" ? (
                            <input
                              className="input"
                              type="datetime-local"
                              id={id}
                              name={field.key}
                              defaultValue={String(value).replace(" ", "T").slice(0, 16)}
                            />
                          ) : (
                            <input
                              className="input"
                              type="text"
                              id={id}
                              name={field.key}
                              defaultValue={String(value)}
                              required={Boolean(field.required)}
                            />
                          )}
                        </>
                      )}

                      {field.hint ? <span className="hint">{field.hint}</span> : null}
                    </div>
                  );
                })}
              </div>
            </div>
          </div>
        </div>

        <div style={{ display: "flex", gap: 12, marginTop: 24, flexWrap: "wrap" }}>
          <button className="btn btn--primary" type="submit">
            <Icon name="check" /> {isEdit ? "Simpan Perubahan" : `Simpan ${config.singular}`}
          </button>
          <a className="btn btn--outline" href={base}>
            Batal
          </a>
        </div>
      </form>

      {isEdit ? (
        <form
          action={crudDeleteAction}
          data-confirm={`Hapus ${config.singular.toLowerCase()} ini? Tindakan ini tidak dapat dibatalkan.`}
          style={{ marginTop: 16 }}
        >
          <input type="hidden" name="resource" value={resource} />
          <input type="hidden" name="id" value={record.id} />
          <button className="btn btn--danger" type="submit">
            <Icon name="trash" /> Hapus
          </button>
        </form>
      ) : null}
    </>
  );
}
