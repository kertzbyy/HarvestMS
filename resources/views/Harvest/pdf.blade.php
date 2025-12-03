<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Harvest Details (ID: {{ $harvest->id }})</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootswatch@5/dist/lux/bootstrap.min.css">

    <style>
        body { font-family: Arial, sans-serif; }
        .card-container {
            max-width: 900px;
            margin: 20px auto;
            border: 1px solid #dee2e6;
            border-radius: 6px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .card-body { padding: 20px; }
        h3 { margin-bottom: 10px; font-weight: bold; text-align: center; }
        .info-row {
            margin-bottom: 15px;
            font-size: 1rem;
            font-weight: bold;
            text-align: center;
        }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table th, table td {
            border: 1px solid #dee2e6 !important;
            padding: 10px;
            vertical-align: middle;
        }
        table th { background-color: #f8f9fa; font-weight: bold; }
        table td.label { font-weight: bold; width: 20%; }
        .highlight-profit {
            font-weight: bold;
            font-size: 1.2rem;
            color: #0b7a3f;
            background-color: #e6f4ea;
        }
        .highlight-expense {
            font-weight: bold;
            color: #c72b2b;
            background-color: #fce8e6;
        }
        .text-end { text-align: right; }
    </style>
</head>
<body>

<div class="card card-container">
    <div class="card-body">

        <h3>Harvest Details</h3>

        <div class="info-row">
            Record Date:
            {{ \Carbon\Carbon::parse($harvest->record_date)->format('F d, Y') }}
            &nbsp; | &nbsp;
            ({{ \Carbon\Carbon::parse($harvest->record_date)->format('l') }})
            &nbsp; | &nbsp;
            Days: {{ $harvest->day_name }} ({{ $harvest->days }})
            &nbsp; | &nbsp;
            ABW: {{ $harvest->abw }} kg
        </div>

        @php
            function fmt_currency($value) {
                return 'P' . number_format((float)$value, 2, '.', ',');
            }

            // GROSS
            $grossKg = (float) $harvest->gross_profit_kg;
            $pricePerKilo = (float) $harvest->gross_profit_amount;
            $grossTotal = $grossKg * $pricePerKilo;

            // EXPENSES WITH PERSON COLUMN
            $expenses = [
                ['name' => 'Hawl', 'qty' => $harvest->haul_qty, 'unit' => $harvest->haul_cost, 'label' => 'qty', 'person' => null],
                ['name' => 'Karet', 'qty' => $harvest->karet_qty, 'unit' => $harvest->karet_cost, 'label' => 'qty', 'person' => null],
                ['name' => 'Palwa', 'qty' => $harvest->palwa_qty, 'unit' => $harvest->palwa_cost, 'label' => 'qty', 'person' => null],
                ['name' => 'Karga', 'qty' => null, 'unit' => $harvest->karga_cost, 'person' => null],
                ['name' => 'Diskarga', 'qty' => null, 'unit' => $harvest->diskarga_cost, 'person' => null],
                ['name' => 'Snacks', 'qty' => null, 'unit' => $harvest->snacks_cost, 'person' => null],
                ['name' => 'Loss Fruit', 'qty' => $harvest->loss_fruit_kg, 'unit' => $harvest->loss_fruit_cost, 'label' => 'kg', 'person' => null],
                ['name' => 'Drive', 'qty' => null, 'unit' => $harvest->drive_cost, 'person' => $harvest->drive_person],
                ['name' => 'Tubil', 'qty' => null, 'unit' => $harvest->tubil_cost, 'person' => null],
            ];

            $totalExpenses = 0.0;
            foreach ($expenses as &$exp) {
                if ($exp['qty'] !== null) {
                    $exp['total'] = (float)$exp['qty'] * (float)$exp['unit'];
                } else {
                    $exp['total'] = (float)$exp['unit'];
                }
                $totalExpenses += $exp['total'];
            }
            unset($exp);

            $netProfit = $grossTotal - $totalExpenses;
        @endphp

        <table>
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Person</th>
                    <th>Quantity</th>
                    <th class="text-end">Unit Cost</th>
                    <th class="text-end">Total</th>
                </tr>
            </thead>
            <tbody>

                <tr>
                    <td class="label">Gross Profit</td>
                    <td>-</td>
                    <td>{{ number_format($grossKg, 2) }} kg</td>
                    <td class="text-end">{{ fmt_currency($pricePerKilo) }} <small></small></td>
                    <td class="text-end">{{ fmt_currency($grossTotal) }}</td>
                </tr>

                @foreach($expenses as $exp)
                    <tr>
                        <td class="label">{{ $exp['name'] }}</td>

                        <!-- PERSON COLUMN -->
                        <td>
                            {{ $exp['person'] ? $exp['person'] : '-' }}
                        </td>

                        <td>
                            @if($exp['qty'] !== null)
                                {{ is_numeric($exp['qty']) ? number_format($exp['qty'], 2) : $exp['qty'] }}
                                {{ $exp['label'] ?? '' }}
                            @else
                                -
                            @endif
                        </td>

                        <td class="text-end">{{ fmt_currency($exp['unit']) }}</td>
                        <td class="text-end">{{ fmt_currency($exp['total']) }}</td>
                    </tr>
                @endforeach

                <tr class="highlight-expense">
                    <td colspan="4">Total Expenses</td>
                    <td class="text-end">{{ fmt_currency($totalExpenses) }}</td>
                </tr>

                <tr class="highlight-profit">
                    <td colspan="4">Net Profit</td>
                    <td class="text-end">{{ fmt_currency($netProfit) }}</td>
                </tr>

            </tbody>
        </table>

    </div>
</div>

</body>
</html>
