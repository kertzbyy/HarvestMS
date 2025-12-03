<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Staff Details</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootswatch@5/dist/lux/bootstrap.min.css">
</head>
<body>
<div class="container mt-4">
    <h3>Staff Details</h3>

    <div class="card">
        <div class="card-body">
            <p><strong>Name:</strong> {{ $staff->name }}</p>
            <p><strong>Address:</strong> {{ $staff->address }}</p>
            <p><strong>Contact Number:</strong> {{ $staff->contact_number }}</p>
            <p><strong>Role:</strong> {{ ucfirst($staff->role) }}</p>
        </div>
    </div>

    <a href="{{ route('staff.index') }}" class="btn btn-secondary mt-3">Back to List</a>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
