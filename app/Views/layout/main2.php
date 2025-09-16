<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'My App' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            background: #f0f2f5;
            color: #1a252f;
            padding-left: 250px;
            min-height: 100vh;
        }

        .topbar {
            position: fixed;
            top: 0;
            right: 0;
            width: calc(100% - 250px);
            padding: 0.8rem 2rem;
            background: #fff;
            border-bottom: 1px solid #dee2e6;
            display: flex;
            justify-content: flex-end;
            align-items: center;
            z-index: 1000;
        }

        .profile-section {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .profile-img {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            border: 2px solid #dee2e6;
            object-fit: cover;
        }

        .btn-logout {
            background: #dc3545;
            color: #fff;
            border: none;
            border-radius: 5px;
            padding: 0.4rem 0.8rem;
            font-size: 0.9rem;
            transition: all 0.2s ease-in-out;
        }

        .btn-logout:hover {
            background: #c82333;
        }

        .sidebar {
            background: #1a252f;
            width: 250px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            padding: 1.5rem 1rem;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
        }

        .sidebar-brand {
            font-size: 1.8rem;
            font-weight: bold;
            color: #fff;
            text-decoration: none;
            margin-bottom: 2rem;
            text-align: center;
        }

        .sidebar-nav .nav-link {
            color: #e9ecef;
            font-size: 1rem;
            padding: 0.6rem 1rem;
            border-radius: 6px;
            transition: background 0.2s ease-in-out;
        }

        .sidebar-nav .nav-link:hover,
        .sidebar-nav .nav-link:focus {
            background: #2c3e50;
            color: #fff;
        }

        .sidebar-nav .nav-link i {
            margin-right: 0.5rem;
        }

        .dropdown-menu {
            background: #fff;
            border-radius: 6px;
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.1);
        }

        .dropdown-menu .dropdown-item {
            color: #1a252f;
            padding: 0.5rem 1rem;
            border-radius: 4px;
            transition: background 0.2s;
        }

        .dropdown-menu .dropdown-item:hover {
            background: #e9ecef;
        }

        .container {
            max-width: 1200px;
            margin: 5rem auto 2rem auto;
            padding: 1rem 1.5rem;
        }

        .sidebar-toggler {
            display: none;
        }

        @media (max-width: 768px) {
            body {
                padding-left: 0;
            }

            .sidebar {
                width: 220px;
                transform: translateX(-100%);
                transition: transform 0.3s ease-in-out;
            }

            .sidebar.active {
                transform: translateX(0);
            }

            .sidebar-toggler {
                display: block;
                position: fixed;
                top: 1rem;
                left: 1rem;
                z-index: 1100;
                background: #1a252f;
                color: #fff;
                border: none;
                padding: 0.5rem;
                border-radius: 6px;
            }

            .topbar {
                width: 100%;
                padding: 0.6rem 1rem;
            }
        }
    </style>
</head>
<body>
    <div class="topbar">
        <div class="profile-section">
            <img src="<?= base_url('images/profile.png') ?>" alt="Profile" class="profile-img">
            <span class="text-dark"><?= esc(session()->get('username')) ?></span>
            <a href="<?= base_url('admin/logout') ?>" class="btn-logout">Logout</a>
        </div>
    </div>

    <button class="sidebar-toggler d-lg-none" type="button" onclick="toggleSidebar()">
        <i class="fas fa-bars"></i>
    </button>

    <nav class="sidebar">
        <a href="<?= base_url('admin_dashboard') ?>" class="sidebar-brand">VideoHub</a>
       <ul class="sidebar-nav nav flex-column">
    <li class="nav-item"><a class="nav-link" href="<?= base_url('adminPage') ?>"><i class="fas fa-home"></i> Home</a></li>
    <!-- <li class="nav-item"><a class="nav-link" href="<?= base_url('about') ?>"><i class="fas fa-info-circle"></i> About</a></li>
    <li class="nav-item"><a class="nav-link" href="<?= base_url('contact') ?>"><i class="fas fa-envelope"></i> Contact Us</a></li> -->
    <li class="nav-item"><a class="nav-link" href="<?= base_url('tutorials') ?>"><i class="fas fa-video"></i> Tutorials</a></li>
    <li class="nav-item"><a class="nav-link" href="<?= base_url('courses') ?>"><i class="fas fa-book"></i> Courses</a></li>
    <li class="nav-item"><a class="nav-link" href="<?= base_url('demo') ?>"><i class="fas fa-video"></i> Videos</a></li>
    
    <li class="nav-item"><a class="nav-link" href="<?= base_url('admin_dashboard') ?>"><i class="fas fa-upload"></i> Upload New Video</a></li>
    <li class="nav-item"><a class="nav-link" href="<?= base_url('changePass/changePassword') ?>"><i class="fas fa-cog"></i> Change Password</a></li>
    
    <li class="nav-item"><a class="nav-link" href="<?= base_url('admin_dashboard/subscribers') ?>"><i class="fas fa-users"></i> Subscribers</a></li>
    <li class="nav-item"><a class="nav-link" href="<?= base_url('admin_dashboard/watchtime') ?>"><i class="fas fa-clock"></i> Watching Time</a></li>
   
</ul>

    </nav>

    <div class="content-wrapper container">
        <?= $this->renderSection('content') ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleSidebar() {
            document.querySelector('.sidebar').classList.toggle('active');
        }

        document.addEventListener('DOMContentLoaded', function () {
            var dropdownElementList = [].slice.call(document.querySelectorAll('.dropdown-toggle'));
            dropdownElementList.forEach(function (dropdownToggleEl) {
                new bootstrap.Dropdown(dropdownToggleEl);
            });
        });
    </script>
</body>
</html>
