<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
Fresh Market - Segar Setiap Hari</title>
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body>

    <header class="navbar">
        <div class="container nav-content">
            <div class="logo">
                <h1>🍊 
Fresh Market</h1>
                <span>Segar, Manis & Berkualitas</span>
            </div>
            <form action="index.php" method="GET" class="search-box">
                <input type="text" name="cari" placeholder="Cari buah (cth: Mangga, Jeruk)..." value="<?= htmlspecialchars($keyword ?? '') ?>">
                <button type="submit">Cari</button>
            </form>
        </div>
    </header>

    <section class="hero">
        <div class="container">
            <h2>Pilihan Buah Segar Terbaik Untuk Keluarga Anda</h2>
            <p>Dipetik langsung dari petani lokal & impor pilihan. Pesan langsung melalui website!</p>
        </div>
    </section>

    <div class="container">
        <?php if (!empty($pesan_sukses)): ?>
            <div class="alert alert-success">✅ <?= $pesan_sukses ?></div>
        <?php endif; ?>
        <?php if (!empty($pesan_error)): ?>
            <div class="alert alert-error">❌ <?= $pesan_error ?></div>
        <?php endif; ?>
    </div>

    <main class="container main-layout">
        <section class="katalog">
            <h3>Katalog Buah Tersedia <?= !empty($keyword) ? "(Hasil pencarian: '" . htmlspecialchars($keyword) . "')" : "" ?></h3>
            
            <?php if (count($daftar_buah) > 0): ?>
                <div class="grid-buah">
                    <?php foreach ($daftar_buah as $buah): ?>
                        <div class="card">
                            <img src="<?= htmlspecialchars($buah['gambar']) ?>" alt="<?= htmlspecialchars($buah['nama_buah']) ?>">
                            <div class="card-body">
                                <h4><?= htmlspecialchars($buah['nama_buah']) ?></h4>
                                <p class="deskripsi"><?= htmlspecialchars($buah['deskripsi']) ?></p>
                                <div class="meta">
                                    <span class="harga">Rp <?= number_format($buah['harga_per_kg'], 0, ',', '.') ?> / kg</span>
                                    <span class="stok">Stok: <?= $buah['stok_kg'] ?> kg</span>
                                </div>
                                <?php if ($buah['stok_kg'] > 0): ?>
                                    <button type="button" class="btn-beli" onclick="tambahKeranjang(<?= $buah['id'] ?>, '<?= htmlspecialchars($buah['nama_buah'], ENT_QUOTES) ?>', <?= $buah['harga_per_kg'] ?>, <?= $buah['stok_kg'] ?>)">
                                        + Tambah ke Keranjang
                                    </button>
                                <?php else: ?>
                                    <button type="button" class="btn-habis" disabled>Stok Habis</button>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <p>Maaf, buah yang Anda cari tidak ditemukan.</p>
                    <a href="index.php" class="btn-reset">Tampilkan Semua Buah</a>
                </div>
            <?php endif; ?>

            <!-- Tabel Data Pelanggan yang Sudah Membeli (Dari Database) -->
            <div class="riwayat-section">
                <h3>📋 Data Pelanggan & Transaksi Terbaru (Tersimpan di Database)</h3>
                <?php if (count($riwayat_pesanan) > 0): ?>
                    <div class="table-responsive">
                        <table class="tabel-pesanan">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nama Pelanggan</th>
                                    <th>No. HP</th>
                                    <th>Alamat</th>
                                    <th>Buah Dibeli</th>
                                    <th>Total Bayar</th>
                                    <th>Waktu</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($riwayat_pesanan as $row): ?>
                                    <tr>
                                        <td>#<?= $row['id'] ?></td>
                                        <td><strong><?= htmlspecialchars($row['nama_pelanggan']) ?></strong></td>
                                        <td><?= htmlspecialchars($row['no_hp']) ?></td>
                                        <td><?= htmlspecialchars($row['alamat']) ?></td>
                                        <td><?= htmlspecialchars($row['daftar_buah']) ?></td>
                                        <td>Rp <?= number_format($row['total_harga'], 0, ',', '.') ?></td>
                                        <td><?= date('d/m/Y H:i', strtotime($row['tanggal_pesan'])) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="kosong">Belum ada transaksi pembelian tercatat di database.</p>
                <?php endif; ?>
            </div>
        </section>

        <!-- Keranjang & Form Checkout Langsung ke Database -->
        <aside class="keranjang">
            <h3>🛒 Keranjang & Checkout</h3>
            <ul id="list-keranjang">
                <li class="kosong">Belum ada buah dipilih.</li>
            </ul>
            <div class="total-box">
                <span>Total Bayar:</span>
                <strong id="total-harga">Rp 0</strong>
            </div>

            <form action="index.php" method="POST" id="form-checkout" onsubmit="return validasiCheckout()">
                <input type="hidden" name="keranjang_json" id="keranjang_json">
                
                <div class="form-group">
                    <label>Nama Lengkap Pelanggan</label>
                    <input type="text" name="nama_pelanggan" placeholder="Masukkan nama Anda" required>
                </div>
                
                <div class="form-group">
                    <label>Nomor HP / Telepon</label>
                    <input type="text" name="no_hp" placeholder="Contoh: 08123456789" required>
                </div>
                
                <div class="form-group">
                    <label>Alamat Pengiriman</label>
                    <textarea name="alamat" rows="2" placeholder="Masukkan alamat lengkap" required></textarea>
                </div>

                <button type="submit" name="checkout" class="btn-checkout">Simpan Pesanan Sekarang</button>
            </form>
        </aside>
    </main>

    <footer>
        <p>&copy; <?= date('Y') ?> 
Fresh Market. Melayani dengan Sepenuh Hati.</p>
    </footer>

    <script>
        let keranjang = [];

        function tambahKeranjang(id, nama, harga, maxStok) {
            const index = keranjang.findIndex(item => item.id === id);
            if (index > -1) {
                if (keranjang[index].qty < maxStok) {
                    keranjang[index].qty += 1;
                } else {
                    alert('Jumlah melebihi stok tersedia (' + maxStok + ' kg)!');
                    return;
                }
            } else {
                keranjang.push({ id, nama, harga, qty: 1 });
            }
            renderKeranjang();
        }

        function hapusItem(index) {
            keranjang.splice(index, 1);
            renderKeranjang();
        }

        function renderKeranjang() {
            const listEl = document.getElementById('list-keranjang');
            const totalEl = document.getElementById('total-harga');
            listEl.innerHTML = '';

            if (keranjang.length === 0) {
                listEl.innerHTML = '<li class="kosong">Belum ada buah dipilih.</li>';
                totalEl.innerText = 'Rp 0';
                return;
            }

            let total = 0;
            keranjang.forEach((item, idx) => {
                const subtotal = item.harga * item.qty;
                total += subtotal;
                listEl.innerHTML += `
                    <li class="item-keranjang">
                        <div>
                            <strong>${item.nama}</strong><br>
                            <small>${item.qty} kg x Rp ${item.harga.toLocaleString('id-ID')}</small>
                        </div>
                        <div>
                            <span>Rp ${subtotal.toLocaleString('id-ID')}</span>
                            <button type="button" class="btn-hapus" onclick="hapusItem(${idx})">x</button>
                        </div>
                    </li>
                `;
            });

            totalEl.innerText = 'Rp ' + total.toLocaleString('id-ID');
        }

        function validasiCheckout() {
            if (keranjang.length === 0) {
                alert('Silakan pilih minimal 1 buah ke keranjang terlebih dahulu!');
                return false;
            }
            document.getElementById('keranjang_json').value = JSON.stringify(keranjang);
            return true;
        }
    </script>
</body>
</html>
