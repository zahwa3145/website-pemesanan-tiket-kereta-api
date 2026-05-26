<?php 
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}
require 'koneksi.php';

// Cek koneksi database
if ($conn->connect_error) {
    die("Koneksi database gagal: " . $conn->connect_error);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Tiket Kereta</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <link rel="icon" href="assets/icon/favicon.ico">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #f0f4f8;
            color: #1e293b;
        }

        .dashboard {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 260px;
            background: linear-gradient(135deg, #1e3a5f 0%, #0f2b44 100%);
            color: white;
            padding: 2rem 1rem;
            box-shadow: 4px 0 20px rgba(0,0,0,0.1);
        }

        .sidebar h2 {
            font-size: 1.5rem;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid #d4af37;
            display: inline-block;
        }

        .sidebar ul {
            list-style: none;
            margin-top: 2rem;
        }

        .sidebar ul li {
            margin-bottom: 1rem;
        }

        .sidebar ul li a {
            color: white;
            text-decoration: none;
            display: block;
            padding: 0.75rem 1rem;
            border-radius: 8px;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .sidebar ul li a:hover {
            background: rgba(212, 175, 55, 0.2);
            padding-left: 1.5rem;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            padding: 2rem;
            overflow-x: auto;
        }

        .topbar {
            margin-bottom: 2rem;
        }

        .topbar h1 {
            font-size: 1.8rem;
            color: #1e3a5f;
            font-weight: 700;
        }

        /* Cards */
        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .card {
            background: white;
            padding: 1.5rem;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.07);
            transition: transform 0.2s ease;
            border-left: 4px solid #d4af37;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 15px rgba(0,0,0,0.1);
        }

        .card h3 {
            font-size: 0.9rem;
            color: #64748b;
            margin-bottom: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .card p {
            font-size: 1.5rem;
            font-weight: 700;
            color: #1e3a5f;
        }

        /* Charts */
        .charts {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .chart-box {
            background: white;
            padding: 1.5rem;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.07);
        }

        .chart-box canvas {
            max-height: 300px;
            width: 100% !important;
        }

        /* AI Box */
        .ai-box {
            background: linear-gradient(135deg, #1e3a5f 0%, #0f2b44 100%);
            color: white;
            padding: 2rem;
            border-radius: 12px;
            margin-bottom: 2rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .ai-box h2 {
            margin-bottom: 1.5rem;
            font-size: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .ai-item {
            background: rgba(255,255,255,0.1);
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            border-left: 3px solid #d4af37;
        }

        .ai-item strong {
            color: #d4af37;
        }

        /* Table Section */
        .table-section {
            background: white;
            padding: 1.5rem;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.07);
        }

        .table-section h2 {
            color: #1e3a5f;
            margin-bottom: 1rem;
        }

        #searchInput {
            width: 100%;
            max-width: 300px;
            padding: 0.75rem;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            margin-bottom: 1rem;
            font-size: 0.9rem;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            overflow-x: auto;
            display: block;
        }

        th, td {
            padding: 0.75rem;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }

        th {
            background: #f8fafc;
            color: #1e3a5f;
            font-weight: 600;
        }

        tr:hover {
            background: #f8fafc;
        }

        .btn-hapus {
            background: #ef4444;
            color: white;
            padding: 0.4rem 0.8rem;
            border-radius: 6px;
            text-decoration: none;
            font-size: 0.85rem;
            transition: background 0.2s;
        }

        .btn-hapus:hover {
            background: #dc2626;
        }

        .pagination {
            margin-top: 1.5rem;
            display: flex;
            gap: 0.5rem;
            justify-content: center;
        }

        .pagination a {
            padding: 0.5rem 1rem;
            background: #f1f5f9;
            color: #1e3a5f;
            text-decoration: none;
            border-radius: 6px;
            transition: all 0.2s;
        }

        .pagination a:hover, .pagination a.active {
            background: #d4af37;
            color: #1e3a5f;
        }

        @media (max-width: 768px) {
            .dashboard {
                flex-direction: column;
            }
            .sidebar {
                width: 100%;
            }
            .charts {
                grid-template-columns: 1fr;
            }
            .cards {
                grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            }
        }
    </style>
</head>
<body>
<div class="dashboard">
    <aside class="sidebar">
        <h2>🚄 Admin Panel</h2>
        <ul>
            <li><a href="dashboard.php">📊 Dashboard</a></li>
            <li><a href="logout.php">🚪 Logout</a></li>
        </ul>
    </aside>
    <main class="main-content">
        <header class="topbar">
            <h1>Dashboard Tiket Kereta Api</h1>
        </header>

        <?php
        // Cek apakah tabel pemesanan ada data
        $checkTable = $conn->query("SHOW TABLES LIKE 'tabel_pemesanan'");
        if ($checkTable->num_rows == 0) {
            echo '<div style="background:#fee2e2; padding:1rem; border-radius:8px; margin-bottom:1rem; color:#991b1b;">
                    ⚠️ Tabel "tabel_pemesanan" tidak ditemukan. Pastikan database sudah diimport dengan benar.
                  </div>';
        }

        // Total pendapatan
        $result = $conn->query("SELECT COALESCE(SUM(total_harga), 0) as total FROM tabel_pemesanan");
        $totalPendapatan = $result->fetch_assoc()['total'] ?? 0;

        // Total tiket terjual
        $result = $conn->query("SELECT COALESCE(SUM(jumlah_tiket), 0) as total FROM tabel_pemesanan");
        $totalTiket = $result->fetch_assoc()['total'] ?? 0;

        // Total pemesanan
        $result = $conn->query("SELECT COUNT(*) as total FROM tabel_pemesanan");
        $totalPemesanan = $result->fetch_assoc()['total'] ?? 0;

        // Tanggal terbanyak & tersedikit
        $tanggalTerbanyak = '-';
        $tanggalTersedikit = '-';
        $result = $conn->query("SELECT tanggal_pemesanan, COUNT(*) as cnt FROM tabel_pemesanan GROUP BY tanggal_pemesanan ORDER BY cnt DESC LIMIT 1");
        if ($result && $row = $result->fetch_assoc()) {
            $tanggalTerbanyak = $row['tanggal_pemesanan'];
        }
        $result = $conn->query("SELECT tanggal_pemesanan, COUNT(*) as cnt FROM tabel_pemesanan GROUP BY tanggal_pemesanan ORDER BY cnt ASC LIMIT 1");
        if ($result && $row = $result->fetch_assoc()) {
            $tanggalTersedikit = $row['tanggal_pemesanan'];
        }

        // Tujuan terbanyak & tersedikit
        $tujuanTerbanyak = '-';
        $tujuanTersedikit = '-';
        $result = $conn->query("SELECT kota_tujuan, COUNT(*) as cnt FROM tabel_pemesanan GROUP BY kota_tujuan ORDER BY cnt DESC LIMIT 1");
        if ($result && $row = $result->fetch_assoc()) {
            $tujuanTerbanyak = $row['kota_tujuan'];
        }
        $result = $conn->query("SELECT kota_tujuan, COUNT(*) as cnt FROM tabel_pemesanan GROUP BY kota_tujuan ORDER BY cnt ASC LIMIT 1");
        if ($result && $row = $result->fetch_assoc()) {
            $tujuanTersedikit = $row['kota_tujuan'];
        }

        // Rata-rata tiket per pemesanan
        $rataTiket = $totalPemesanan > 0 ? round($totalTiket / $totalPemesanan, 1) : 0;
        ?>

        <div class="cards">
            <div class="card"><h3>💰 Total Pendapatan</h3><p>Rp <?= number_format($totalPendapatan,0,',','.') ?></p></div>
            <div class="card"><h3>🎫 Tiket Terjual</h3><p><?= number_format($totalTiket) ?></p></div>
            <div class="card"><h3>📋 Total Pemesanan</h3><p><?= number_format($totalPemesanan) ?></p></div>
            <div class="card"><h3>📊 Rata-rata Tiket</h3><p><?= $rataTiket ?> tiket</p></div>
            <div class="card"><h3>📅 Tanggal Terbanyak</h3><p><?= htmlspecialchars($tanggalTerbanyak) ?></p></div>
            <div class="card"><h3>📅 Tanggal Tersedikit</h3><p><?= htmlspecialchars($tanggalTersedikit) ?></p></div>
            <div class="card"><h3>📍 Tujuan Terbanyak</h3><p><?= htmlspecialchars($tujuanTerbanyak) ?></p></div>
            <div class="card"><h3>📍 Tujuan Tersedikit</h3><p><?= htmlspecialchars($tujuanTersedikit) ?></p></div>
        </div>

        <!-- Charts -->
        <div class="charts">
            <div class="chart-box">
                <canvas id="barChart"></canvas>
            </div>
            <div class="chart-box">
                <canvas id="pieChart"></canvas>
            </div>
            <div class="chart-box">
                <canvas id="lineChart"></canvas>
            </div>
            <div class="chart-box">
                <canvas id="doughnutChart"></canvas>
            </div>
        </div>

        <!-- AI RECOMMENDATION -->
        <div class="ai-box">
            <h2>🤖 AI Recommendation System</h2>
            
            <div class="ai-item">
                <strong>🎯 Tujuan Favorit:</strong>
                Berdasarkan data pemesanan, kota <b><?= htmlspecialchars($tujuanTerbanyak) ?></b> menjadi tujuan paling diminati dengan total pemesanan tertinggi.
                <br><small>📌 Rekomendasi: Tambahkan jadwal dan gerbong untuk rute menuju <?= htmlspecialchars($tujuanTerbanyak) ?>.</small>
            </div>

            <div class="ai-item">
                <strong>📈 Analisis Penjualan:</strong>
                Total tiket terjual sebanyak <b><?= number_format($totalTiket) ?></b> tiket dari <b><?= number_format($totalPemesanan) ?></b> transaksi.
                Rata-rata pembelian <b><?= $rataTiket ?></b> tiket per pemesanan.
                <br><small>📌 Rekomendasi: Promosikan paket keluarga untuk meningkatkan jumlah tiket per transaksi.</small>
            </div>

            <div class="ai-item">
                <strong>⚡ Strategi Promo:</strong>
                Tanggal <b><?= htmlspecialchars($tanggalTersedikit) ?></b> memiliki pemesanan terendah.
                <br><small>🎯 Rekomendasi: Berikan diskon khusus atau promo flash sale pada tanggal <?= htmlspecialchars($tanggalTersedikit) ?> untuk meningkatkan okupansi.</small>
            </div>

            <div class="ai-item">
                <strong>💡 Insight Bisnis:</strong>
                Total pendapatan mencapai <b>Rp <?= number_format($totalPendapatan,0,',','.') ?></b>.
                <?php if ($totalPendapatan > 10000000): ?>
                <span style="color:#d4af37;">✅ Performa penjualan sangat baik! Pertahankan strategi pemasaran.</span>
                <?php else: ?>
                <span style="color:#fbbf24;">⚠️ Perlu peningkatan strategi promosi untuk mencapai target.</span>
                <?php endif; ?>
            </div>
        </div>

        <!-- Tabel Data -->
        <div class="table-section">
            <h2>📋 Data Pemesanan Terbaru</h2>
            <input type="text" id="searchInput" placeholder="🔍 Cari nama penumpang..." onkeyup="searchTable()">
            <div style="overflow-x: auto;">
                <table id="dataTable">
                    <thead>
                        <tr>
                            <th>No</th><th>Nama</th><th>Tanggal</th><th>Asal</th><th>Tujuan</th><th>Kelas</th><th>Jumlah</th><th>Total</th><th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $limit = 5;
                        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
                        $offset = ($page - 1) * $limit;
                        $result = $conn->query("SELECT * FROM tabel_pemesanan ORDER BY id DESC LIMIT $offset, $limit");
                        if ($result && $result->num_rows > 0) {
                            $no = $offset + 1;
                            while ($row = $result->fetch_assoc()) {
                                echo '<tr>' .
                                    '<td>' . $no . '</td>' .
                                    '<td>' . htmlspecialchars($row['nama_penumpang']) . '</td>' .
                                    '<td>' . htmlspecialchars($row['tanggal_pemesanan']) . '</td>' .
                                    '<td>' . htmlspecialchars($row['kota_asal']) . '</td>' .
                                    '<td>' . htmlspecialchars($row['kota_tujuan']) . '</td>' .
                                    '<td>' . htmlspecialchars($row['kelas_tiket']) . '</td>' .
                                    '<td>' . htmlspecialchars($row['jumlah_tiket']) . '</td>' .
                                    '<td>Rp ' . number_format($row['total_harga'], 0, ',', '.') . '</td>' .
                                    '<td><a href="hapus.php?id=' . intval($row['id']) . '" class="btn-hapus" onclick="return confirm(\'Yakin hapus data ini?\')">Hapus</a></td>' .
                                '</tr>';
                                $no++;
                            }
                        } else {
                            echo '<tr><td colspan="9" style="text-align:center;">Belum ada data pemesanan</td></tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            <?php
            $totalData = 0;
            $resultCount = $conn->query("SELECT COUNT(*) as total FROM tabel_pemesanan");
            if ($resultCount) {
                $totalData = $resultCount->fetch_assoc()['total'];
            }
            $totalPages = $totalData > 0 ? ceil($totalData / $limit) : 1;
            if ($totalPages > 1) {
                echo "<div class='pagination'>";
                for ($i=1; $i<=$totalPages; $i++) {
                    $activeClass = ($i==$page) ? 'active' : '';
                    echo "<a href='?page=$i' class='$activeClass'>$i</a>";
                }
                echo "</div>";
            }
            ?>
        </div>
    </main>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    // Ambil data dari PHP
    const chartData = <?php
        // Data untuk Bar Chart (per kelas tiket - jumlah tiket)
        $barQuery = $conn->query("SELECT kelas_tiket, COALESCE(SUM(jumlah_tiket), 0) as total FROM tabel_pemesanan GROUP BY kelas_tiket");
        $barLabels = [];
        $barData = [];
        while($row = $barQuery->fetch_assoc()){
            $barLabels[] = $row['kelas_tiket'];
            $barData[] = (int)$row['total'];
        }
        
        // Data untuk Pie Chart (per kota tujuan - jumlah pemesanan)
        $pieQuery = $conn->query("SELECT kota_tujuan, COUNT(*) as total FROM tabel_pemesanan GROUP BY kota_tujuan");
        $pieLabels = [];
        $pieData = [];
        while($row = $pieQuery->fetch_assoc()){
            $pieLabels[] = $row['kota_tujuan'];
            $pieData[] = (int)$row['total'];
        }
        
        // Data untuk Line Chart (per tanggal - jumlah pemesanan)
        $lineQuery = $conn->query("SELECT tanggal_pemesanan, COUNT(*) as total FROM tabel_pemesanan GROUP BY tanggal_pemesanan ORDER BY tanggal_pemesanan ASC");
        $lineLabels = [];
        $lineData = [];
        while($row = $lineQuery->fetch_assoc()){
            $lineLabels[] = $row['tanggal_pemesanan'];
            $lineData[] = (int)$row['total'];
        }
        
        // Data untuk Doughnut Chart (per kelas tiket - jumlah pemesanan)
        $donutQuery = $conn->query("SELECT kelas_tiket, COUNT(*) as total FROM tabel_pemesanan GROUP BY kelas_tiket");
        $donutLabels = [];
        $donutData = [];
        while($row = $donutQuery->fetch_assoc()){
            $donutLabels[] = $row['kelas_tiket'];
            $donutData[] = (int)$row['total'];
        }
        
        echo json_encode([
            'barLabels' => $barLabels,
            'barData' => $barData,
            'pieLabels' => $pieLabels,
            'pieData' => $pieData,
            'lineLabels' => $lineLabels,
            'lineData' => $lineData,
            'donutLabels' => $donutLabels,
            'donutData' => $donutData
        ]);
    ?>;

    // 1. BAR CHART (Jumlah Tiket per Kelas)
    if (document.getElementById('barChart')) {
        new Chart(document.getElementById('barChart'), {
            type: 'bar',
            data: {
                labels: chartData.barLabels.length ? chartData.barLabels : ['Tidak ada data'],
                datasets: [{
                    label: 'Jumlah Tiket Terjual',
                    data: chartData.barData.length ? chartData.barData : [0],
                    backgroundColor: ['#1e3a5f', '#d4af37', '#2c5282', '#34495e'],
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    title: {
                        display: true,
                        text: '📊 Penjualan Tiket per Kelas',
                        font: { size: 14, weight: 'bold' }
                    },
                    legend: { position: 'top' }
                }
            }
        });
    }

    // 2. PIE CHART (Distribusi Pemesanan per Tujuan)
    if (document.getElementById('pieChart')) {
        new Chart(document.getElementById('pieChart'), {
            type: 'pie',
            data: {
                labels: chartData.pieLabels.length ? chartData.pieLabels : ['Tidak ada data'],
                datasets: [{
                    data: chartData.pieData.length ? chartData.pieData : [1],
                    backgroundColor: ['#1e3a5f', '#d4af37', '#2c5282', '#34495e', '#e67e22'],
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    title: {
                        display: true,
                        text: '🎯 Distribusi Pemesanan per Kota Tujuan',
                        font: { size: 14, weight: 'bold' }
                    },
                    legend: { position: 'bottom' }
                }
            }
        });
    }

    // 3. LINE CHART (Trend Pemesanan per Tanggal)
    if (document.getElementById('lineChart')) {
        new Chart(document.getElementById('lineChart'), {
            type: 'line',
            data: {
                labels: chartData.lineLabels.length ? chartData.lineLabels : ['Tidak ada data'],
                datasets: [{
                    label: 'Jumlah Pemesanan',
                    data: chartData.lineData.length ? chartData.lineData : [0],
                    borderColor: '#d4af37',
                    backgroundColor: 'rgba(212, 175, 55, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.3,
                    pointBackgroundColor: '#1e3a5f',
                    pointBorderColor: '#d4af37',
                    pointRadius: 5,
                    pointHoverRadius: 7
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    title: {
                        display: true,
                        text: '📈 Trend Pemesanan Harian',
                        font: { size: 14, weight: 'bold' }
                    },
                    legend: { position: 'top' }
                }
            }
        });
    }

    // 4. DOUGHNUT CHART (Persentase Pemesanan per Kelas Tiket)
    if (document.getElementById('doughnutChart')) {
        new Chart(document.getElementById('doughnutChart'), {
            type: 'doughnut',
            data: {
                labels: chartData.donutLabels.length ? chartData.donutLabels : ['Tidak ada data'],
                datasets: [{
                    data: chartData.donutData.length ? chartData.donutData : [1],
                    backgroundColor: ['#1e3a5f', '#d4af37', '#2c5282', '#34495e'],
                    borderWidth: 2,
                    borderColor: '#fff',
                    cutout: '60%'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    title: {
                        display: true,
                        text: '🎟️ Persentase Pemesanan per Kelas Tiket',
                        font: { size: 14, weight: 'bold' }
                    },
                    legend: { position: 'bottom' },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                let label = context.label || '';
                                let value = context.raw || 0;
                                let total = context.dataset.data.reduce((a, b) => a + b, 0);
                                let percentage = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
                                return `${label}: ${value} pemesanan (${percentage}%)`;
                            }
                        }
                    }
                }
            }
        });
    }
});

// Fungsi pencarian tabel
function searchTable() {
    const input = document.getElementById('searchInput');
    if (!input) return;
    
    const filter = input.value.toLowerCase();
    const table = document.getElementById('dataTable');
    if (!table) return;
    
    const rows = table.getElementsByTagName('tr');
    
    for (let i = 1; i < rows.length; i++) {
        const nameCell = rows[i].getElementsByTagName('td')[1];
        if (nameCell) {
            const nameValue = nameCell.textContent || nameCell.innerText;
            if (nameValue.toLowerCase().indexOf(filter) > -1) {
                rows[i].style.display = '';
            } else {
                rows[i].style.display = 'none';
            }
        }
    }
}
</script>
</body>
</html>