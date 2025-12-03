<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Harvest Net Profit Dashboard</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootswatch@5/dist/lux/bootstrap.min.css" />

<style>
    body { padding-bottom: 2rem; background-color: #f8f9fa; }
    .chart-card, .filter-section { max-width: 900px; margin: 2rem auto; border-radius: 0.5rem; }
    .chart-card .card-body, .filter-section .card-body { padding: 1.5rem; }
    canvas { display: block; width: 100% !important; height: 400px !important; }
    .filter-section .form-label { margin-bottom: 0.5rem; }
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4 shadow-sm">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="#">Harvest Management System</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto fw-bold">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle active fw-bold" href="#" role="button" data-bs-toggle="dropdown">
                        Dashboard
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="<?php echo e(route('dashboard')); ?>">Charts</a></li>
                        <li><a class="dropdown-item" href="<?php echo e(route('harvestform.create')); ?>">Input Form</a></li>
                    </ul>
                </li>
                <li class="nav-item"><a class="nav-link" href="inventory">Inventory</a></li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Profile</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="admin">Admin</a></li>
                        <li><a class="dropdown-item" href="staff">Staff</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container">

    <!-- FILTER SECTION -->
    <div class="card filter-section shadow-sm mb-4">
        <div class="card-header bg-secondary text-white fw-bold">Filter Net Profit</div>
        <div class="card-body row g-3 align-items-end">
            <div class="col-md-3">
                <label for="month" class="form-label fw-semibold">Month</label>
                <select id="month" class="form-select">
                    <option value="">All Months</option>
                    <?php for($m = 1; $m <= 12; $m++): ?>
                        <option value="<?php echo e($m); ?>"><?php echo e(DateTime::createFromFormat('!m', $m)->format('F')); ?></option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label for="year" class="form-label fw-semibold">Year</label>
                <select id="year" class="form-select">
                    <option value="">All Years</option>
                    <?php for($y = date('Y'); $y >= 2000; $y--): ?>
                        <option value="<?php echo e($y); ?>"><?php echo e($y); ?></option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="col-md-3">
                <button type="button" id="filterBtn" class="btn btn-primary">Filter</button>
                <button type="button" id="resetBtn" class="btn btn-secondary">Reset</button>
            </div>
        </div>
    </div>

    <!-- MONTHLY NET PROFIT CHART -->
    <div class="card chart-card shadow-sm mb-4">
        <div class="card-header bg-primary text-white fw-bold">Monthly Net Profit</div>
        <div class="card-body">
            <canvas id="monthlyNetProfitChart"></canvas>
        </div>
    </div>

    <!-- YEARLY NET PROFIT CHART -->
    <div class="card chart-card shadow-sm">
        <div class="card-header bg-primary text-white fw-bold">Yearly Net Profit</div>
        <div class="card-body">
            <canvas id="yearlyNetProfitChart"></canvas>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // ===== Prepare harvest data for JS =====
    <?php
        $harvestData = $harvests->map(function($h) {
            return [
                'date' => $h->record_date,
                'netProfit' => $h->net_profit,
                'month' => \Carbon\Carbon::parse($h->record_date)->month,
                'year' => \Carbon\Carbon::parse($h->record_date)->year
            ];
        });
    ?>

    let harvests = <?php echo json_encode($harvestData, 15, 512) ?>;
    harvests = harvests.map(h => ({...h, date: new Date(h.date)}));

    // ===== Chart Setup =====
    const monthlyLabels = ["Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec"];
    const monthlyCtx = document.getElementById('monthlyNetProfitChart').getContext('2d');
    const yearlyCtx = document.getElementById('yearlyNetProfitChart').getContext('2d');

    const monthlyChart = new Chart(monthlyCtx, {
        type: 'bar',
        data: {
            labels: monthlyLabels,
            datasets: [{
                label: "Monthly Net Profit (₱)",
                data: Array(12).fill(0),
                backgroundColor: 'rgba(40, 167, 69, 0.7)',
                borderColor: 'rgba(40, 167, 69,1)',
                borderWidth:1
            }]
        },
        options: { responsive:true, scales:{ y:{ beginAtZero:true } } }
    });

    const yearlyChart = new Chart(yearlyCtx, {
        type: 'bar',
        data: {
            labels: ["Year Total"],
            datasets: [{
                label:"Yearly Net Profit (₱)",
                data:[0],
                backgroundColor:'rgba(0,123,255,0.7)',
                borderColor:'rgba(0,123,255,1)',
                borderWidth:1
            }]
        },
        options: { responsive:true, scales:{ y:{ beginAtZero:true } } }
    });

    // ===== Update Charts =====
    function updateCharts() {
        const selectedMonth = document.getElementById('month').value;
        const selectedYear = document.getElementById('year').value;

        const filtered = harvests.filter(h => {
            let keep = true;
            if (selectedMonth && h.month != selectedMonth) keep = false;
            if (selectedYear && h.year != selectedYear) keep = false;
            return keep;
        });

        // Monthly chart
        const monthlyData = Array(12).fill(0);
        filtered.forEach(h => {
            monthlyData[h.date.getMonth()] += parseFloat(h.netProfit);
        });
        monthlyChart.data.datasets[0].data = monthlyData;
        monthlyChart.update();


    // Yearly chart - group by year
    const yearlyMap = {};
    filtered.forEach(h => {
        if (!yearlyMap[h.year]) yearlyMap[h.year] = 0;
        yearlyMap[h.year] += parseFloat(h.netProfit);
    });

    const yearlyLabels = Object.keys(yearlyMap).sort(); // sorted years
    const yearlyData = yearlyLabels.map(y => yearlyMap[y]);

    yearlyChart.data.labels = yearlyLabels;
    yearlyChart.data.datasets[0].data = yearlyData;
    yearlyChart.update();
}

    // ===== Connect Filter and Reset Buttons =====
    document.getElementById('filterBtn').addEventListener('click', updateCharts);
    document.getElementById('resetBtn').addEventListener('click', function() {
        document.getElementById('month').value = '';
        document.getElementById('year').value = '';
        updateCharts();
    });

    // ===== Initialize Charts =====
    updateCharts();
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php /**PATH C:\Users\Lenovo\record-management\resources\views/Dashboard.blade.php ENDPATH**/ ?>