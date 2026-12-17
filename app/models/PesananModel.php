<?php
class PesananModel {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function simpanPesanan($nama, $no_hp, $alamat, $items) {
        try {
            $this->conn->beginTransaction();

            $total_harga = 0;
            foreach ($items as $item) {
                $total_harga += ($item['harga'] * $item['qty']);
            }

            // 1. Simpan data pelanggan ke tabel pesanan
            $stmtPesanan = $this->conn->prepare(
                "INSERT INTO pesanan (nama_pelanggan, no_hp, alamat, total_harga) VALUES (:nama, :no_hp, :alamat, :total)"
            );
            $stmtPesanan->execute([
                ':nama' => $nama,
                ':no_hp' => $no_hp,
                ':alamat' => $alamat,
                ':total' => $total_harga
            ]);
            $pesanan_id = $this->conn->lastInsertId();

            // 2. Simpan rincian buah ke detail_pesanan dan kurangi stok di tabel buah
            $stmtDetail = $this->conn->prepare(
                "INSERT INTO detail_pesanan (pesanan_id, buah_id, jumlah_kg, subtotal) VALUES (:pesanan_id, :buah_id, :qty, :subtotal)"
            );
            $stmtStok = $this->conn->prepare(
                "UPDATE buah SET stok_kg = stok_kg - :qty WHERE id = :buah_id AND stok_kg >= :qty"
            );

            foreach ($items as $item) {
                $subtotal = $item['harga'] * $item['qty'];

                $stmtStok->execute([
                    ':qty' => $item['qty'],
                    ':buah_id' => $item['id']
                ]);

                if ($stmtStok->rowCount() === 0) {
                    throw new Exception("Stok untuk " . $item['nama'] . " tidak mencukupi.");
                }

                $stmtDetail->execute([
                    ':pesanan_id' => $pesanan_id,
                    ':buah_id' => $item['id'],
                    ':qty' => $item['qty'],
                    ':subtotal' => $subtotal
                ]);
            }

            $this->conn->commit();
            return ['status' => true, 'pesanan_id' => $pesanan_id, 'total' => $total_harga];
        } catch (Exception $e) {
            $this->conn->rollBack();
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }

    public function getRiwayatPesanan() {
        $query = "SELECT p.*, 
                  GROUP_CONCAT(CONCAT(b.nama_buah, ' (', dp.jumlah_kg, ' kg)') SEPARATOR ', ') AS daftar_buah
                  FROM pesanan p
                  JOIN detail_pesanan dp ON p.id = dp.pesanan_id
                  JOIN buah b ON dp.buah_id = b.id
                  GROUP BY p.id
                  ORDER BY p.tanggal_pesan DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
