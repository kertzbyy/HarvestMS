<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Inventory</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootswatch@5/dist/lux/bootstrap.min.css">
</head>
<body>

    <style>
        .table-container {
            width: 100%;
            margin: 20px auto;
        }

        table {
            width: 100% !important;
            table-layout: fixed;
            text-align: center;
        }

        th,
        td {
            vertical-align: middle;
            padding: 12px;
        }

        .record-date {
            font-weight: bold;
        }

        /* Highlight hover */
        tbody tr:hover {
            background-color: #f2f2f2;
        }
    </style>
</head>

<body>

   <!-- NAVBAR HEADER -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4 shadow-sm">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="#">Harvest Management System</a>

        <button class="navbar-toggler" type="button" 
            data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto fw-bold">

                <!-- Dashboard Dropdown -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle active fw-bold" href="#" role="button" data-bs-toggle="dropdown">
                        Dashboard
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ route('dashboard') }}">Charts</a></li>
                        <li><a class="dropdown-item" href="{{ route('harvestform.create') }}">Input Form</a></li>
                    </ul>
                </li>

                <!-- Inventory -->
                <li class="nav-item">
                    <a class="nav-link" href="inventory">Inventory</a>
                </li>

                <!-- Profile Dropdown -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        Profile
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="admin">Admin</a></li>
                        <li><a class="dropdown-item" href="staff">Staff</a></li>
                    </ul>
                </li>

            </ul>
        </div>
    </div>
</nav>

<div class="container table-container">
    <h3 class="text-center mb-4">Harvest Records</h3>

    <!-- Filter Form -->
    <div class="mb-4">
        <form id="filterForm" class="row g-2 justify-content-center">
            <div class="col-auto">
                <label for="month" class="form-label">Month</label>
                <select name="month" id="month" class="form-select">
                    <option value="">All</option>
                    @for($m = 1; $m <= 12; $m++)
                    <option value="{{ $m }}">{{ DateTime::createFromFormat('!m', $m)->format('F') }}</option>
                    @endfor
                </select>
            </div>
            <div class="col-auto">
                <label for="year" class="form-label">Year</label>
                <select name="year" id="year" class="form-select">
                    <option value="">All</option>
                    @for($y = date('Y'); $y >= 2000; $y--)
                    <option value="{{ $y }}">{{ $y }}</option>
                    @endfor
                </select>
            </div>
            <div class="col-auto align-self-end">
                <button type="button" id="filterBtn" class="btn btn-primary">Filter</button>
                <button type="button" id="resetBtn" class="btn btn-secondary">Reset</button>
            </div>
        </form>
    </div>

    <!-- Harvest Table -->
    <table class="table table-bordered table-striped w-100" id="harvestTable">
        <thead class="table-primary">
            <tr>
                <th>Date</th>
                <th>Gross Profit</th>
                <th>Expenses</th>
                <th>Net Profit</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($harvests as $harvest)
            <tr data-month="{{ \Carbon\Carbon::parse($harvest->record_date)->month }}"
                data-year="{{ \Carbon\Carbon::parse($harvest->record_date)->year }}">
                <td class="record-date">{{ \Carbon\Carbon::parse($harvest->record_date)->format('m/d/Y') }}</td>
                <td>₱{{ number_format($harvest->gross_profit_total, 2) }}</td>
                <td style="color: red;">₱{{ number_format($harvest->total_expenses, 2) }}</td>
                <td style="color: green;">₱{{ number_format($harvest->net_profit, 2) }}</td>
                <td>
                    <a href="{{ route('inventory.show', $harvest->id) }}" class="btn btn-sm btn-info">View</a>
                    <form action="{{ route('inventory.destroy', $harvest->id) }}" method="POST"
                        class="d-inline" onsubmit="return confirm('Are you sure you want to delete this record?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<script>
    const filterBtn = document.getElementById('filterBtn');
    const resetBtn = document.getElementById('resetBtn');
    const monthSelect = document.getElementById('month');
    const yearSelect = document.getElementById('year');
    const table = document.getElementById('harvestTable').getElementsByTagName('tbody')[0];

    filterBtn.addEventListener('click', function () {
        const selectedMonth = monthSelect.value;
        const selectedYear = yearSelect.value;

        for (let row of table.rows) {
            const rowMonth = row.dataset.month;
            const rowYear = row.dataset.year;

            let show = true;

            if (selectedMonth && rowMonth !== selectedMonth) {
                show = false;
            }
            if (selectedYear && rowYear !== selectedYear) {
                show = false;
            }

            row.style.display = show ? '' : 'none';
        }
    });

    resetBtn.addEventListener('click', function () {
        monthSelect.value = '';
        yearSelect.value = '';
        for (let row of table.rows) {
            row.style.display = '';
        }
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
