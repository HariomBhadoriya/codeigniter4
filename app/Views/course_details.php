<!-- <h2 class="text-2xl font-bold text-gray-800 mb-4"><?= esc($course['title']) ?></h2>
<p class="text-gray-600 mb-4"><?= esc($course['description']) ?></p>
<p class="text-gray-700"><strong>Duration:</strong> <?= esc($course['duration']) ?></p>
<p class="text-gray-700 mb-4"><strong>Instructor:</strong> <?= esc($course['instructor']) ?></p>
<h3 class="text-lg font-semibold text-gray-800 mb-2">Available Batches</h3>
<ul class="space-y-2">
    <?php foreach ($course['batches'] as $batch): ?>
        <li class="border p-3 rounded-lg">
            <p><strong>Batch:</strong> <?= esc($batch['name']) ?></p>
            <p><strong>Price:</strong> $<?= esc($batch['price']) ?></p>
            <p><strong>Schedule:</strong> <?= esc($batch['schedule']) ?></p>
        </li>
    <?php endforeach; ?>
</ul>
<button class="mt-4 bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600" onclick="closeModal()">Close</button> -->