<?php
require_once __DIR__ . '/includes/auth.php';
$pageTitle = 'Welcome';
$publicPage = true;
include __DIR__ . '/includes/header.php';
?>

<!-- HERO -->
<section class="hero-gradient">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-24 grid lg:grid-cols-2 gap-12 items-center">
    <div>
      <span class="inline-flex items-center gap-2 rounded-full bg-brand-100 text-brand-700 text-xs font-semibold px-3 py-1">
        <i class="lucide lucide-sparkles"></i>
        Official Barangay Information System
      </span>
      <h1 class="mt-5 text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight text-slate-900">
        Serving <span class="text-brand-600">Barangay Panipuan</span><br>through one connected platform.
      </h1>
      <p class="mt-5 text-lg text-slate-600 max-w-xl">
        Request documents, post your skills or business, get announcements, and report incidents — all in one secure, mobile-friendly portal.
      </p>
      <div class="mt-8 flex flex-wrap gap-3">
        <a href="<?= url('register.php') ?>" class="inline-flex items-center gap-2 rounded-xl bg-brand-600 px-6 py-3 text-white font-semibold hover:bg-brand-700 shadow-sm">
          <i class="lucide lucide-user-plus"></i> Create your account
        </a>
        <a href="<?= url('login.php') ?>" class="inline-flex items-center gap-2 rounded-xl border border-slate-300 bg-white/70 backdrop-blur px-6 py-3 text-slate-800 font-semibold hover:bg-white">
          <i class="lucide lucide-log-in"></i> Sign in
        </a>
      </div>
      <div class="mt-10 flex items-center gap-6 text-sm text-slate-500">
        <div class="flex items-center gap-2"><i class="lucide lucide-shield-check text-green-600"></i> Secure logins</div>
        <div class="flex items-center gap-2"><i class="lucide lucide-smartphone text-brand-600"></i> Mobile-ready</div>
        <div class="flex items-center gap-2"><i class="lucide lucide-database text-indigo-600"></i> MySQL-backed</div>
      </div>
    </div>

    <div class="relative">
      <div class="absolute -inset-6 bg-brand-200/40 blur-3xl rounded-full"></div>
      <div class="relative grid grid-cols-2 gap-4">
        <div class="rounded-2xl bg-white shadow-lg border border-slate-200 p-5">
          <i class="lucide lucide-file-text text-brand-600 text-2xl"></i>
          <div class="mt-3 font-bold text-slate-900">Document Requests</div>
          <p class="text-sm text-slate-500 mt-1">Apply for Barangay Clearance, Certificates and more — track status online.</p>
        </div>
        <div class="rounded-2xl bg-white shadow-lg border border-slate-200 p-5 translate-y-6">
          <i class="lucide lucide-users text-indigo-600 text-2xl"></i>
          <div class="mt-3 font-bold text-slate-900">Local Directory</div>
          <p class="text-sm text-slate-500 mt-1">Showcase your skills or services — like LinkedIn for the barangay.</p>
        </div>
        <div class="rounded-2xl bg-white shadow-lg border border-slate-200 p-5">
          <i class="lucide lucide-store text-amber-600 text-2xl"></i>
          <div class="mt-3 font-bold text-slate-900">Business Listings</div>
          <p class="text-sm text-slate-500 mt-1">Promote your local business to the whole community.</p>
        </div>
        <div class="rounded-2xl bg-white shadow-lg border border-slate-200 p-5 translate-y-6">
          <i class="lucide lucide-shield-alert text-rose-600 text-2xl"></i>
          <div class="mt-3 font-bold text-slate-900">Incident Reports</div>
          <p class="text-sm text-slate-500 mt-1">Tanod can submit and Kagawad can review incident reports securely.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- FEATURES -->
<section id="features" class="py-16 lg:py-24 bg-white">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center max-w-2xl mx-auto">
      <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900">Everything the barangay needs</h2>
      <p class="mt-3 text-slate-600">A single, role-aware portal for residents, secretaries, kagawads, the captain, tanod and admins.</p>
    </div>
    <div class="mt-12 grid md:grid-cols-2 lg:grid-cols-3 gap-6">
      <?php
      $features = [
        ['icon'=>'user-check','title'=>'Role-based access','desc'=>'Six distinct roles, each with focused dashboards and permissions.'],
        ['icon'=>'lock','title'=>'Secure authentication','desc'=>'PHP sessions, hashed passwords with password_hash(), CSRF protection.'],
        ['icon'=>'upload-cloud','title'=>'File uploads','desc'=>'Attach valid IDs, proof of residency, and incident photos safely.'],
        ['icon'=>'megaphone','title'=>'Announcements','desc'=>'Captain & Kagawad post community updates with pinned priority.'],
        ['icon'=>'list-checks','title'=>'Request workflow','desc'=>'Pending → Approved/Declined — fully synchronized between roles.'],
        ['icon'=>'bar-chart-3','title'=>'Analytics','desc'=>'Captain sees total users, requests and businesses at a glance.'],
      ];
      foreach ($features as $f): ?>
        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-6 hover:bg-white hover:shadow-md transition">
          <div class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-brand-100 text-brand-700">
            <i class="lucide lucide-<?= e($f['icon']) ?>"></i>
          </div>
          <h3 class="mt-4 font-bold text-slate-900"><?= e($f['title']) ?></h3>
          <p class="mt-2 text-sm text-slate-600"><?= e($f['desc']) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ABOUT -->
<section id="about" class="py-16 lg:py-24 bg-slate-50">
  <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
    <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900">About PanipOne</h2>
    <p class="mt-4 text-slate-600 leading-relaxed">
      PanipOne is the official information system for Barangay Panipuan. It modernizes the way residents
      access barangay services, while giving officials clear tools to manage requests, announcements,
      and incidents. Built with PHP and MySQL, designed for XAMPP localhost deployment.
    </p>
  </div>
</section>

<!-- CONTACT -->
<section id="contact" class="py-16 bg-brand-700 text-white">
  <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
    <h2 class="text-3xl font-extrabold">Get started today</h2>
    <p class="mt-3 text-blue-100">Register as a resident, or sign in with your assigned barangay account.</p>
    <div class="mt-6 flex justify-center gap-3">
      <a href="<?= url('register.php') ?>" class="rounded-xl bg-white text-brand-700 px-6 py-3 font-semibold hover:bg-brand-50">Register as resident</a>
      <a href="<?= url('login.php') ?>" class="rounded-xl border border-white/40 px-6 py-3 font-semibold hover:bg-white/10">Sign in</a>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
