<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<style>
    :root {
        --primary-color: #007bff;
        --background-color: #f4f6f9;
        --card-bg: #ffffff;
        --text-color: #1a1a1a;
        --shadow: 0 4px 8px rgba(0, 0, 0, 0.06);
    }

    body {
        background-color: var(--background-color);
        color: var(--text-color);
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .dashboard-header {
        background: var(--card-bg);
        padding: 2rem;
        border-radius: 12px;
        box-shadow: var(--shadow);
        margin-bottom: 2rem;
    }

    .dashboard-header h1 {
        margin-bottom: 0.5rem;
        font-weight: 700;
    }

    .dashboard-header p {
        color: #6c757d;
        margin: 0;
    }

    .course-card .card {
        border: none;
        border-radius: 12px;
        box-shadow: var(--shadow);
        transition: all 0.3s ease;
    }

    .course-card .card:hover {
        transform: translateY(-5px);
    }

    .card-img-top {
        height: 180px;
        object-fit: cover;
        border-radius: 12px 12px 0 0;
    }

    .card-body {
        padding: 1.2rem;
    }

    .card-footer {
        background: transparent;
        border-top: none;
        text-align: right;
        padding: 1rem;
    }

    .progress {
        height: 6px;
        border-radius: 3px;
    }

    .no-courses {
        background: #fff3cd;
        padding: 2rem;
        border-radius: 10px;
        text-align: center;
        color: #856404;
        border: 1px solid #ffeeba;
    }

    .user-details-card {
        background: var(--card-bg);
        box-shadow: var(--shadow);
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 2rem;
    }

    .user-details-card h5 {
        font-weight: bold;
        margin-bottom: 1rem;
    }

    .user-details-card p {
        margin: 0.3rem 0;
    }
</style>

<div class="container py-5">

    <!-- Welcome Section -->
    <div class="dashboard-header text-center">
        <h1>Welcome back, <?= esc($user['firstName'] ?? session()->get('firstName') ?? 'User') ?>!</h1>
        <p>Your personalized learning dashboard</p>
    </div>

    <!-- Flash Messages -->
    <?php if (session()->getFlashdata('success')) : ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= session()->getFlashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')) : ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= session()->getFlashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- User Info Card -->
    <div class="user-details-card">
        <h5>Your Details</h5>
        <p><strong>Name:</strong> <?= esc(session()->get('firstName')) ?></p>
        <p><strong>Email:</strong> <?= esc(session()->get('email')) ?></p>
        <p><strong>Last Login:</strong> <?= esc(session()->get('last_login') ?? 'N/A') ?></p>
    </div>

    <!-- Courses Section -->
    <h3 class="mb-4">My Enrolled Courses</h3>

    <?php if (empty($enrolledCourses)) : ?>
        <div class="no-courses">
            <p>You haven't enrolled in any courses yet.</p>
            <a href="<?= base_url('courses') ?>" class="btn btn-primary mt-2">Browse Courses</a>
        </div>
    <?php else : ?>
        <div class="row gy-4">
            <?php foreach ($enrolledCourses as $course): ?>
                <div class="col-md-6 col-lg-4 course-card">
                    <div class="card h-100" onclick="window.location.href='<?= base_url('user_dashboard/viewCourse/' . urlencode($course['title'])) ?>'">
                        <?php if (!empty($course['thumbnail'])): ?>
                            <img src="<?= base_url($course['thumbnail']) ?>" class="card-img-top" alt="<?= esc($course['title']) ?>">
                        <?php else: ?>
                            <div class="card-img-top bg-secondary text-white d-flex align-items-center justify-content-center" style="height: 180px;">
                                <span>No Thumbnail</span>
                            </div>
                        <?php endif; ?>
                        <div class="card-body">
                            <h5 class="card-title"><?= esc($course['title']) ?></h5>
                            <p class="card-text"><strong>Instructor:</strong> <?= esc($course['instructor'] ?? 'N/A') ?></p>
                            <p class="card-text"><strong>Price:</strong> ₹<?= esc(number_format($course['price'] ?? 0, 2)) ?></p>
                            <?php if (isset($course['progress'])): ?>
                                <div class="progress mt-3">
                                    <div class="progress-bar bg-success" style="width: <?= esc($course['progress']) ?>%" role="progressbar"></div>
                                </div>
                                <small class="text-muted"><?= esc($course['progress']) ?>% Complete</small>
                            <?php endif; ?>
                        </div>
                        <div class="card-footer">
                            <small class="text-muted">Click to view</small>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>