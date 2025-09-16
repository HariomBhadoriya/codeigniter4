<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Contact Us</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet" />
  <script src="https://unpkg.com/feather-icons"></script>
</head>
<body class="bg-gray-100 text-gray-800 font-sans">

  <!-- Title -->
  <section class="py-12 bg-blue-600 text-white text-center shadow">
    <div class="max-w-3xl mx-auto px-4">
      <h2 class="text-4xl font-bold mb-2">Contact Us</h2>
      <p class="text-lg">We’re happy to assist with any questions or feedback you have.</p>
    </div>
  </section>

  <!-- Info + Form Section -->
  <section class="py-16">
    <div class="max-w-6xl mx-auto px-4 grid grid-cols-1 md:grid-cols-2 gap-12">

      <!-- Contact Info -->
      <div class="space-y-6">
        <h3 class="text-2xl font-semibold text-blue-600 mb-4">Reach Us At</h3>
        <p class="text-gray-700 flex items-center"><i data-feather="map-pin" class="mr-2 text-blue-500"></i> 123 Learning Hub, Tech City, TC 12345</p>
        <p class="text-gray-700 flex items-center"><i data-feather="phone" class="mr-2 text-blue-500"></i> +1 (555) 123-4567</p>
        <p class="text-gray-700 flex items-center"><i data-feather="mail" class="mr-2 text-blue-500"></i> support@learninghub.com</p>
        <p class="text-gray-600 mt-6">Whether you have questions about our courses, tech issues, or feedback — we're here for you!</p>
        <a href="<?= site_url('dashboard') ?>" class="inline-block mt-6 bg-gray-800 text-white px-6 py-2 rounded hover:bg-gray-700 transition">← Back to Dashboard</a>
      </div>

      <!-- Contact Form -->
      <div class="bg-white p-8 rounded-lg shadow-md">
        <?php if(isset($validation)): ?>
          <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <?= $validation->listErrors() ?>
          </div>
        <?php endif; ?>

        <form method="post" action="<?= base_url('contact/store') ?>" class="space-y-4">
          <div>
            <label for="name" class="block font-semibold">Name</label>
            <input type="text" name="name" value="<?= set_value('name') ?>" class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
          </div>
          <div>
            <label for="mobile" class="block font-semibold">Mobile Number</label>
            <input type="text" name="mobile" value="<?= set_value('mobile') ?>" class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
          </div>
          <div>
            <label for="email" class="block font-semibold">Email</label>
            <input type="email" name="email" value="<?= set_value('email') ?>" class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
          </div>
          <div>
            <label for="subject" class="block font-semibold">Subject</label>
            <input type="text" name="subject" value="<?= set_value('subject') ?>" class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
          </div>
          <div>
            <label for="message" class="block font-semibold">Message</label>
            <textarea name="message" rows="5" class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400"><?= set_value('message') ?></textarea>
          </div>
          <div>
            <input type="submit" value="Submit" class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700 transition">
          </div>
        </form>
      </div>

    </div>
  </section>

  <!-- Footer -->
  <footer class="bg-gray-800 text-white py-6 text-center">
    <p class="text-sm">© 2025 LearnEasy. All rights reserved.</p>
  </footer>

  <script>
    feather.replace();
  </script>
</body>
</html>
<?= $this->endSection() ?>
