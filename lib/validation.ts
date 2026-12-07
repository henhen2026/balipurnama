export type Errors = Record<string, string>;

interface RuleOptions {
  label: string;
  rules: string;
}

export function validate(
  data: Record<string, any>,
  schema: Record<string, RuleOptions>
): { data: Record<string, any>; errors: Errors } {
  const errors: Errors = {};
  const clean: Record<string, any> = {};

  for (const [field, cfg] of Object.entries(schema)) {
    const raw = data[field];
    const value = typeof raw === "string" ? raw.trim() : raw;
    const rules = cfg.rules.split("|");
    let failed = false;

    for (const rule of rules) {
      const [name, arg] = rule.split(":");
      if (failed) break;
      switch (name) {
        case "required":
          if (value === undefined || value === null || String(value).trim() === "") {
            errors[field] = `${cfg.label} wajib diisi.`;
            failed = true;
          }
          break;
        case "email":
          if (value && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(String(value))) {
            errors[field] = `${cfg.label} tidak valid.`;
            failed = true;
          }
          break;
        case "phone":
          if (value && !/^(\+?62|0)8[0-9]{7,13}$/.test(String(value).replace(/[\s-]/g, ""))) {
            errors[field] = `${cfg.label} tidak valid (contoh: 081234567890).`;
            failed = true;
          }
          break;
        case "numeric":
          if (value !== "" && value !== undefined && value !== null && isNaN(Number(value))) {
            errors[field] = `${cfg.label} harus berupa angka.`;
            failed = true;
          }
          break;
        case "integer":
          if (value !== "" && value !== undefined && value !== null && !/^-?\d+$/.test(String(value))) {
            errors[field] = `${cfg.label} harus berupa bilangan bulat.`;
            failed = true;
          }
          break;
        case "min": {
          const min = Number(arg);
          if (["integer", "numeric"].some((r) => rules.includes(r))) {
            if (value !== "" && Number(value) < min) {
              errors[field] = `${cfg.label} minimal ${min}.`;
              failed = true;
            }
          } else if (String(value ?? "").length < min) {
            errors[field] = `${cfg.label} minimal ${min} karakter.`;
            failed = true;
          }
          break;
        }
        case "max": {
          const max = Number(arg);
          if (["integer", "numeric"].some((r) => rules.includes(r))) {
            if (value !== "" && Number(value) > max) {
              errors[field] = `${cfg.label} maksimal ${max}.`;
              failed = true;
            }
          } else if (String(value ?? "").length > max) {
            errors[field] = `${cfg.label} maksimal ${max} karakter.`;
            failed = true;
          }
          break;
        }
        case "in": {
          const allowed = String(arg || "").split(",");
          if (value && !allowed.includes(String(value))) {
            errors[field] = `${cfg.label} tidak valid.`;
            failed = true;
          }
          break;
        }
        default:
          break;
      }
    }
    clean[field] = value ?? "";
  }

  return { data: clean, errors };
}

export function fieldErrors(errors: Errors) {
  return errors;
}
