<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>LearnEasy - Home</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet" />
  <script src="https://unpkg.com/feather-icons"></script> <!-- Optional icons -->
</head>
<body class="bg-gray-100 text-gray-800 font-sans">

  <!-- Hero Section -->
  <header class="bg-gradient-to-r from-blue-500 to-indigo-600 text-white py-20 text-center">
    <div class="max-w-4xl mx-auto px-4">
      <h1 class="text-5xl font-extrabold mb-4">Unlock Your Potential with LearnEasy</h1>
      <p class="text-xl mb-8">Explore expertly crafted courses to empower your educational journey and boost your career.</p>
      <a href="<?= base_url('courses') ?>" class="inline-block bg-white text-blue-600 font-semibold px-6 py-3 rounded-md hover:bg-blue-100 transition">Explore Courses</a>
    </div>
  </header>

  <!-- Features Section -->
  <section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-6">
      <h2 class="text-3xl font-bold text-center mb-12">Why Choose LearnEasy?</h2>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <div class="bg-blue-50 p-6 rounded-xl shadow hover:shadow-md transition text-center">
          <div class="text-4xl mb-4 text-blue-600"><i data-feather="users"></i></div>
          <h3 class="text-xl font-semibold mb-2">Expert Instructors</h3>
          <p class="text-gray-600">Learn from top industry professionals with real-world experience.</p>
        </div>
        <div class="bg-blue-50 p-6 rounded-xl shadow hover:shadow-md transition text-center">
          <div class="text-4xl mb-4 text-blue-600"><i data-feather="clock"></i></div>
          <h3 class="text-xl font-semibold mb-2">Flexible Learning</h3>
          <p class="text-gray-600">Study at your own pace, anytime, anywhere.</p>
        </div>
        <div class="bg-blue-50 p-6 rounded-xl shadow hover:shadow-md transition text-center">
          <div class="text-4xl mb-4 text-blue-600"><i data-feather="activity"></i></div>
          <h3 class="text-xl font-semibold mb-2">Interactive Content</h3>
          <p class="text-gray-600">Engage with hands-on projects, real-world tasks, and quizzes.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Featured Courses -->
  <section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-6">
      <h2 class="text-3xl font-bold text-center mb-12">Featured Courses</h2>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
          <h3 class="text-xl font-semibold mb-2">Advanced Java</h3>
          <p class="text-gray-600 mb-4">Master multithreading, Spring, Hibernate and more with practical projects.</p>
          <a href="#" class="text-blue-600 hover:underline font-medium">Enroll Now</a>
        </div>
        <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
          <h3 class="text-xl font-semibold mb-2">Ethical Hacking Basics</h3>
          <p class="text-gray-600 mb-4">Learn penetration testing, network security, and digital defense.</p>
          <a href="#" class="text-blue-600 hover:underline font-medium">Enroll Now</a>
        </div>
        <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
          <h3 class="text-xl font-semibold mb-2">Data Structures & Algorithms</h3>
          <p class="text-gray-600 mb-4">Crack coding interviews with solid DSA foundations and challenges.</p>
          <a href="#" class="text-blue-600 hover:underline font-medium">Enroll Now</a>
        </div>
      </div>
    </div>
  </section>

  <!-- Testimonials -->
  <section class="py-16 bg-white">
    <div class="max-w-6xl mx-auto px-6">
      <h2 class="text-3xl font-bold text-center mb-12">What Our Students Say</h2>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <div class="bg-gray-50 p-6 rounded-xl shadow">
          <p class="text-gray-600 mb-4 italic">"LearnEasy's Java course changed my career. The projects and mentors were top-notch!"</p>
          <p class="font-semibold">Sarah M., Software Developer</p>
        </div>
        <div class="bg-gray-50 p-6 rounded-xl shadow">
          <p class="text-gray-600 mb-4 italic">"The DSA course helped me crack tech interviews. Super clear and engaging lessons."</p>
          <p class="font-semibold">John K., CS Student</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Call to Action -->
  <section class="py-16 bg-blue-600 text-white text-center">
    <div class="max-w-3xl mx-auto px-6">
      <h2 class="text-3xl font-bold mb-4">Ready to Level Up?</h2>
      <p class="text-lg mb-6">Join thousands of learners building careers with LearnEasy. Start today.</p>
      <a href="#" class="bg-white text-blue-600 font-semibold px-6 py-3 rounded-md hover:bg-gray-200 transition">Get Started</a>
    </div>
  </section>

  <!-- Footer -->
  <footer class="bg-gray-800 text-white text-center py-6">
    <p class="text-sm">© 2025 LearnEasy. All rights reserved.</p>
  </footer>

  <script>
    feather.replace(); // Optional Feather icon loader
  </script>
</body>
</html>
<?= $this->endSection() ?>
