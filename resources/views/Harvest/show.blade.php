<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Harvest Details</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootswatch@5/dist/lux/bootstrap.min.css" />

    <style>
        .card-container {
            max-width: 900px;
            margin: 20px auto;
        }

        .card-body label {
            font-weight: 600;
        }

        table th,
        table td {
            vertical-align: middle;
        }

        /* Bold and bigger font only for Net Profit */
        .highlight-profit {
            font-weight: bold;
            font-size: 1.2rem;
            color: green;
        }

        /* Bold red for Total Expenses */
        .highlight-expense {
            color: red;
        }
    </style>
</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4 shadow-sm">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="#">Harvest Management System</a>
    </div>
</nav>

<div class="container card-container">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white fw-bold">Harvest Details</div>
        <div class="card-body">

            <div class="row mb-3">
                <div class="col-md-3">
                    <label>Date:</label> {{ \Carbon\Carbon::parse($harvest->record_date)->format('d/m/Y') }}
                </div>
                <div class="col-md-3">
                    <label>Day of Week:</label> {{ $harvest->day_of_week }}
                </div>
                <div class="col-md-3">
                    <label>Days:</label> {{ $harvest->days }}
                </div>
                <div class="col-md-3">
                    <label>ABW:</label> {{ $harvest->abw }}
                </div>
            </div>

            <!-- Gross Profit -->
            <h5 class="mt-4 text-primary">Gross Profit</h5>
            <table class="table table-bordered table-striped">
                <thead class="table-light">
                    <tr>
                        <th>Kilos</th>
                        <th>Price per Kilo</th>
                        <th>Total Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>{{ $harvest->gross_profit_kg }} kg</td>
                        <td>₱{{ number_format($harvest->gross_profit_amount, 2) }}</td>
                        <td>₱{{ number_format($harvest->gross_profit_total, 2) }}</td>
                    </tr>
                </tbody>
            </table>

            <!-- Expenses -->
            <h5 class="mt-4 text-primary">Expenses</h5>
            <table class="table table-bordered table-striped">
                <thead class="table-light">
                    <tr>
                        <th>Expense</th>
                        <th>Quantity / Kilos</th>
                        <th>Unit Cost</th>
                        <th>Total</th>
                        <th>Person</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Hawl</td>
                        <td>{{ $harvest->haul_qty ?? '-' }} qty</td>
                        <td>₱{{ number_format($harvest->haul_cost ?? 0, 2) }}</td>
                        <td>₱{{ number_format($harvest->haul_total ?? 0, 2) }}</td>
                        <td>-</td>
                    </tr>
                    <tr>
                        <td>Karet</td>
                        <td>{{ $harvest->karet_qty ?? '-' }} qty</td>
                        <td>₱{{ number_format($harvest->karet_cost ?? 0, 2) }}</td>
                        <td>₱{{ number_format($harvest->karet_total ?? 0, 2) }}</td>
                        <td>-</td>
                    </tr>
                    <tr>
                        <td>Palwa</td>
                        <td>{{ $harvest->palwa_qty ?? '-' }} qty</td>
                        <td>₱{{ number_format($harvest->palwa_cost ?? 0, 2) }}</td>
                        <td>₱{{ number_format($harvest->palwa_total ?? 0, 2) }}</td>
                        <td>-</td>
                    </tr>
                    <tr>
                        <td>Karga</td>
                        <td>-</td>
                        <td>₱{{ number_format($harvest->karga_cost ?? 0, 2) }}</td>
                        <td>₱{{ number_format($harvest->karga_cost ?? 0, 2) }}</td>
                        <td>-</td>
                    </tr>
                    <tr>
                        <td>Diskarga</td>
                        <td>-</td>
                        <td>₱{{ number_format($harvest->diskarga_cost ?? 0, 2) }}</td>
                        <td>₱{{ number_format($harvest->diskarga_cost ?? 0, 2) }}</td>
                        <td>-</td>
                    </tr>
                    <tr>
                        <td>Snacks</td>
                        <td>-</td>
                        <td>₱{{ number_format($harvest->snacks_cost ?? 0, 2) }}</td>
                        <td>₱{{ number_format($harvest->snacks_cost ?? 0, 2) }}</td>
                        <td>-</td>
                    </tr>
                    <tr>
                        <td>Loss Fruit</td>
                        <td>{{ $harvest->loss_fruit_kg ?? '-' }} kg</td>
                        <td>₱{{ number_format($harvest->loss_fruit_cost ?? 0, 2) }}</td>
                        <td>₱{{ number_format($harvest->loss_fruit_total ?? 0, 2) }}</td>
                        <td>-</td>
                    </tr>
                    <tr>
                        <td>Drive</td>
                        <td>-</td>
                        <td>₱{{ number_format($harvest->drive_cost ?? 0, 2) }}</td>
                        <td>₱{{ number_format($harvest->drive_cost ?? 0, 2) }}</td>
                        <td>{{ $harvest->drive_person ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td>Tubil</td>
                        <td>-</td>
                        <td>₱{{ number_format($harvest->tubil_cost ?? 0, 2) }}</td>
                        <td>₱{{ number_format($harvest->tubil_cost ?? 0, 2) }}</td>
                        <td>-</td>
                    </tr>

                    <!-- Total Expenses -->
                    <tr class="highlight-expense">
                        <td colspan="3">Total Expenses</td>
                        <td>₱{{ number_format($harvest->total_expenses ?? 0, 2) }}</td>
                        <td></td>
                    </tr>

                    <!-- Net Profit aligned with Total -->
                    <tr class="highlight-profit">
                        <td colspan="3">Net Profit</td>
                        <td>₱{{ number_format($harvest->net_profit, 2) }}</td>
                        <td></td>
                    </tr>

                </tbody>
            </table>

            <!-- Back Button -->
            <div class="mt-4">
                <a href="{{ url()->previous() }}" class="btn btn-secondary"
                    style="background-color: black; border-color: black; color: white;">Back</a>
                    <a href="{{ route('harvest.downloadPDF', $harvest->id) }}" class="btn btn-success">Download PDF</a>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
