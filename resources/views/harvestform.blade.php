<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Harvest Input Form</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootswatch@5/dist/lux/bootstrap.min.css" />

    <style>
        /* GLOBAL SPACING FIXES */
        .row {
            margin-bottom: 1rem !important;
        }

        .flex-input {
            flex: 1 1 auto;
        }

        .flex-gap {
            display: flex;
            gap: 0.5rem;
        }

        #day_of_week {
            min-width: 135px;
            max-width: 160px;
            flex: 0 1 auto;
            text-align: center;
        }

        .date-wrapper {
            display: flex;
            gap: 0.5rem;
        }

        input.form-control {
            padding: 0.45rem 0.75rem;
        }

        .card-header {
            font-size: 1rem;
            padding: 0.75rem 1rem;
        }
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
                        <li><a class="dropdown-item" href="{{ route('dashboard') }}">Charts</a></li>
                        <li><a class="dropdown-item" href="{{ route('harvestform.create') }}">Input Form</a></li>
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

<div class="container p-4">
    <h2 class="mb-4 fw-bold text-center">Harvest Input Form</h2>

    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white fw-bold">Add Data</div>
        <div class="card-body">
            <form method="POST" action="{{ route('inventory.store') }}">
                @csrf

                <!-- RECORD DATE -->
                <div class="row align-items-center">
                    <label class="col-md-2 col-form-label fw-semibold">Record Date</label>
                    <div class="col-md-3 d-flex gap-2">
                        <input type="date" id="record_date" name="record_date" class="form-control" required
                               style="min-width: 140px;" onchange="updateDay()">
                        <input type="text" id="day_of_week" name="day_of_week" class="form-control text-danger fw-bold" readonly placeholder="Day"
                               style="min-width: 140px; max-width: 140px;">
                    </div>

                    <div class="col-md-3 d-flex align-items-center gap-2">
                        <label class="mb-0 fw-semibold">Days</label>
                        <input type="number" id="days" name="days" class="form-control flex-input" min="0">

                        <label class="mb-0 fw-semibold ms-3">ABW</label>
                        <input type="number" id="abw" name="abw" class="form-control flex-input" min="0" step="any">
                    </div>
                </div>

                <!-- GROSS PROFIT -->
                <div class="row align-items-center">
                    <label class="col-md-2 col-form-label fw-semibold">Gross Profit</label>
                    <div class="col-md-3 flex-gap">
                        <input type="number" id="gross_profit_kg" name="gross_profit_kg" class="form-control flex-input" min="0" step="any" oninput="calculateGrossProfit()" placeholder="KG">
                        <input type="number" id="gross_profit_amount" name="gross_profit_amount" class="form-control flex-input" oninput="calculateGrossProfit()" placeholder="₱">
                    </div>
                    <div class="col-md-7">
                        <input type="text" id="gross_profit_total" class="form-control fw-bold text-danger" readonly value="₱0">
                        <input type="hidden" id="gross_profit_total_db" name="gross_profit_total">
                    </div>
                </div>

                <hr>
                <h5 class="fw-bold text-primary mb-3">Expenses</h5>

                <!-- HAUL -->
                <div class="row align-items-center">
                    <label class="col-md-2 col-form-label fw-semibold">Hawl</label>
                    <div class="col-md-3 flex-gap">
                        <input type="number" id="haul_cost" name="haul_cost" class="form-control flex-input" oninput="calculateHaul()" placeholder="₱">
                        <input type="number" id="haul_qty" name="haul_qty" class="form-control flex-input" min="0" value="0" oninput="calculateHaul()" placeholder="KG">
                    </div>
                    <div class="col-md-7">
                        <input type="text" id="haul_total" class="form-control fw-bold text-danger" readonly value="₱0">
                        <input type="hidden" id="haul_total_db" name="haul_total">
                    </div>
                </div>

                <!-- KARET -->
                <div class="row align-items-center">
                    <label class="col-md-2 col-form-label fw-semibold">Karet</label>
                    <div class="col-md-3 flex-gap">
                        <input type="number" id="karet_cost" name="karet_cost" class="form-control flex-input" oninput="calculateKaret()" placeholder="₱">
                        <input type="number" id="karet_qty" name="karet_qty" class="form-control flex-input" min="0" value="0" oninput="calculateKaret()" placeholder="KG">
                    </div>
                    <div class="col-md-7">
                        <input type="text" id="karet_total" class="form-control fw-bold text-danger" readonly value="₱0">
                        <input type="hidden" id="karet_total_db" name="karet_total">
                    </div>
                </div>

                <!-- PALWA -->
                <div class="row align-items-center">
                    <label class="col-md-2 col-form-label fw-semibold">Palwa</label>
                    <div class="col-md-3 flex-gap">
                        <input type="number" id="palwa_cost" name="palwa_cost" class="form-control flex-input" oninput="calculatePalwa()" placeholder="₱">
                        <input type="number" id="palwa_qty" name="palwa_qty" class="form-control flex-input" min="0" value="0" oninput="calculatePalwa()" placeholder="KG">
                    </div>
                    <div class="col-md-7">
                        <input type="text" id="palwa_total" class="form-control fw-bold text-danger" readonly value="₱0">
                        <input type="hidden" id="palwa_total_db" name="palwa_total">
                    </div>
                </div>

                <!-- KARGA -->
                <div class="row align-items-center">
                    <label class="col-md-2 col-form-label fw-semibold">Karga</label>
                    <div class="col-md-10">
                        <input type="number" id="karga_cost" name="karga_cost" class="form-control" oninput="calculateNetProfit()" placeholder="₱">
                    </div>
                </div>
                
                <!-- DISKARGA -->
                <div class="row align-items-center">
                    <label class="col-md-2 col-form-label fw-semibold">Diskarga</label>
                    <div class="col-md-10">
                        <input type="number" id="diskarga_cost" name="diskarga_cost" class="form-control" oninput="calculateNetProfit()" placeholder="₱">
                    </div>
                </div>

                <!-- SNACKS -->
                <div class="row align-items-center">
                    <label class="col-md-2 col-form-label fw-semibold">Snacks</label>
                    <div class="col-md-10">
                        <input type="number" id="snacks_cost" name="snacks_cost" class="form-control" oninput="calculateNetProfit()" placeholder="₱">
                    </div>
                </div>

                <!-- LOSS FRUIT -->
                <div class="row align-items-center">
                    <label class="col-md-2 col-form-label fw-semibold">Loss Fruit</label>
                    <div class="col-md-3 flex-gap">
                        <input type="number" id="loss_fruit_kg" name="loss_fruit_kg" class="form-control flex-input" min="0" step="any" oninput="calculateLossFruit()" placeholder="KG">
                        <input type="number" id="loss_fruit_rate" name="loss_fruit_cost" class="form-control flex-input" oninput="calculateLossFruit()" placeholder="₱">
                    </div>
                    <div class="col-md-7">
                        <input type="text" id="loss_fruit_total" class="form-control fw-bold text-danger" readonly value="₱0">
                        <input type="hidden" id="loss_fruit_total_db" name="loss_fruit_total">
                    </div>
                </div>

                <!-- DRIVE -->
                <div class="row align-items-center">
                    <label class="col-md-2 col-form-label fw-semibold">Drive</label>
                    <div class="col-md-10 flex-gap">
                        <input type="number" id="drive_cost" name="drive_cost" class="form-control flex-input" oninput="calculateNetProfit()" placeholder="₱">
                        <input type="text" id="drive_person" name="drive_person" class="form-control flex-input" placeholder="Person (optional)">
                    </div>
                </div>

                <!-- TUBIL -->
                <div class="row align-items-center">
                    <label class="col-md-2 col-form-label fw-semibold">Tubil</label>
                    <div class="col-md-10">
                        <input type="number" id="tubil" name="tubil_cost" class="form-control" oninput="calculateNetProfit()" placeholder="₱">
                    </div>
                </div>

                <!-- TOTAL EXPENSES -->
                <div class="row align-items-center">
                    <label class="col-md-2 col-form-label fw-semibold">Total Expenses</label>
                    <div class="col-md-10">
                        <input type="text" id="total_expenses" class="form-control fw-bold text-danger" readonly value="₱0">
                        <input type="hidden" id="total_expenses_db" name="total_expenses">
                    </div>
                </div>

                <!-- NET PROFIT -->
                <div class="row align-items-center">
                    <label class="col-md-2 col-form-label fw-semibold">NET PROFIT</label>
                    <div class="col-md-10">
                        <input type="text" id="net_profit" class="form-control fw-bold text-success" readonly value="₱0">
                        <input type="hidden" id="net_profit_db" name="net_profit">
                    </div>
                </div>

                <!-- SAVE + CLEAR BUTTONS -->
                <div class="row">
                    <div class="offset-md-2 col-md-10 d-flex gap-2">
                        <button type="submit" class="btn btn-success fw-bold flex-fill">Save</button>
                        <button type="button" class="btn btn-warning fw-bold flex-fill" onclick="clearForm()">Clear</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function num(id) {
        const el = document.getElementById(id);
        if (!el || !el.value) return 0;
        return parseFloat(el.value.replace(/,/g, "")) || 0;
    }

    function updateDay() {
        let d = document.getElementById("record_date").value;
        document.getElementById("day_of_week").value =
            d ? new Date(d).toLocaleDateString("en-US", { weekday: "long" }) : "";
    }

    function calculateGrossProfit() {
        let total = num("gross_profit_kg") * num("gross_profit_amount");
        document.getElementById("gross_profit_total").value = "₱" + total.toLocaleString("en-PH");
        document.getElementById("gross_profit_total_db").value = total;
        calculateNetProfit();
    }

    function calculateHaul() {
        let total = num("haul_cost") * num("haul_qty");
        document.getElementById("haul_total").value = "₱" + total.toLocaleString("en-PH");
        document.getElementById("haul_total_db").value = total;
        calculateNetProfit();
    }

    function calculateKaret() {
        let total = num("karet_cost") * num("karet_qty");
        document.getElementById("karet_total").value = "₱" + total.toLocaleString("en-PH");
        document.getElementById("karet_total_db").value = total;
        calculateNetProfit();
    }

    function calculatePalwa() {
        let total = num("palwa_cost") * num("palwa_qty");
        document.getElementById("palwa_total").value = "₱" + total.toLocaleString("en-PH");
        document.getElementById("palwa_total_db").value = total;
        calculateNetProfit();
    }

    function calculateLossFruit() {
        let total = num("loss_fruit_kg") * num("loss_fruit_rate");
        document.getElementById("loss_fruit_total").value = "₱" + total.toLocaleString("en-PH");
        document.getElementById("loss_fruit_total_db").value = total;
        calculateNetProfit();
    }

    function calculateNetProfit() {
        let totalExpenses =
            num("haul_total_db") +
            num("karet_total_db") +
            num("palwa_total_db") +
            num("karga_cost") +
            num("diskarga_cost") +
            num("snacks_cost") +
            num("loss_fruit_total_db") +
            num("drive_cost") +
            num("tubil");

        document.getElementById("total_expenses").value = "₱" + totalExpenses.toLocaleString("en-PH");
        document.getElementById("total_expenses_db").value = totalExpenses;

        let grossTotal = num("gross_profit_total_db");
        let netProfit = grossTotal - totalExpenses;
        document.getElementById("net_profit").value = "₱" + netProfit.toLocaleString("en-PH");
        document.getElementById("net_profit_db").value = netProfit;
    }

    function clearForm() {
        const fields = document.querySelectorAll("input");
        fields.forEach(el => {
            if (!el.readOnly) el.value = "";
        });
        ["gross_profit_total","gross_profit_total_db","haul_total","haul_total_db","karet_total","karet_total_db","palwa_total","palwa_total_db","loss_fruit_total","loss_fruit_total_db","total_expenses","total_expenses_db","net_profit","net_profit_db"].forEach(id=>{
            if(document.getElementById(id)) document.getElementById(id).value = 0;
        });
    }

    // Optional: remove ₱ on submit (already using hidden fields, but safety)
    document.getElementById("harvestForm").addEventListener("submit", function() {
        // all numeric db fields already set
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>