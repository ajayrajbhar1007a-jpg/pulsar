<?php include 'include/header.php'; ?>

<!-- ✅ AOS Animation Library -->
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>

<!-- ✅ Hero Section -->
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
        DRYING & CURING OVENS
      </h1>
      
      <p class="text-xl text-white/80 mb-4 animate-fade-in-up" data-aos="fade-up">
        High-performance ovens designed for durability, adherence.
      </p>
      <!-- Animated Breadcrumb -->
      <nav class="flex justify-center animate-slide-in-bck-center">
        <ol class="flex flex-wrap items-center justify-center gap-1 sm:gap-2 text-xs sm:text-sm md:text-base bg-white/10 backdrop-blur-sm rounded-full px-3 sm:px-4 py-2">
          <li class="flex items-center">
            <a href="index.php" class="hover:text-white/80 transition-all duration-300 hover:scale-105 transform">
              <i class="fas fa-home mr-1"></i>Home
            </a>
          </li>
          <li class="flex items-center">
            <span class="mx-1 sm:mx-2 animate-pulse"><i class="fas fa-chevron-right text-xs"></i></span>
            <span class="font-semibold animate-pulse">Products</span>
          </li>
          <li class="flex items-center">
            <span class="mx-1 sm:mx-2 animate-pulse"><i class="fas fa-chevron-right text-xs"></i></span>
            <span class="font-semibold animate-pulse text-center">DRYING & CURING OVENS</span>
          </li>
        </ol>
      </nav>

      <!-- Decorative Animated Elements -->
      <div class="absolute -bottom-2 sm:-bottom-4 left-1/2 transform -translate-x-1/2">
        <div class="w-12 sm:w-16 h-0.5 sm:h-1 bg-white/40 rounded-full animate-width-expand"></div>
      </div>
    </div>

    <style>
      /* Custom Animations */
      @keyframes gradient-x {
        0%, 100% {
          background-position: 0% 50%;
        }
        50% {
          background-position: 100% 50%;
        }
      }

      @keyframes float-1 {
        0%, 100% {
          transform: translateY(0px) rotate(0deg);
        }
        50% {
          transform: translateY(-20px) rotate(180deg);
        }
      }

      @keyframes float-2 {
        0%, 100% {
          transform: translateY(0px) rotate(0deg);
        }
        50% {
          transform: translateY(-15px) rotate(-180deg);
        }
      }

      @keyframes float-3 {
        0%, 100% {
          transform: translateY(0px) scale(1);
        }
        50% {
          transform: translateY(-25px) scale(1.1);
        }
      }

      @keyframes float-4 {
        0%, 100% {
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
        0%, 100% {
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

<!-- ✅ Intro Section -->
<section class="py-16 bg-gradient-to-br from-orange-50 to-red-50 relative overflow-hidden">
  <!-- Background Animated Elements -->
  <div class="absolute -top-20 -right-20 w-40 h-40 bg-orange-200 rounded-full animate-pulse opacity-30"></div>
  <div class="absolute -bottom-20 -left-20 w-60 h-60 bg-red-200 rounded-full animate-pulse opacity-30"></div>
  
  <div class="container mx-auto px-6 relative z-10">
    <div class="flex flex-col lg:flex-row items-center gap-12">
      <div class="lg:w-1/2" data-aos="fade-right">
        <h2 class="text-4xl lg:text-5xl font-bold mb-6 text-gray-800 leading-tight">
          Reliable Drying & Curing Solutions
        </h2>
        <p class="text-lg text-gray-700 leading-relaxed">
          ELECTRON Drying and Curing Ovens are one of the most important stages in the coating processes. 
          They ensure drying or curing of coatings at the desired temperature and time — directly influencing 
          durability, adherence, and overall surface quality.
        </p>
      </div>
      <div class="lg:w-1/2 flex justify-center" data-aos="fade-left">
        <div class="relative group">
          <div class="absolute -inset-4 bg-gradient-to-r from-orange-400 to-red-500 rounded-2xl blur-lg opacity-30 group-hover:opacity-50 transition duration-1000 group-hover:duration-200 animate-tilt"></div>
          <div class="relative bg-white p-8 rounded-2xl shadow-2xl transform transition-all duration-500 group-hover:scale-105 hover:shadow-2xl">
            <img src="assest/img/coatingsystem/dryingandcuringovens.webp" 
                 alt="Drying and Curing Ovens"
                 class="w-full h-auto max-h-96 object-contain transform transition-all duration-700 group-hover:scale-110 animated-img"
                 style="filter: drop-shadow(0 20px 30px rgba(0,0,0,0.15));">
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ✅ Models Section -->
<section class="py-16 bg-white relative overflow-hidden">
  <!-- Background Pattern -->
  <div class="absolute top-10 left-10 w-32 h-32 bg-orange-50 rounded-full opacity-20"></div>
  <div class="absolute bottom-10 right-10 w-28 h-28 bg-red-50 rounded-full opacity-20"></div>
  
  <div class="container mx-auto px-6 relative z-10">
    <h3 class="text-3xl font-bold text-center mb-12 text-gray-800" data-aos="fade-up">
      Oven Models
    </h3>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      <!-- Band Ovens -->
      <div class="group" data-aos="zoom-in" data-aos-delay="100">
        <div class="bg-white rounded-xl shadow-lg hover:shadow-2xl transition-all duration-500 h-full transform hover:-translate-y-2 border border-orange-100 overflow-hidden model-card">
          <div class="p-6">
            <div class="w-12 h-12 bg-gradient-to-r from-orange-500 to-red-500 rounded-lg flex items-center justify-center text-white text-xl mb-4 group-hover:scale-110 transition-transform">
              <i class="fas fa-conveyor-belt"></i>
            </div>
            <h5 class="text-xl font-bold text-gray-800 mb-3">Band Ovens</h5>
            <p class="text-gray-600">Ideal for continuous operations, commonly used in mass production lines.</p>
          </div>
        </div>
      </div>

      <!-- Box Type Ovens -->
      <div class="group" data-aos="zoom-in" data-aos-delay="200">
        <div class="bg-white rounded-xl shadow-lg hover:shadow-2xl transition-all duration-500 h-full transform hover:-translate-y-2 border border-orange-100 overflow-hidden model-card">
          <div class="p-6">
            <div class="w-12 h-12 bg-gradient-to-r from-orange-500 to-red-500 rounded-lg flex items-center justify-center text-white text-xl mb-4 group-hover:scale-110 transition-transform">
              <i class="fas fa-box"></i>
            </div>
            <h5 class="text-xl font-bold text-gray-800 mb-3">Box Type Ovens</h5>
            <p class="text-gray-600">Available in adjustable sizes, suitable for parts of varying dimensions.</p>
          </div>
        </div>
      </div>

      <!-- Dipping Type Oven -->
      <div class="group" data-aos="zoom-in" data-aos-delay="300">
        <div class="bg-white rounded-xl shadow-lg hover:shadow-2xl transition-all duration-500 h-full transform hover:-translate-y-2 border border-orange-100 overflow-hidden model-card">
          <div class="p-6">
            <div class="w-12 h-12 bg-gradient-to-r from-orange-500 to-red-500 rounded-lg flex items-center justify-center text-white text-xl mb-4 group-hover:scale-110 transition-transform">
              <i class="fas fa-tint"></i>
            </div>
            <h5 class="text-xl font-bold text-gray-800 mb-3">Dipping Type Oven</h5>
            <p class="text-gray-600">Preferred for heat treatment processes of metal parts.</p>
          </div>
        </div>
      </div>

      <!-- Tunnel & U-Turn Ovens -->
      <div class="group" data-aos="zoom-in" data-aos-delay="400">
        <div class="bg-white rounded-xl shadow-lg hover:shadow-2xl transition-all duration-500 h-full transform hover:-translate-y-2 border border-orange-100 overflow-hidden model-card">
          <div class="p-6">
            <div class="w-12 h-12 bg-gradient-to-r from-orange-500 to-red-500 rounded-lg flex items-center justify-center text-white text-xl mb-4 group-hover:scale-110 transition-transform">
              <i class="fas fa-road"></i>
            </div>
            <h5 class="text-xl font-bold text-gray-800 mb-3">Tunnel & U-Turn Ovens</h5>
            <p class="text-gray-600">Space-saving designs suitable for long, narrow passages.</p>
          </div>
        </div>
      </div>

      <!-- Step Oven -->
      <div class="group" data-aos="zoom-in" data-aos-delay="500">
        <div class="bg-white rounded-xl shadow-lg hover:shadow-2xl transition-all duration-500 h-full transform hover:-translate-y-2 border border-orange-100 overflow-hidden model-card">
          <div class="p-6">
            <div class="w-12 h-12 bg-gradient-to-r from-orange-500 to-red-500 rounded-lg flex items-center justify-center text-white text-xl mb-4 group-hover:scale-110 transition-transform">
              <i class="fas fa-stairs"></i>
            </div>
            <h5 class="text-xl font-bold text-gray-800 mb-3">Step Oven</h5>
            <p class="text-gray-600">Allows temperature adjustment at different stages, ideal for special processes.</p>
          </div>
        </div>
      </div>

      <!-- IR Ovens -->
      <div class="group" data-aos="zoom-in" data-aos-delay="600">
        <div class="bg-white rounded-xl shadow-lg hover:shadow-2xl transition-all duration-500 h-full transform hover:-translate-y-2 border border-orange-100 overflow-hidden model-card">
          <div class="p-6">
            <div class="w-12 h-12 bg-gradient-to-r from-orange-500 to-red-500 rounded-lg flex items-center justify-center text-white text-xl mb-4 group-hover:scale-110 transition-transform">
              <i class="fas fa-sun"></i>
            </div>
            <h5 class="text-xl font-bold text-gray-800 mb-3">IR Ovens</h5>
            <p class="text-gray-600">Ensures fast and effective drying using short wave infrared heaters.</p>
          </div>
        </div>
      </div>
    </div>

    <!-- High Temp Ovens - Full Width -->
    <div class="mt-8" data-aos="zoom-in" data-aos-delay="700">
      <div class="group">
        <div class="bg-gradient-to-r from-orange-500 to-red-600 rounded-2xl shadow-2xl hover:shadow-3xl transition-all duration-500 transform hover:-translate-y-2 overflow-hidden model-card">
          <div class="p-8 text-white">
            <div class="flex items-center mb-4">
              <div class="w-16 h-16 bg-white/20 rounded-xl flex items-center justify-center text-2xl mr-4 group-hover:scale-110 transition-transform">
                <i class="fas fa-fire"></i>
              </div>
              <div>
                <h5 class="text-2xl font-bold">High Temperature Non-Stick Baking Ovens</h5>
                <p class="text-orange-100">Specifically designed for non-stick coatings</p>
              </div>
            </div>
            <p class="text-white/90 text-lg">
              Operating at 300°C to 600°C, these ovens provide exceptional performance for specialized non-stick coating applications with precise temperature control and energy efficiency.
            </p>
            <div class="mt-4 flex items-center text-orange-200">
              <i class="fas fa-thermometer-three-quarters mr-2"></i>
              <span class="font-semibold">Temperature Range: 300°C - 600°C</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ✅ CTA Section -->
<section class="py-16 bg-gradient-to-r from-orange-500 to-red-600 relative overflow-hidden">
  <!-- Background Animated Elements -->
  <div class="absolute top-0 left-0 w-full h-1 bg-white/30 animate-pulse"></div>
  <div class="absolute bottom-0 left-0 w-full h-1 bg-white/30 animate-pulse"></div>
  
  <div class="container mx-auto px-6 text-center relative z-10">
    <h4 class="text-2xl md:text-3xl font-bold text-white mb-6" data-aos="fade-up">
      Need a Custom Oven Design?
    </h4>
    <p class="text-xl text-white/90 mb-8 max-w-2xl mx-auto" data-aos="fade-up" data-aos-delay="100">
      We provide tailored drying and curing oven solutions based on your production needs and energy efficiency goals.
    </p>
    <a href="contact.php" 
       class="inline-flex items-center bg-white text-orange-600 font-bold px-8 py-4 rounded-full shadow-2xl hover:shadow-3xl transform hover:scale-105 transition-all duration-300 group"
       data-aos="zoom-in">
       <span>Contact Us</span>
       <i class="fas fa-arrow-right ml-3 group-hover:translate-x-1 transition-transform"></i>
    </a>
    
    <!-- Technical Features -->
    <div class="mt-12 grid grid-cols-1 md:grid-cols-3 gap-6 text-white" data-aos="fade-up" data-aos-delay="200">
      <div class="flex items-center justify-center group hover:scale-105 transition-transform">
        <i class="fas fa-temperature-high text-2xl mr-3 group-hover:scale-110 transition-transform"></i>
        <span>Precise Temperature Control</span>
      </div>
      <div class="flex items-center justify-center group hover:scale-105 transition-transform">
        <i class="fas fa-bolt text-2xl mr-3 group-hover:scale-110 transition-transform"></i>
        <span>Energy Efficient Design</span>
      </div>
      <div class="flex items-center justify-center group hover:scale-105 transition-transform">
        <i class="fas fa-cogs text-2xl mr-3 group-hover:scale-110 transition-transform"></i>
        <span>Custom Configurations</span>
      </div>
    </div>
  </div>
</section>

<?php include 'include/footer.php' ?>

<!-- ✅ Init Animations -->
<script>
  // ✅ Initialize AOS
  AOS.init({
    duration: 1000,
    once: true,
    easing: 'ease-in-out'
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
    
    .animate-tilt {
      animation: tilt 10s infinite linear;
    }
    
    .model-card {
      transition: all 0.4s ease;
    }
    
    .model-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 12px 28px rgba(0, 0, 0, 0.2);
    }
    
    .animated-img {
      transition: transform 0.6s ease, box-shadow 0.6s ease;
    }
    
    .animated-img:hover {
      transform: scale(1.05);
      box-shadow: 0 15px 30px rgba(0, 0, 0, 0.25);
    }
  `;

  const styleSheet = document.createElement('style');
  styleSheet.textContent = styles;
  document.head.appendChild(styleSheet);
</script>