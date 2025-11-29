<?php include 'include/header.php'; ?>

<!-- ✅ Add in <head> -->
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>

<!-- Hero Section for Powder Coating Booths -->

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
        Powder Coating Application Booths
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
            <span class="font-semibold animate-pulse">Powder Coating Booths</span>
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

<!-- Content Section -->
<section class="py-16 bg-gradient-to-br from-gray-50 to-white relative overflow-hidden">
  <!-- Background Animated Elements -->
  <div class="absolute -top-20 -right-20 w-40 h-40 bg-blue-100 rounded-full animate-pulse opacity-30"></div>
  <div class="absolute -bottom-20 -left-20 w-60 h-60 bg-indigo-100 rounded-full animate-pulse opacity-30"></div>
  
  <div class="container mx-auto px-6 relative z-10">
    <div class="flex flex-col lg:flex-row items-center gap-12">
      
      <!-- Left Content -->
      <div class="lg:w-1/2" data-aos="fade-up">
        <h6 class="text-blue-600 font-bold mb-4 text-lg tracking-wide animate-fade-in-right" data-aos="fade-right" data-aos-delay="100">
          Application Booths
        </h6>
        
        <h2 class="text-4xl lg:text-5xl font-bold mb-6 text-gray-800 leading-tight animate-text-focus-in" data-aos="zoom-in" data-aos-delay="200">
          Efficient, Safe & High-Quality Powder Coating
        </h2>
        
        <p class="text-xl text-gray-600 mb-6 font-medium leading-relaxed animate-fade-in-up" data-aos="fade-up" data-aos-delay="300">
          ELECTRON Powder Coating Booths are designed for health protection, efficiency, and top-level coating quality with easy maintenance.
        </p>

        <!-- Models Section -->
        <div class="mb-8 animate-fade-in-up" data-aos="fade-up" data-aos-delay="400">
          <h4 class="text-2xl font-bold text-gray-800 mb-4 flex items-center">
            <span class="w-3 h-3 bg-blue-500 rounded-full mr-3 animate-pulse"></span>
            Models
          </h4>
          
          <ul class="space-y-4 text-gray-700 stagger-list" id="models-list">
            <li class="flex items-start group hover:translate-x-2 transition-transform duration-300 bg-white p-4 rounded-xl shadow-sm hover:shadow-md">
              <span class="text-blue-500 mr-3 mt-1 group-hover:scale-125 transition-transform">🏭</span>
              <span><strong class="text-blue-600">Cyclone or Filter Type:</strong> Designed for effective powder retention and easy maintenance.</span>
            </li>
            <li class="flex items-start group hover:translate-x-2 transition-transform duration-300 bg-white p-4 rounded-xl shadow-sm hover:shadow-md">
              <span class="text-blue-500 mr-3 mt-1 group-hover:scale-125 transition-transform">🔄</span>
              <span><strong class="text-blue-600">Plastic Body, Floor Blown Quick Color Change Booth:</strong> Easy to clean and ideal for quick color changes.</span>
            </li>
            <li class="flex items-start group hover:translate-x-2 transition-transform duration-300 bg-white p-4 rounded-xl shadow-sm hover:shadow-md">
              <span class="text-blue-500 mr-3 mt-1 group-hover:scale-125 transition-transform">⚙️</span>
              <span><strong class="text-blue-600">Metal Body Type:</strong> Durable and long-lasting use.</span>
            </li>
            <li class="flex items-start group hover:translate-x-2 transition-transform duration-300 bg-white p-4 rounded-xl shadow-sm hover:shadow-md">
              <span class="text-blue-500 mr-3 mt-1 group-hover:scale-125 transition-transform">📦</span>
              <span><strong class="text-blue-600">Conveyor Pass or Closed Type:</strong> Suitable for continuous production lines.</span>
            </li>
            <li class="flex items-start group hover:translate-x-2 transition-transform duration-300 bg-white p-4 rounded-xl shadow-sm hover:shadow-md">
              <span class="text-blue-500 mr-3 mt-1 group-hover:scale-125 transition-transform">🔄</span>
              <span><strong class="text-blue-600">Movable Platform or Fixed Type:</strong> Flexible for different coating processes.</span>
            </li>
          </ul>
        </div>

        <!-- Key Features Section -->
        <div class="animate-fade-in-up" data-aos="fade-up" data-aos-delay="500">
          <h4 class="text-2xl font-bold text-gray-800 mb-4 flex items-center">
            <span class="w-3 h-3 bg-blue-500 rounded-full mr-3 animate-pulse"></span>
            Key Features
          </h4>
          
          <ul class="grid grid-cols-1 md:grid-cols-2 gap-3 text-gray-700 stagger-list" id="features-list">
            <li class="flex items-center group hover:translate-x-2 transition-transform duration-300 bg-blue-50 p-3 rounded-lg">
              <span class="text-blue-500 mr-3 group-hover:scale-125 transition-transform">⚡</span>
              Maximum Energy Saving with advanced insulation
            </li>
            <li class="flex items-center group hover:translate-x-2 transition-transform duration-300 bg-blue-50 p-3 rounded-lg">
              <span class="text-blue-500 mr-3 group-hover:scale-125 transition-transform">🌍</span>
              Emission levels compliant with CE Standards
            </li>
            <li class="flex items-center group hover:translate-x-2 transition-transform duration-300 bg-blue-50 p-3 rounded-lg">
              <span class="text-blue-500 mr-3 group-hover:scale-125 transition-transform">🎨</span>
              Fast Color Change with easy cleaning structures
            </li>
            <li class="flex items-center group hover:translate-x-2 transition-transform duration-300 bg-blue-50 p-3 rounded-lg">
              <span class="text-blue-500 mr-3 group-hover:scale-125 transition-transform">📊</span>
              High Powder Retention for efficiency and quality
            </li>
            <li class="flex items-center group hover:translate-x-2 transition-transform duration-300 bg-blue-50 p-3 rounded-lg">
              <span class="text-blue-500 mr-3 group-hover:scale-125 transition-transform">🔇</span>
              Sound Insulation for a comfortable work environment
            </li>
          </ul>
        </div>
      </div>

      <!-- Right Image -->
      <div class="lg:w-1/2 flex flex-col justify-center items-center gap-6" data-aos="zoom-in" data-aos-delay="400">
  
  <!-- Wrapper (Images one below another) -->
<div class="flex flex-col items-center gap-14 py-12">

  <!-- First Image -->
  <div class="relative group w-full max-w-3xl">
    <div class="absolute -inset-5 bg-gradient-to-r from-blue-400 to-indigo-500 
        rounded-2xl blur-xl opacity-30 group-hover:opacity-50 transition 
        duration-1000 group-hover:duration-200 animate-tilt"></div>

    <div class="relative bg-white p-8 rounded-2xl shadow-2xl transform 
        transition-all duration-500 group-hover:scale-105 hover:shadow-2xl 
        min-h-[450px] flex items-center justify-center">

      <img src="assest/img/coatingsystem/POWDER COATING APPLICATION BOOTHS.webp" 
           alt="Powder Coating Booth"
           class="w-full h-auto max-h-[350px] object-contain transform transition-all 
           duration-700 group-hover:scale-110 group-hover:rotate-1 animated-img"
           style="filter: drop-shadow(0 20px 40px rgba(0,0,0,0.2));">
    </div>
  </div>

  <!-- Second Image -->
  <div class="relative group w-full max-w-3xl">
    <div class="absolute -inset-5 bg-gradient-to-r from-blue-400 to-indigo-500 
        rounded-2xl blur-xl opacity-30 group-hover:opacity-50 transition 
        duration-1000 group-hover:duration-200 animate-tilt"></div>

    <div class="relative bg-white p-8 rounded-2xl shadow-2xl transform 
        transition-all duration-500 group-hover:scale-105 hover:shadow-2xl 
        min-h-[450px] flex items-center justify-center">

      <img src="assest/img/ecoat/E-COAT+3-MASTER.webp" 
           alt="E-COAT+3 Master"
           class="w-full h-auto max-h-[350px] object-contain transform transition-all 
           duration-700 group-hover:scale-110 group-hover:rotate-1 animated-img"
           style="filter: drop-shadow(0 20px 40px rgba(0,0,0,0.2));">
    </div>
  </div>

</div>

    </div>
  </div>
</section>

<!-- Additional Features Section -->
<section class="py-16 bg-gradient-to-r from-blue-500 to-indigo-600 relative overflow-hidden">
  <!-- Background Animated Elements -->
  <div class="absolute top-0 left-0 w-full h-1 bg-white/30 animate-pulse"></div>
  <div class="absolute bottom-0 left-0 w-full h-1 bg-white/30 animate-pulse"></div>
  
  <div class="container mx-auto px-6 relative z-10">
    <h3 class="text-3xl font-bold text-center mb-12 text-white" data-aos="fade-up">
      Why Choose Our Powder Coating Booths?
    </h3>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
      <div class="text-center group" data-aos="zoom-in" data-aos-delay="100">
        <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 hover:bg-white/20 transition-all duration-300 transform hover:-translate-y-2">
          <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center text-blue-600 text-2xl mx-auto mb-4 group-hover:scale-110 transition-transform">
            <i class="fas fa-shield-alt"></i>
          </div>
          <h4 class="text-xl font-bold text-white mb-3">Health & Safety</h4>
          <p class="text-blue-100">Designed for operator protection and comfortable working environment</p>
        </div>
      </div>
      
      <div class="text-center group" data-aos="zoom-in" data-aos-delay="200">
        <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 hover:bg-white/20 transition-all duration-300 transform hover:-translate-y-2">
          <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center text-blue-600 text-2xl mx-auto mb-4 group-hover:scale-110 transition-transform">
            <i class="fas fa-bolt"></i>
          </div>
          <h4 class="text-xl font-bold text-white mb-3">Energy Efficient</h4>
          <p class="text-blue-100">Advanced insulation and optimized airflow for maximum energy savings</p>
        </div>
      </div>
      
      <div class="text-center group" data-aos="zoom-in" data-aos-delay="300">
        <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 hover:bg-white/20 transition-all duration-300 transform hover:-translate-y-2">
          <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center text-blue-600 text-2xl mx-auto mb-4 group-hover:scale-110 transition-transform">
            <i class="fas fa-tachometer-alt"></i>
          </div>
          <h4 class="text-xl font-bold text-white mb-3">High Performance</h4>
          <p class="text-blue-100">Superior powder retention and consistent coating quality</p>
        </div>
      </div>
    </div>
  </div>
</section>

<?php include 'include/footer.php'; ?>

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