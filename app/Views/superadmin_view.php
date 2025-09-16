<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Superadmin Panel</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
  <style>
    :root {
      --primary-color: #007bff;
      --secondary-color: #6c757d;
      --background-color: #f4f6f9;
      --card-bg: #ffffff;
      --text-color: #1a1a1a;
      --shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    [data-theme="dark"] {
      --primary-color: #66b0ff;
      --secondary-color: #adb5bd;
      --background-color: #1a1a1a;
      --card-bg: #2c2c2c;
      --text-color: #f8f9fa;
      --shadow: 0 4px 6px rgba(0, 0, 0, 0.3);
    }

    body {
      background-color: var(--background-color);
      color: var(--text-color);
      font-family: 'Inter', sans-serif;
      transition: all 0.3s ease;
    }

    .container {
      max-width: 1400px;
      padding: 2rem;
    }

    .header {
      position: sticky;
      top: 0;
      background: var(--card-bg);
      z-index: 1000;
      padding: 1rem 2rem;
      box-shadow: var(--shadow);
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 2rem;
    }

    .header h2 {
      font-weight: 700;
      letter-spacing: -0.5px;
      margin: 0;
    }

    .table {
      background: var(--card-bg);
      border-radius: 12px;
      overflow: hidden;
      box-shadow: var(--shadow);
    }

    .table-dark {
      background: linear-gradient(135deg, #343a40, #495057);
    }

    .table-hover tbody tr:hover {
      background-color: rgba(0, 123, 255, 0.1);
    }

    .card {
      background: var(--card-bg);
      border: none;
      border-radius: 12px;
      box-shadow: var(--shadow);
      transition: transform 0.3s ease;
    }

    .card:hover {
      transform: translateY(-5px);
    }

    .form-control, .form-select {
      border-radius: 8px;
      border: 1px solid var(--secondary-color);
      padding: 0.75rem;
      transition: border-color 0.3s ease;
    }

    .form-control:focus, .form-select:focus {
      border-color: var(--primary-color);
      box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
    }

    .btn {
      border-radius: 8px;
      padding: 0.5rem 1rem;
      font-weight: 600;
    }

    .btn-primary {
      background: var(--primary-color);
      border: none;
      transition: background 0.3s ease;
    }

    .btn-primary:hover {
      background: #0057b3;
    }

    .alert {
      border-radius: 8px;
      margin-bottom: 1.5rem;
    }

    .badge {
      padding: 0.5em 1em;
      font-size: 0.9em;
    }

    .modal-content {
      border-radius: 12px;
      background: var(--card-bg);
    }

    .dark-mode-toggle {
      background: var(--secondary-color);
      color: #fff;
      border: none;
      padding: 0.5rem 1rem;
      border-radius: 20px;
      cursor: pointer;
      transition: background 0.3s ease;
    }

    .dark-mode-toggle:hover {
      background: #5a6268;
    }

    @media (max-width: 768px) {
      .container {
        padding: 1rem;
      }

      .header {
        flex-direction: column;
        gap: 1rem;
      }

      .table {
        font-size: 0.9rem;
      }

      .btn-sm {
        padding: 0.4rem 0.8rem;
        font-size: 0.85rem;
      }
    }
  </style>
</head>
<body>
<div class="header">
  <h2>Superadmin Panel</h2>
  <button class="dark-mode-toggle" onclick="toggleDarkMode()">Toggle Dark Mode</button>
</div>

<div class="container py-4">

  <!-- Flash Messages -->
  <?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      <?= esc(session()->getFlashdata('success')) ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  <?php endif; ?>
  <?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
      <?= esc(session()->getFlashdata('error')) ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  <?php endif; ?>
  <?php if (isset($errors) && !empty($errors)): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
      <ul class="mb-0">
        <?php foreach ($errors as $e): ?>
          <li><?= esc($e) ?></li>
        <?php endforeach; ?>
      </ul>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  <?php endif; ?>

  <!-- Admin Dashboard -->
  <?php if (isset($view) && $view === 'dashboard'): ?>
    <div class="card mb-4">
      <div class="card-body">
        <h3 class="card-title">Admin Dashboard</h3>
        <a href="<?= site_url('admin/register') ?>" class="btn btn-primary mb-3">Add New Admin</a>
        <?php if (empty($admins)): ?>
          <div class="alert alert-info">No admins found.</div>
        <?php else: ?>
          <table class="table table-bordered table-hover">
            <thead class="table-dark">
              <tr>
                <th>ID</th><th>Username</th><th>Email</th><th>Status</th><th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($admins as $admin): ?>
                <tr>
                  <td><?= esc($admin['id']) ?></td>
                  <td><?= esc($admin['username']) ?></td>
                  <td><?= esc($admin['email']) ?></td>
                  <td>
                    <span class="badge <?= $admin['status'] === 'Active' ? 'bg-success' : 'bg-secondary' ?>">
                      <?= esc($admin['status']) ?>
                    </span>
                  </td>
                  <td>
                    <a href="<?= site_url('superadmin/viewAdminVideos/' . $admin['id']) ?>" class="btn btn-info btn-sm">View Videos</a>
                    <a href="<?= site_url('superadmin/editAdmin/' . $admin['id']) ?>" class="btn btn-warning btn-sm">Edit</a>
                    <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteAdminModal-<?= $admin['id'] ?>">Delete</button>

                    <!-- Delete Modal -->
                    <div class="modal fade" id="deleteAdminModal-<?= $admin['id'] ?>" tabindex="-1" aria-labelledby="deleteAdminModalLabel-<?= $admin['id'] ?>">
                      <div class="modal-dialog">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title" id="deleteAdminModalLabel-<?= $admin['id'] ?>">Confirm Deletion</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                          </div>
                          <div class="modal-body">
                            Are you sure you want to delete admin <strong><?= esc($admin['username']) ?></strong>?
                          </div>
                          <div class="modal-footer">
                            <a href="<?= site_url('superadmin/removeAdmin/' . $admin['id']) ?>" class="btn btn-danger">Delete</a>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                          </div>
                        </div>
                      </div>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        <?php endif; ?>
      </div>
    </div>

  <!-- Videos by Admin -->
  <?php elseif ($view === 'tutorials'): ?>
    <div class="card mb-4">
      <div class="card-body">
        <h3 class="card-title">Videos by <?= esc($admin['username']) ?></h3>
        <a href="<?= site_url('superadmin') ?>" class="btn btn-secondary mb-3">Back to Dashboard</a>
        <?php if (empty($videos)): ?>
          <div class="alert alert-info">No videos found.</div>
        <?php else: ?>
          <table class="table table-bordered table-hover">
            <thead class="table-dark">
              <tr>
                <th>ID</th><th>Title</th><th>File</th><th>Status</th><th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($videos as $video): ?>
                <tr>
                  <td><?= esc($video['id']) ?></td>
                  <td><?= esc($video['title']) ?></td>
                  <td><a href="<?= base_url($video['video_path']) ?>" target="_blank" class="text-decoration-none"><?= esc(basename($video['video_path'])) ?></a></td>
                  <td>
                    <span class="badge <?= $video['status'] === 'Active' ? 'bg-success' : 'bg-warning' ?>">
                      <?= esc($video['status']) ?>
                    </span>
                  </td>
                  <td>
                    <a href="<?= site_url('superadmin/editVideo/' . $video['id']) ?>" class="btn btn-warning btn-sm">Edit</a>
                    <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteVideoModal-<?= $video['id'] ?>">Delete</button>

                    <!-- Delete Video Modal -->
                    <div class="modal fade" id="deleteVideoModal-<?= $video['id'] ?>" tabindex="-1" aria-labelledby="deleteVideoModalLabel-<?= $video['id'] ?>">
                      <div class="modal-dialog">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title" id="deleteVideoModalLabel-<?= $video['id'] ?>">Confirm Deletion</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                          </div>
                          <div class="modal-body">
                            Are you sure you want to delete video <strong><?= esc($video['title']) ?></strong>?
                          </div>
                          <div class="modal-footer">
                            <form action="<?= site_url('superadmin/deleteVideo/' . $video['id']) ?>" method="post" class="d-inline">
                              <?= csrf_field() ?>
                              <button type="submit" class="btn btn-danger">Delete</button>
                            </form>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                          </div>
                        </div>
                      </div>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
          <div class="mt-3"><?= $pager->links() ?></div>
        <?php endif; ?>
      </div>
    </div>

  <!-- Edit Admin Form -->
  <?php elseif ($view === 'edit_admin'): ?>
    <div class="card mb-4">
      <div class="card-body">
        <h3 class="card-title mb-4">Edit Admin</h3>
        <form method="post" action="<?= site_url('superadmin/editAdmin/' . $admin['id']) ?>">
          <?= csrf_field() ?>
          <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control <?= isset($errors['username']) ? 'is-invalid' : '' ?>" value="<?= esc(old('username', $admin['username'])) ?>" required>
            <div class="invalid-feedback"><?= esc($errors['username'] ?? '') ?></div>
          </div>
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>" value="<?= esc(old('email', $admin['email'])) ?>" required>
            <div class="invalid-feedback"><?= esc($errors['email'] ?? '') ?></div>
          </div>
          <div class="mb-3">
            <label class="form-label">Mobile</label>
            <input type="text" name="mobile" class="form-control <?= isset($errors['mobile']) ? 'is-invalid' : '' ?>" value="<?= esc(old('mobile', $admin['mobile'])) ?>" required>
            <div class="invalid-feedback"><?= esc($errors['mobile'] ?? '') ?></div>
          </div>
          <div class="mb-3">
            <label class="form-label">Subscribers</label>
            <input type="number" name="subscriber" class="form-control <?= isset($errors['subscriber']) ? 'is-invalid' : '' ?>" value="<?= esc(old('subscriber', $admin['subscriber'])) ?>">
            <div class="invalid-feedback"><?= esc($errors['subscriber'] ?? '') ?></div>
          </div>
          <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select <?= isset($errors['status']) ? 'is-invalid' : '' ?>">
              <option value="Active" <?= old('status', $admin['status']) === 'Active' ? 'selected' : '' ?>>Active</option>
              <option value="Inactive" <?= old('status', $admin['status']) === 'Inactive' ? 'selected' : '' ?>>Inactive</option>
            </select>
            <div class="invalid-feedback"><?= esc($errors['status'] ?? '') ?></div>
          </div>
          <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>" placeholder="Leave blank to keep current password">
            <div class="invalid-feedback"><?= esc($errors['password'] ?? '') ?></div>
          </div>
          <div class="d-flex justify-content-between">
            <button type="submit" class="btn btn-primary">Update Admin</button>
            <a href="<?= site_url('superadmin') ?>" class="btn btn-secondary">Cancel</a>
          </div>
        </form>
      </div>
    </div>

  <!-- Edit Video Form -->
  <?php elseif ($view === 'edit_video'): ?>
    <div class="card mb-4">
      <div class="card-body">
        <h3 class="card-title mb-4">Edit Video</h3>
        <form action="<?= site_url('superadmin/editVideo/' . $video['id']) ?>" method="post">
          <?= csrf_field() ?>
          <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control <?= isset($errors['title']) ? 'is-invalid' : '' ?>" value="<?= esc(old('title', $video['title'])) ?>">
            <div class="invalid-feedback"><?= esc($errors['title'] ?? '') ?></div>
          </div>
          <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select <?= isset($errors['status']) ? 'is-invalid' : '' ?>">
              <option value="Active" <?= old('status', $video['status']) === 'Active' ? 'selected' : '' ?>>Active</option>
              <option value="Inactive" <?= old('status', $video['status']) === 'Inactive' ? 'selected' : '' ?>>Inactive</option>
            </select>
            <div class="invalid-feedback"><?= esc($errors['status'] ?? '') ?></div>
          </div>
          <div class="d-flex justify-content-between">
            <button type="submit" class="btn btn-primary">Update Video</button>
            <a href="<?= site_url('superadmin/viewAdminVideos/' . $video['uploaded_by']) ?>" class="btn btn-secondary">Cancel</a>
          </div>
        </form>
      </div>
    </div>
  <?php endif; ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
<script>
  // Dark mode toggle
  function toggleDarkMode() {
    const body = document.body;
    const currentTheme = body.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
    body.setAttribute('data-theme', currentTheme);
    localStorage.setItem('theme', currentTheme);
  }

  // Apply saved theme on load
  document.addEventListener('DOMContentLoaded', () => {
    const savedTheme = localStorage.getItem('theme') || 'light';
    document.body.setAttribute('data-theme', savedTheme);
  });

  // Form validation
  document.querySelectorAll('form').forEach(form => {
    form.addEventListener('submit', (e) => {
      const inputs = form.querySelectorAll('input[required], select[required]');
      let valid = true;
      inputs.forEach(input => {
        if (!input.value.trim()) {
          valid = false;
          input.classList.add('is-invalid');
        } else {
          input.classList.remove('is-invalid');
        }
      });
      if (!valid) {
        e.preventDefault();
        alert('Please fill all required fields.');
      }
    });
  });
</script>
</body>
</html>