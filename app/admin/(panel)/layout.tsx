import AdminShell from "@/components/admin/AdminShell";
import { requireAdmin } from "@/lib/auth";
import { scalar } from "@/lib/db";
import { todayISO } from "@/lib/utils";

export const dynamic = "force-dynamic";

export const metadata = {
  robots: { index: false, follow: false },
};

export default async function AdminPanelLayout({ children }: { children: React.ReactNode }) {
  const user = await requireAdmin();
  const [todayBookings, pendingPayments, newMessages] = await Promise.all([
    scalar<number>("SELECT COUNT(*)::int FROM bookings WHERE travel_date = $1", [todayISO()]),
    scalar<number>("SELECT COUNT(*)::int FROM payments WHERE status = 'waiting'"),
    scalar<number>("SELECT COUNT(*)::int FROM messages WHERE status = 'new'"),
  ]);

  return (
    <AdminShell
      user={user}
      counts={{
        todayBookings: Number(todayBookings || 0),
        pendingPayments: Number(pendingPayments || 0),
        newMessages: Number(newMessages || 0),
      }}
    >
      {children}
    </AdminShell>
  );
}
