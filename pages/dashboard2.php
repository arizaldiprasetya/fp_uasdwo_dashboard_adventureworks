<?php
require_once 'config.php';

/* ================= FILTER YEAR ================= */
$year = $_GET['year'] ?? 'all';

$whereYear = "";
if ($year !== 'all') {
    $whereYear = "WHERE dt.Year = '$year'";
}

/* ================= LIST YEAR ================= */
$qYear = $conn->query("SELECT DISTINCT Year FROM dimtime ORDER BY Year DESC");
$years = [];
while ($y = $qYear->fetch_assoc()) {
    $years[] = $y['Year'];
}

/* ================= KPI ================= */
$qKPI = $conn->query("
    SELECT 
        SUM(f.OrderQty) AS total_produk_terjual,
        COUNT(DISTINCT p.ProductKey) AS total_produk,
        COUNT(DISTINCT p.KategoriProduk) AS total_kategori,
        COUNT(DISTINCT p.SubKategoriProduk) AS total_subkategori
    FROM factsales f
    JOIN dimproduct p ON f.ProductKey = p.ProductKey
    JOIN dimtime dt ON f.TimeKey = dt.TimeKey
    $whereYear
");
$kpi = $qKPI->fetch_assoc();

/* ================= TOP 5 PRODUCT ================= */
$qProduct = $conn->query("
    SELECT p.ProductName, SUM(f.TotalDue) AS revenue
    FROM factsales f
    JOIN dimproduct p ON f.ProductKey = p.ProductKey
    JOIN dimtime dt ON f.TimeKey = dt.TimeKey
    $whereYear
    GROUP BY p.ProductName
    ORDER BY revenue DESC
    LIMIT 5
");

$prodName = $prodRev = [];
while ($p = $qProduct->fetch_assoc()) {
    $prodName[] = $p['ProductName'];
    $prodRev[]  = (float)$p['revenue'];
}

/* ================= TOTAL SALES BY CATEGORY ================= */
$qCatSales = $conn->query("
    SELECT p.KategoriProduk, SUM(f.LineTotal) AS sales
    FROM factsales f
    JOIN dimproduct p ON f.ProductKey = p.ProductKey
    JOIN dimtime dt ON f.TimeKey = dt.TimeKey
    $whereYear
    GROUP BY p.KategoriProduk
");

$catSales = $catSalesVal = [];
while ($r = $qCatSales->fetch_assoc()) {
    $catSales[] = $r['KategoriProduk'];
    $catSalesVal[] = (float)$r['sales'];
}

/* ================= REVENUE BY CATEGORY ================= */
$qCatRevenue = $conn->query("
    SELECT p.KategoriProduk, SUM(f.TotalDue) AS revenue
    FROM factsales f
    JOIN dimproduct p ON f.ProductKey = p.ProductKey
    JOIN dimtime dt ON f.TimeKey = dt.TimeKey
    $whereYear
    GROUP BY p.KategoriProduk
");

$catRev = $catRevVal = [];
while ($r = $qCatRevenue->fetch_assoc()) {
    $catRev[] = $r['KategoriProduk'];
    $catRevVal[] = (float)$r['revenue'];
}

/* ================= TOP 5 SUBCATEGORY BY REVENUE ================= */
$qSubRev = $conn->query("
    SELECT p.SubKategoriProduk, SUM(f.TotalDue) AS revenue
    FROM factsales f
    JOIN dimproduct p ON f.ProductKey = p.ProductKey
    JOIN dimtime dt ON f.TimeKey = dt.TimeKey
    $whereYear
    GROUP BY p.SubKategoriProduk
    ORDER BY revenue DESC
    LIMIT 5
");

$subRev = $subRevVal = [];
while ($r = $qSubRev->fetch_assoc()) {
    $subRev[] = $r['SubKategoriProduk'];
    $subRevVal[] = (float)$r['revenue'];
}

/* ================= TOP 5 SUBCATEGORY BY SALES ================= */
$qSubSales = $conn->query("
    SELECT p.SubKategoriProduk, SUM(f.LineTotal) AS sales
    FROM factsales f
    JOIN dimproduct p ON f.ProductKey = p.ProductKey
    JOIN dimtime dt ON f.TimeKey = dt.TimeKey
    $whereYear
    GROUP BY p.SubKategoriProduk
    ORDER BY sales DESC
    LIMIT 5
");

$subSales = $subSalesVal = [];
while ($r = $qSubSales->fetch_assoc()) {
    $subSales[] = $r['SubKategoriProduk'];
    $subSalesVal[] = (float)$r['sales'];
}
?>

<div class="container-fluid">
<h1 class="h3 mb-4 text-gray-800">Product Analysis</h1>

<!-- ================= KPI ================= -->
<div class="row">
<?php
$kpis = [
    ['Produk Terjual', $kpi['total_produk_terjual'], 'primary', 'box'],
    ['Total Produk', $kpi['total_produk'], 'success', 'cubes'],
    ['Kategori Produk', $kpi['total_kategori'], 'info', 'tags'],
    ['Subkategori Produk', $kpi['total_subkategori'], 'warning', 'layer-group']
];
foreach ($kpis as $k) :
?>
<div class="col-xl-3 col-md-6 mb-4">
<div class="card border-left-<?= $k[2] ?> shadow h-100 py-2">
<div class="card-body">
<div class="text-xs font-weight-bold text-<?= $k[2] ?> text-uppercase mb-1"><?= $k[0] ?></div>
<div class="h5 mb-0 font-weight-bold"><?= number_format($k[1]) ?></div>
</div>
</div>
</div>
<?php endforeach; ?>
</div>

<!-- ================= TOP PRODUCT + FILTER ================= -->
<div class="row">
<div class="col-lg-6">
<div class="card shadow mb-4">
<div class="card-header d-flex justify-content-between align-items-center">
<span class="font-weight-bold text-primary">Produk Tertinggi Berdasarkan Total Pendapatan</span>
<form method="get" action="index.php">
    <input type="hidden" name="page" value="dashboard2">
<select name="year" class="form-control form-control-sm" onchange="this.form.submit()">
<option value="all">All Year</option>
<?php foreach ($years as $y): ?>
<option value="<?= $y ?>" <?= ($year==$y?'selected':'') ?>><?= $y ?></option>
<?php endforeach; ?>
</select>
</form>
</div>
<div class="card-body">
<canvas id="productChart"></canvas>
</div>
</div>
</div>

<div class="col-lg-6">
<div class="card shadow mb-4">
<div class="card-header font-weight-bold text-primary">SubKategori Produk Tertinggi Berdasarkan Total Pendapatan</div>
<div class="card-body">
<canvas id="subRevChart"></canvas>
</div>
</div>
</div>
</div>

<!-- ================= CATEGORY ================= -->
<div class="row">
<div class="col-lg-6">
<div class="card shadow mb-4">
<div class="card-header font-weight-bold text-primary">Total Penjualan Berdasarkan Kategori Produk</div>
<div class="card-body">
<canvas id="catSalesChart"></canvas>
</div>
</div>
</div>

<div class="col-lg-6">
<div class="card shadow mb-4">
<div class="card-header font-weight-bold text-primary">Total Pendapatan Berdasarkan Kategori Produk</div>
<div class="card-body">
<canvas id="catRevenueChart"></canvas>
</div>
</div>
</div>
</div>

<div class="row">
<div class="col-lg-12">
<div class="card shadow mb-4">
<div class="card-header font-weight-bold text-primary">SubKategori Produk Tertinggi Berdasarkan Total Penjualan</div>
<div class="card-body">
<canvas id="subSalesChart"></canvas>
</div>
</div>
</div>
</div>
</div>

<script src="<?= BASE_URL ?>assets/vendor/chart.js/Chart.min.js"></script>

<script>
const colors = ['#4e73df','#1cc88a','#36b9cc','#f6c23e','#e74a3b','#858796'];

new Chart(productChart,{type:'bar',data:{labels:<?=json_encode($prodName)?>,datasets:[{label:'Total Pendapatan',data:<?=json_encode($prodRev)?>,backgroundColor:'#4e73df'}]},options:{indexAxis:'y'}});

new Chart(catSalesChart,{type:'pie',data:{labels:<?=json_encode($catSales)?>,datasets:[{data:<?=json_encode($catSalesVal)?>,backgroundColor:colors}]}});

new Chart(catRevenueChart,{type:'pie',data:{labels:<?=json_encode($catRev)?>,datasets:[{data:<?=json_encode($catRevVal)?>,backgroundColor:colors}]}});

new Chart(subRevChart,{type:'bar',data:{labels:<?=json_encode($subRev)?>,datasets:[{label:'Total Pendapatan',data:<?=json_encode($subRevVal)?>,backgroundColor:'#1cc88a'}]}});

new Chart(subSalesChart,{type:'bar',data:{labels:<?=json_encode($subSales)?>,datasets:[{label:'Total Penjualan',data:<?=json_encode($subSalesVal)?>,backgroundColor:'#36b9cc'}]}}); 
</script>
