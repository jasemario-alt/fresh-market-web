<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

$conn = new mysqli("localhost", "root", "", "db_toko_siagian");
if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "Koneksi database gagal"]);
    exit;
}

$input = json_decode(file_get_contents("php://input"), true);

$nama_pelanggan = $conn->real_escape_string($input['nama_pelanggan'] ?? '');
$no_hp          = $conn->real_escape_string($input['no_hp'] ?? '');
$alamat         = $conn->real_escape_string($input['alamat'] ?? '');
$items          = $input['items'] ?? [];

if (empty($nama_pelanggan) || empty($items) || !is_array($items)) {
    echo json_encode(["status" => "error", "message" => "Data pemesan atau keranjang kosong"]);
    exit;
}

$conn->begin_transaction();

try {
    $total_harga_keseluruhan = 0;
    $detail_valid = [];
    $ringkasan_buah = [];

    foreach ($items as $item) {
        $buah_id   = (int)($item['buah_id'] ?? 0);
        $jumlah_kg = (int)($item['jumlah_kg'] ?? 0);

        if ($buah_id <= 0 || $jumlah_kg <= 0) {
            throw new Exception("Jumlah item tidak valid");
        }

        $qBuah = $conn->query("SELECT nama_buah, harga_per_kg, stok_kg FROM buah WHERE id = $buah_id FOR UPDATE");
        if (!$qBuah || $qBuah->num_rows === 0) {
            throw new Exception("Buah dengan ID $buah_id tidak ditemukan");
        }

        $buah = $qBuah->fetch_assoc();
        if ((int)$buah['stok_kg'] < $jumlah_kg) {
            throw new Exception("Stok " . $buah['nama_buah'] . " tidak mencukupi (tersisa " . $buah['stok_kg'] . " kg)");
        }

        $harga_satuan = (int)$buah['harga_per_kg'];
        $subtotal     = $harga_satuan * $jumlah_kg;
        $total_harga_keseluruhan += $subtotal;

        $ringkasan_buah[] = $buah['nama_buah'] . " (" . $jumlah_kg . " kg)";

        $detail_valid[] = [
            'buah_id'   => $buah_id,
            'jumlah_kg' => $jumlah_kg,
            'subtotal'  => $subtotal
        ];
    }

    $detail_buah_str = $conn->real_escape_string(implode(", ", $ringkasan_buah));

    $sqlPesanan = "INSERT INTO pesanan (nama_pelanggan, no_hp, alamat, detail_buah, total_harga) 
                   VALUES ('$nama_pelanggan', '$no_hp', '$alamat', '$detail_buah_str', $total_harga_keseluruhan)";
    if (!$conn->query($sqlPesanan)) {
        throw new Exception("Gagal menyimpan data pesanan");
    }
    $pesanan_id = $conn->insert_id;

    foreach ($detail_valid as $det) {
        $b_id = $det['buah_id'];
        $jml  = $det['jumlah_kg'];
        $sub  = $det['subtotal'];

        $sqlDetail = "INSERT INTO detail_pesanan (pesanan_id, buah_id, jumlah_kg, subtotal) 
                      VALUES ($pesanan_id, $b_id, $jml, $sub)";
        if (!$conn->query($sqlDetail)) {
            throw new Exception("Gagal menyimpan detail pesanan");
        }

        $sqlStok = "UPDATE buah SET stok_kg = stok_kg - $jml WHERE id = $b_id";
        if (!$conn->query($sqlStok)) {
            throw new Exception("Gagal memperbarui stok buah");
        }
    }

    $conn->commit();
    echo json_encode([
        "status" => "success",
        "message" => "Pesanan berhasil disimpan (" . count($detail_valid) . " jenis buah)"
    ]);
} catch (Exception $e) {
    $conn->rollback();
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
