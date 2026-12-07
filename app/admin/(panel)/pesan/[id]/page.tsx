import { notFound } from "next/navigation";
import Icon from "@/components/Icon";
import StatusBadge from "@/components/StatusBadge";
import Flash from "@/components/Flash";
import { one, update } from "@/lib/db";
import { messageDeleteAction, messageReplyAction } from "@/app/actions/admin";
import { tanggalWaktu, waLink } from "@/lib/utils";

export const dynamic = "force-dynamic";

export default async function AdminMessageDetailPage({
  params,
  searchParams,
}: {
  params: Promise<{ id: string }>;
  searchParams: Promise<Record<string, string | string[] | undefined>>;
}) {
  const { id } = await params;
  const sp = await searchParams;
  const get = (key: string) => String((Array.isArray(sp[key]) ? (sp[key] as string[])[0] : sp[key]) || "");

  const message = await one<any>("SELECT * FROM messages WHERE id = $1", [Number(id)]);
  if (!message) notFound();
  if (message.status === "new") {
    await update("messages", Number(id), { status: "read" });
    message.status = "read";
  }

  const replySubject = `Re: ${message.subject || "Pesan Anda"}`;
  const mailto = `mailto:${message.email || ""}?subject=${encodeURIComponent(replySubject)}`;

  return (
    <>
      <Flash message={get("ok")} type="success" />
      <Flash message={get("err")} type="error" />

      <div className="page-head">
        <div>
          <a className="link-arrow" href="/admin/pesan" style={{ marginBottom: 8 }}>
            <Icon name="chevron-left" /> Semua pesan
          </a>
          <h1 style={{ fontSize: "1.35rem" }}>{message.subject || "Pesan tanpa subjek"}</h1>
          <p>
            Dari {message.name} · {tanggalWaktu(message.created_at)}
          </p>
        </div>
        <div className="page-head__actions">
          <StatusBadge status={message.status} />
          {message.email ? (
            <a className="btn btn--primary btn--sm" href={mailto}>
              <Icon name="mail" /> Balas Email
            </a>
          ) : null}
          {message.phone ? (
            <a
              className="btn btn--outline btn--sm"
              href={waLink(
                `Halo ${message.name}, terima kasih telah menghubungi Bali Purnama 99.`,
                message.phone
              )}
              target="_blank"
              rel="noopener"
            >
              <Icon name="whatsapp" /> WhatsApp
            </a>
          ) : null}
        </div>
      </div>

      <div className="detail-grid">
        <div className="panel">
          <div className="panel__head">
            <h2>Isi pesan</h2>
          </div>
          <div className="panel__body">
            <div className="detail-list" style={{ marginBottom: 18 }}>
              <div className="detail-row">
                <span>Nama</span>
                <strong>{message.name}</strong>
              </div>
              <div className="detail-row">
                <span>Email</span>
                <strong>{message.email || "-"}</strong>
              </div>
              <div className="detail-row">
                <span>Telepon</span>
                <strong>{message.phone || "-"}</strong>
              </div>
              <div className="detail-row">
                <span>Diterima</span>
                <strong>{tanggalWaktu(message.created_at)}</strong>
              </div>
            </div>
            <div className="notice-box" style={{ whiteSpace: "pre-line", fontSize: ".9rem", lineHeight: 1.8 }}>
              {message.message}
            </div>
          </div>
        </div>

        <div>
          <div className="panel">
            <div className="panel__head">
              <h2>Tindakan</h2>
            </div>
            <div className="panel__body">
              <div className="action-stack">
                {message.status !== "replied" ? (
                  <form action={messageReplyAction}>
                    <input type="hidden" name="id" value={message.id} />
                    <button className="btn btn--teal btn--block" type="submit">
                      <Icon name="check" /> Tandai Sudah Dibalas
                    </button>
                  </form>
                ) : null}
                <form action={messageDeleteAction} data-confirm="Hapus pesan ini secara permanen?">
                  <input type="hidden" name="id" value={message.id} />
                  <button className="btn btn--danger btn--block" type="submit">
                    <Icon name="trash" /> Hapus Pesan
                  </button>
                </form>
              </div>
            </div>
          </div>

          <div className="panel">
            <div className="panel__head">
              <h2>Ringkasan</h2>
            </div>
            <div className="panel__body">
              <div className="detail-list">
                <div className="detail-row">
                  <span>Status</span>
                  <strong>
                    <StatusBadge status={message.status} />
                  </strong>
                </div>
                <div className="detail-row">
                  <span>ID pesan</span>
                  <strong>#{message.id}</strong>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </>
  );
}
