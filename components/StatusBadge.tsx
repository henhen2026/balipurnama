const MAP: Record<string, [string, string]> = {
  pending: ["Menunggu Pembayaran", "warning"],
  confirmed: ["Terkonfirmasi", "info"],
  completed: ["Selesai", "success"],
  cancelled: ["Dibatalkan", "danger"],
  expired: ["Kedaluwarsa", "muted"],
  unpaid: ["Belum Dibayar", "warning"],
  waiting: ["Menunggu Verifikasi", "info"],
  paid: ["Lunas", "success"],
  refunded: ["Dana Dikembalikan", "muted"],
  rejected: ["Ditolak", "danger"],
  received: ["Diterima di Kantor", "info"],
  in_transit: ["Dalam Perjalanan", "info"],
  arrived: ["Tiba di Tujuan", "info"],
  out_for_delivery: ["Sedang Diantar", "warning"],
  delivered: ["Terkirim", "success"],
  active: ["Aktif", "success"],
  inactive: ["Nonaktif", "muted"],
  draft: ["Draft", "muted"],
  published: ["Terbit", "success"],
  new: ["Baru", "warning"],
  read: ["Dibaca", "muted"],
  replied: ["Dibalas", "success"],
};

export const STATUS_LABEL: Record<string, string> = Object.fromEntries(
  Object.entries(MAP).map(([k, v]) => [k, v[0]])
);

export default function StatusBadge({ status }: { status?: string | null }) {
  const [label, tone] = MAP[status || ""] ?? [
    String(status || "").replace(/_/g, " ").replace(/\b\w/g, (c) => c.toUpperCase()),
    "muted",
  ];
  return <span className={`badge badge--${tone}`}>{label}</span>;
}
