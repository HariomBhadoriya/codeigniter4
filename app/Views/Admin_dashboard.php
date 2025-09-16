<?= $this->extend('layout/main2') ?>
<?= $this->section('content') ?>

<style>
    body {
        background-color: #f4f6f9;
        font-family: 'Inter', sans-serif;
    }

    .container {
        max-width: 1200px;
    }

    .dashboard-title {
        color: #1a1a1a;
        font-weight: 700;
        letter-spacing: -0.5px;
        margin-bottom: 2rem;
    }

    .card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
    }

    .card-body {
        padding: 1.5rem;
    }

    .card h5 {
        font-size: 1rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
        opacity: 0.9;
    }

    .card .display-6 {
        font-size: 2.5rem;
        font-weight: 700;
    }

    .bg-primary { background: linear-gradient(135deg, #007bff, #0057b3) !important; }
    .bg-success { background: linear-gradient(135deg, #28a745, #1e7e34) !important; }
    .bg-warning { background: linear-gradient(135deg, #ffc107, #e0a800) !important; }

    .form-container {
        background: #fff;
        padding: 2rem;
        border-radius: 12px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        margin-top: 2rem;
    }

    .form-label {
        font-weight: 600;
        color: #333;
    }

    .form-control, .form-select {
        border-radius: 8px;
        border: 1px solid #ced4da;
        padding: 0.75rem;
        transition: border-color 0.3s ease;
    }

    .form-control:focus, .form-select:focus {
        border-color: #007bff;
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
    }

    .btn-primary {
        background: #007bff;
        border: none;
        padding: 0.75rem 1.5rem;
        border-radius: 8px;
        font-weight: 600;
        transition: background 0.3s ease;
    }

    .btn-primary:hover {
        background: #0057b3;
    }

    .alert {
        border-radius: 8px;
        margin-bottom: 1.5rem;
    }

    .form-text {
        font-size: 0.875rem;
        color: #6c757d;
    }

    @media (max-width: 768px) {
        .card .display-6 {
            font-size: 2rem;
        }

        .form-container {
            padding: 1.5rem;
        }
    }
</style>

<!-- Bootstrap CSS CDN -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">

<div class="container mt-5">
    <div class="text-center mb-4">
        <h2 class="dashboard-title">Welcome to your dashboard, <?= esc(session()->get('username')) ?>!</h2>
    </div>

    <!-- Flash Messages -->
    <?php if (session()->has('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= esc(session()->get('success')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    <?php if (session()->has('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= esc(session()->get('error')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    <?php if (session()->has('errors')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0">
                <?php foreach (session()->get('errors') as $error): ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach; ?>
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <!-- Dashboard Stats -->
    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <h5>Total Views</h5>
                    <p class="display-6"><?= number_format(esc($total_views ?? 0)) ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <h5>Total Duration</h5>
                    <p class="display-6"><?= number_format(esc($total_duration ?? 0)) ?> min</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card text-white bg-warning">
                <div class="card-body">
                    <h5>Subscribers</h5>
                    <p class="display-6"><?= number_format(esc($total_subscribers ?? 0)) ?></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Video Upload Form -->
    <div class="form-container">
        <h3 class="mb-4">Upload New Video</h3>
        <form action="<?= base_url('admin_dashboard/upload_video') ?>" method="POST" enctype="multipart/form-data">
            <?= csrf_field() ?>

            <!-- Tutorial Dropdown -->
            <div class="mb-3">
                <label for="tutorial" class="form-label">Tutorial</label>
                <select class="form-select" id="tutorial" name="tutorial" required aria-describedby="tutorialHelp">
                    <option value="">Select Tutorial</option>
                    <option value="Web Development" <?= old('tutorial') === 'Web Development' ? 'selected' : '' ?>>Web Development</option>
                    <option value="Data Structures & Algorithms" <?= old('tutorial') === 'Data Structures & Algorithms' ? 'selected' : '' ?>>Data Structures & Algorithms</option>
                    <option value="Ethical Hacking" <?= old('tutorial') === 'Ethical Hacking' ? 'selected' : '' ?>>Ethical Hacking</option>
                    <option value="ENGLISH" <?= old('tutorial') === 'ENGLISH' ? 'selected' : '' ?>>ENGLISH</option>
                </select>
                <div id="tutorialHelp" class="form-text">Choose the course to categorize this video under.</div>
            </div>

            <!-- Title -->
            <div class="mb-3">
                <label for="title" class="form-label">Video Title</label>
                <input type="text" class="form-control" id="title" name="title" value="<?= old('title') ?>" required aria-describedby="titleHelp">
                <div id="titleHelp" class="form-text">Provide a descriptive title for the video.</div>
            </div>

            <!-- Description -->
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control" id="description" name="description" rows="4" maxlength="1000" aria-describedby="descriptionHelp"><?= old('description') ?></textarea>
                <div id="descriptionHelp" class="form-text">Optional: Add a description for the video (max 1000 characters).</div>
                <div class="form-text text-muted mt-1">
                    <span id="charCount">0</span>/1000 characters
                </div>
            </div>

            <!-- Video File -->
            <div class="mb-3">
                <label for="video_file" class="form-label">Video File</label>
                <input type="file" class="form-control" id="video_file" name="video_file" accept="video/mp4,video/avi,video/quicktime" required aria-describedby="videoHelp">
                <div id="videoHelp" class="form-text">Supported formats: MP4, AVI, MOV (max 100MB).</div>
                <div id="fileSizeError" class="text-danger mt-1" style="display: none;">File size exceeds 100MB limit.</div>
            </div>

            <!-- Premium / Demo Toggle -->
            <div class="mb-3">
                <label for="is_premium" class="form-label">Video Type</label>
                <select id="is_premium" name="is_premium" class="form-select" aria-describedby="premiumHelp">
                    <option value="0" <?= old('is_premium', '0') == '0' ? 'selected' : '' ?>>Demo</option>
                    <option value="1" <?= old('is_premium', '0') == '1' ? 'selected' : '' ?>>Premium</option>
                </select>
                <div id="premiumHelp" class="form-text">Select whether this is a demo or premium video.</div>
                <div id="premiumAlert" class="alert alert-info mt-2" style="display: none;">
                    Premium videos are only accessible to subscribers.
                </div>
            </div>

            <button type="submit" class="btn btn-primary">Upload Video</button>
        </form>
    </div>
</div>

<!-- Bootstrap JS CDN -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>

<!-- Enhanced JavaScript -->
<script>
    // Premium Alert Toggle
    const premiumSelect = document.getElementById('is_premium');
    const premiumAlert = document.getElementById('premiumAlert');
    premiumSelect.addEventListener('change', function () {
        premiumAlert.style.display = this.value === '1' ? 'block' : 'none';
    });

    // Initialize premium alert on page load
    document.addEventListener('DOMContentLoaded', function () {
        premiumAlert.style.display = premiumSelect.value === '1' ? 'block' : 'none';
    });

    // Character counter for description
    const description = document.getElementById('description');
    const charCount = document.getElementById('charCount');
    description.addEventListener('input', function () {
        charCount.textContent = this.value.length;
    });

    // File size validation
    const videoFile = document.getElementById('video_file');
    const fileSizeError = document.getElementById('fileSizeError');
    videoFile.addEventListener('change', function () {
        const maxSize = 100 * 1024 * 1024; // 100MB in bytes
        if (this.files[0]?.size > maxSize) {
            fileSizeError.style.display = 'block';
            this.value = ''; // Clear the input
        } else {
            fileSizeError.style.display = 'none';
        }
    });

    // Form validation before submission
    const form = document.querySelector('form');
    form.addEventListener('submit', function (e) {
        const title = document.getElementById('title').value.trim();
        if (title.length < 3) {
            e.preventDefault();
            alert('Title must be at least 3 characters long.');
        }
    });
</script>

<?= $this->endSection() ?>