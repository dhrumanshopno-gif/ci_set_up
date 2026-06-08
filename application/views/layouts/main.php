<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CI Admin Dashboard</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Boxicons -->
    <link href="https://cdn.boxicons.com/2.1.4/css/boxicons.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- DataTable CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

    <style>
        *{ margin:0; padding:0; box-sizing:border-box; font-family:'Plus Jakarta Sans',sans-serif; }
        body{ background:#f5f7fb; overflow-x:hidden; }
        :root{ --sidebar-width:260px; --primary:#4f46e5; --dark:#111827; --light:#6b7280; --white:#ffffff; }

        #sidebar{ width:var(--sidebar-width); height:100vh; position:fixed; top:0; left:0; background:#111827; padding:20px 0; transition:0.3s; z-index:999; }
        .logo{ color:#fff; font-size:28px; font-weight:700; text-align:center; margin-bottom:35px; }
        .sidebar-menu{ padding:0; list-style:none; }
        .sidebar-menu li{ margin-bottom:8px; }
        .sidebar-menu li a{ color:#cbd5e1; text-decoration:none; display:flex; align-items:center; padding:14px 25px; transition:0.3s; font-size:15px; font-weight:500; }
        .sidebar-menu li a:hover, .sidebar-menu li a.active{ background:#4f46e5; color:#fff; border-radius:0 30px 30px 0; }
        .sidebar-menu li a i{ font-size:22px; margin-right:12px; }

        #main{ margin-left:var(--sidebar-width); padding:25px; transition:0.3s; }

        .topbar{ background:#fff; border-radius:18px; padding:18px 25px; display:flex; align-items:center; justify-content:space-between; box-shadow:0 2px 10px rgba(0,0,0,0.05); margin-bottom:25px; }
        .search-box{ position:relative; width:320px; }
        .search-box input{ width:100%; border:none; background:#f3f4f6; border-radius:12px; padding:12px 15px 12px 45px; outline:none; }
        .search-box i{ position:absolute; left:15px; top:12px; font-size:20px; color:#9ca3af; }
        .profile{ display:flex; align-items:center; gap:15px; }
        .profile img{ width:45px; height:45px; border-radius:50%; object-fit:cover; }

        .dashboard-card{ background:#fff; border-radius:20px; padding:25px; box-shadow:0 2px 12px rgba(0,0,0,0.04); transition:0.3s; height:100%; }
        .dashboard-card:hover{ transform:translateY(-5px); }
        .card-icon{ width:60px; height:60px; border-radius:16px; display:flex; align-items:center; justify-content:center; font-size:28px; color:#fff; margin-bottom:18px; }
        .bg1{ background:#4f46e5; } .bg2{ background:#10b981; } .bg3{ background:#f59e0b; } .bg4{ background:#ef4444; }
        .dashboard-card h6{ color:#6b7280; margin-bottom:8px; font-size:14px; }
        .dashboard-card h3{ font-size:30px; font-weight:700; color:#111827; }

        .custom-table{ background:#fff; border-radius:20px; padding:25px; margin-top:25px; box-shadow:0 2px 12px rgba(0,0,0,0.04); }
        .table thead th{ border:none; color:#6b7280; font-size:13px; text-transform:uppercase; }
        .table tbody td{ border:none; vertical-align:middle; padding:18px 10px; }
        .status{ padding:7px 14px; border-radius:30px; font-size:13px; font-weight:600; }
        .completed{ background:#dcfce7; color:#166534; }
        .pending{ background:#fef3c7; color:#92400e; }

        #menuBtn{ display:none; border:none; background:#4f46e5; color:#fff; width:42px; height:42px; border-radius:10px; font-size:24px; }

        @media(max-width:991px){
            #sidebar{ left:-260px; }
            #sidebar.active{ left:0; }
            #main{ margin-left:0; }
            #menuBtn{ display:block; }
            .topbar{ flex-wrap:wrap; gap:15px; }
            .search-box{ width:100%; }
        }
        @media(max-width:767px){
            #main{ padding:15px; }
            .topbar{ padding:15px; }
            .dashboard-card{ padding:20px; }
            .dashboard-card h3{ font-size:24px; }
            .custom-table{ overflow-x:auto; }
            .table{ min-width:700px; }
        }
    </style>
</head>
<body>

    <!-- SIDEBAR -->
    <?php $this->load->view('layouts/sidebar'); ?>

    <!-- MAIN -->
    <main id="main">
        <?php $this->load->view('layouts/header'); ?>

        <?php if($this->session->flashdata('msg')) { ?>
            <div style="background:green;color:#fff;padding:10px;border-radius:8px;margin-bottom:15px;">
                <?= $this->session->flashdata('msg'); ?>
            </div>
        <?php } ?>

        <?php $this->load->view($page); ?>
    </main>

    <!-- JS: jQuery FIRST, then Bootstrap, then DataTable -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

    <script>
        const menuBtn = document.getElementById('menuBtn');
        const sidebar = document.getElementById('sidebar');

        menuBtn.addEventListener('click', () => {
            sidebar.classList.toggle('active');
        });

        document.addEventListener('click', function(e){
            if(!sidebar.contains(e.target) && !menuBtn.contains(e.target)){
                sidebar.classList.remove('active');
            }
        });
    </script>

</body>
</html>
