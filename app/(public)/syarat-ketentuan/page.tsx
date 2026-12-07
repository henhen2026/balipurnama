import Icon from "@/components/Icon";
import { waLink } from "@/lib/utils";

export const dynamic = "force-dynamic";

export default function TermsPage() {
  const wa = waLink("Halo Bali Purnama 99, saya ingin menanyakan syarat dan ketentuan.");
  return (
    <>
      <section className="page-hero">
        <div className="container">
          <nav className="breadcrumbs">
            <a href="/">Beranda</a>
            <Icon name="chevron-right" />
            <span>Syarat &amp; Ketentuan</span>
          </nav>
          <h1 className="page-hero__title">Syarat &amp; ketentuan</h1>
          <p className="page-hero__sub">
            Ketentuan layanan travel dan pengiriman paket PT Bali Purnama Sembilan Sembilan. Mohon
            dibaca sebelum melakukan pemesanan.
          </p>
        </div>
      </section>

      <section className="section">
        <div className="container container--narrow">
          <div className="surface">
            <div className="surface__body prose">
              <h2 style={{ marginTop: 0 }}>1. Ketentuan umum</h2>
              <p>
                Dengan melakukan pemesanan melalui situs Bali Purnama 99, Anda dianggap telah
                membaca, memahami, dan menyetujui seluruh syarat dan ketentuan yang berlaku. Layanan
                diselenggarakan oleh PT. Bali Purnama Sembilan Sembilan dengan Izin Trayek AJAP
                resmi.
              </p>
              <h2>2. Pemesanan tiket</h2>
              <ul>
                <li>
                  Pemesanan dilakukan secara online melalui halaman reservasi. Data penumpang harus
                  diisi dengan benar sesuai identitas.
                </li>
                <li>
                  Kursi akan ditahan sementara setelah pemesanan dibuat dan dilepas kembali jika
                  pembayaran tidak diselesaikan sesuai batas waktu.
                </li>
                <li>
                  Satu pemesanan maksimal untuk 10 kursi. Untuk kebutuhan rombongan, silakan
                  hubungi tim kami.
                </li>
                <li>
                  Pastikan nomor WhatsApp aktif karena konfirmasi dan informasi jadwal dikirim
                  melalui WhatsApp.
                </li>
              </ul>
              <h2>3. Pembayaran</h2>
              <ul>
                <li>
                  Pembayaran dilakukan melalui transfer bank atau metode lain yang tercantum pada
                  halaman konfirmasi pembayaran.
                </li>
                <li>
                  Bukti pembayaran wajib diunggah melalui halaman Konfirmasi Pembayaran agar
                  reservasi dapat diverifikasi.
                </li>
                <li>
                  Reservasi dianggap sah setelah admin memverifikasi pembayaran dan status berubah
                  menjadi terkonfirmasi.
                </li>
                <li>
                  Biaya yang sudah dibayarkan tidak dapat dipindahtangankan tanpa persetujuan
                  tertulis dari pihak kami.
                </li>
              </ul>
              <h2>4. Penjemputan &amp; keberangkatan</h2>
              <ul>
                <li>
                  Penumpang diharapkan siap di lokasi penjemputan paling lambat 1 jam sebelum
                  jadwal keberangkatan.
                </li>
                <li>
                  Keterlambatan penumpang dapat menyebabkan kursi dianggap hangus dan tidak dapat
                  diklaim kembali.
                </li>
                <li>
                  Waktu penjemputan dapat menyesuaikan kondisi lalu lintas. Tim kami akan menghubungi
                  Anda apabila terjadi perubahan.
                </li>
                <li>
                  Jadwal dapat berubah karena alasan operasional, cuaca, atau penyeberangan ferry.
                  Kami akan menginformasikan perubahan secepat mungkin.
                </li>
              </ul>
              <h2>5. Bagasi &amp; barang bawaan</h2>
              <ul>
                <li>
                  Bagasi bebas biaya maksimal 5 kg per penumpang. Kelebihan berat dikenakan biaya
                  sesuai ketentuan yang berlaku.
                </li>
                <li>
                  Barang berharga, dokumen penting, dan obat-obatan sebaiknya dibawa sendiri dan
                  tidak dimasukkan ke bagasi.
                </li>
                <li>
                  Kami tidak bertanggung jawab atas kehilangan barang berharga yang tidak dilaporkan
                  atau tidak dititipkan dengan benar.
                </li>
              </ul>
              <h2>6. Pembatalan &amp; pengembalian dana</h2>
              <ul>
                <li>
                  Pembatalan H-3 atau lebih sebelum keberangkatan mendapat pengembalian dana 100%.
                </li>
                <li>
                  Pembatalan kurang dari H-3 hingga H-1 dikenakan potongan biaya administrasi sesuai
                  kebijakan yang berlaku.
                </li>
                <li>Pembatalan pada hari keberangkatan (H) tidak mendapat pengembalian dana.</li>
                <li>Pengembalian dana diproses maksimal 7 hari kerja ke rekening pemesan.</li>
              </ul>
              <h2>7. Pengiriman paket</h2>
              <ul>
                <li>
                  Pengirim wajib memberikan informasi barang dan penerima secara benar dan lengkap.
                </li>
                <li>
                  Barang yang dilarang oleh hukum, mudah meledak, mudah terbakar, narkotika, serta
                  hewan hidup tidak dapat dikirim.
                </li>
                <li>
                  Berat dan dimensi paket dapat diukur ulang di kantor. Biaya akhir menyesuaikan
                  hasil pengukuran.
                </li>
                <li>
                  Estimasi waktu pengiriman bersifat perkiraan dan dapat berubah karena kondisi
                  perjalanan.
                </li>
              </ul>
              <h2>8. Force majeure</h2>
              <p>
                Kami tidak bertanggung jawab atas keterlambatan atau pembatalan yang disebabkan oleh
                bencana alam, gangguan penyeberangan, kerusuhan, kebijakan pemerintah, atau keadaan
                di luar kendali kami.
              </p>
              <h2>9. Perubahan ketentuan</h2>
              <p>
                Bali Purnama 99 dapat memperbarui syarat dan ketentuan ini sewaktu-waktu. Versi
                terbaru akan ditampilkan pada halaman ini.
              </p>

              <div className="cta-band" style={{ marginTop: 36 }}>
                <div>
                  <h2 style={{ fontSize: "1.5rem" }}>Butuh klarifikasi?</h2>
                  <p>
                    Tim kami siap membantu menjelaskan ketentuan yang berlaku untuk perjalanan Anda.
                  </p>
                </div>
                <div className="cta-band__actions">
                  <a className="btn btn--gold" href={wa} target="_blank" rel="noopener">
                    <Icon name="whatsapp" /> Hubungi Kami
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
    </>
  );
}
