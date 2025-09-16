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
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f4f7fa;
            min-height: 100vh;
        }

        nav {
            background: #fff;
            padding: 1rem 1.5rem;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .navbar-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1200px;
            margin: 0 auto;
        }

        .navbar-brand {
            font-size: 1.5rem;
            font-weight: 700;
            color: #2563eb;
            text-decoration: none;
        }

        .navbar-brand:hover {
            color: #1e40af;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        .nav-link {
            color: #4b5563;
            font-weight: 500;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .nav-link:hover {
            color: #2563eb;
        }

        .nav-icon {
            margin-right: 0.5rem;
        }

        .btn-signup {
            background: #2563eb;
            color: #fff;
            padding: 0.5rem 1.25rem;
            border-radius: 0.5rem;
            font-weight: 500;
            text-decoration: none;
            transition: background 0.3s ease;
        }

        .btn-signup:hover {
            background: #1e40af;
            color: #fff;
        }

        .content-wrapper {
            
            margin: 2rem auto;
            padding: 0 1rem;
        }

        @media (max-width: 576px) {
            .navbar-container {
                flex-wrap: wrap;
                gap: 1rem;
            }

            .nav-links {
                gap: 1rem;
            }

            .nav-link {
                font-size: 0.9rem;
            }

            .btn-signup {
                padding: 0.4rem 1rem;
            }

            .content-wrapper {
                padding: 1rem;
            }
        }
    </style>
</head>
<body>
    <nav>
        <div class="navbar-container">
            <a href="<?= base_url() ?>" class="navbar-brand">LearnEasy</a>
            <div class="nav-links">
                 <a class="nav-link" href="<?= base_url('home') ?>"><i class="fas fa-home nav-icon"></i>home</a>
                <a class="nav-link" href="<?= base_url('courses') ?>"><i class="fas fa-book nav-icon"></i>Courses</a>
                <a class="nav-link" href="<?= base_url('demo') ?>"><i class="fas fa-video nav-icon"></i>Videos</a>
                <a class="nav-link" href="<?= base_url('about') ?>"><i class="fas fa-info-circle nav-icon"></i>About Us</a>
                <a class="nav-link" href="<?= base_url('contact') ?>"><i class="fas fa-envelope nav-icon"></i>Contact</a>
                <a class="nav-link" href="<?= base_url('login') ?>"><i class="fas fa-sign-in-alt nav-icon"></i>Log In</a>
                <a class="nav-link btn-signup" href="<?= base_url('register') ?>"><i class="fas fa-user-plus nav-icon"></i>Sign Up</a>
            </div>
        </div>
    </nav>

    <div class="content-wrapper">
        <?= $this->renderSection('content') ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>