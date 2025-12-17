<?php
require_once 'config.php';

$country = $_GET['country'] ?? null;

$sql = "
SELECT 
    dt.Year,
    dtr.CountryRegionCode,
    dtr.CountryRegion,
    SUM(fs.LineTotal) AS total_sales
FROM factsales fs
JOIN dimtime dt ON fs.TimeKey = dt.TimeKey
JOIN dimterritory dtr ON fs.TerritoryKey = dtr.TerritoryKey
";

if ($country) {
    $sql .= " WHERE dtr.CountryRegionCode = ? ";
}

$sql .= "
GROUP BY dt.Year, dtr.CountryRegionCode, dtr.CountryRegion
ORDER BY dt.Year
";

$stmt = $conn->prepare($sql);
if ($country) {
    $stmt->bind_param("s", $country);
}
$stmt->execute();
$res = $stmt->get_result();

/* ===============================
   OLAH DATA
================================ */
$years = [];
$data = [];
$countryInfo = [];

while ($row = $res->fetch_assoc()) {
    $years[] = $row['Year'];
    $data[$row['CountryRegionCode']][] = $row['total_sales'];
    $countryInfo[$row['CountryRegionCode']] = $row['CountryRegion'];
}

$years = array_values(array_unique($years));

/* ===============================
   WARNA UNTUK NEGARA
================================ */
$colorPalette = [
    '#4e73df', '#1cc88a', '#e74a3b', '#f6c23e',
    '#36b9cc', '#858796', '#fd7e14', '#20c997'
];
$colorIndex = 0;
?>

<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">
        Pertumbuhan Penjualan Paling Cepat per Negara Berdasarkan Total Penjualan
    </h1>
    
<div class="row">

    <!-- ===============================
         CARD CHART
    ================================ -->
    <div class="col-lg-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    Pertumbuhan Penjualan per Negara (Yearly)
                </h6>
            </div>
            <div class="card-body">
                <div style="height:420px;">
                    <canvas id="chartCountryGrowth"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- ===============================
         CARD INFO NEGARA
    ================================ -->
    <div class="col-lg-4">
        <div class="card shadow mb-4 border-left-info">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-info">
                    Informasi Country Region
                </h6>
            </div>
            <div class="card-body">
                <?php if ($country && isset($countryInfo[$country])): ?>
                    <h5 class="font-weight-bold text-dark">
                        <?= $country ?>
                    </h5>
                    <p class="mb-0">
                        <?= $countryInfo[$country] ?>
                    </p>
                    <hr>
                    <a href="index.php?page=charts&chart=1"
                       class="btn btn-sm btn-secondary">
                        Tampilkan Semua Negara
                    </a>
                <?php else: ?>
                    <ul class="list-group list-group-flush">
                        <?php foreach ($countryInfo as $code => $name): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <span>
                                    <strong><?= $code ?></strong> – <?= $name ?>
                                </span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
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
const ctx = document.getElementById('chartCountryGrowth');

new Chart(ctx, {
    type: 'line',
    data: {
        labels: <?= json_encode($years) ?>,
        datasets: [
            <?php foreach ($data as $countryCode => $sales): 
                $color = $colorPalette[$colorIndex++ % count($colorPalette)];
            ?>
            {
                label: '<?= $countryCode ?>',
                data: <?= json_encode($sales) ?>,
                borderColor: '<?= $color ?>',
                backgroundColor: '<?= $color ?>',
                borderWidth: 3,
                tension: 0.4,
                fill: false,
                pointRadius: 4,
                pointHoverRadius: 7
            },
            <?php endforeach; ?>
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        interaction: {
            mode: 'nearest',
            intersect: true
        },
        plugins: {
            legend: {
                position: 'bottom'
            },
            tooltip: {
                callbacks: {
                    label: function(ctx) {
                        return ctx.dataset.label + ': ' +
                               ctx.parsed.y.toLocaleString();
                    }
                }
            }
        },
        onClick: function(evt, elements) {
            if (elements.length) {
                const country =
                    this.data.datasets[elements[0].datasetIndex].label;
                window.location =
                    "index.php?page=charts&chart=1&country=" + country;
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: value => value.toLocaleString()
                }
            }
        }
    }
});
</script>
