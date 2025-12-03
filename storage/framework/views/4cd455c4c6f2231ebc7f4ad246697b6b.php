<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Admin Profile</title>

    <!-- Bootstrap Lux theme -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootswatch@5/dist/lux/bootstrap.min.css" />
<style>
        body {
            background: #f7f7f7;
        }

        .container {
            max-width: 950px;
            margin: 20px auto;
            background: white;
            padding: 25px;
            border-radius: 8px;
        }

        .success {
            background: #d4edda;
            padding: 10px;
            border-left: 5px solid #28a745;
            margin-bottom: 20px;
        }

        .profile-header {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-start;
            gap: 30px;
            margin-bottom: 20px;
        }

        .profile-header img {
            border-radius: 50%;
            width: 150px;
            height: 150px;
            object-fit: cover;
            border: 1px solid #818080;
            box-shadow: 0 0 8px rgba(134, 134, 134, 0.2);
        }

        .profile-info .row {
            margin-bottom: 10px;
        }

        .profile-info .col-6 {
            padding: 5px 15px;
        }

        button.edit-btn {
            margin-top: 25px;
            display: block;
            width: 200px;
            margin-left: auto;
            margin-right: auto;
        }

        /* Floating edit form */
        .edit-form-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            justify-content: center;
            align-items: center;
            outline: none;
        }

        .edit-form {
            background: white;
            padding: 30px;
            border-radius: 8px;
            width: 480px;
            max-width: 95vw;
            position: relative;
            text-align: center;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.3);
        }

        .edit-form label {
            display: block;
            margin-top: 10px;
            font-weight: bold;
            text-align: left;
        }

        .edit-form input[type="text"],
        .edit-form input[type="email"],
        .edit-form input[type="file"],
        .edit-form input[type="date"] {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            box-sizing: border-box;
        }

        .close-btn {
            position: absolute;
            top: 10px;
            right: 15px;
            cursor: pointer;
            font-size: 24px;
            font-weight: bold;
            color: #333;
            user-select: none;
        }

        .close-btn:focus {
            outline: 2px solid #007bff;
            outline-offset: 2px;
        }

        .edit-form img {
            border-radius: 50%;
            width: 120px;
            height: 120px;
            object-fit: cover;
            margin-bottom: 10px;
            border: 3px solid #000000;
        }

        @media (max-width: 768px) {
            .profile-header {
                flex-direction: column;
                align-items: center;
            }

            .profile-info .col-6 {
                width: 100%;
            }

            button.edit-btn {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4 shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="#">Harvest Management System</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto fw-bold">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle active fw-bold" href="#" role="button"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            Dashboard
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="<?php echo e(route('dashboard')); ?>">Charts</a></li>
                            <li><a class="dropdown-item" href="<?php echo e(route('harvestform.create')); ?>">Input Form</a></li>
                        </ul>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo e(route('inventory.index')); ?>">Inventory</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">Profile</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="<?php echo e(route('admin.index')); ?>">Admin</a></li>
                            <li><a class="dropdown-item" href="<?php echo e(route('staff.index')); ?>">Staff</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <form action="<?php echo e(route('logout')); ?>" method="POST" class="d-inline">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="btn btn-link text-white text-decoration-none">Logout</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        <h2>Welcome, <?php echo e(Auth::user()->name); ?></h2>

        
        <?php if(session('success')): ?>
            <div class="success" role="alert"><?php echo e(session('success')); ?></div>
        <?php endif; ?>

        <div class="profile-header">
            <!-- User Image -->
            <img src="<?php echo e(Auth::user()->image ? asset('storage/' . Auth::user()->image) : 'https://via.placeholder.com/150'); ?>"
                id="profilePreview" alt="Profile Image">

            <!-- User Info Grid -->
            <div class="profile-info flex-grow-1">
                <div class="row">
                    <div class="col-6"><strong>Name:</strong> <?php echo e(Auth::user()->name); ?></div>
                    <div class="col-6"><strong>Email:</strong> <?php echo e(Auth::user()->email); ?></div>
                </div>
                <div class="row">
                    <div class="col-6"><strong>Contact:</strong> <?php echo e(Auth::user()->contact_number ?? 'N/A'); ?></div>
                    <div class="col-6"><strong>Address:</strong> <?php echo e(Auth::user()->address ?? 'N/A'); ?></div>
                </div>
                <div class="row">
                    <div class="col-6"><strong>Sex:</strong> <?php echo e(Auth::user()->sex ?? 'N/A'); ?></div>
                    <div class="col-6"><strong>Age:</strong> <?php echo e(Auth::user()->age ?? 'N/A'); ?></div>
                </div>
                <div class="row">
                    <div class="col-6"><strong>Birthdate:</strong> <?php echo e(Auth::user()->birthdate ? \Carbon\Carbon::parse(Auth::user()->birthdate)->format('F j, Y') : 'N/A'); ?></div>
                    <div class="col-6"></div>
                </div>
            </div>
        </div>

        <button class="btn btn-primary edit-btn" id="editBtn">Edit Info</button>
    </div>

    <!-- Floating edit form (unchanged) -->
    <div class="edit-form-overlay" id="editFormOverlay" role="dialog" aria-modal="true"
        aria-labelledby="editFormTitle" tabindex="-1" aria-hidden="true">
        <div class="edit-form">
            <span class="close-btn" id="closeBtn" role="button" tabindex="0" aria-label="Close edit form">&times;</span>
            <h3 id="editFormTitle">Edit Your Information</h3>
            <form id="editForm" action="<?php echo e(route('admin.update')); ?>" method="POST" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>

                <img src="<?php echo e(Auth::user()->image ? asset('storage/' . Auth::user()->image) : 'https://via.placeholder.com/150'); ?>"
                    id="editProfilePreview" alt="Profile Image Preview">

                <label for="editImageInput">Profile Image</label>
                <input type="file" name="image" id="editImageInput" accept="image/*">

                <label for="nameInput">Name</label>
                <input type="text" name="name" id="nameInput" value="<?php echo e(Auth::user()->name); ?>" required>

                <label for="emailInput">Email</label>
                <input type="email" name="email" id="emailInput" value="<?php echo e(Auth::user()->email); ?>" required>

                <label for="contactInput">Contact Number</label>
                <input type="text" name="contact_number" id="contactInput" value="<?php echo e(Auth::user()->contact_number ?? ''); ?>">

                <label for="addressInput">Address</label>
                <input type="text" name="address" id="addressInput" value="<?php echo e(Auth::user()->address ?? ''); ?>">

                <label for="sexInput">Sex</label>
                <input type="text" name="sex" id="sexInput" value="<?php echo e(Auth::user()->sex ?? ''); ?>">

                <label for="ageInput">Age</label>
                <input type="text" name="age" id="ageInput" value="<?php echo e(Auth::user()->age ?? ''); ?>">

                <label for="birthdateInput">Birthdate</label>
                <input type="date" name="birthdate" id="birthdateInput" value="<?php echo e(Auth::user()->birthdate ?? ''); ?>">

                <button type="submit" class="btn btn-primary mt-3">Save Changes</button>
            </form>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        const editBtn = document.getElementById('editBtn');
        const editFormOverlay = document.getElementById('editFormOverlay');
        const closeBtn = document.getElementById('closeBtn');
        const editImageInput = document.getElementById('editImageInput');
        const editProfilePreview = document.getElementById('editProfilePreview');

        editBtn.addEventListener('click', () => {
            editFormOverlay.style.display = 'flex';
            editFormOverlay.setAttribute('aria-hidden', 'false');
            editFormOverlay.focus();
        });

        function closeEditForm() {
            editFormOverlay.style.display = 'none';
            editFormOverlay.setAttribute('aria-hidden', 'true');
            editBtn.focus();
        }

        closeBtn.addEventListener('click', closeEditForm);

        closeBtn.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                closeEditForm();
            }
        });

        window.addEventListener('click', e => {
            if (e.target === editFormOverlay) closeEditForm();
        });

        window.addEventListener('keydown', e => {
            if (e.key === 'Escape' && editFormOverlay.style.display === 'flex') closeEditForm();
        });

        editImageInput.addEventListener('change', (event) => {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = e => editProfilePreview.src = e.target.result;
                reader.readAsDataURL(file);
            }
        });
    </script>

</body>

</html><?php /**PATH C:\Users\Lenovo\record-management\resources\views/admin.blade.php ENDPATH**/ ?>