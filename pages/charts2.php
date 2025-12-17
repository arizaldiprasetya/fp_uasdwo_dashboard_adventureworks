<?php
require_once 'config.php';

$sql = " SELECT dt.DayName, COUNT(*) AS total_orders FROM factsales fs JOIN dimtime dt ON fs.TimeKey = dt.TimeKey GROUP BY dt.DayName ORDER BY FIELD(dt.DayName, 'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday') "; $res = $conn->query($sql); $labels = []; $data = []; while ($row = $res->fetch_assoc()) { $labels[] = $row['DayName']; $data[] = $row['total_orders']; }

$sqlYear = "
SELECT MAX(Year) AS max_year 
FROM dimtime
WHERE Year BETWEEN 2001 AND 2004
";
$year = $conn->query($sqlYear)->fetch_assoc()['max_year'];

/* =========================
   LEVEL 0: BULAN
   ========================= */
$sqlMonth = "
SELECT 
    dt.Month,
    dt.MonthName,
    COUNT(fs.FactSalesID) AS total_orders
FROM factsales fs
JOIN dimtime dt ON fs.TimeKey = dt.TimeKey
WHERE dt.Year = $year
GROUP BY dt.Month, dt.MonthName
ORDER BY dt.Month
";

$resMonth = $conn->query($sqlMonth);
$monthData = [];

while ($row = $resMonth->fetch_assoc()) {
    $monthData[] = $row;
}

/* =========================
   LEVEL 1: TANGGAL
   ========================= */
$sqlDate = "
SELECT 
    dt.Month,
    dt.DateValue,
    COUNT(fs.FactSalesID) AS total_orders
FROM factsales fs
JOIN dimtime dt ON fs.TimeKey = dt.TimeKey
WHERE dt.Year = $year
GROUP BY dt.Month, dt.DateValue
ORDER BY dt.DateValue
";

$resDate = $conn->query($sqlDate);
$dateData = [];

while ($row = $resDate->fetch_assoc()) {
    $dateData[$row['Month']][] = $row;
}

/* =========================
   LEVEL 2: DAY NAME
   ========================= */
$sqlDay = "
SELECT 
    dt.DateValue,
    dt.DayName,
    COUNT(fs.FactSalesID) AS total_orders
FROM factsales fs
JOIN dimtime dt ON fs.TimeKey = dt.TimeKey
WHERE dt.Year = $year
GROUP BY dt.DateValue, dt.DayName
";

$resDay = $conn->query($sqlDay);
$dayData = [];

while ($row = $resDay->fetch_assoc()) {
    $dayData[$row['DateValue']][] = $row;
}
?>

<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">
        Distribusi Jumlah Pesanan dan Drill Down Berdasarkan Bulan, Tanggal dan Hari
    </h1>
    
    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 id="chartTitle" class="m-0 font-weight-bold text-primary">
                        Distribusi Pesanan per Bulan (<?= $year ?>)
                    </h6>
                    <button id="btnBack" class="btn btn-sm btn-secondary d-none">
                        ⬅ Kembali
                    </button>
                </div>
                <div class="card-body">
                    <canvas id="drillChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow mb-4"> <div class="card-header py-3"> <h6 class="m-0 font-weight-bold text-primary"> Distribusi Jumlah Pesanan per Hari dalam Seminggu (Tahun 2001 - 2004)</h6> </div> <div class="card-body"> <canvas id="chartOrdersDay"></canvas> </div> </div>
        </div>
    </div>
</div>

<script src="<?= BASE_URL ?>assets/vendor/chart.js/Chart.min.js"></script>

<script>
new Chart(document.getElementById('chartOrdersDay'), { type: 'bar', data: { labels: <?= json_encode($labels) ?>, datasets: [{ label: 'Jumlah Pesanan', data: <?= json_encode($data) ?>, backgroundColor: '#4e73df' }] } });

const monthData = <?= json_encode($monthData) ?>;
const dateData  = <?= json_encode($dateData) ?>;
const dayData   = <?= json_encode($dayData) ?>;

let currentLevel = 0;
let selectedMonth = null;
let selectedDate  = null;

const ctx = document.getElementById('drillChart');

const chart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: monthData.map(m => m.MonthName),
        datasets: [{
            label: 'Jumlah Pesanan',
            data: monthData.map(m => m.total_orders),
            backgroundColor: '#4e73df'
        }]
    },
    options: {
        responsive: true,
        onClick: chartClickHandler,
        hover: {
            onHover: function(e, elements) {
                e.target.style.cursor = elements.length ? 'pointer' : 'default';
            }
        },
        legend: { display: false },
        scales: {
            yAxes: [{
                ticks: {
                    beginAtZero: true,
                    precision: 0,        // ⬅️ HILANGKAN DESIMAL
                    callback: function(value) {
                        return Number.isInteger(value) ? value : null;
                    }
                }
            }]
        }
    }
});

/* =========================
   CLICK HANDLER
   ========================= */
function chartClickHandler(evt, elements) {
    if (!elements.length) return;

     const index = elements[0]._index; 

    if (currentLevel === 0) {
        drillToDate(index);
    } else if (currentLevel === 1) {
        drillToDay(index);
    }
}

/* =========================
   LEVEL 0 → 1
   ========================= */
function drillToDate(index) {
    selectedMonth = monthData[index].Month;

    const dates = dateData[selectedMonth];

    chart.data.labels = dates.map(d => d.DateValue);
    chart.data.datasets[0].data = dates.map(d => d.total_orders);
    chart.update();

    document.getElementById('chartTitle').innerText =
        'Distribusi Pesanan per Tanggal - ' + monthData[index].MonthName;

    showBackButton();
    currentLevel = 1;
}

/* =========================
   LEVEL 1 → 2
   ========================= */
function drillToDay(index) {
    selectedDate = chart.data.labels[index];

    const days = dayData[selectedDate];

    chart.data.labels = days.map(d => d.DayName);
    chart.data.datasets[0].data = days.map(d => d.total_orders);
    chart.update();

    document.getElementById('chartTitle').innerText =
        'Pola Pesanan per Hari (' + selectedDate + ')';

    currentLevel = 2;
}

/* =========================
   BACK BUTTON
   ========================= */
document.getElementById('btnBack').addEventListener('click', () => {
    if (currentLevel === 2) {
        drillToDate(monthData.findIndex(m => m.Month == selectedMonth));
    } else {
        resetChart();
    }
});

function resetChart() {
    chart.data.labels = monthData.map(m => m.MonthName);
    chart.data.datasets[0].data = monthData.map(m => m.total_orders);
    chart.update();

    document.getElementById('chartTitle').innerText =
        'Distribusi Pesanan per Bulan (<?= $year ?>)';

    hideBackButton();
    currentLevel = 0;
}

function showBackButton() {
    document.getElementById('btnBack').classList.remove('d-none');
}

function hideBackButton() {
    document.getElementById('btnBack').classList.add('d-none');
}
</script>
