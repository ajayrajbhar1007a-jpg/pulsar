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
        E-CONTROL+3 Smart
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
            <span class="font-semibold animate-pulse">E-CONTROL+3 Smart</span>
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
  <div class="absolute -top-20 -right-20 w-40 h-40 bg-red-100 rounded-full animate-pulse opacity-30"></div>
  <div class="absolute -bottom-20 -left-20 w-60 h-60 bg-orange-100 rounded-full animate-pulse opacity-30"></div>
  
  <div class="container mx-auto px-6 relative z-10">
    <div class="flex flex-col lg:flex-row items-center gap-12">
      
      <!-- Left Content -->
      <div class="lg:w-1/2" data-aos="fade-up">
  <h6 class="text-orange-700 font-bold mb-6 text-lg tracking-wide animate-fade-in-right" data-aos="fade-right" data-aos-delay="100">
    E-CONTROL+3 Smart
  </h6>
  
  <h2 class="text-4xl lg:text-5xl font-bold mb-6 text-gray-800 leading-tight animate-text-focus-in" data-aos="zoom-in" data-aos-delay="200">
    ADVANCED CONTROL UNIT
  </h2>
  
  <p class="text-xl text-gray-600 mb-6 font-medium leading-relaxed animate-fade-in-up" data-aos="fade-up" data-aos-delay="300">
    Smart control solutions for efficient powder coating management.Pulsar Coating" most commonly refers to Pulsar Coating Equipments Private Limited, an Indian company that manufactures 
    and supplies paint shop equipment for powder and liquid coating. The term can also refer to conformal coating services offered by a different company, Pulsar Manufacturing, which protects
    electronic circuit boards from environmental factors. An ACU can be an Advanced Control Module used in aircraft to function as a central power distribution hub for the electrical 
    system. It consolidates power for avionics, lighting, and other systems, and provides circuit-level monitoring and control.Data Processing: Processes real-time data from sensors to
    make decisions and adjust system operation accordingly. Protection: Implements safety and protection features, such as current monitoring, overload protection, and circuit protection.
  </p>


        <!-- Key Features Section -->
        <div class="animate-fade-in-up" data-aos="fade-up" data-aos-delay="350">
          <h4 class="text-2xl font-bold text-gray-800 mb-4 flex items-center">
            <span class="w-3 h-3 bg-orange-500 rounded-full mr-3 animate-pulse"></span>
            Key Features
          </h4>
          
          <ul class="grid grid-cols-1 md:grid-cols-2 gap-3 text-gray-700 stagger-list" id="features-list">
            <li class="flex items-center group hover:translate-x-2 transition-transform duration-300 bg-white p-3 rounded-lg shadow-sm hover:shadow-md">
              <span class="text-orange-500 mr-3 group-hover:scale-125 transition-transform">✓</span>
              Automatic start & stop feature
            </li>
            <li class="flex items-center group hover:translate-x-2 transition-transform duration-300 bg-white p-3 rounded-lg shadow-sm hover:shadow-md">
              <span class="text-orange-500 mr-3 group-hover:scale-125 transition-transform">✓</span>
              Temperature observation graphs
            </li>
            <li class="flex items-center group hover:translate-x-2 transition-transform duration-300 bg-white p-3 rounded-lg shadow-sm hover:shadow-md">
              <span class="text-orange-500 mr-3 group-hover:scale-125 transition-transform">✓</span>
              TCP/IP based remote access feature
            </li>
            <li class="flex items-center group hover:translate-x-2 transition-transform duration-300 bg-white p-3 rounded-lg shadow-sm hover:shadow-md">
              <span class="text-orange-500 mr-3 group-hover:scale-125 transition-transform">✓</span>
              Weekly programmable transaction feature
            </li>
            <li class="flex items-center group hover:translate-x-2 transition-transform duration-300 bg-white p-3 rounded-lg shadow-sm hover:shadow-md">
              <span class="text-orange-500 mr-3 group-hover:scale-125 transition-transform">✓</span>
              Recording of equipment and working hours
            </li>
            <li class="flex items-center group hover:translate-x-2 transition-transform duration-300 bg-white p-3 rounded-lg shadow-sm hover:shadow-md">
              <span class="text-orange-500 mr-3 group-hover:scale-125 transition-transform">✓</span>
              Password-protected usage
            </li>
            <li class="flex items-center group hover:translate-x-2 transition-transform duration-300 bg-white p-3 rounded-lg shadow-sm hover:shadow-md">
              <span class="text-orange-500 mr-3 group-hover:scale-125 transition-transform">✓</span>
              Smart protection applications for heating systems
            </li>
            <li class="flex items-center group hover:translate-x-2 transition-transform duration-300 bg-white p-3 rounded-lg shadow-sm hover:shadow-md">
              <span class="text-orange-500 mr-3 group-hover:scale-125 transition-transform">✓</span>
              Flexibility for special scenario applications
            </li>
          </ul>
        </div>
      </div>

      <!-- Right Image Section - CORRECTED -->
     <!-- Right Image Section - CORRECTED -->
<div class="lg:w-1/2 flex flex-col justify-center items-center gap-12" data-aos="zoom-in" data-aos-delay="400">
  
 <!-- First Image Container -->
<div class="relative group w-full max-w-3xl">
  <div class="absolute -inset-8 bg-gradient-to-r from-orange-400 to-red-500 rounded-3xl blur-3xl opacity-30 group-hover:opacity-50 transition duration-1000 group-hover:duration-200 animate-tilt"></div>
  <div class="relative bg-white p-6 rounded-3xl shadow-2xl transform transition-all duration-500 group-hover:scale-105 hover:shadow-2xl w-full h-full min-h-[350px] flex items-center justify-center">
    <img src="assest/img/econtrol/E-CONTROL+3-01_result.webp" alt="E-CONTROL+3 Smart" 
         class="w-full max-w-md h-auto object-contain transform transition-all duration-700 group-hover:scale-110"
         style="filter: drop-shadow(0 15px 30px rgba(0,0,0,0.3));">
  </div>
</div>

<!-- Second Image Container -->
<div class="relative group w-full max-w-3xl">
  <div class="absolute -inset-8 bg-gradient-to-r from-orange-400 to-red-500 rounded-3xl blur-3xl opacity-30 group-hover:opacity-50 transition duration-1000 group-hover:duration-200 animate-tilt"></div>
  <div class="relative bg-white p-6 rounded-3xl shadow-2xl transform transition-all duration-500 group-hover:scale-105 hover:shadow-2xl w-full h-full min-h-[350px] flex items-center justify-center">
    <img src="assest/img/ecoat/E-COAT+3-MASTER.webp" alt="E-COAT+3 Master" 
         class="w-full max-w-md h-auto object-contain transform transition-all duration-700 group-hover:scale-110"
         style="filter: drop-shadow(0 15px 30px rgba(0,0,0,0.3));">
  </div>
</div>
  
</section>

<!-- Device Cabinet Models -->
<section class="py-16 bg-gradient-to-br from-blue-50 to-indigo-50 relative overflow-hidden">
  <!-- Background Animated Elements -->
  <div class="absolute -top-10 -left-10 w-32 h-32 bg-blue-200 rounded-full animate-pulse opacity-20"></div>
  <div class="absolute -bottom-10 -right-10 w-40 h-40 bg-indigo-200 rounded-full animate-pulse opacity-20"></div>
  
  <div class="container mx-auto px-6 relative z-10">
    <h2 class="text-4xl font-bold text-center mb-12 text-gray-800 animate-fade-in-up" data-aos="fade-up">
      Device Cabinet Models
    </h2>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
      
      <!-- Model 10C -->
      <div class="group" data-aos="fade-right" data-aos-delay="200">
        <div class="bg-white rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-500 h-full transform hover:-translate-y-2 border border-gray-100 overflow-hidden">
          <div class="p-8">
            <div class="flex items-center mb-4">
              <div class="w-12 h-12 bg-gradient-to-r from-orange-500 to-red-500 rounded-lg flex items-center justify-center text-white font-bold text-lg mr-4 group-hover:scale-110 transition-transform">
                10C
              </div>
              <div>
                <h4 class="text-2xl font-bold text-gray-800">E-CONTROL+3 10C</h4>
                <p class="text-gray-500 font-medium">DEVICE CABINET W/10 SLOTS</p>
              </div>
            </div>
            <p class="text-gray-700 leading-relaxed">
              E-GUN+3 Series Powder Coating Guns convert the signals sent from the control unit 
              into static electrical energy and provide the unit with the necessary feedback signals. 
              Various products with high precision and efficiency can be covered thanks to different nozzle types.
            </p>
            <div class="mt-6 flex items-center text-orange-500 font-semibold group-hover:translate-x-2 transition-transform">
              <span>Learn More</span>
              <i class="fas fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform"></i>
            </div>
          </div>
        </div>
      </div>

      <!-- Model 15C -->
      <div class="group" data-aos="fade-left" data-aos-delay="200">
        <div class="bg-white rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-500 h-full transform hover:-translate-y-2 border border-gray-100 overflow-hidden">
          <div class="p-8">
            <div class="flex items-center mb-4">
              <div class="w-12 h-12 bg-gradient-to-r from-orange-500 to-red-500 rounded-lg flex items-center justify-center text-white font-bold text-lg mr-4 group-hover:scale-110 transition-transform">
                15C
              </div>
              <div>
                <h4 class="text-2xl font-bold text-gray-800">E-CONTROL+3 15C</h4>
                <p class="text-gray-500 font-medium">DEVICE CABINET W/15 SLOTS</p>
              </div>
            </div>
            <p class="text-gray-700 leading-relaxed">
              E-GUN+3 Series Powder Coating Guns convert the signals sent from the control unit 
              into static electrical energy and provide the unit with the necessary feedback signals. 
              Various products with high precision and efficiency can be covered thanks to different nozzle types.
            </p>
            <div class="mt-6 flex items-center text-orange-500 font-semibold group-hover:translate-x-2 transition-transform">
              <span>Learn More</span>
              <i class="fas fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform"></i>
            </div>
          </div>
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