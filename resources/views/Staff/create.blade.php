<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Staff</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootswatch@5/dist/lux/bootstrap.min.css">
    <style>
        /* Optional: add subtle shadow to the card */
        .card {
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .btn-spacing {
            margin-right: 10px;
        }
    </style>
</head>
<body>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">
            <div class="card p-4">
                <h3 class="mb-4 text-center">Add Staff</h3>

                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('staff.store') }}" method="POST">
                    @csrf
                    <div class="form-floating mb-3">
                        <input type="text" name="name" class="form-control" id="name" value="{{ old('name') }}" placeholder="Name" required>
                        <label for="name">Name</label>
                    </div>

                    <div class="form-floating mb-3">
                        <input type="text" name="address" class="form-control" id="address" value="{{ old('address') }}" placeholder="Address" required>
                        <label for="address">Address</label>
                    </div>

                    <div class="form-floating mb-3">
                        <input type="text" name="contact_number" class="form-control" id="contact_number" value="{{ old('contact_number') }}" placeholder="Contact Number" required>
                        <label for="contact_number">Contact Number</label>
                    </div>

                    <div class="form-floating mb-4">
                        <input type="text" name="role" class="form-control" id="role" value="{{ old('role') }}" placeholder="Role" required>
                        <label for="role">Role</label>
                    </div>

                    <div class="d-flex justify-content-between">
                        <button type="submit" class="btn btn-success btn-lg btn-spacing flex-grow-1">Save</button>
                        <a href="{{ route('staff.index') }}" class="btn btn-secondary btn-lg flex-grow-1">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
