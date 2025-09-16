<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<h1 class="page-title">Available Courses</h1>

<div class="course-grid">
    <?php foreach ($courses as $course): ?>
        <div class="course-card">
 <img src="<?= base_url('images/img2.webp') ?>" alt="thumbnail" >
            <h3><?= esc($course['title']) ?></h3>
            <p><?= esc($course['description']) ?></p>

            <label for="batch-select-<?= $course['course_id'] ?>">Select Batch:</label>
            <select id="batch-select-<?= $course['course_id'] ?>">
                <option value="" data-price="0">-- Choose --</option>
                <?php foreach ($course['batches'] as $batch): ?>
                    <option value="<?= esc($batch['name']) ?>" data-price="<?= esc($batch['price']) ?>">
                        <?= esc($batch['name']) ?> (₹<?= esc($batch['price']) ?>)
                    </option>
                <?php endforeach; ?>
            </select>

            <button class="enroll-btn"
                    data-course-id="<?= $course['course_id'] ?>"
                    data-course-title="<?= esc($course['title']) ?>"
                    data-select-id="batch-select-<?= $course['course_id'] ?>">
                Enroll Now
            </button>
        </div>
    <?php endforeach; ?>
</div>

<!-- CSRF Token -->
<input type="hidden" id="csrf_token" value="<?= csrf_hash() ?>">

<!-- Enroll Modal -->
<div id="enrollModal" class="modal" style="display:none;">
    <div class="modal-content">
        <span class="close">&times;</span>
        <h2 id="modalCourseTitle">Enroll in Course</h2>
        <p><strong>Batch:</strong> <span id="modalBatchName"></span></p>
        <p><strong>Price:</strong> ₹<span id="modalPrice"></span></p>
        <button id="confirmEnrollBtn">Confirm Enrollment</button>
    </div>
</div>

<script>
    const modal = document.getElementById('enrollModal');
    const modalCourseTitle = document.getElementById('modalCourseTitle');
    const modalBatchName = document.getElementById('modalBatchName');
    const modalPrice = document.getElementById('modalPrice');
    const csrfToken = document.getElementById('csrf_token').value;

    let selectedCourseId = null;
    let selectedBatchName = '';
    let selectedPrice = 0;

    // Handle enroll button click
    document.querySelectorAll('.enroll-btn').forEach(button => {
        button.addEventListener('click', function () {
            const courseId = this.dataset.courseId;
            const courseTitle = this.dataset.courseTitle;
            const selectId = this.dataset.selectId;
            const batchSelect = document.getElementById(selectId);
            const batchName = batchSelect.value;

            if (!batchName) {
                alert('Please select a batch.');
                return;
            }

            const selectedOption = batchSelect.options[batchSelect.selectedIndex];
            const price = parseFloat(selectedOption.dataset.price);

            selectedCourseId = courseId;
            selectedBatchName = batchName;
            selectedPrice = price;

            modalCourseTitle.textContent = `Enroll in ${courseTitle}`;
            modalBatchName.textContent = batchName;
            modalPrice.textContent = price;
            modal.style.display = 'block';
        });
    });

    // Close modal
    document.querySelector('.close').addEventListener('click', () => {
        modal.style.display = 'none';
    });

    window.addEventListener('click', (event) => {
        if (event.target === modal) modal.style.display = 'none';
    });

    // Handle confirm enrollment
    document.getElementById('confirmEnrollBtn').addEventListener('click', async () => {
        const userId = <?= session()->get('user_id') ?? 'null' ?>;
        const payload = {
            courseId: selectedCourseId,
            batchName: selectedBatchName,
            price: selectedPrice,
            userId: userId
        };

        try {
            const response = await fetch('<?= base_url("courses/enroll") ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify(payload)
            });

            const result = await response.json();
            console.log(result);

            if (result.success) {
                alert(result.message || 'Successfully enrolled!');
                window.location.href = '<?= base_url('userDashboard') ?>';
            } else {
                alert(result.message || 'Enrollment failed.');
                if (result.redirect) {
                    // Store enrollment data in sessionStorage
                    sessionStorage.setItem('intended_enrollment', JSON.stringify(payload));
                    window.location.href = result.redirect;
                }
            }
        } catch (error) {
            alert('An error occurred while enrolling. Please try again.');
            console.error(error);
        }
    });

    // Check for intended enrollment after page load (post-login)
    window.addEventListener('load', () => {
        const intendedEnrollment = sessionStorage.getItem('intended_enrollment');
        if (intendedEnrollment) {
            const { courseId, batchName, price, userId } = JSON.parse(intendedEnrollment);
            sessionStorage.removeItem('intended_enrollment');
            if (userId) {
                // Re-trigger enrollment
                fetch('<?= base_url("courses/enroll") ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({ courseId, batchName, price, userId })
                })
                .then(response => response.json())
                .then(result => {
                    if (result.success) {
                        alert(result.message || 'Successfully enrolled!');
                        window.location.href = '<?= base_url('userDashboard') ?>';
                    } else {
                        alert(result.message || 'Enrollment failed.');
                        if (result.redirect) window.location.href = result.redirect;
                    }
                })
                .catch(error => {
                    alert('An error occurred while enrolling. Please try again.');
                    console.error(error);
                });
            }
        }
    });
</script>

<style>
    .page-title {
        text-align: center;
        font-size: 32px;
        font-weight: bold;
        margin-bottom: 30px;
    }

    .course-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 20px;
        padding: 20px;
    }

    .course-card {
        background: #f9f9f9;
        padding: 15px;
        border-radius: 10px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }

    .course-card img {
        width: 100%;
        height: 180px;
        object-fit: cover;
        border-radius: 8px;
    }

    .modal {
        position: fixed;
        z-index: 1000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0,0,0,0.5);
    }

    .modal-content {
        background-color: #fff;
        margin: 10% auto;
        padding: 20px;
        border-radius: 10px;
        width: 400px;
        text-align: center;
        position: relative;
    }

    .close {
        position: absolute;
        right: 15px;
        top: 10px;
        font-size: 20px;
        cursor: pointer;
    }

    .enroll-btn {
        margin-top: 10px;
        padding: 10px 20px;
        background-color: #1d72b8;
        color: white;
        border: none;
        border-radius: 5px;
        cursor: pointer;
    }

    .enroll-btn:hover {
        background-color: #155a94;
    }

    #confirmEnrollBtn {
        padding: 10px 20px;
        background-color: #1d72b8;
        color: white;
        border: none;
        border-radius: 5px;
        cursor: pointer;
    }

    #confirmEnrollBtn:hover {
        background-color: #155a94;
    }
</style>

<?= $this->endSection() ?>