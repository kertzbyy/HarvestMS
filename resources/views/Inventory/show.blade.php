<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Harvest</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootswatch@5/dist/lux/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <h2 class="mb-4 text-center">Harvest Details (ID: {{ $harvest->id }})</h2>

    <table class="table table-bordered">
        <tr>
            <th>Day</th>
            <td>{{ $harvest->day_name }} ({{ $harvest->days }})</td>
        </tr>
        <tr>
            <th>Gross Profit (kg)</th>
            <td>{{ $harvest->gross_profit_kg }}</td>
        </tr>
        <tr>
            <th>Profit Amount ($)</th>
            <td>${{ $harvest->gross_profit_amount }}</td>
        </tr>
        <tr>
            <th>Haul</th>
            <td>{{ $harvest->haul_qty }} kg (${{ $harvest->haul_cost }})</td>
        </tr>
        <tr>
            <th>Karet</th>
            <td>{{ $harvest->karet_qty }} kg (${{ $harvest->karet_cost }})</td>
        </tr>
        <tr>
            <th>Palwa</th>
            <td>{{ $harvest->palwa_qty }} kg (${{ $harvest->palwa_cost }})</td>
        </tr>
        <tr>
            <th>Karga</th>
            <td>${{ $harvest->karga_cost }}</td>
        </tr>
        <tr>
            <th>Snacks</th>
            <td>${{ $harvest->snacks_cost }}</td>
        </tr>
        <tr>
            <th>Loss Fruit</th>
            <td>{{ $harvest->loss_fruit_kg }} kg (${{ $harvest->loss_fruit_cost }})</td>
        </tr>
        <tr>
            <th>Drive</th>
            <td>{{ $harvest->drive_person }} (${{ $harvest->drive_cost }})</td>
        </tr>
        <tr>
            <th>Tubil</th>
            <td>${{ $harvest->tubli_cost }}</td>
        </tr>
    </table>

    <div class="mt-3">
        <a href="{{ route('harvest.index') }}" class="btn btn-secondary">Back</a>
        <a href="{{ route('harvest.edit', $harvest->id) }}" class="btn btn-warning">Edit</a>
    </div>
</div>
</body>
</html>
