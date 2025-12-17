<?php
require_once 'config.php';

/* ===============================
   AMBIL TAHUN (FILTER)
================================ */
$selectedYear = $_GET['year'] ?? null;

// ambil daftar tahun untuk dropdown
$years = [];
$qYear = $conn->query("SELECT DISTINCT Year FROM dimtime ORDER BY Year");
while ($y = $qYear->fetch_assoc()) {
    $years[] = $y['Year'];
}

// default tahun terbaru
if (!$selectedYear) {
    $selectedYear = max($years);
}

/* ===============================
   QUERY JUMLAH CUSTOMER 1 TRANSAKSI
================================ */
$sqlCount = "
SELECT COUNT(*) AS jumlah_customer
FROM (
    SELECT fs.CustomerKey
    FROM factsales fs
    JOIN dimtime dt ON fs.TimeKey = dt.TimeKey
    WHERE dt.Year = $selectedYear
    GROUP BY fs.CustomerKey
    HAVING COUNT(*) = 1
) x
";
$countRes = $conn->query($sqlCount)->fetch_assoc();
$totalCustomer = $countRes['jumlah_customer'] ?? 0;

/* ===============================
   QUERY DETAIL TOP 10 CUSTOMER
================================ */
$sqlDetail = "
SELECT dc.CustomerName, COUNT(*) AS total_transaksi
FROM factsales fs
JOIN dimcustomer dc ON fs.CustomerKey = dc.CustomerKey
JOIN dimtime dt ON fs.TimeKey = dt.TimeKey
WHERE dt.Year = $selectedYear
GROUP BY dc.CustomerName
HAVING total_transaksi = 1
LIMIT 10
";
$detailRes = $conn->query($sqlDetail);
?>

<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">
        Jumlah Pelanggan dengan 1 Transaksi (<?= $selectedYear ?>)
    </h1>

    <!-- FILTER TAHUN -->
    <div class="row mb-4">
        <div class="col-md-3">
            <form method="GET">
                <input type="hidden" name="page" value="charts">
                <input type="hidden" name="chart" value="5">
                <label><strong>Pilih Tahun:</strong></label>
                <select name="year" class="form-control w-5 d-inline" onchange="this.form.submit()">
                    <?php foreach ($years as $y): ?>
                        <option value="<?= $y ?>" <?= ($y == $selectedYear) ? 'selected' : '' ?>>
                            <?= $y ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </form>
        </div>
    </div>

    <!-- CHART -->
    <div class="row">
        <div class="col-xl-8 col-lg-7">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        Jumlah Customer dengan 1 Transaksi
                    </h6>
                </div>
                <div class="card-body">
                    <div class="chart-bar">
                        <canvas id="customerChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- INFO CARD -->
        <div class="col-xl-4 col-lg-5">
            <div class="card shadow mb-4 border-left-info">
                <div class="card-body text-center">
                    <h5>Total Customer</h5>
                    <h1 class="text-info font-weight-bold">
                        <?= $totalCustomer ?>
                    </h1>
                    <small class="text-muted">
                        Pelanggan dengan 1 transaksi (<?= $selectedYear ?>)
                    </small>
                </div>
            </div>
        </div>
    </div>

    <!-- TABEL DETAIL -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        Detail 10 Nama Customer (1 Transaksi)
                    </h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm">
                            <thead class="thead-light">
                                <tr>
                                    <th>No</th>
                                    <th>Nama Pelanggan</th>
                                    <th>Jumlah Transaksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1; while ($row = $detailRes->fetch_assoc()): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= $row['CustomerName'] ?></td>
                                    <td><?= $row['total_transaksi'] ?></td>
                                </tr>
                                <?php endwhile; ?>
                                <?php if ($no == 1): ?>
                                <tr>
                                    <td colspan="3" class="text-center text-muted">
                                        Tidak ada data
                                    </td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- Chart.js -->
<script src="<?= BASE_URL ?>assets/vendor/chart.js/Chart.min.js"></script>

<script>
const ctx = document.getElementById("customerChart");
new Chart(ctx, {
    type: "bar",
    data: {
        labels: ["Customer dengan 1 Transaksi"],
        datasets: [{
            label: "Jumlah Customer",
            data: [<?= $totalCustomer ?>],
            backgroundColor: "#4e73df"
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            yAxes: [{
                ticks: {
                    beginAtZero: true,
                    precision: 0
                }
            }]
        },
        tooltips: {
            callbacks: {
                label: function(tooltipItem) {
                    return tooltipItem.yLabel + " pelanggan";
                }
            }
        }
    }
});
</script>
