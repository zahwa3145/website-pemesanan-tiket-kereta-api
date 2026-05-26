<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan Tiket Kereta</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="icon" href="assets/icon/favicon.ico">
</head>
<body>
    <div class="container">
        <nav class="navbar">
            <div class="logo">🚄 TiketKereta</div>
            <a href="login.php" class="btn-login">Login Admin</a>
        </nav>

        <div class="form-card">
            <h2>Pemesanan Tiket Kereta</h2>
            <form id="formPemesanan" action="simpan.php" method="POST">
                <div class="form-group">
                    <label>Nama Penumpang</label>
                    <input type="text" name="nama" id="nama" required>
                </div>
                <div class="form-group">
                    <label>Tanggal Pemesanan</label>
                    <input type="date" name="tanggal" id="tanggal" required>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Kota Asal</label>
                        <select name="asal" id="asal" required>
                            <option value="">Pilih Kota</option>
                            <option>Jakarta</option>
                            <option>Bandung</option>
                            <option>Surabaya</option>
                            <option>Yogyakarta</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Kota Tujuan</label>
                        <select name="tujuan" id="tujuan" required>
                            <option value="">Pilih Kota</option>
                            <option>Jakarta</option>
                            <option>Bandung</option>
                            <option>Surabaya</option>
                            <option>Yogyakarta</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label>Kelas Tiket</label>
                    <select name="kelas" id="kelas" required>
                        <option value="">Pilih Kelas</option>
                        <option value="Ekonomi">Ekonomi - Rp100.000</option>
                        <option value="Bisnis">Bisnis - Rp200.000</option>
                        <option value="Eksekutif">Eksekutif - Rp350.000</option>
                    </select>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Jumlah Tiket</label>
                        <input type="number" name="jumlah" id="jumlah" min="1" value="1" required>
                    </div>
                    <div class="form-group">
                        <label>Harga Satuan</label>
                        <input type="text" id="harga" readonly value="Rp0">
                    </div>
                </div>
                <div class="form-group">
                    <label>Total Harga</label>
                    <input type="text" id="total" readonly value="Rp0">
                </div>
                <button type="submit" class="btn-pesan">Pesan Tiket</button>
            </form>
        </div>
    </div>

    <script>
        // Harga otomatis
        const hargaKelas = { Ekonomi: 100000, Bisnis: 200000, Eksekutif: 350000 };
        const kelasSelect = document.getElementById('kelas');
        const jumlahInput = document.getElementById('jumlah');
        const hargaInput = document.getElementById('harga');
        const totalInput = document.getElementById('total');

        function updateHarga() {
            const kelas = kelasSelect.value;
            const jumlah = parseInt(jumlahInput.value) || 0;
            const harga = hargaKelas[kelas] || 0;
            hargaInput.value = 'Rp' + harga.toLocaleString('id-ID');
            totalInput.value = 'Rp' + (harga * jumlah).toLocaleString('id-ID');
        }

        kelasSelect.addEventListener('change', updateHarga);
        jumlahInput.addEventListener('input', updateHarga);
        updateHarga();

        // SweetAlert notifikasi sukses jika ada parameter ?sukses
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('sukses') === '1') {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: 'Tiket berhasil dipesan.',
                timer: 2000,
                showConfirmButton: false
            });
        }
    </script>
</body>
</html>