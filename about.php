<?php include 'include/header.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>About Us - Pulsar Coating</title>

  <!-- ✅ Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- ✅ Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <!-- ✅ AOS Animation -->
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet" />
  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

  <style>
    /* 🌈 Animated Gradient Background */
    @keyframes gradientShift {

      0%,
      100% {
        background-position: 0% 50%;
      }

      50% {
        background-position: 100% 50%;
      }
    }

    /* 🌊 Floating effect */
    @keyframes float {

      0%,
      100% {
        transform: translateY(0px) translateX(0px);
      }

      50% {
        transform: translateY(-15px) translateX(10px);
      }
    }

    @keyframes floatSlow {

      0%,
      100% {
        transform: translateY(0px) translateX(0px) rotate(0deg);
      }

      33% {
        transform: translateY(-10px) translateX(5px) rotate(2deg);
      }

      66% {
        transform: translateY(-5px) translateX(-5px) rotate(-2deg);
      }
    }

    @keyframes floatFast {

      0%,
      100% {
        transform: translateY(0px) translateX(0px) scale(1);
      }

      50% {
        transform: translateY(-20px) translateX(15px) scale(1.05);
      }
    }

    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: translateY(30px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    @keyframes zoomIn {
      from {
        opacity: 0;
        transform: scale(0.8);
      }

      to {
        opacity: 1;
        transform: scale(1);
      }
    }

    @keyframes flipIn {
      from {
        opacity: 0;
        transform: rotateY(90deg);
      }

      to {
        opacity: 1;
        transform: rotateY(0deg);
      }
    }

    .gradient-bg {
      background: linear-gradient(135deg, #ff512f, #f09819, #ff512f);
      background-size: 200% 200%;
      animation: gradientShift 8s ease infinite;
    }

    .counter-gradient {
      background: linear-gradient(135deg, #1e3a8a, #3730a3, #1e3a8a);
      background-size: 200% 200%;
      animation: gradientShift 8s ease infinite;
    }

    .btn-gradient {
      background: linear-gradient(135deg, #0055aa, #007bff);
    }

    .animate-float {
      animation: float 6s ease-in-out infinite;
    }

    .animate-float-slow {
      animation: floatSlow 8s ease-in-out infinite;
    }

    .animate-float-fast {
      animation: floatFast 5s ease-in-out infinite;
    }

    .animate-fade-in {
      animation: fadeIn 1s ease-out;
    }

    .animate-zoom-in {
      animation: zoomIn 0.8s ease-out;
    }

    .animate-flip-in {
      animation: flipIn 0.8s ease-out;
    }

    .delay-100 {
      animation-delay: 100ms;
    }

    .delay-200 {
      animation-delay: 200ms;
    }

    .delay-300 {
      animation-delay: 300ms;
    }

    .delay-400 {
      animation-delay: 400ms;
    }

    /* 🌟 Smooth expand animation for Read More */
    .expand-enter {
      max-height: 0;
      opacity: 0;
      overflow: hidden;
      transition: all 0.6s ease;
    }

    .expand-enter-active {
      max-height: 800px;
      opacity: 1;
    }

    /* Advanced hover effects */
    .hover-lift {
      transition: all 0.3s ease;
    }

    .hover-lift:hover {
      transform: translateY(-8px);
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
    }

    .glow-on-hover {
      transition: all 0.3s ease;
    }

    .glow-on-hover:hover {
      box-shadow: 0 0 20px rgba(59, 130, 246, 0.5);
    }
  </style>
</head>

<body class="bg-white overflow-x-hidden text-gray-800">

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
        About Us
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
            <span class="font-semibold animate-pulse">About Us</span>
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

  <!-- ✅ ABOUT SECTION -->
  <section class="py-12 lg:py-20 bg-white relative overflow-hidden">
    <!-- Floating background shapes -->
    <div class="absolute top-0 left-0 w-24 h-24 bg-blue-600/10 rounded-full blur-2xl animate-float"></div>
    <div class="absolute bottom-10 right-10 w-32 h-32 bg-orange-500/10 rounded-full blur-3xl animate-float"></div>

    <div class="container mx-auto px-6 relative z-10">
      <div class="flex flex-col lg:flex-row items-center gap-10 lg:gap-16">

        <!-- Image Section -->
        <div class="w-full lg:w-1/2" data-aos="fade-right" data-aos-duration="1000">
          <div class="overflow-hidden rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-700 hover-lift glow-on-hover h-full min-h-[400px] md:min-h-[500px]">
            <img src="assest\img\ecoat\E-LAB.webp" alt="Pulsar Coating"
              class="w-full h-full object-cover transition-transform duration-700 hover:scale-110">
          </div>
        </div>

        <!-- Text Section -->
        <div class="w-full lg:w-1/2" data-aos="fade-left" data-aos-duration="1000">
          <span class="inline-block px-4 py-1 bg-gradient-to-r from-blue-600 to-blue-800 text-white text-xs font-semibold rounded-full mb-4 shadow-md">
            About Us
          </span>

          <h2 class="text-2xl md:text-3xl lg:text-4xl font-bold text-gray-800 mb-4 leading-snug">
            Welcome To <span class="text-blue-600">Pulsar Coating</span>
          </h2>

          <p class="text-gray-600 text-base md:text-lg mb-4 leading-relaxed">
            At Pulsar Coating, we specialize in high-quality powder coating services that transform and protect a wide range of surfaces.
            Our mission is to provide exceptional finishes that enhance both the aesthetic appeal and durability of your projects.We have design 
            our range of powder coating equipments keeping in mind the needs of our various clients. All the equipments are suitable for different
            shapes and sizes of articles. Not only that, our range of equipments is most price competitive to meet the pockets of various segments of our 
            customers thus providing value for their money.
          </p>

          <!-- Hidden (Read More) Section -->
          <div id="moreInfo" class="expand-enter">
            <p class="text-gray-600 text-base md:text-lg mb-3 leading-relaxed">
              From the initial consultation to the final product, we work closely with our clients to bring their visions to life. Our skilled team is dedicated to using the latest technologies and techniques to ensure that every project meets the highest standards of quality and precision.
            </p>
            <p class="text-gray-600 text-base md:text-lg mb-4 leading-relaxed">
              Our facility is equipped with state-of-the-art powder coating systems that can handle projects of all sizes — from small decorative pieces to large industrial components. We offer a wide range of colors, textures, and finishes to ensure a perfect match for every application.
            </p>
          </div>

          <!-- Read More Button -->
          <button id="readMoreBtn"
            class="btn-gradient text-white font-semibold py-2 px-6 md:py-3 md:px-8 rounded-full shadow-lg hover:shadow-xl transition-all duration-300 hover-lift text-sm md:text-base mt-2">
            Read More
          </button>
        </div>
      </div>
    </div>
  </section>

  <!-- ✅ Feature Section -->
  <section class="relative py-16 lg:py-24 bg-gradient-to-b from-gray-50 via-white to-gray-100 overflow-hidden">

    <!-- ✨ Floating Background Shapes -->
    <div class="absolute top-10 -left-10 w-32 h-32 bg-blue-500/10 rounded-full blur-3xl animate-float-slow"></div>
    <div class="absolute bottom-10 right-10 w-40 h-40 bg-purple-500/10 rounded-full blur-3xl animate-float-fast"></div>

    <div class="container mx-auto px-6 relative z-10">
      <div class="flex flex-col lg:flex-row items-center gap-10 lg:gap-16">

        <!-- ✅ Left Text Section -->
        <div class="w-full lg:w-1/2" data-aos="fade-right" data-aos-duration="1000">
          <div class="feature-list">

            <span class="inline-block px-4 py-1 bg-gradient-to-r from-blue-600 to-blue-800 text-white text-xs font-semibold rounded-full mb-4 shadow-md">
              Why Choose Us
            </span>

            <h2 class="text-2xl md:text-3xl lg:text-4xl font-bold text-gray-800 mb-8 leading-snug">
              Why People <span class="text-blue-600">Trust Us?</span>
            </h2>

            <!-- Feature Cards -->
            <div class="space-y-8">

              <!-- Feature 1 -->
              <div class="group transition-all duration-500 transform hover-lift" data-aos="fade-up" data-aos-delay="100">
                <div class="flex items-start gap-4">
                  <div class="flex-shrink-0">
                    <div class="w-10 h-10 rounded-full bg-gradient-to-r from-blue-600 to-purple-600 flex items-center justify-center text-white text-lg shadow-lg group-hover:scale-110 transition-transform duration-300 animate-float-slow">
                      <i class="fa-solid fa-star"></i>
                    </div>
                  </div>
                  <div>
                    <h5 class="text-lg md:text-xl font-bold text-gray-800 mb-2 group-hover:text-blue-600 transition-colors duration-300">
                      Exceptional Quality
                    </h5>
                    <p class="text-gray-600 text-base leading-relaxed">
                      We deliver premium powder coating finishes that are both stunning and long-lasting, using top-grade materials and expert craftsmanship.
                    </p>
                  </div>
                </div>
              </div>

              <!-- Feature 2 -->
              <div class="group transition-all duration-500 transform hover-lift" data-aos="fade-up" data-aos-delay="200">
                <div class="flex items-start gap-4">
                  <div class="flex-shrink-0">
                    <div class="w-10 h-10 rounded-full bg-gradient-to-r from-blue-600 to-purple-600 flex items-center justify-center text-white text-lg shadow-lg group-hover:scale-110 transition-transform duration-300 animate-float-slow">
                      <i class="fa-solid fa-palette"></i>
                    </div>
                  </div>
                  <div>
                    <h5 class="text-lg md:text-xl font-bold text-gray-800 mb-2 group-hover:text-blue-600 transition-colors duration-300">
                      Custom Solutions
                    </h5>
                    <p class="text-gray-600 text-base leading-relaxed">
                      From businesses to individuals, our tailored coating services bring your vision to life with a wide range of colors, textures, and finishes.
                    </p>
                  </div>
                </div>
              </div>

              <!-- Feature 3 -->
              <div class="group transition-all duration-500 transform hover-lift" data-aos="fade-up" data-aos-delay="300">
                <div class="flex items-start gap-4">
                  <div class="flex-shrink-0">
                    <div class="w-10 h-10 rounded-full bg-gradient-to-r from-blue-600 to-purple-600 flex items-center justify-center text-white text-lg shadow-lg group-hover:scale-110 transition-transform duration-300 animate-float-slow">
                      <i class="fa-solid fa-leaf"></i>
                    </div>
                  </div>
                  <div>
                    <h5 class="text-lg md:text-xl font-bold text-gray-800 mb-2 group-hover:text-blue-600 transition-colors duration-300">
                      Eco-Friendly Practices
                    </h5>
                    <p class="text-gray-600 text-base leading-relaxed">
                      We use sustainable coating methods that not only protect and beautify your products but also reduce environmental impact.
                    </p>
                  </div>
                </div>
              </div>

            </div>
          </div>
        </div>

        <!-- ✅ Right Image Section -->
        <div class="w-full lg:w-1/2 relative" data-aos="fade-left" data-aos-duration="1000">
          <div class="overflow-hidden rounded-2xl shadow-2xl transform hover-lift transition-all duration-700 group glow-on-hover">
            <img src="assest/img/ecoat/E-COAT+3-PRO.webp" alt="Pulsar Coating"
              class="w-full h-72 md:h-80 lg:h-[420px] object-cover transition-transform duration-700 group-hover:scale-110">
            <!-- Optional overlay glow -->
            <div class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
          </div>

          <!-- Floating badge -->
          <div class="absolute -bottom-6 -left-6 bg-white shadow-lg rounded-2xl px-5 py-3 flex items-center gap-2 animate-float">
            <div class="w-8 h-8 bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-full flex items-center justify-center text-sm">
              <i class="fa-solid fa-award"></i>
            </div>
            <div>
              <p class="text-sm font-semibold text-gray-800">Trusted Since 2010</p>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- ✅ Counter Section -->
  <section class="counter-gradient relative overflow-hidden py-16 md:py-20 text-white">

    <!-- Floating Shapes (Animated Background Circles) -->
    <div class="absolute w-48 h-48 md:w-64 md:h-64 bg-white/10 rounded-full -top-24 -left-24 animate-float-slow"></div>
    <div class="absolute w-56 h-56 md:w-80 md:h-80 bg-white/10 rounded-full -bottom-32 -right-32 animate-float-fast"></div>

    <div class="relative z-10 container mx-auto px-6">
      <!-- Section Header -->
      <div class="text-center mb-12">
        <span class="inline-block px-4 py-1 bg-white/20 backdrop-blur-sm text-white text-xs font-semibold rounded-full mb-3 animate-fade-in">
          Our Achievements
        </span>
        <h1 class="text-3xl md:text-4xl lg:text-5xl font-bold mb-3 animate-fade-in">
          Numbers Speak For Themselves
        </h1>
      </div>

      <!-- Counter Grid -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Counter Item -->
        <div class="animate-zoom-in delay-100">
          <div class="bg-white/15 backdrop-blur-md border border-white/30 rounded-2xl p-8 text-center hover-lift glow-on-hover transition-all duration-500">
            <div class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-white to-gray-100 text-white-600 rounded-full flex items-center justify-center text-2xl shadow-md animate-float-slow">
              <i class="fas fa-project-diagram"></i>
            </div>
            <div class="counter-number text-4xl font-bold mb-1 drop-shadow-lg" data-target="1250">0</div>
            <p class="text-white/90 font-semibold text-sm uppercase tracking-wide">Projects Completed</p>
          </div>
        </div>

        <div class="animate-zoom-in delay-200">
          <div class="bg-white/15 backdrop-blur-md border border-white/30 rounded-2xl p-8 text-center hover-lift glow-on-hover transition-all duration-500">
            <div class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-white to-gray-100 text-blue-600 rounded-full flex items-center justify-center text-2xl shadow-md animate-float-slow">
              <i class="fas fa-users"></i>
            </div>
            <div class="counter-number text-4xl font-bold mb-1 drop-shadow-lg" data-target="850">0</div>
            <p class="text-white/90 font-semibold text-sm uppercase tracking-wide">Happy Clients</p>
          </div>
        </div>

        <div class="animate-zoom-in delay-300">
          <div class="bg-white/15 backdrop-blur-md border border-white/30 rounded-2xl p-8 text-center hover-lift glow-on-hover transition-all duration-500">
            <div class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-white to-gray-100 text-blue-600 rounded-full flex items-center justify-center text-2xl shadow-md animate-float-slow">
              <i class="fas fa-award"></i>
            </div>
            <div class="counter-number text-4xl font-bold mb-1 drop-shadow-lg" data-target="15">0</div>
            <p class="text-white/90 font-semibold text-sm uppercase tracking-wide">Years Experience</p>
          </div>
        </div>

        <div class="animate-zoom-in delay-400">
          <div class="bg-white/15 backdrop-blur-md border border-white/30 rounded-2xl p-8 text-center hover-lift glow-on-hover transition-all duration-500">
            <div class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-white to-gray-100 text-blue-600 rounded-full flex items-center justify-center text-2xl shadow-md animate-float-slow">
              <i class="fas fa-star"></i>
            </div>
            <div class="counter-number text-4xl font-bold mb-1 drop-shadow-lg" data-target="98">0</div>
            <p class="text-white/90 font-semibold text-sm uppercase tracking-wide">Success Rate %</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ✅ Services Section -->
  <section class="relative py-14 md:py-15 bg-gray-50 overflow-hidden">

    <!-- Floating Gradient Orbs -->
    <div class="absolute w-48 h-48 bg-blue-200/30 rounded-full blur-3xl -top-20 -left-20 animate-float-slow"></div>
    <div class="absolute w-64 h-64 bg-indigo-300/30 rounded-full blur-3xl -bottom-24 -right-24 animate-float-fast"></div>

    <div class="relative z-10 container mx-auto px-6">
      <!-- Section Header -->
      <div class="text-center max-w-3xl mx-auto mb-4 animate-fade-in">
        <span class="inline-block px-4 py-1 bg-gradient-to-r from-blue-500 to-blue-700 text-white text-xs font-semibold rounded-full mb-3 shadow-sm">
          Our Services
        </span>
        <h1 class="text-3xl md:text-4xl lg:text-5xl font-bold text-gray-800 mb-3">
          Professional Powder Coating <span class="text-blue-600">Solutions</span>
        </h1>
      </div>

      <!-- Services Grid -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-10">

        <!-- Card 1 -->
        <div class="animate-flip-in delay-100">
          <div class="bg-white border border-gray-200 rounded-2xl p-4 text-center shadow-lg hover-lift glow-on-hover transition-all duration-500 group">
            <div class="text-blue-600 text-5xl mb-2 transition-transform duration-500 group-hover:scale-110 animate-float-slow">
              <i class="fas fa-industry"></i>
            </div>
            <h4 class="text-xl font-bold text-gray-800 mb-3">E-COAT+3 PRO</h4>
            <p class="text-gray-600 text-base leading-relaxed">
              The E-COAT+3 PRO is a powder coating application device with advanced controls and 50 recipe storage. Perfect for manual and small industrial uses.
            </p>
          </div>
        </div>

        <!-- Card 2 -->
        <div class="animate-flip-in delay-200">
          <div class="bg-white border border-gray-200 rounded-2xl p-6 text-center shadow-lg hover-lift glow-on-hover transition-all duration-500 group">
            <div class="text-blue-600 text-5xl mb-4 transition-transform duration-500 group-hover:scale-110 animate-float-slow">
              <i class="fas fa-cogs"></i>
            </div>
            <h4 class="text-xl font-bold text-gray-800 mb-3">E-COAT+3 MASTER</h4>
            <p class="text-gray-600 text-base leading-relaxed">
              Professional digital control system for high-performance powder coating with precision output and durable design for both manual and automated applications.
            </p>
          </div>
        </div>

        <!-- Card 3 -->
        <div class="animate-flip-in delay-300">
          <div class="bg-white border border-gray-200 rounded-2xl p-6 text-center shadow-lg hover-lift glow-on-hover transition-all duration-500 group">
            <div class="text-blue-600 text-5xl mb-4 transition-transform duration-500 group-hover:scale-110 animate-float-slow">
              <i class="fas fa-flask"></i>
            </div>
            <h4 class="text-xl font-bold text-gray-800 mb-3">E-LAB Testing</h4>
            <p class="text-gray-600 text-base leading-relaxed">
              E-LAB Testing provides advanced calibration and measurement analysis for coating and industrial components to ensure unmatched precision.
            </p>
          </div>
        </div>

      </div>
    </div>

    <?php include 'include/footer.php'; ?>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
      // Initialize AOS
      AOS.init({
        duration: 1000,
        once: true,
        easing: 'ease-in-out'
      });

      // Read More Button Toggle
      document.addEventListener('DOMContentLoaded', function() {
        const readMoreBtn = document.getElementById('readMoreBtn');
        const moreInfo = document.getElementById('moreInfo');
        let isExpanded = false;

        if (readMoreBtn && moreInfo) {
          readMoreBtn.addEventListener('click', function() {
            isExpanded = !isExpanded;

            if (isExpanded) {
              moreInfo.classList.remove('expand-enter');
              moreInfo.classList.add('expand-enter-active');
              readMoreBtn.textContent = 'Read Less';
            } else {
              moreInfo.classList.remove('expand-enter-active');
              moreInfo.classList.add('expand-enter');
              readMoreBtn.textContent = 'Read More';
            }
          });
        }
      });

      // Advanced Counter Animation with Intersection Observer
      function animateCounter() {
        const counters = document.querySelectorAll('.counter-number');

        counters.forEach(counter => {
          const target = parseInt(counter.getAttribute('data-target'));
          const duration = 2000;
          const increment = target / (duration / 16);
          let current = 0;

          const updateCounter = () => {
            current += increment;

            if (current < target) {
              counter.textContent = Math.floor(current);
              requestAnimationFrame(updateCounter);
            } else {
              counter.textContent = target;
              // Add celebration effect
              counter.classList.add('animate-pulse');
              setTimeout(() => counter.classList.remove('animate-pulse'), 1000);
            }
          };

          updateCounter();
        });
      }

      // Intersection Observer for Counter
      const counterSection = document.querySelector('.counter-gradient');
      let counterAnimated = false;

      const observerOptions = {
        threshold: 0.3
      };

      const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting && !counterAnimated) {
            animateCounter();
            counterAnimated = true;
          }
        });
      }, observerOptions);

      if (counterSection) {
        observer.observe(counterSection);
      }

      // Add scroll-triggered animations
      document.addEventListener('DOMContentLoaded', function() {
        // Add animation classes to elements when they come into view
        const animatedElements = document.querySelectorAll('[data-aos]');

        const scrollObserver = new IntersectionObserver((entries) => {
          entries.forEach(entry => {
            if (entry.isIntersecting) {
              entry.target.style.opacity = '1';
              entry.target.style.transform = 'translateY(0)';
            }
          });
        }, {
          threshold: 0.1
        });

        animatedElements.forEach(el => {
          scrollObserver.observe(el);
        });
      });

      // Enhanced hover effects
      document.addEventListener('DOMContentLoaded', function() {
        const hoverElements = document.querySelectorAll('.hover-lift');

        hoverElements.forEach(el => {
          el.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-8px)';
          });

          el.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
          });
        });
      });
    </script>

</body>

</html>