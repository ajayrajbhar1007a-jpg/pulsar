<?php include 'include/header.php'; ?>

<!-- ✅ Add in <head> -->
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>

<!-- Hero Section -->
<section class="gradient-bg relative h-48 md:h-56 lg:h-64 flex items-center justify-center text-white overflow-hidden">
  <!-- Animated Gradient Background -->
  <div class="absolute inset-0 bg-gradient-to-br from-blue-900 via-blue-800 to-indigo-900 animate-gradient-x"></div>

  <!-- Animated Background Pattern -->
  <div class="absolute inset-0 opacity-10">
    <div class="absolute top-1/4 left-1/4 w-20 h-20 bg-white rounded-full animate-ping-slow"></div>
    <div class="absolute top-1/3 right-1/4 w-16 h-16 bg-white rounded-full animate-bounce-slow"></div>
    <div class="absolute bottom-1/4 left-1/3 w-12 h-12 bg-white rounded-full animate-pulse-slow"></div>
    <div class="absolute bottom-1/3 right-1/3 w-10 h-10 bg-white rounded-full animate-ping"></div>
  </div>

  <!-- Floating Shapes -->
  <div class="absolute top-10 left-10 w-8 h-8 bg-white/20 rounded-full animate-float-1"></div>
  <div class="absolute top-16 right-20 w-6 h-6 bg-white/30 rounded-full animate-float-2"></div>
  <div class="absolute bottom-20 left-20 w-10 h-10 bg-white/15 rounded-full animate-float-3"></div>
  <div class="absolute bottom-10 right-10 w-12 h-12 bg-white/25 rounded-full animate-float-4"></div>

  <!-- Animated Overlay -->
  <div class="absolute inset-0 bg-black/30 animate-pulse-soft"></div>

  <!-- Content Container -->
  <div class="container mx-auto px-6 text-center relative z-10">
    <!-- Animated Main Title -->
    <h1 class="text-3xl md:text-4xl lg:text-5xl font-bold mb-3 drop-shadow-lg animate-text-focus-in">
      E-FEED+3 PM1
    </h1>

    <!-- Animated Breadcrumb -->
    <nav class="flex justify-center animate-slide-in-bck-center">
      <ol class="flex items-center space-x-2 text-sm md:text-base">
        <li>
          <a href="index.php" class="hover:text-white/80 transition-all duration-300 hover:scale-110 transform">
            <i class="fas fa-home mr-1"></i>Home
          </a>
        </li>
        <li class="flex items-center">
          <span class="mx-2 animate-pulse"><i class="fas fa-chevron-right text-xs"></i></span>
          <span class="font-semibold animate-pulse">Products</span>
        </li>
        <li class="flex items-center">
          <span class="mx-2 animate-pulse"><i class="fas fa-chevron-right text-xs"></i></span>
          <span class="font-semibold animate-pulse">E-FEED+3 PM1</span>
        </li>
      </ol>
    </nav>

    <!-- Decorative Animated Elements -->
    <div class="absolute -bottom-4 left-1/2 transform -translate-x-1/2">
      <div class="w-16 h-1 bg-white/40 rounded-full animate-width-expand"></div>
    </div>
  </div>

  <style>
    /* Custom Animations */
    @keyframes gradient-x {

      0%,
      100% {
        background-position: 0% 50%;
      }

      50% {
        background-position: 100% 50%;
      }
    }

    @keyframes float-1 {

      0%,
      100% {
        transform: translateY(0px) rotate(0deg);
      }

      50% {
        transform: translateY(-20px) rotate(180deg);
      }
    }

    @keyframes float-2 {

      0%,
      100% {
        transform: translateY(0px) rotate(0deg);
      }

      50% {
        transform: translateY(-15px) rotate(-180deg);
      }
    }

    @keyframes float-3 {

      0%,
      100% {
        transform: translateY(0px) scale(1);
      }

      50% {
        transform: translateY(-25px) scale(1.1);
      }
    }

    @keyframes float-4 {

      0%,
      100% {
        transform: translateY(0px);
      }

      50% {
        transform: translateY(-18px) rotate(90deg);
      }
    }

    @keyframes text-focus-in {
      0% {
        filter: blur(12px);
        opacity: 0;
      }

      100% {
        filter: blur(0px);
        opacity: 1;
      }
    }

    @keyframes slide-in-bck-center {
      0% {
        transform: translateZ(600px);
        opacity: 0;
      }

      100% {
        transform: translateZ(0);
        opacity: 1;
      }
    }

    @keyframes width-expand {
      0% {
        width: 0px;
        opacity: 0;
      }

      100% {
        width: 64px;
        opacity: 1;
      }
    }

    @keyframes pulse-soft {

      0%,
      100% {
        opacity: 0.3;
      }

      50% {
        opacity: 0.4;
      }
    }

    /* Apply Custom Animations */
    .animate-gradient-x {
      background-size: 200% 200%;
      animation: gradient-x 15s ease infinite;
    }

    .animate-float-1 {
      animation: float-1 6s ease-in-out infinite;
    }

    .animate-float-2 {
      animation: float-2 8s ease-in-out infinite;
    }

    .animate-float-3 {
      animation: float-3 7s ease-in-out infinite;
    }

    .animate-float-4 {
      animation: float-4 9s ease-in-out infinite;
    }

    .animate-text-focus-in {
      animation: text-focus-in 1.2s cubic-bezier(0.550, 0.085, 0.680, 0.530) both;
    }

    .animate-slide-in-bck-center {
      animation: slide-in-bck-center 0.7s cubic-bezier(0.250, 0.460, 0.450, 0.940) 0.5s both;
    }

    .animate-width-expand {
      animation: width-expand 1s ease-out 1.2s both;
    }

    .animate-pulse-soft {
      animation: pulse-soft 4s ease-in-out infinite;
    }

    /* Extended Tailwind Animations */
    .animate-ping-slow {
      animation: ping 3s cubic-bezier(0, 0, 0.2, 1) infinite;
    }

    .animate-bounce-slow {
      animation: bounce 3s infinite;
    }

    .animate-pulse-slow {
      animation: pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite;
    }
  </style>
</section>

<!-- Content Section -->
<section class="py-16 bg-gradient-to-br from-gray-50 to-white relative overflow-hidden">
  <!-- Background Animated Elements -->
  <div class="absolute -top-20 -right-20 w-40 h-40 bg-red-100 rounded-full animate-pulse opacity-30"></div>
  <div class="absolute -bottom-20 -left-20 w-60 h-60 bg-orange-100 rounded-full animate-pulse opacity-30"></div>
  <div class="absolute top-1/3 right-1/4 w-32 h-32 bg-yellow-100 rounded-full animate-pulse opacity-20"></div>

  <div class="container mx-auto px-6 relative z-10">
    <div class="flex flex-col lg:flex-row items-center gap-12">

      <!-- Left Content -->
      <div class="lg:w-1/2" data-aos="fade-up">
        <h6 class="text-orange-500 font-bold mb-4 text-lg tracking-wide animate-fade-in-right" data-aos="fade-right" data-aos-delay="100">
          E-FEED+3 PM1 Series
        </h6>

        <h2 class="text-4xl lg:text-5xl font-bold mb-6 text-gray-800 leading-tight animate-text-focus-in" data-aos="zoom-in" data-aos-delay="200">
          MANUAL POWDER MANAGEMENT CENTER
        </h2>

        <p class="text-xl text-gray-600 mb-6 font-medium leading-relaxed animate-fade-in-up" data-aos="fade-up" data-aos-delay="300">
          Lean Solution for Basic Powder Coating Management
        </p>

        <div class="space-y-4 text-gray-700 leading-relaxed">
          <p class="animate-fade-in-up" data-aos="fade-up" data-aos-delay="350">
            PM1 Series paint centers are designed for applications where manual color changing is sufficient.
            Thanks to its simple design, it is user-friendly and allows various production applications with its flexible structure.
            It is a suitable solution for applications that require rare color changes.
            It is used together with <strong class="text-orange-500">Electron Filter Groups</strong> as Exhaust System.
          </p>
        </div>

        <!-- Models Section -->
        <div class="mt-8 animate-fade-in-up" data-aos="fade-up" data-aos-delay="400">
          <h4 class="text-2xl font-bold text-gray-800 mb-4 flex items-center">
            <span class="w-3 h-3 bg-orange-500 rounded-full mr-3 animate-pulse"></span>
            Models
          </h4>

          <ul class="space-y-3 text-gray-700 stagger-list" id="models-list">
            <li class="flex items-center group hover:translate-x-2 transition-transform duration-300 bg-white p-3 rounded-lg shadow-sm hover:shadow-md">
              <span class="w-2 h-2 bg-orange-500 rounded-full mr-3 group-hover:scale-150 transition-transform"></span>
              <strong class="text-orange-500">PM120-130:</strong>
              <span class="ml-2">Up to 20 injector – up to 30 injector</span>
            </li>
            <li class="flex items-center group hover:translate-x-2 transition-transform duration-300 bg-white p-3 rounded-lg shadow-sm hover:shadow-md">
              <span class="w-2 h-2 bg-orange-500 rounded-full mr-3 group-hover:scale-150 transition-transform"></span>
              <strong class="text-orange-500">PM124P:</strong>
              <span class="ml-2">Up to 24 application pumps</span>
            </li>
          </ul>
        </div>

        <!-- Main Features Section -->
        <div class="mt-8 animate-fade-in-up" data-aos="fade-up" data-aos-delay="450">
          <h4 class="text-2xl font-bold text-gray-800 mb-4 flex items-center">
            <span class="w-3 h-3 bg-orange-500 rounded-full mr-3 animate-pulse"></span>
            Main Features
          </h4>

          <ul class="grid grid-cols-1 md:grid-cols-2 gap-3 text-gray-700 stagger-list" id="features-list">
            <li class="flex items-center group hover:translate-x-2 transition-transform duration-300 bg-white p-3 rounded-lg shadow-sm hover:shadow-md">
              <span class="text-orange-500 mr-3 group-hover:scale-125 transition-transform">✓</span>
              SIMPLE AND COMPACT DESIGN
            </li>
            <li class="flex items-center group hover:translate-x-2 transition-transform duration-300 bg-white p-3 rounded-lg shadow-sm hover:shadow-md">
              <span class="text-orange-500 mr-3 group-hover:scale-125 transition-transform">✓</span>
              LOW ENERGY CONSUMPTION
            </li>
            <li class="flex items-center group hover:translate-x-2 transition-transform duration-300 bg-white p-3 rounded-lg shadow-sm hover:shadow-md">
              <span class="text-orange-500 mr-3 group-hover:scale-125 transition-transform">✓</span>
              USER FRIENDLY
            </li>
            <li class="flex items-center group hover:translate-x-2 transition-transform duration-300 bg-white p-3 rounded-lg shadow-sm hover:shadow-md">
              <span class="text-orange-500 mr-3 group-hover:scale-125 transition-transform">✓</span>
              Excellent Coating Results
            </li>
            <li class="flex items-center group hover:translate-x-2 transition-transform duration-300 bg-white p-3 rounded-lg shadow-sm hover:shadow-md">
              <span class="text-orange-500 mr-3 group-hover:scale-125 transition-transform">✓</span>
              Lean and Compact Design
            </li>
            <li class="flex items-center group hover:translate-x-2 transition-transform duration-300 bg-white p-3 rounded-lg shadow-sm hover:shadow-md">
              <span class="text-orange-500 mr-3 group-hover:scale-125 transition-transform">✓</span>
              Manual Color Change
            </li>
            <li class="flex items-center group hover:translate-x-2 transition-transform duration-300 bg-white p-3 rounded-lg shadow-sm hover:shadow-md">
              <span class="text-orange-500 mr-3 group-hover:scale-125 transition-transform">✓</span>
              Homogenous Powder Flow
            </li>
            <li class="flex items-center group hover:translate-x-2 transition-transform duration-300 bg-white p-3 rounded-lg shadow-sm hover:shadow-md">
              <span class="text-orange-500 mr-3 group-hover:scale-125 transition-transform">✓</span>
              Adjustable Air Suction Dampers
            </li>
          </ul>
        </div>

        <!-- Optional Equipment Section -->
        <div class="mt-8 animate-fade-in-up" data-aos="fade-up" data-aos-delay="500">
          <h4 class="text-2xl font-bold text-gray-800 mb-4 flex items-center">
            <span class="w-3 h-3 bg-orange-500 rounded-full mr-3 animate-pulse"></span>
            Optional Equipment
          </h4>

          <div class="bg-white p-4 rounded-xl shadow-md hover:shadow-lg transition-all duration-300">
            <p class="text-gray-700">
              <strong class="text-orange-500">Vibrating Sieve</strong> that can be attached to the tank.
              E-FEED PM120 Screen Module, which can also screen fresh paint, is optionally available as a set.
              A 400 μm screen is included in the set, with different screen options available upon request.
            </p>
          </div>
        </div>

        <!-- Safety & Standards Section -->
        <div class="mt-8 animate-fade-in-up" data-aos="fade-up" data-aos-delay="600">
          <h4 class="text-2xl font-bold text-gray-800 mb-4 flex items-center">
            <span class="w-3 h-3 bg-orange-500 rounded-full mr-3 animate-pulse"></span>
            Safety & Standards
          </h4>

          <div class="bg-gradient-to-r from-orange-50 to-red-50 p-4 rounded-xl border-l-4 border-orange-500 shadow-md hover:shadow-lg transition-all duration-300">
            <p class="text-gray-700">
              Compatible with <strong class="text-orange-500">ATEX II 3 D Ex tc IIIC T80°C Dc classification</strong>,
              these powder management centers offer an environmentally friendly solution with low energy consumption.
            </p>
          </div>
        </div>
      </div>

      <!-- Right Images Section - CORRECTED -->
      <div class="lg:w-1/2 flex flex-col justify-center items-center gap-8" data-aos="zoom-in" data-aos-delay="400">
        
       <!-- First Image Container -->
<div class="relative group w-full max-w-4xl">
  <div class="absolute -inset-12 bg-gradient-to-r from-orange-400 to-red-500 rounded-3xl blur-3xl opacity-30 group-hover:opacity-50 transition duration-1000 group-hover:duration-200 animate-tilt"></div>
  <div class="relative bg-white p-10 rounded-3xl shadow-2xl transform transition-all duration-500 group-hover:scale-105 hover:shadow-2xl w-full h-full min-h-[600px] flex items-center justify-center">
    <img src="assest/img/efeed/E-FEED+3-PM1.webp" alt="E-FEED+3 PM1" 
         class="w-full max-w-lg h-auto object-contain transform transition-all duration-700 group-hover:scale-110"
         style="filter: drop-shadow(0 25px 50px rgba(0,0,0,0.4));">
  </div>
</div>

<!-- Second Image Container -->
<div class="relative group w-full max-w-4xl">
  <div class="absolute -inset-12 bg-gradient-to-r from-orange-400 to-red-500 rounded-3xl blur-3xl opacity-30 group-hover:opacity-50 transition duration-1000 group-hover:duration-200 animate-tilt"></div>
  <div class="relative bg-white p-10 rounded-3xl shadow-2xl transform transition-all duration-500 group-hover:scale-105 hover:shadow-2xl w-full h-full min-h-[600px] flex items-center justify-center">
    <img src="assest/img/efeed/E-FEED+3-HD-Coklu-01_result.webp" alt="E-FEED+3 HD Coklu" 
         class="w-full max-w-lg h-auto object-contain transform transition-all duration-700 group-hover:scale-110"
         style="filter: drop-shadow(0 25px 50px rgba(0,0,0,0.4));">
  </div>
</div>

    </div>
  </div>
</section>

<?php include 'include/footer.php' ?>

<script>
  // ✅ Initialize AOS
  AOS.init({
    duration: 1000,
    once: true,
    easing: 'ease-in-out'
  });

  // ✅ Stagger effect for list items
  document.addEventListener("DOMContentLoaded", () => {
    const observer = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.querySelectorAll("li").forEach((li, i) => {
            setTimeout(() => {
              li.classList.add("show");
            }, i * 150);
          });
        }
      });
    }, {
      threshold: 0.2
    });

    document.querySelectorAll(".stagger-list").forEach(list => {
      observer.observe(list);
    });
  });

  // ✅ Additional custom animations
  const styles = `
    @keyframes fade-in-up {
      0% {
        opacity: 0;
        transform: translateY(30px);
      }
      100% {
        opacity: 1;
        transform: translateY(0);
      }
    }
    
    @keyframes fade-in-right {
      0% {
        opacity: 0;
        transform: translateX(-30px);
      }
      100% {
        opacity: 1;
        transform: translateX(0);
      }
    }
    
    @keyframes tilt {
      0%, 50%, 100% {
        transform: rotate(0deg);
      }
      25% {
        transform: rotate(1deg);
      }
      75% {
        transform: rotate(-1deg);
      }
    }
    
    .animate-fade-in-up {
      animation: fade-in-up 0.8s ease-out both;
    }
    
    .animate-fade-in-right {
      animation: fade-in-right 0.8s ease-out both;
    }
    
    .animate-tilt {
      animation: tilt 10s infinite linear;
    }
    
    .stagger-list li {
      opacity: 0;
      transform: translateY(20px);
      transition: all 0.6s ease;
    }
    
    .stagger-list li.show {
      opacity: 1;
      transform: translateY(0);
    }
    
    .animated-img {
      transition: transform 0.6s ease, box-shadow 0.6s ease;
    }
    
    .animated-img:hover {
      transform: scale(1.05) rotate(1deg);
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.25);
    }
  `;

  const styleSheet = document.createElement('style');
  styleSheet.textContent = styles;
  document.head.appendChild(styleSheet);
</script>