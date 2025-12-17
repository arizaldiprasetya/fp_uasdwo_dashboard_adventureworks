<?php
require_once 'config.php';

/* ================= KPI ================= */
$qKPI = $conn->query("
    SELECT 
        COUNT(DISTINCT c.CustomerKey) AS total_customer,
        COUNT(DISTINCT t.TerritoryKey) AS total_territory,
        COUNT(DISTINCT t.CountryRegion) AS total_country,
        COUNT(DISTINCT t.RegionGroup) AS total_region
    FROM factsales f
    JOIN dimcustomer c ON f.CustomerKey = c.CustomerKey
    JOIN dimterritory t ON f.TerritoryKey = t.TerritoryKey
");
$kpi = $qKPI->fetch_assoc();

/* ================= CUSTOMER PER YEAR ================= */
$qCustYear = $conn->query("
    SELECT dt.Year, COUNT(DISTINCT f.CustomerKey) AS total_customer
    FROM factsales f
    JOIN dimtime dt ON f.TimeKey = dt.TimeKey
    GROUP BY dt.Year
    ORDER BY dt.Year
");

$year = $custYear = [];
while ($r = $qCustYear->fetch_assoc()) {
    $year[] = $r['Year'];
    $custYear[] = $r['total_customer'];
}

/* ================= CUSTOMER BY COUNTRY ================= */
$qCountry = $conn->query("
    SELECT c.Country, COUNT(DISTINCT c.CustomerKey) AS total_customer
    FROM factsales f
    JOIN dimcustomer c ON f.CustomerKey = c.CustomerKey
    GROUP BY c.Country
");

$country = $custCountry = [];
while ($r = $qCountry->fetch_assoc()) {
    $country[] = $r['Country'];
    $custCountry[] = $r['total_customer'];
}

/* ================= REVENUE BY TERRITORY ================= */
$qRevTerr = $conn->query("
    SELECT t.TerritoryName, SUM(f.TotalDue) AS revenue
    FROM factsales f
    JOIN dimterritory t ON f.TerritoryKey = t.TerritoryKey
    GROUP BY t.TerritoryName
");

$territory = $revTerr = [];
while ($r = $qRevTerr->fetch_assoc()) {
    $territory[] = $r['TerritoryName'];
    $revTerr[] = $r['revenue'];
}

/* ================= SALES BY TERRITORY ================= */
$qSalesTerr = $conn->query("
    SELECT t.TerritoryName, SUM(f.LineTotal) AS sales
    FROM factsales f
    JOIN dimterritory t ON f.TerritoryKey = t.TerritoryKey
    GROUP BY t.TerritoryName
");

$salesTerr = [];
while ($r = $qSalesTerr->fetch_assoc()) {
    $salesTerr[] = $r['sales'];
}
?>

<div class="container-fluid">
<h1 class="h3 mb-4 text-gray-800">Customer & Territory Analysis</h1>

<!-- ================= KPI ================= -->
<div class="row">

<?php
$kpis = [
    ['Total Customer', $kpi['total_customer'], 'fa-users', 'primary'],
    ['Jumlah Territory', $kpi['total_territory'], 'fa-map', 'success'],
    ['Jumlah Country', $kpi['total_country'], 'fa-flag', 'info'],
    ['Jumlah Region', $kpi['total_region'], 'fa-globe', 'warning']
];

foreach ($kpis as $k) :
?>
<div class="col-xl-3 col-md-6 mb-4">
    <div class="card border-left-<?= $k[3] ?> shadow h-100 py-2">
        <div class="card-body">
            <div class="row no-gutters align-items-center">
                <div class="col mr-2">
                    <div class="text-xs font-weight-bold text-<?= $k[3] ?> text-uppercase mb-1">
                        <?= $k[0] ?>
                    </div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                        <?= number_format($k[1]) ?>
                    </div>
                </div>
                <div class="col-auto">
                    <i class="fas <?= $k[2] ?> fa-2x text-gray-300"></i>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endforeach; ?>

</div>

<!-- ================= CHART ================= -->
<div class="row">

<div class="col-lg-6 mb-4">
    <div class="card shadow">
        <div class="card-header font-weight-bold text-primary">
            Jumlah Customer Per Tahun
        </div>
        <div class="card-body">
            <canvas id="custYearChart"></canvas>
        </div>
    </div>
</div>

<div class="col-lg-6 mb-4">
    <div class="card shadow">
        <div class="card-header font-weight-bold text-primary">
            Distribusi Customer Berdasarkan Negara (Country)
        </div>
        <div class="card-body">
            <canvas id="custCountryChart"></canvas>
        </div>
    </div>
</div>

<div class="col-lg-6 mb-4">
    <div class="card shadow">
        <div class="card-header font-weight-bold text-primary">
            Total Pendapatan Berdasarkan Wilayah (Territory)
        </div>
        <div class="card-body">
            <canvas id="revTerrChart"></canvas>
        </div>
    </div>
</div>

<div class="col-lg-6 mb-4">
    <div class="card shadow">
        <div class="card-header font-weight-bold text-primary">
            Total Penjualan Berdasarkan Wilayah (Territory)
        </div>
        <div class="card-body">
            <canvas id="salesTerrChart"></canvas>
        </div>
    </div>
</div>

</div>
</div>

<script src="<?= BASE_URL ?>assets/vendor/chart.js/Chart.min.js"></script>

<script>
const colors = ['#4e73df','#1cc88a','#36b9cc','#f6c23e','#e74a3b','#858796'];

new Chart(custYearChart,{
    type:'bar',
    data:{labels:<?=json_encode($year)?>,datasets:[{label:'Customer',data:<?=json_encode($custYear)?>,backgroundColor:'#4e73df'}]}
});

new Chart(custCountryChart,{
    type:'pie',
    data:{labels:<?=json_encode($country)?>,datasets:[{data:<?=json_encode($custCountry)?>,backgroundColor:colors}]}
});

new Chart(revTerrChart,{
    type:'bar',
    data:{labels:<?=json_encode($territory)?>,datasets:[{label:'Total Pendapatan',data:<?=json_encode($revTerr)?>,backgroundColor:'#1cc88a'}]},
    options:{indexAxis:'y'}
});

new Chart(salesTerrChart,{
    type:'bar',
    data:{labels:<?=json_encode($territory)?>,datasets:[{label:'Total Penjualan',data:<?=json_encode($salesTerr)?>,backgroundColor:'#f6c23e'}]},
    options:{indexAxis:'y'}
});
</script>
