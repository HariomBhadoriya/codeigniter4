<?= $this->extend('layout/main2') ?>
<?= $this->section('content') ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Admin Dashboard</title>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      margin: 0;
      padding: 0;
      font-family: 'Segoe UI', sans-serif;
    }

    .content {
      padding: 20px;
      padding-left: 200px;
      margin-top: 100px;
    }

    .card-icon {
      font-size: 1.8rem;
      color: #0d6efd;
      margin-right: 10px;
    }

    .quick-actions .btn {
      margin-right: 10px;
      margin-bottom: 10px;
    }

    .card-stats {
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    .stat-number {
      font-size: 1.5rem;
      font-weight: bold;
    }

    @media (max-width: 768px) {
      .content {
        padding-left: 0;
      }
    }
  </style>
</head>
<body class="bg-light">

<div class="content">

  <!-- Welcome Section -->
  <div class="text-center mb-5">
    <h2>Welcome, <?= esc(session()->get('username')) ?> 👋</h2>
    <p class="text-muted">Here’s what’s happening with your platform today.</p>
  </div>

  <!-- Quick Stats -->
  <div class="row mb-4">
    <div class="col-md-3">
      <div class="card text-white bg-primary mb-3">
        <div class="card-body card-stats">
          <div><i class="fas fa-users card-icon"></i></div>
          <div>
            <div class="stat-number">120</div>
            <div>Users</div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card text-white bg-success mb-3">
        <div class="card-body card-stats">
          <div><i class="fas fa-video card-icon"></i></div>
          <div>
            <div class="stat-number">45</div>
            <div>Videos</div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card text-white bg-warning mb-3">
        <div class="card-body card-stats">
          <div><i class="fas fa-book card-icon"></i></div>
          <div>
            <div class="stat-number">8</div>
            <div>Courses</div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card text-white bg-danger mb-3">
        <div class="card-body card-stats">
          <div><i class="fas fa-clock card-icon"></i></div>
          <div>
            <div class="stat-number">340h</div>
            <div>Watch Time</div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- User Details -->
  <div class="row mb-4">
    <div class="col-md-6">
      <div class="card shadow-sm">
        <div class="card-body">
          <h5 class="card-title"><i class="fas fa-user-circle me-2"></i>Your Details</h5>
          <p><strong>Name:</strong> <?= esc(session()->get('username')) ?></p>
          <p><strong>Email:</strong> <?= esc(session()->get('email')) ?></p>
          <p><strong>Last Login:</strong> <?= esc(session()->get('last_login') ?? 'N/A') ?></p>
        </div>
      </div>
    </div>

    <!-- Quick Actions -->
    <div class="col-md-6">
      <div class="card shadow-sm">
        <div class="card-body">
          <h5 class="card-title"><i class="fas fa-bolt me-2"></i>Quick Actions</h5>
          <div class="quick-actions">
            <a href="<?= base_url('admin_dashboard/upload') ?>" class="btn btn-outline-primary"><i class="fas fa-upload"></i> Upload Video</a>
            <a href="<?= base_url('courses') ?>" class="btn btn-outline-success"><i class="fas fa-book-open"></i> Manage Courses</a>
            <a href="<?= base_url('tutorials') ?>" class="btn btn-outline-secondary"><i class="fas fa-video"></i> View Tutorials</a>
            <a href="<?= base_url('admin_dashboard/settings') ?>" class="btn btn-outline-dark"><i class="fas fa-cog"></i> Settings</a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Recent Activity -->
  <div class="card shadow-sm mb-4">
    <div class="card-body">
      <h5 class="card-title"><i class="fas fa-history me-2"></i>Recent Activity</h5>
      <ul class="list-group list-group-flush">
        <li class="list-group-item">✅ New video "<strong>Intro to PHP</strong>" uploaded</li>
        <li class="list-group-item">👥 3 new users registered</li>
        <li class="list-group-item">📌 Course "<strong>Web Development</strong>" updated</li>
        <li class="list-group-item">🔄 You changed your account password</li>
      </ul>
    </div>
  </div>

</div>

</body>
</html>
<?= $this->endSection() ?>
