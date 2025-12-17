<?php
require_once 'config.php';

/* ================= KPI QUERY ================= */
$qTotal = $conn->query("
    SELECT 
        SUM(TotalDue) AS total_revenue,
        SUM(OrderQty) AS total_qty,
        SUM(LineTotal) AS total_penjualan,
        COUNT(FactSalesID) AS total_transaksi
    FROM factsales
");
$kpi = $qTotal->fetch_assoc();

/* ===== JUMLAH METODE PENGIRIMAN ===== */
$qShip = $conn->query("
    SELECT COUNT(ShipMethodKey) AS total_shipmethod
    FROM dimshipmethod
");
$ship = $qShip->fetch_assoc();

/* ================= TREND PER TAHUN ================= */
$qTrend = $conn->query("
    SELECT 
        t.Year,
        SUM(f.TotalDue) AS revenue,
        SUM(f.OrderQty) AS qty,
        SUM(f.LineTotal) AS penjualan,
        COUNT(f.FactSalesID) AS transaksi
    FROM factsales f
    JOIN dimtime t ON f.TimeKey = t.TimeKey
    GROUP BY t.Year
    ORDER BY t.Year
");

$years = [];
$revenues = [];
$qtys = [];
$penjualans = [];
$transaksis = [];

while ($row = $qTrend->fetch_assoc()) {
    $years[] = $row['Year'];
    $revenues[] = $row['revenue'];
    $qtys[] = $row['qty'];
    $penjualans[] = $row['penjualan'];
    $transaksis[] = $row['transaksi'];
}
?>

<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">Sales Overview</h1>

    <!-- ================= KPI ROW ================= -->
    <div class="row">

        <!-- Total Revenue -->
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Revenue
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                Rp <?= number_format($kpi['total_revenue']) ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Qty Terjual -->
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Total Unit Produk Yang Terjual
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?= number_format($kpi['total_qty']) ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Penjualan (LineTotal) -->
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Total Penjualan
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                Rp <?= number_format($kpi['total_penjualan']) ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-shopping-cart fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Jumlah Transaksi -->
        <div class="col-xl-6 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Jumlah Transaksi
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?= number_format($kpi['total_transaksi']) ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-receipt fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Jumlah Metode Pengiriman -->
        <div class="col-xl-6 col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                Jumlah Metode Pengiriman
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?= number_format($ship['total_shipmethod']) ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-truck fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- ================= CHARTS ================= -->

    <!-- Trend Revenue -->
    <div class="card shadow mb-4">
        <div class="card-header font-weight-bold text-primary">
            Trend Revenue Per Tahun
        </div>
        <div class="card-body">
            <canvas id="chartRevenue"></canvas>
        </div>
    </div>

    <!-- Trend Qty -->
    <div class="card shadow mb-4">
        <div class="card-header font-weight-bold text-success">
            Trend Total Qty Yang Terjual Per Tahun
        </div>
        <div class="card-body">
            <canvas id="chartQty"></canvas>
        </div>
    </div>

    <!-- Trend Penjualan -->
    <div class="card shadow mb-4">
        <div class="card-header font-weight-bold text-info">
            Trend Penjualan Per Tahun
        </div>
        <div class="card-body">
            <canvas id="chartPenjualan"></canvas>
        </div>
    </div>

    <!-- Trend Transaksi -->
    <div class="card shadow mb-4">
        <div class="card-header font-weight-bold text-warning">
            Trend Jumlah Transaksi Per Tahun
        </div>
        <div class="card-body">
            <canvas id="chartTransaksi"></canvas>
        </div>
    </div>

</div>

<script src="<?= BASE_URL ?>assets/vendor/chart.js/Chart.min.js"></script>

<script>
const labels = <?= json_encode($years) ?>;

// Revenue
new Chart(document.getElementById('chartRevenue'), {
    type: 'line',
    data: {
        labels: labels,
        datasets: [{
            label: 'Total Revenue',
            data: <?= json_encode($revenues) ?>,
            borderColor: '#4e73df',
            fill: false
        }]
    }
});

// Qty
new Chart(document.getElementById('chartQty'), {
    type: 'line',
    data: {
        labels: labels,
        datasets: [{
            label: 'Total Qty',
            data: <?= json_encode($qtys) ?>,
            borderColor: '#1cc88a',
            fill: false
        }]
    }
});

// Penjualan
new Chart(document.getElementById('chartPenjualan'), {
    type: 'line',
    data: {
        labels: labels,
        datasets: [{
            label: 'Total Penjualan',
            data: <?= json_encode($penjualans) ?>,
            borderColor: '#36b9cc',
            fill: false
        }]
    }
});

// Transaksi
new Chart(document.getElementById('chartTransaksi'), {
    type: 'line',
    data: {
        labels: labels,
        datasets: [{
            label: 'Jumlah Transaksi',
            data: <?= json_encode($transaksis) ?>,
            borderColor: '#f6c23e',
            fill: false
        }]
    }
});
</script>
