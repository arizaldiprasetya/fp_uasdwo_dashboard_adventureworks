<?php
require_once 'config.php';

/* ===============================
   AMBIL TAHUN DARI FILTER
================================ */
$selectedYear = $_GET['year'] ?? null;

/* ===============================
   DATA LIST TAHUN (UNTUK FILTER)
================================ */
$yearResult = $conn->query("SELECT DISTINCT Year FROM dimtime ORDER BY Year DESC");
$years = [];
while ($y = $yearResult->fetch_assoc()) {
    $years[] = $y['Year'];
}

/* ===============================
   QUERY UTAMA (TOP 5 PRODUK)
================================ */
$whereYear = "";
if ($selectedYear) {
    $whereYear = "WHERE dt.Year = " . intval($selectedYear);
} else {
    $whereYear = "WHERE dt.Year = (SELECT MAX(Year) FROM dimtime)";
}

$sql = "
SELECT dp.ProductName, SUM(fs.LineTotal) AS total_sales
FROM factsales fs
JOIN dimproduct dp ON fs.ProductKey = dp.ProductKey
JOIN dimtime dt ON fs.TimeKey = dt.TimeKey
$whereYear
GROUP BY dp.ProductName
ORDER BY total_sales DESC
LIMIT 5
";

$res = $conn->query($sql);

$labels = [];
$data = [];

while ($row = $res->fetch_assoc()) {
    $labels[] = $row['ProductName'];
    $data[] = (float)$row['total_sales'];
}
?>

<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">
        Top 5 Produk dengan Penjualan Tertinggi <?= $selectedYear ? "Tahun $selectedYear" : "(1 Tahun Terakhir)" ?>
    </h1>
    
    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">
                        Top 5 Produk dengan Penjualan Tertinggi
                        <?= $selectedYear ? "Tahun $selectedYear" : "Tahun 2004" ?>
                    </h6>

                    <!-- FILTER TAHUN -->
                    <form method="GET" class="form-inline">
                        <input type="hidden" name="page" value="charts">
                        <input type="hidden" name="chart" value="4">

                        <select name="year" class="form-control form-control-sm" onchange="this.form.submit()">
                            <option value="">Tahun Terakhir</option>
                            <?php foreach ($years as $year): ?>
                                <option value="<?= $year ?>" <?= ($year == $selectedYear) ? 'selected' : '' ?>>
                                    <?= $year ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </form>
                </div>

                <!-- Body -->
                <div class="card-body">
                    <div class="chart-bar">
                        <canvas id="chartTopProduct"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ===============================
     CHART.JS
================================ -->
<script src="<?= BASE_URL ?>assets/vendor/chart.js/Chart.min.js"></script>

<script>
const ctx = document.getElementById('chartTopProduct');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?= json_encode($labels) ?>,
        datasets: [{
            label: 'Total Penjualan',
            data: <?= json_encode($data) ?>,
            backgroundColor: '#4e73df',
            borderRadius: 6
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return 'Rp ' + value.toLocaleString();
                    }
                }
            }
        }
    }
});
</script>
