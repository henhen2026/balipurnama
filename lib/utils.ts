export function rupiah(amount: unknown, prefix = true): string {
  const n = Number(amount ?? 0);
  return (prefix ? "Rp " : "") + n.toLocaleString("id-ID", { maximumFractionDigits: 0 });
}

const MONTHS = ["", "Jan", "Feb", "Mar", "Apr", "Mei", "Jun", "Jul", "Agu", "Sep", "Okt", "Nov", "Des"];
const DAYS = ["Minggu", "Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu"];

function toDate(value: string | Date | null | undefined): Date | null {
  if (!value) return null;
  const d = value instanceof Date ? value : new Date(String(value));
  return isNaN(d.getTime()) ? null : d;
}

export function tanggal(value: string | Date | null | undefined, withDay = false): string {
  const d = toDate(value);
  if (!d) return "-";
  const label = `${d.getDate()} ${MONTHS[d.getMonth() + 1]} ${d.getFullYear()}`;
  return withDay ? `${DAYS[d.getDay()]}, ${label}` : label;
}

export function tanggalWaktu(value: string | Date | null | undefined): string {
  const d = toDate(value);
  if (!d) return "-";
  const hh = String(d.getHours()).padStart(2, "0");
  const mm = String(d.getMinutes()).padStart(2, "0");
  return `${tanggal(d)} · ${hh}:${mm}`;
}

export function todayISO(): string {
  return new Date().toISOString().slice(0, 10);
}

export function tomorrowISO(): string {
  const d = new Date();
  d.setDate(d.getDate() + 1);
  return d.toISOString().slice(0, 10);
}

export function asset(path?: string | null, fallback = "assets/images/brand/placeholder.svg"): string {
  if (!path) return "/" + fallback;
  if (/^(https?:\/\/|data:|blob:)/i.test(path)) return path;
  return "/" + path.replace(/^\/+/, "");
}

export function uploadUrl(path?: string | null, fallback = "assets/images/brand/placeholder.svg"): string {
  return asset(path, fallback);
}

export function normalizePhone(phone: string): string {
  let digits = (phone || "").replace(/\D+/g, "");
  if (digits.startsWith("0")) digits = "62" + digits.slice(1);
  return digits;
}

export function waLink(message = "", number?: string): string {
  let digits = (number || "6281236733290").replace(/\D+/g, "");
  if (digits.startsWith("0")) digits = "62" + digits.slice(1);
  return `https://wa.me/${digits}${message ? "?text=" + encodeURIComponent(message) : ""}`;
}

export function slugify(text: string): string {
  const slug = text
    .toLowerCase()
    .trim()
    .replace(/[^a-z0-9]+/g, "-")
    .replace(/^-+|-+$/g, "");
  return slug || "item-" + Math.random().toString(16).slice(2, 8);
}

export function excerptText(html: string | null | undefined, limit = 140): string {
  const text = String(html || "")
    .replace(/<[^>]*>/g, " ")
    .replace(/\s+/g, " ")
    .trim();
  return text.length <= limit ? text : text.slice(0, limit).replace(/\s+\S*$/, "") + "…";
}

export function seatGroups(layout: string, capacity: number) {
  const safe = ["2-1", "2-2", "1-2", "1-1"].includes(layout) ? layout : "2-1";
  const [leftCount, rightCount] = safe.split("-").map(Number);
  const groups: { left: string[]; right: string[] }[] = [];
  let seat = 1;
  while (seat <= capacity) {
    const left: string[] = [];
    const right: string[] = [];
    for (let i = 0; i < leftCount && seat <= capacity; i++) left.push(String(seat++));
    for (let i = 0; i < rightCount && seat <= capacity; i++) right.push(String(seat++));
    groups.push({ left, right });
  }
  return groups;
}

export function parseSeats(raw: string | null | undefined): string[] {
  const parts = String(raw || "")
    .split(",")
    .map((s) => s.trim())
    .filter((s) => /^\d+$/.test(s))
    .map((s) => String(parseInt(s, 10)));
  return Array.from(new Set(parts)).sort((a, b) => Number(a) - Number(b));
}

export function generateCode(prefix: string): string {
  const now = new Date();
  const ymd =
    String(now.getFullYear()).slice(2) +
    String(now.getMonth() + 1).padStart(2, "0") +
    String(now.getDate()).padStart(2, "0");
  const rand = Math.random().toString(16).slice(2, 8).toUpperCase();
  return `${prefix.toUpperCase()}-${ymd}-${rand}`;
}

export function formatWeight(value: unknown): string {
  const n = Number(value ?? 0);
  return n.toLocaleString("id-ID", { maximumFractionDigits: 2 });
}

export function isEmail(value: string): boolean {
  return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value);
}

export function isPhone(value: string): boolean {
  return /^(\+?62|0)8[0-9]{7,13}$/.test((value || "").replace(/[\s-]/g, ""));
}
