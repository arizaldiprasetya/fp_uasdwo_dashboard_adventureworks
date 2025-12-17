<?php
require_once 'config.php';

/* =====================================================
   QUERY 1: RATA-RATA WAKTU PENGIRIMAN
===================================================== */
$sqlAvg = "
SELECT 
    dsm.ShipMethodName,
    ROUND(AVG(fs.DeliveryDays), 2) AS avg_days
FROM factsales fs
JOIN dimshipmethod dsm 
    ON fs.ShipMethodKey = dsm.ShipMethodKey
GROUP BY dsm.ShipMethodName
ORDER BY avg_days ASC
";
$resAvg = $conn->query($sqlAvg);

$labelsAvg = [];
$dataAvg   = [];

while ($row = $resAvg->fetch_assoc()) {
    $labelsAvg[] = $row['ShipMethodName'];
    $dataAvg[]   = (float)$row['avg_days'];
}

/* =====================================================
   QUERY 2: JUMLAH TRANSAKSI PER METODE PENGIRIMAN
===================================================== */
$sqlCount = "
SELECT 
    dsm.ShipMethodName,
    COUNT(fs.FactSalesID) AS total_transaksi
FROM factsales fs
JOIN dimshipmethod dsm 
    ON fs.ShipMethodKey = dsm.ShipMethodKey
GROUP BY dsm.ShipMethodName
ORDER BY total_transaksi DESC
";
$resCount = $conn->query($sqlCount);

$labelsCount = [];
$dataCount   = [];

while ($row = $resCount->fetch_assoc()) {
    $labelsCount[] = $row['ShipMethodName'];
    $dataCount[]   = (int)$row['total_transaksi'];
}
?>

<!-- =====================================================
     PAGE CONTENT
===================================================== -->
<div class="container-fluid">

    <!-- PAGE HEADING -->
    <h1 class="h3 mb-4 text-gray-800">
        Rata-rata Waktu Pengiriman per Metode Pengiriman Berdasarkan Delivery Days
    </h1>

    <div class="row">

        <!-- ===============================
             CHART 1: RATA-RATA DELIVERY DAYS
        ================================ -->
        <div class="col-xl-12 col-lg-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        Rata-rata Waktu Pengiriman (Hari)
                    </h6>
                </div>
                <div class="card-body">
                    <div class="chart-bar" style="height:300px;">
                        <canvas id="chartAvgDelivery"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- ===============================
             CHART 2: JUMLAH TRANSAKSI
        ================================ -->
        <div class="col-xl-12 col-lg-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        Jumlah Transaksi per Metode Pengiriman
                    </h6>
                </div>
                <div class="card-body">
                    <div class="chart-bar" style="height:300px;">
                        <canvas id="chartUsage"></canvas>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- =====================================================
     CHART.JS
===================================================== -->
<script src="<?= BASE_URL ?>assets/vendor/chart.js/Chart.min.js"></script>

<script>
// ===============================
// CHART 1: AVG DELIVERY DAYS
// ===============================
new Chart(document.getElementById('chartAvgDelivery'), {
    type: 'bar',
    data: {
        labels: <?= json_encode($labelsAvg) ?>,
        datasets: [{
            label: 'Rata-rata Hari',
            data: <?= json_encode($dataAvg) ?>,
            backgroundColor: '#1cc88a',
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
                title: {
                    display: true,
                    text: 'Hari'
                }
            }
        }
    }
});

// ===============================
// CHART 2: TOTAL TRANSAKSI
// ===============================
new Chart(document.getElementById('chartUsage'), {
    type: 'bar',
    data: {
        labels: <?= json_encode($labelsCount) ?>,
        datasets: [{
            label: 'Jumlah Transaksi',
            data: <?= json_encode($dataCount) ?>,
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
                title: {
                    display: true,
                    text: 'Jumlah Transaksi'
                }
            }
        }
    }
});
</script>
