<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>LearnEasy - About Us</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet" />
  <script src="https://unpkg.com/feather-icons"></script>
</head>
<body class="bg-gray-100 text-gray-800">

  <!-- Hero About Section -->
  <section class="bg-gradient-to-r from-blue-500 to-indigo-600 text-white py-20 text-center shadow-lg">
    <div class="max-w-4xl mx-auto px-4">
      <h1 class="text-5xl font-extrabold mb-4">About LearnEasy</h1>
      <p class="text-lg sm:text-xl text-blue-100">Empowering learners globally with accessible, engaging, and expert-led online education.</p>
    </div>
  </section>

  <!-- About Content -->
  <section class="py-16 bg-white">
    <div class="max-w-5xl mx-auto px-4 space-y-6 text-center">
      <p class="text-lg text-gray-700">
        LearnEasy is transforming the way the world learns by providing flexible, affordable, and high-quality online courses for learners of all levels. Whether you're a student, a working professional, or a curious mind, we have something for you.
      </p>
      <p class="text-lg text-gray-700">
        Founded by educators and industry leaders, LearnEasy focuses on delivering hands-on learning through a seamless, user-friendly platform. Our mission is to enable lifelong learning for everyone, everywhere.
      </p>
    </div>
  </section>

  <!-- Mission/Vision/Values Section -->
  <section class="py-16 bg-blue-50">
    <div class="max-w-7xl mx-auto px-4">
      <h2 class="text-3xl font-bold text-center mb-12">Our Purpose</h2>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
        <div class="bg-white p-6 rounded-xl shadow hover:shadow-md transition text-center">
          <div class="text-blue-600 text-4xl mb-4"><i data-feather="target"></i></div>
          <h3 class="text-xl font-semibold mb-2">Our Mission</h3>
          <p class="text-gray-600">To democratize learning by providing accessible and impactful education to everyone.</p>
        </div>
        <div class="bg-white p-6 rounded-xl shadow hover:shadow-md transition text-center">
          <div class="text-blue-600 text-4xl mb-4"><i data-feather="eye"></i></div>
          <h3 class="text-xl font-semibold mb-2">Our Vision</h3>
          <p class="text-gray-600">To inspire a global community of learners to grow, succeed, and innovate through knowledge.</p>
        </div>
        <div class="bg-white p-6 rounded-xl shadow hover:shadow-md transition text-center">
          <div class="text-blue-600 text-4xl mb-4"><i data-feather="heart"></i></div>
          <h3 class="text-xl font-semibold mb-2">Our Values</h3>
          <p class="text-gray-600">We value curiosity, integrity, inclusivity, and a commitment to continuous growth.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Meet the Team -->
  <section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4">
      <h2 class="text-3xl font-bold text-center mb-12">Meet Our Team</h2>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
        <div class="bg-gray-50 p-6 rounded-xl shadow hover:shadow-lg text-center">
          <img src="https://i.pravatar.cc/150?img=32" class="w-24 h-24 mx-auto rounded-full mb-4" />
          <h3 class="text-xl font-semibold mb-1">Dr. Emily Carter</h3>
          <p class="text-blue-600 font-medium mb-2">Chief Learning Officer</p>
          <p class="text-gray-600">Leads the academic vision with a PhD in Education and 15+ years of experience.</p>
        </div>
        <div class="bg-gray-50 p-6 rounded-xl shadow hover:shadow-lg text-center">
          <img src="https://i.pravatar.cc/150?img=13" class="w-24 h-24 mx-auto rounded-full mb-4" />
          <h3 class="text-xl font-semibold mb-1">Mark Thompson</h3>
          <p class="text-blue-600 font-medium mb-2">Lead Instructor</p>
          <p class="text-gray-600">A software expert who brings real-world tech projects to life in our courses.</p>
        </div>
        <div class="bg-gray-50 p-6 rounded-xl shadow hover:shadow-lg text-center">
          <img src="https://i.pravatar.cc/150?img=5" class="w-24 h-24 mx-auto rounded-full mb-4" />
          <h3 class="text-xl font-semibold mb-1">Sarah Lee</h3>
          <p class="text-blue-600 font-medium mb-2">Community Manager</p>
          <p class="text-gray-600">Ensures a positive, engaging space where learners can connect and grow.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- CTA -->
  <section class="py-16 bg-indigo-600 text-white text-center">
    <div class="max-w-4xl mx-auto px-6">
      <h2 class="text-3xl font-bold mb-4">Be a Part of Our Global Learning Family</h2>
      <p class="text-lg mb-6">Join thousands of learners building their future with LearnEasy. Start your journey today.</p>
      <a href="<?= base_url('courses') ?>" class="inline-block bg-white text-indigo-600 px-6 py-3 rounded-md text-lg font-semibold hover:bg-indigo-100 transition">Get Started</a>
    </div>
  </section>

  <!-- Footer -->
  <footer class="bg-gray-900 text-white py-6 text-center">
    <p class="text-sm">© 2025 LearnEasy. Crafted with ❤️ for learners worldwide.</p>
  </footer>

  <script>
    feather.replace();
  </script>
</body>
</html>
<?= $this->endSection() ?>
