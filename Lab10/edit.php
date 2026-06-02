<?php
include 'db.php';

$id     = (int) $_GET['id'];
$query  = "SELECT * FROM employees WHERE id = $id";
$result = mysqli_query($conn, $query);
$row    = mysqli_fetch_assoc($result);

if (!$row) {
    header("Location: index.php?error=Employee+not+found");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Employee – EMS</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Nunito', sans-serif; background: #f8f9fc; color: #5a5c69; }

        #sidebar {
            position: fixed; top: 0; left: 0;
            width: 224px; height: 100vh;
            background: linear-gradient(180deg, #4e73df 0%, #224abe 100%);
            display: flex; flex-direction: column; z-index: 100;
        }
        .sidebar-brand {
            padding: 1.5rem 1rem;
            color: rgba(255,255,255,.8); font-size: 1rem;
            font-weight: 800; text-transform: uppercase;
            letter-spacing: .05rem;
            border-bottom: 1px solid rgba(255,255,255,.15);
            display: flex; align-items: center; gap: .75rem;
        }
        .sidebar-brand i { color: #fff; }
        .sidebar-nav { padding: 1rem 0; }
        .nav-item a {
            display: flex; align-items: center; gap: .75rem;
            padding: .75rem 1.5rem; color: rgba(255,255,255,.8);
            text-decoration: none; font-size: .85rem; font-weight: 700;
        }
        .nav-item a:hover { color: #fff; background: rgba(255,255,255,.1); }
        .nav-item a i { width: 16px; text-align: center; }

        #topbar {
            position: fixed; top: 0; left: 224px; right: 0; height: 70px;
            background: #fff; box-shadow: 0 .15rem 1.75rem rgba(58,59,69,.15);
            display: flex; align-items: center; padding: 0 1.5rem; z-index: 99;
        }
        #topbar h5 { font-weight: 700; color: #5a5c69; font-size: 1rem; flex: 1; }

        #main-content { margin-left: 224px; padding-top: 70px; min-height: 100vh; }
        .content-wrapper { padding: 1.5rem; max-width: 800px; }

        .page-heading { margin-bottom: 1.5rem; }
        .page-heading h1 {
            font-size: 1.75rem; font-weight: 800;
            color: #5a5c69; text-transform: uppercase;
        }
        .breadcrumb { font-size: .8rem; color: #858796; display: flex; gap: .5rem; margin-top: .25rem; }
        .breadcrumb a { color: #4e73df; text-decoration: none; }

        .card { background: #fff; border-radius: .35rem; box-shadow: 0 .15rem 1.75rem rgba(58,59,69,.15); }
        .card-header {
            padding: .75rem 1.25rem; background: #f8f9fc;
            border-bottom: 1px solid #e3e6f0;
        }
        .card-header h6 { font-weight: 700; color: #4e73df; font-size: .85rem; text-transform: uppercase; }
        .card-body { padding: 1.5rem; }

        .form-group { margin-bottom: 1rem; }
        .form-group label { display: block; margin-bottom: .35rem; font-size: .8rem; font-weight: 700; color: #5a5c69; }
        .form-control {
            width: 100%; padding: .375rem .75rem;
            font-size: .875rem; font-family: 'Nunito', sans-serif;
            color: #6e707e; background: #fff;
            border: 1px solid #d1d3e2; border-radius: .35rem; transition: border .15s;
        }
        .form-control:focus { border-color: #bac8ff; outline: none; box-shadow: 0 0 0 .2rem rgba(78,115,223,.25); }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }

        .btn {
            display: inline-flex; align-items: center; gap: .4rem;
            padding: .5rem 1rem; font-size: .875rem; font-weight: 700;
            border: none; border-radius: .35rem; cursor: pointer;
            text-decoration: none; transition: all .2s;
        }
        .btn-warning { background: #f6c23e; color: #fff; }
        .btn-warning:hover { background: #dda20a; }
        .btn-secondary { background: #858796; color: #fff; }
        .btn-secondary:hover { background: #60616f; }

        .current-photo {
            display: flex; align-items: center; gap: 1rem;
            margin-bottom: .5rem;
        }
        .current-photo img, .current-photo .placeholder {
            width: 70px; height: 70px; border-radius: 50%;
            object-fit: cover; border: 3px solid #4e73df;
        }
        .current-photo .placeholder {
            background: #4e73df; display: flex;
            align-items: center; justify-content: center;
            color: #fff; font-size: 1.5rem; font-weight: 700;
        }
        .current-photo span { font-size: .8rem; color: #858796; }

        #edit-preview {
            display: none; width: 70px; height: 70px;
            border-radius: 50%; object-fit: cover;
            border: 3px solid #1cc88a; margin-top: .5rem;
        }

        .form-footer { display: flex; gap: .75rem; margin-top: 1.5rem; }

        @media (max-width: 768px) {
            #sidebar { display: none; }
            #topbar  { left: 0; }
            #main-content { margin-left: 0; }
            .form-row { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<nav id="sidebar">
    <div class="sidebar-brand">
        <i class="fas fa-users-cog"></i> EMS Admin
    </div>
    <div class="sidebar-nav">
        <div class="nav-item"><a href="index.php"><i class="fas fa-home"></i> Dashboard</a></div>
        <div class="nav-item"><a href="index.php"><i class="fas fa-list"></i> All Employees</a></div>
    </div>
</nav>

<div id="topbar">
    <h5><i class="fas fa-edit" style="color:#f6c23e;margin-right:.5rem;"></i>
        Edit Employee</h5>
</div>

<div id="main-content">
<div class="content-wrapper">

    <div class="page-heading">
        <h1><i class="fas fa-user-edit" style="color:#f6c23e;"></i> Edit Employee</h1>
        <div class="breadcrumb">
            <a href="index.php">Home</a>
            <i class="fas fa-chevron-right" style="font-size:.65rem;"></i>
            <a href="index.php">Employees</a>
            <i class="fas fa-chevron-right" style="font-size:.65rem;"></i>
            Edit
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h6><i class="fas fa-user-edit"></i> &nbsp;Update Employee Information</h6>
        </div>
        <div class="card-body">
            <form method="POST" action="update.php" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                <input type="hidden" name="old_photo" value="<?php echo htmlspecialchars($row['photo']); ?>">

                <div class="form-row">
                    <div class="form-group">
                        <label><i class="fas fa-user"></i> Full Name *</label>
                        <input type="text" name="full_name" class="form-control"
                               value="<?php echo htmlspecialchars($row['full_name']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-user-friends"></i> Father Name *</label>
                        <input type="text" name="father_name" class="form-control"
                               value="<?php echo htmlspecialchars($row['father_name']); ?>" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label><i class="fas fa-id-card"></i> CNIC Number *</label>
                        <input type="text" name="cnic" class="form-control"
                               value="<?php echo htmlspecialchars($row['cnic']); ?>"
                               pattern="\d{5}-\d{7}-\d{1}" required>
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-phone"></i> Phone Number *</label>
                        <input type="text" name="phone" class="form-control"
                               value="<?php echo htmlspecialchars($row['phone']); ?>" required>
                    </div>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-envelope"></i> Email Address *</label>
                    <input type="email" name="email" class="form-control"
                           value="<?php echo htmlspecialchars($row['email']); ?>" required>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-camera"></i> Employee Photo</label>
                    <div class="current-photo">
                        <?php if (!empty($row['photo']) && file_exists('uploads/' . $row['photo'])): ?>
                            <img src="uploads/<?php echo htmlspecialchars($row['photo']); ?>" alt="Current Photo">
                        <?php else: ?>
                            <div class="placeholder">
                                <?php echo strtoupper(substr($row['full_name'], 0, 1)); ?>
                            </div>
                        <?php endif; ?>
                        <span>Current photo – upload a new one below to replace it</span>
                    </div>
                    <input type="file" name="photo" class="form-control"
                           accept="image/*" onchange="previewPhoto(this)">
                    <img id="edit-preview">
                </div>

                <div class="form-footer">
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-save"></i> Update Employee
                    </button>
                    <a href="index.php" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back to List
                    </a>
                </div>
            </form>
        </div>
    </div>

</div>
</div>

<script>
function previewPhoto(input) {
    var preview = document.getElementById('edit-preview');
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
</body>
</html>
