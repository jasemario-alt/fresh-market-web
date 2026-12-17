<?php
require_once 'app/config/Database.php';
require_once 'app/models/BuahModel.php';
require_once 'app/models/PesananModel.php';

class BuahController {
    private $buahModel;
    private $pesananModel;

    public function __construct() {
        $database = new Database();
        $db = $database->getConnection();
        $this->buahModel = new BuahModel($db);
        $this->pesananModel = new PesananModel($db);
    }

    public function index() {
        $pesan_sukses = null;
        $pesan_error = null;

        // Proses form checkout jika dikirim
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['checkout'])) {
            $nama = trim($_POST['nama_pelanggan'] ?? '');
            $no_hp = trim($_POST['no_hp'] ?? '');
            $alamat = trim($_POST['alamat'] ?? '');
            $items = json_decode($_POST['keranjang_json'] ?? '[]', true);

            if (empty($nama) || empty($no_hp) || empty($alamat) || empty($items)) {
                $pesan_error = "Harap lengkapi data pelanggan dan pilih minimal 1 buah.";
            } else {
                $hasil = $this->pesananModel->simpanPesanan($nama, $no_hp, $alamat, $items);
                if ($hasil['status']) {
                    $pesan_sukses = "Pesanan #" . $hasil['pesanan_id'] . " atas nama " . htmlspecialchars($nama) . " berhasil disimpan ke database! Total: Rp " . number_format($hasil['total'], 0, ',', '.');
                } else {
                    $pesan_error = "Gagal memproses pesanan: " . $hasil['message'];
                }
            }
        }

        $keyword = isset($_GET['cari']) ? trim($_GET['cari']) : '';
        $daftar_buah = $this->buahModel->getAllBuah($keyword);
        $riwayat_pesanan = $this->pesananModel->getRiwayatPesanan();

        require_once 'app/views/buah/index.php';
    }
}
