<?php
// File: admin/dashboard.php
include 'auth.php';
include '../config/database.php';

// --- LOGIKA DATA REAL-TIME ---

// 1. Pengunjung
$today = date('Y-m-d');
$visit_today = $conn->query("SELECT COUNT(*) as c FROM visitors WHERE access_date = '$today'")->fetch_assoc()['c'];
$visit_total = $conn->query("SELECT COUNT(*) as c FROM visitors")->fetch_assoc()['c'];

// 2. Keuangan (Hanya status 'Selesai' yang dihitung jadi Duit Masuk)
$sql_finance = "SELECT 
    COALESCE(SUM(total_price), 0) as omset_total,
    COALESCE(SUM(profit), 0) as profit_total,
    COALESCE(SUM(CASE WHEN DATE(created_at) = '$today' THEN total_price ELSE 0 END), 0) as omset_today
    FROM orders WHERE status = 'Selesai'"; 

$finance = $conn->query($sql_finance)->fetch_assoc();
$omset_total = $finance['omset_total'];
$profit_total = $finance['profit_total'];
$omset_today = $finance['omset_today'];
$modal_total = $omset_total - $profit_total; // Hitung Total Modal

// 3. Produk Terjual (Hanya dari order Selesai)
$prod = $conn->query("SELECT COALESCE(SUM(qty_cumi),0) as cumi, COALESCE(SUM(qty_bawang),0) as bawang FROM orders WHERE status = 'Selesai'")->fetch_assoc();

// 4. Total Pesanan (Semua status masuk hitungan volume transaksi)
$total_orders = $conn->query("SELECT COUNT(*) as c FROM orders")->fetch_assoc()['c'];

// --- DATA GRAFIK (7 Hari Terakhir) ---
$dates = [];
$chart_visits = [];
$chart_orders = [];
$chart_revenue = [];

for ($i = 6; $i >= 0; $i--) {
    $d = date('Y-m-d', strtotime("-$i days"));
    $dates[] = date('d M', strtotime($d));
    
    // Visit
    $chart_visits[] = $conn->query("SELECT COUNT(*) as c FROM visitors WHERE access_date = '$d'")->fetch_assoc()['c'];
    
    // Order (Checkout Harian)
    $chart_orders[] = $conn->query("SELECT COUNT(*) as c FROM orders WHERE DATE(created_at) = '$d'")->fetch_assoc()['c'];
    
    // Revenue (Omset Harian - Status Selesai)
    $chart_revenue[] = $conn->query("SELECT COALESCE(SUM(total_price), 0) as c FROM orders WHERE status='Selesai' AND DATE(created_at) = '$d'")->fetch_assoc()['c'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Dapur Kusuma</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script> 
</head>
<body class="bg-gray-100 font-sans">
    
    <?php include 'layout_sidebar.php'; ?>

    <main class="md:ml-64 p-8 transition-all duration-300">
        <h2 class="text-3xl font-bold text-gray-800 mb-8 border-b pb-4">Dashboard Utama</h2>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white p-5 rounded-xl shadow border-l-4 border-blue-500 hover:shadow-lg transition">
                <p class="text-gray-500 text-xs uppercase font-bold">Total Pengunjung</p>
                <div class="flex justify-between items-end mt-2">
                    <span class="text-3xl font-bold text-gray-800"><?= number_format($visit_total) ?></span>
                    <span class="text-xs text-blue-600 bg-blue-100 px-2 py-1 rounded font-bold">+<?= $visit_today ?> Hari ini</span>
                </div>
            </div>

            <div class="bg-white p-5 rounded-xl shadow border-l-4 border-green-500 hover:shadow-lg transition">
                <p class="text-gray-500 text-xs uppercase font-bold">Total Pendapatan (Lunas)</p>
                <div class="flex justify-between items-end mt-2">
                    <span class="text-3xl font-bold text-gray-800"><?= formatRupiah($omset_total) ?></span>
                </div>
                <p class="text-xs text-gray-400 mt-2">Hari ini: <span class="text-green-600 font-bold"><?= formatRupiah($omset_today) ?></span></p>
            </div>

            <div class="bg-white p-5 rounded-xl shadow border-l-4 border-yellow-500 hover:shadow-lg transition">
                <p class="text-gray-500 text-xs uppercase font-bold">Keuntungan Bersih</p>
                <span class="text-3xl font-bold text-gray-800 block mt-2"><?= formatRupiah($profit_total) ?></span>
                <p class="text-xs text-yellow-600 mt-2 font-bold">Profit Margin</p>
            </div>

            <div class="bg-white p-5 rounded-xl shadow border-l-4 border-red-500 hover:shadow-lg transition">
                <p class="text-gray-500 text-xs uppercase font-bold">Total Modal</p>
                <span class="text-3xl font-bold text-gray-800 block mt-2"><?= formatRupiah($modal_total) ?></span>
                <p class="text-xs text-red-600 mt-2 font-bold">Pengeluaran Pokok</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
            <div class="bg-white p-6 rounded-xl shadow">
                <h3 class="font-bold text-gray-700 mb-4 flex items-center gap-2">Grafik Kunjungan (7 Hari)</h3>
                <canvas id="chartVisits"></canvas>
            </div>

            <div class="bg-white p-6 rounded-xl shadow">
                <h3 class="font-bold text-gray-700 mb-4 flex items-center gap-2">Grafik Pesanan Masuk</h3>
                <canvas id="chartOrders"></canvas>
            </div>

            <div class="bg-white p-6 rounded-xl shadow flex flex-col items-center">
                <h3 class="font-bold text-gray-700 mb-4 w-full">Komposisi Penjualan (Pcs)</h3>
                <div class="w-2/3">
                    <canvas id="chartProducts"></canvas>
                </div>
                <div class="mt-4 text-center">
                    <p class="text-sm">Sambal Cumi: <b><?= $prod['cumi'] ?></b> | Bawang: <b><?= $prod['bawang'] ?></b></p>
                    <p class="text-xs text-gray-400 italic mt-1">*Dari pesanan berstatus 'Selesai'</p>
                </div>
            </div>

            <div class="bg-white p-6 rounded-xl shadow">
                <h3 class="font-bold text-gray-700 mb-4 flex items-center gap-2">Tren Pendapatan</h3>
                <canvas id="chartRevenue"></canvas>
            </div>
        </div>

    </main>

    <script>
        const labels = <?= json_encode($dates) ?>;
        Chart.defaults.font.family = "'Inter', sans-serif";
        Chart.defaults.color = '#64748B';

        new Chart(document.getElementById('chartVisits'), {
            type: 'line',
            data: { labels: labels, datasets: [{ label: 'Pengunjung', data: <?= json_encode($chart_visits) ?>, borderColor: '#3B82F6', backgroundColor: 'rgba(59, 130, 246, 0.1)', borderWidth: 3, tension: 0.4, fill: true }] },
            options: { scales: { y: { beginAtZero: true } } }
        });

        new Chart(document.getElementById('chartOrders'), {
            type: 'bar',
            data: { labels: labels, datasets: [{ label: 'Pesanan Masuk', data: <?= json_encode($chart_orders) ?>, backgroundColor: '#A855F7', borderRadius: 5 }] },
            options: { scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } } }
        });

        new Chart(document.getElementById('chartProducts'), {
            type: 'doughnut',
            data: { labels: ['Sambal Cumi', 'Sambal Bawang'], datasets: [{ data: [<?= $prod['cumi'] ?>, <?= $prod['bawang'] ?>], backgroundColor: ['#EF4444', '#F59E0B'], borderWidth: 0 }] },
            options: { cutout: '70%' }
        });

        new Chart(document.getElementById('chartRevenue'), {
            type: 'line',
            data: { labels: labels, datasets: [{ label: 'Pendapatan (Rp)', data: <?= json_encode($chart_revenue) ?>, borderColor: '#10B981', backgroundColor: 'rgba(16, 185, 129, 0.1)', fill: true, tension: 0.4, borderWidth: 3 }] },
            options: { scales: { y: { beginAtZero: true } }, plugins: { tooltip: { callbacks: { label: function(c){ return 'Rp ' + c.raw.toLocaleString('id-ID'); } } } } }
        });
    </script>
</body>
</html>