import { notFound } from "next/navigation";
import Icon from "@/components/Icon";
import StatusBadge from "@/components/StatusBadge";
import { findShipmentByCode } from "@/lib/data";
import { getSettings } from "@/lib/settings";
import { formatWeight, rupiah, waLink } from "@/lib/utils";

export const dynamic = "force-dynamic";

export default async function ShipmentSuccessPage({
  params,
}: {
  params: Promise<{ code: string }>;
}) {
  const { code } = await params;
  const [shipment, settings] = await Promise.all([
    findShipmentByCode(decodeURIComponent(code)),
    getSettings(),
  ]);
  if (!shipment) notFound();

  const paymentLink = `/konfirmasi-pembayaran?code=${encodeURIComponent(shipment.tracking_code)}`;
  const waMessage = `Halo Bali Purnama Express, saya telah membuat pengiriman paket.\n\nResi: ${shipment.tracking_code}\nPengirim: ${shipment.sender_name}\nPenerima: ${shipment.receiver_name}\nRute: ${shipment.origin || "-"} - ${shipment.destination || "-"}\nTotal: ${rupiah(shipment.cost)}\n\nMohon konfirmasi pengiriman saya. Terima kasih.`;

  return (
    <>
      <section className="section" style={{ paddingTop: 44 }}>
        <div className="container">
          <div className="success-card">
            <div className="success-card__head">
              <div className="success-icon">
                <Icon name="check" />
              </div>
              <h1>Pengiriman berhasil dibuat</h1>
              <p>
                Terima kasih. Simpan nomor resi Anda dan selesaikan pembayaran agar paket segera
                diproses.
              </p>
            </div>
            <div className="success-card__body">
              <div className="code-box">
                <div>
                  <small>Nomor resi</small>
                  <strong>{shipment.tracking_code}</strong>
                </div>
                <button type="button" data-copy={shipment.tracking_code}>
                  <Icon name="download" /> Salin resi
                </button>
              </div>

              <div className="info-list">
                <div className="info-row">
                  <span>Rute</span>
                  <strong>
                    {shipment.origin || "-"} → {shipment.destination || "-"}
                  </strong>
                </div>
                <div className="info-row">
                  <span>Layanan</span>
                  <strong>{shipment.service === "express" ? "Express" : "Reguler"}</strong>
                </div>
                <div className="info-row">
                  <span>Berat</span>
                  <strong>{formatWeight(shipment.weight_kg)} kg</strong>
                </div>
                <div className="info-row">
                  <span>Barang</span>
                  <strong>{shipment.item_description}</strong>
                </div>
                <div className="info-row">
                  <span>Pengirim</span>
                  <strong>{shipment.sender_name}</strong>
                </div>
                <div className="info-row">
                  <span>Penerima</span>
                  <strong>
                    {shipment.receiver_name} · {shipment.receiver_phone}
                  </strong>
                </div>
                <div className="info-row">
                  <span>Alamat penerima</span>
                  <strong style={{ maxWidth: "60%" }}>{shipment.receiver_address}</strong>
                </div>
                <div className="info-row">
                  <span>Status</span>
                  <strong>
                    <StatusBadge status={shipment.status} />
                  </strong>
                </div>
                <div className="info-row">
                  <span>Total biaya</span>
                  <strong>{rupiah(shipment.cost)}</strong>
                </div>
              </div>

              <div className="payment-instructions">
                <h3>
                  <Icon name="wallet" /> Instruksi pembayaran
                </h3>
                <p className="text-muted" style={{ fontSize: ".86rem" }}>
                  Transfer sebesar <strong style={{ color: "var(--navy)" }}>{rupiah(shipment.cost)}</strong>{" "}
                  ke rekening berikut, lalu unggah bukti pembayaran.
                </p>
                <div className="bank-line">
                  <div>
                    <strong>
                      {settings.bank_name || "BCA"} · {settings.bank_number}
                    </strong>
                    <br />
                    <span className="text-muted" style={{ fontSize: ".78rem" }}>
                      a.n. {settings.bank_holder}
                    </span>
                  </div>
                  <button
                    className="btn btn--outline btn--sm"
                    type="button"
                    data-copy={settings.bank_number}
                  >
                    Salin
                  </button>
                </div>
                <p className="text-muted" style={{ fontSize: ".78rem", margin: "12px 0 0" }}>
                  Cantumkan resi <strong>{shipment.tracking_code}</strong> pada berita transfer.
                </p>
              </div>

              <div className="success-actions">
                <a className="btn btn--primary" href={paymentLink}>
                  Konfirmasi Pembayaran <Icon name="arrow-right" />
                </a>
                <a
                  className="btn btn--outline"
                  href={waLink(waMessage)}
                  target="_blank"
                  rel="noopener"
                >
                  <Icon name="whatsapp" /> Kirim ke WhatsApp
                </a>
                <button className="btn btn--outline" type="button" data-print>
                  <Icon name="print" /> Cetak
                </button>
              </div>

              <div className="notice-box no-print" style={{ marginTop: 20 }}>
                Pantau status paket kapan saja melalui halaman{" "}
                <a
                  href={`/tracking?code=${encodeURIComponent(shipment.tracking_code)}`}
                  style={{ color: "var(--teal)", fontWeight: 700 }}
                >
                  Cek Resi
                </a>
                . Simpan nomor resi ini sampai paket diterima.
              </div>
            </div>
          </div>

          <div
            style={{
              display: "flex",
              gap: 10,
              justifyContent: "center",
              flexWrap: "wrap",
              marginTop: 24,
            }}
            className="no-print"
          >
            <a
              className="btn btn--outline btn--sm"
              href={`/tracking?code=${encodeURIComponent(shipment.tracking_code)}`}
            >
              Cek Resi
            </a>
            <a className="btn btn--outline btn--sm" href="/kirim-paket">
              Kirim Paket Lain
            </a>
            <a className="btn btn--outline btn--sm" href="/">
              Kembali ke Beranda
            </a>
          </div>
        </div>
      </section>
    </>
  );
}
