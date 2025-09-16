<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">

<style>
    :root {
        --primary-color: #007bff;
        --secondary-color: #6c757d;
        --background-color: #f4f6f9;
        --card-bg: #ffffff;
        --text-color: #1a1a1a;
        --shadow: 0 4px 8px rgba(0, 0, 0, 0.06);
    }

    body {
        background-color: var(--background-color);
        color: var(--text-color);
        font-family: 'Inter', sans-serif;
    }

    .container {
        max-width: 1400px;
        padding: 3rem 2rem;
    }

    .header {
        position: sticky;
        top: 0;
        background: var(--card-bg);
        z-index: 1000;
        padding: 1rem 2rem;
        box-shadow: var(--shadow);
        margin-bottom: 2rem;
        border-radius: 12px;
    }

    .header h2 {
        font-weight: 700;
        letter-spacing: -0.5px;
        margin: 0;
    }

    .card {
        background: var(--card-bg);
        border: none;
        border-radius: 12px;
        box-shadow: var(--shadow);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        overflow: hidden;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
    }

    .card.active {
        border: 2px solid var(--primary-color);
    }

    .card-img-top {
        width: 100%;
        height: 180px;
        object-fit: cover;
        background: #e9ecef;
        border-radius: 12px 12px 0 0;
    }

    .card-body {
        padding: 1.5rem;
    }

    .card-title {
        font-size: 1.25rem;
        font-weight: 600;
        margin-bottom: 1rem;
    }

    .card-text {
        font-size: 0.9rem;
        color: var(--secondary-color);
        margin-bottom: 1rem;
    }

    .progress {
        height: 8px;
        border-radius: 4px;
        margin-top: 1rem;
    }

    .alert {
        border-radius: 8px;
        margin-bottom: 1.5rem;
    }

    .video-preview {
        position: relative;
        cursor: pointer;
    }

    .video-preview .play-icon {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        font-size: 3rem;
        color: #fff;
        opacity: 0.8;
        transition: opacity 0.3s ease;
    }

    .video-preview:hover .play-icon {
        opacity: 1;
    }

    .video-modal .modal-content {
        border-radius: 12px;
        background: var(--card-bg);
    }

    .video-modal .modal-body {
        padding: 0;
    }

    .video-modal video {
        width: 100%;
        max-height: 60vh;
        border-radius: 12px 12px 0 0;
        object-fit: contain;
        background: #000;
    }

    .video-modal .modal-dialog {
        max-width: 900px;
    }

    @media (max-width: 768px) {
        .container {
            padding: 1.5rem;
        }

        .header {
            padding: 1rem;
        }

        .card-img-top {
            height: 150px;
        }

        .card-title {
            font-size: 1.1rem;
        }

        .video-modal video {
            max-height: 50vh;
        }

        .video-modal .modal-dialog {
            max-width: 100%;
            margin: 1rem;
        }
    }
</style>

<div class="header">
    <h2><?= esc($courseTitle) ?> - Course Videos</h2>
</div>

<div class="container py-5">
    <?php if (session()->getFlashdata('success')) : ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= session()->getFlashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')) : ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= session()->getFlashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if (empty($videos)): ?>
        <div class="card p-4 text-center shadow-sm">
            <p class="text-muted mb-0">No videos available in this course yet. <a href="<?= base_url('courses') ?>" class="text-primary text-decoration-none">Explore other courses</a></p>
        </div>
    <?php else: ?>
        <div class="row gy-4">
            <?php foreach ($videos as $index => $video): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 video-card" data-video-id="<?= $index ?>">
                        <div class="video-preview" data-bs-toggle="modal" data-bs-target="#videoModal-<?= $index ?>">
                            <?php if (!empty($video['thumbnail'])): ?>
                                <img src="<?= base_url(esc($video['thumbnail'])) ?>" class="card-img-top" alt="<?= esc($video['title']) ?>">
                            <?php else: ?>
                                <div class="card-img-top bg-secondary text-center d-flex align-items-center justify-content-center">
                                    <span class="text-white">No Thumbnail</span>
                                </div>
                            <?php endif; ?>
                            <span class="play-icon">▶</span>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title"><?= esc($video['title']) ?></h5>
                            <p class="card-text"><?= esc($video['description'] ?: 'No description available') ?></p>
                            <?php if (isset($video['progress'])): ?>
                                <div class="progress">
                                    <div class="progress-bar bg-success" role="progressbar" style="width: <?= esc($video['progress']) ?>%" aria-valuenow="<?= esc($video['progress']) ?>" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                                <small class="text-muted mt-1"><?= esc($video['progress']) ?>% Watched</small>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Video Modal -->
                    <div class="modal fade video-modal" id="videoModal-<?= $index ?>" tabindex="-1" aria-labelledby="videoModalLabel-<?= $index ?>" aria-hidden="true">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="videoModalLabel-<?= $index ?>"><?= esc($video['title']) ?></h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <video controls>
                                        <source src="<?= base_url($video['video_path']) ?>" type="video/mp4">
                                        Your browser does not support the video tag.
                                    </video>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
<script>
    // Pause video when modal is closed
    document.querySelectorAll('.video-modal').forEach(modal => {
        modal.addEventListener('hidden.bs.modal', () => {
            const video = modal.querySelector('video');
            if (video) {
                video.pause();
                video.currentTime = 0; // Reset video to start
            }
        });
    });

    // Highlight active video card
    document.querySelectorAll('.video-preview').forEach(preview => {
        preview.addEventListener('click', () => {
            document.querySelectorAll('.video-card').forEach(card => card.classList.remove('active'));
            preview.closest('.video-card').classList.add('active');
        });
    });

    // Track video progress (client-side simulation)
    document.querySelectorAll('video').forEach(video => {
        video.addEventListener('timeupdate', () => {
            const progress = (video.currentTime / video.duration) * 100;
            const modal = video.closest('.modal');
            const videoId = modal.id.replace('videoModal-', '');
            const card = document.querySelector(`.video-card[data-video-id="${videoId}"]`);
            const progressBar = card?.querySelector('.progress-bar');
            if (progressBar) {
                progressBar.style.width = `${progress}%`;
                progressBar.setAttribute('aria-valuenow', progress);
                const progressText = card?.querySelector('.text-muted');
                if (progressText) {
                    progressText.textContent = `${Math.round(progress)}% Watched`;
                }
            }
        });
    });
</script>