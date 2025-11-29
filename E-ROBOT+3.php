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
        E-ROBOT+3 Series
      </h1>
      
      <p class="text-xl text-white/80 mb-4 animate-fade-in-up" data-aos="fade-up">
        Vertical, Horizontal & 3D Reciprocators
      </p>

      <!-- Animated Breadcrumb -->
      <nav class="flex justify-center animate-slide-in-bck-center">
        <ol class="flex items-center space-x-2 text-sm md:text-base bg-white/10 backdrop-blur-sm rounded-full px-4 py-2">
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
            <span class="font-semibold animate-pulse">E-ROBOT+3 Series</span>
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

<!-- ✅ Product Intro -->
<section class="py-16 bg-gradient-to-br from-gray-50 to-white relative overflow-hidden">
  <!-- Background Animated Elements -->
  <div class="absolute -top-20 -right-20 w-40 h-40 bg-red-100 rounded-full animate-pulse opacity-30"></div>
  <div class="absolute -bottom-20 -left-20 w-60 h-60 bg-orange-100 rounded-full animate-pulse opacity-30"></div>
  
  <div class="container mx-auto px-6 relative z-10">
    <div class="flex flex-col lg:flex-row items-center gap-12">
      <div class="lg:w-1/2" data-aos="fade-right">
        <h6 class="text-orange-500 font-bold mb-4 text-lg tracking-wide">E-ROBOT+3 Z-X Series</h6>
        <h2 class="text-4xl lg:text-5xl font-bold mb-6 text-gray-800 leading-tight">
          VERTICAL AND HORIZONTAL RECIPROCATOR
        </h2>
        <p class="text-xl text-gray-600 font-medium leading-relaxed">
          Achieve perfect surfaces with high precision and smooth operations.A vertical reciprocator is an 
          electromechanical device that moves spray guns up and down in a straight reciprocating motion for coating tall, irregular, or dynamically moving objects.A reciprocator is an automated mechanical device used in industrial finishing systems to move spray guns in a controlled, repetitive motion.
        </p>
      </div>
      
      
      <div class="lg:w-1/2 flex justify-center" data-aos="fade-left">
        <div class="relative group">
          <div class="absolute -inset-4 bg-gradient-to-r from-orange-400 to-red-500 rounded-2xl blur-lg opacity-30 group-hover:opacity-50 transition duration-1000 group-hover:duration-200 animate-tilt"></div>
          <div class="relative bg-white p-8 rounded-2xl shadow-2xl transform transition-all duration-500 group-hover:scale-105 hover:shadow-2xl">
            <img src="assest/img/erobot/UrunlerToplu-v2-2_result.webp" alt="E-ROBOT+3 Z-X" 
                 class="w-full h-auto max-h-96 object-contain transform transition-all duration-700 group-hover:scale-110 group-hover:rotate-1 animated-img"
                 style="filter: drop-shadow(0 20px 30px rgba(0,0,0,0.15));">
          </div>
        </div>
      </div>
    </div>
  </div>
  
  
</section>

<!-- ✅ Z Model -->
<section class="py-16 bg-white relative overflow-hidden">
  <!-- Background Pattern -->
  <div class="absolute top-10 right-10 w-32 h-32 bg-blue-50 rounded-full opacity-20"></div>
  <div class="absolute bottom-10 left-10 w-24 h-24 bg-orange-50 rounded-full opacity-20"></div>
  
  <div class="container mx-auto px-6 relative z-10">
    <div class="flex flex-col lg:flex-row items-center gap-12">
      <div class="lg:w-1/2 order-2 lg:order-1" data-aos="fade-right">
        <h3 class="text-3xl font-bold text-gray-800 mb-4">E-ROBOT+3 Z</h3>
        <p class="text-gray-700 leading-relaxed mb-6">
          A vertical axis coating robot designed for automatic guns. It ensures 
          high-efficiency painting with precise vertical movement, smart mechanism, 
          and long-lasting timing belt design.
        </p>
        
        <h5 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
          <span class="w-3 h-3 bg-blue-500 rounded-full mr-3 animate-pulse"></span>
          Features
        </h5>
        
        <ul class="grid grid-cols-1 md:grid-cols-2 gap-3 text-gray-700 stagger-list">
          <li class="flex items-center group hover:translate-x-2 transition-transform duration-300 bg-blue-50 p-3 rounded-lg">
            <span class="text-blue-500 mr-3 group-hover:scale-125 transition-transform">✓</span>
            Reliable and precise motion control
          </li>
          <li class="flex items-center group hover:translate-x-2 transition-transform duration-300 bg-blue-50 p-3 rounded-lg">
            <span class="text-blue-500 mr-3 group-hover:scale-125 transition-transform">✓</span>
            Stroke lengths 1200–2700 mm
          </li>
          <li class="flex items-center group hover:translate-x-2 transition-transform duration-300 bg-blue-50 p-3 rounded-lg">
            <span class="text-blue-500 mr-3 group-hover:scale-125 transition-transform">✓</span>
            Oscillation & Position operating modes
          </li>
          <li class="flex items-center group hover:translate-x-2 transition-transform duration-300 bg-blue-50 p-3 rounded-lg">
            <span class="text-blue-500 mr-3 group-hover:scale-125 transition-transform">✓</span>
            User-friendly remote adjustment
          </li>
          <li class="flex items-center group hover:translate-x-2 transition-transform duration-300 bg-blue-50 p-3 rounded-lg">
            <span class="text-blue-500 mr-3 group-hover:scale-125 transition-transform">✓</span>
            Homogeneous painting with smooth motion
          </li>
          <li class="flex items-center group hover:translate-x-2 transition-transform duration-300 bg-blue-50 p-3 rounded-lg">
            <span class="text-blue-500 mr-3 group-hover:scale-125 transition-transform">✓</span>
            Perfect balance with counterweight
          </li>
          <li class="flex items-center group hover:translate-x-2 transition-transform duration-300 bg-blue-50 p-3 rounded-lg">
            <span class="text-blue-500 mr-3 group-hover:scale-125 transition-transform">✓</span>
            E-SENSE+3 compatibility
          </li>
          <li class="flex items-center group hover:translate-x-2 transition-transform duration-300 bg-blue-50 p-3 rounded-lg">
            <span class="text-blue-500 mr-3 group-hover:scale-125 transition-transform">✓</span>
            Load capacity up to 50 kg
          </li>
        </ul>
      </div>
      
      <div class="lg:w-1/2 order-1 lg:order-2 flex justify-center" data-aos="zoom-in">
        <div class="relative group">
          <div class="absolute -inset-4 bg-gradient-to-r from-blue-400 to-indigo-500 rounded-2xl blur-lg opacity-30 group-hover:opacity-50 transition duration-1000"></div>
          <div class="relative bg-white p-6 rounded-2xl shadow-xl transform transition-all duration-500 group-hover:scale-105">
            <img src="assest\img\egun\E-GUN+3.png" alt="E-ROBOT+3 Z"
                 class="w-full h-auto max-h-96 object-contain transform transition-all duration-700 group-hover:scale-110 animated-img">
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ✅ X Model -->

<section class="py-16 bg-gradient-to-br from-orange-50 to-red-50 relative overflow-hidden">
  <!-- Background Pattern -->
  <div class="absolute top-10 left-10 w-28 h-28 bg-orange-100 rounded-full opacity-20"></div>
  <div class="absolute bottom-10 right-10 w-36 h-36 bg-red-100 rounded-full opacity-20"></div>
  
  <div class="container mx-auto px-6 relative z-10">
    <div class="flex flex-col lg:flex-row items-center gap-12">
      <div class="lg:w-1/2 flex justify-center" data-aos="zoom-in">
        <div class="relative group">
          <div class="absolute -inset-4 bg-gradient-to-r from-orange-400 to-red-500 rounded-2xl blur-lg opacity-30 group-hover:opacity-50 transition duration-1000"></div>
          <div class="relative bg-white p-6 rounded-2xl shadow-xl transform transition-all duration-500 group-hover:scale-105">
            <img src="assest\img\econtrol\E-CONTROL+3-01_result (1).webp" alt="E-ROBOT+3 X"
                 class="w-full h-auto max-h-96 object-contain transform transition-all duration-700 group-hover:scale-110 animated-img">
          </div>
        </div>
      </div>
      
      <div class="lg:w-1/2" data-aos="fade-left">
        <h3 class="text-3xl font-bold text-gray-800 mb-4">E-ROBOT+3 X</h3>
        <p class="text-gray-700 leading-relaxed mb-6">
          A horizontal axis coating robot built for precise forward/backward 
          movements with excellent durability and easy maintenance.
        </p>
        
        <h5 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
          <span class="w-3 h-3 bg-orange-500 rounded-full mr-3 animate-pulse"></span>
          Features
        </h5>
        
        <ul class="grid grid-cols-1 md:grid-cols-2 gap-3 text-gray-700 stagger-list">
          <li class="flex items-center group hover:translate-x-2 transition-transform duration-300 bg-orange-50 p-3 rounded-lg">
            <span class="text-orange-500 mr-3 group-hover:scale-125 transition-transform">✓</span>
            Reliable and precise motion control
          </li>
          <li class="flex items-center group hover:translate-x-2 transition-transform duration-300 bg-orange-50 p-3 rounded-lg">
            <span class="text-orange-500 mr-3 group-hover:scale-125 transition-transform">✓</span>
            Stroke lengths 1000–1500 mm
          </li>
          <li class="flex items-center group hover:translate-x-2 transition-transform duration-300 bg-orange-50 p-3 rounded-lg">
            <span class="text-orange-500 mr-3 group-hover:scale-125 transition-transform">✓</span>
            Oscillation & Position operating modes
          </li>
          <li class="flex items-center group hover:translate-x-2 transition-transform duration-300 bg-orange-50 p-3 rounded-lg">
            <span class="text-orange-500 mr-3 group-hover:scale-125 transition-transform">✓</span>
            User-friendly remote adjustment
          </li>
          <li class="flex items-center group hover:translate-x-2 transition-transform duration-300 bg-orange-50 p-3 rounded-lg">
            <span class="text-orange-500 mr-3 group-hover:scale-125 transition-transform">✓</span>
            Homogeneous painting with smooth motion
          </li>
          <li class="flex items-center group hover:translate-x-2 transition-transform duration-300 bg-orange-50 p-3 rounded-lg">
            <span class="text-orange-500 mr-3 group-hover:scale-125 transition-transform">✓</span>
            Perfect balance with counterweight
          </li>
          <li class="flex items-center group hover:translate-x-2 transition-transform duration-300 bg-orange-50 p-3 rounded-lg">
            <span class="text-orange-500 mr-3 group-hover:scale-125 transition-transform">✓</span>
            E-SENSE+3 compatibility
          </li>
          <li class="flex items-center group hover:translate-x-2 transition-transform duration-300 bg-orange-50 p-3 rounded-lg">
            <span class="text-orange-500 mr-3 group-hover:scale-125 transition-transform">✓</span>
            Load capacity up to 50 kg
          </li>
        </ul>
      </div>
    </div>
  </div>
</section>


<!-- ✅ 3D Model -->
<section class="py-16 bg-white relative overflow-hidden">
  <!-- Background Pattern -->
  <div class="absolute top-10 right-10 w-32 h-32 bg-purple-50 rounded-full opacity-20"></div>
  <div class="absolute bottom-10 left-10 w-24 h-24 bg-indigo-50 rounded-full opacity-20"></div>
  
  <div class="container mx-auto px-6 relative z-10">
    <div class="flex flex-col lg:flex-row items-center gap-12">
      <div class="lg:w-1/2 order-2 lg:order-1" data-aos="fade-right">
        <h3 class="text-3xl font-bold text-gray-800 mb-4">E-ROBOT+3 3D</h3>
        <p class="text-gray-700 leading-relaxed mb-6">
          A vertical axis robot with integrated contour detection for 
          independent gun systems, ideal for complex part geometries.
        </p>
        
        <h5 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
          <span class="w-3 h-3 bg-purple-500 rounded-full mr-3 animate-pulse"></span>
          Features
        </h5>
        
        <ul class="space-y-3 text-gray-700 stagger-list">
          <li class="flex items-center group hover:translate-x-2 transition-transform duration-300 bg-purple-50 p-3 rounded-lg">
            <span class="text-purple-500 mr-3 group-hover:scale-125 transition-transform">✓</span>
            Advanced smooth inner surface design
          </li>
          <li class="flex items-center group hover:translate-x-2 transition-transform duration-300 bg-purple-50 p-3 rounded-lg">
            <span class="text-purple-500 mr-3 group-hover:scale-125 transition-transform">✓</span>
            E-AXIS+3 compatibility (up to 8 guns)
          </li>
          <li class="flex items-center group hover:translate-x-2 transition-transform duration-300 bg-purple-50 p-3 rounded-lg">
            <span class="text-purple-500 mr-3 group-hover:scale-125 transition-transform">✓</span>
            Quiet cog belt system
          </li>
          <li class="flex items-center group hover:translate-x-2 transition-transform duration-300 bg-purple-50 p-3 rounded-lg">
            <span class="text-purple-500 mr-3 group-hover:scale-125 transition-transform">✓</span>
            Effective in long & short strokes
          </li>
          <li class="flex items-center group hover:translate-x-2 transition-transform duration-300 bg-purple-50 p-3 rounded-lg">
            <span class="text-purple-500 mr-3 group-hover:scale-125 transition-transform">✓</span>
            Optimized for complex geometries
          </li>
          <li class="flex items-center group hover:translate-x-2 transition-transform duration-300 bg-purple-50 p-3 rounded-lg">
            <span class="text-purple-500 mr-3 group-hover:scale-125 transition-transform">✓</span>
            Slim space-saving design
          </li>
          <li class="flex items-center group hover:translate-x-2 transition-transform duration-300 bg-purple-50 p-3 rounded-lg">
            <span class="text-purple-500 mr-3 group-hover:scale-125 transition-transform">✓</span>
            130 mm gun spacing for optimal coverage
          </li>
          <li class="flex items-center group hover:translate-x-2 transition-transform duration-300 bg-purple-50 p-3 rounded-lg">
            <span class="text-purple-500 mr-3 group-hover:scale-125 transition-transform">✓</span>
            Integrated communication technology
          </li>
          <li class="flex items-center group hover:translate-x-2 transition-transform duration-300 bg-purple-50 p-3 rounded-lg">
            <span class="text-purple-500 mr-3 group-hover:scale-125 transition-transform">✓</span>
            Payload capacity up to 14 kg per axis
          </li>
        </ul>
      </div>
      
      <div class="lg:w-1/2 order-1 lg:order-2 flex justify-center" data-aos="zoom-in">
        <div class="relative group">
          <div class="absolute -inset-4 bg-gradient-to-r from-purple-400 to-indigo-500 rounded-2xl blur-lg opacity-30 group-hover:opacity-50 transition duration-1000"></div>
          <div class="relative bg-white p-6 rounded-2xl shadow-xl transform transition-all duration-500 group-hover:scale-105">
            <img src="assest/img/erobot/UrunlerToplu-v2-1_result.webp" alt="E-ROBOT+3 3D"
                 class="w-full h-auto max-h-96 object-contain transform transition-all duration-700 group-hover:scale-110 animated-img">
          </div>
        </div>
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

  // ✅ Stagger effect for list items
  document.addEventListener("DOMContentLoaded", () => {
    const observer = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.querySelectorAll("li").forEach((li, i) => {
            setTimeout(() => li.classList.add("show"), i * 150);
          });
        }
      });
    }, { threshold: 0.2 });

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