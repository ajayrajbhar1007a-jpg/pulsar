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
        CATAPHORESIS SYSTEMS
      </h1>
      
      <p class="text-xl text-white/80 mb-4 animate-fade-in-up" data-aos="fade-up">
        High Corrosion Resistance & Primer Coating Solutions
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
            <span class="font-semibold animate-pulse">CATAPHORESIS SYSTEMS</span>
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

<!-- ✅ Intro Section -->
<section class="py-16 bg-gradient-to-br from-green-50 to-emerald-50 relative overflow-hidden">
  <!-- Background Animated Elements -->
  <div class="absolute -top-20 -right-20 w-40 h-40 bg-green-200 rounded-full animate-pulse opacity-30"></div>
  <div class="absolute -bottom-20 -left-20 w-60 h-60 bg-emerald-200 rounded-full animate-pulse opacity-30"></div>
  
  <div class="container mx-auto px-6 relative z-10">
    <div class="flex flex-col lg:flex-row items-center gap-12">
      <div class="lg:w-1/2" data-aos="fade-right">
        <h6 class="text-green-600 font-bold mb-4 text-lg tracking-wide">Special Coating Method</h6>
        <h2 class="text-4xl lg:text-5xl font-bold mb-6 text-gray-800 leading-tight">
          High Durability & Long-Lasting Protection
        </h2>
        <p class="text-lg text-gray-700 leading-relaxed">
          Cataphoresis Systems are widely used in automotive and heavy machinery industries, 
          applied as a primer before powder or wet paint. The process relies on 
          electrical potential difference for strong adhesion.
        </p>
      </div>
      <div class="lg:w-1/2 flex justify-center" data-aos="fade-left">
        <div class="relative group">
          <div class="absolute -inset-4 bg-gradient-to-r from-green-400 to-emerald-500 rounded-2xl blur-lg opacity-30 group-hover:opacity-50 transition duration-1000 group-hover:duration-200 animate-tilt"></div>
          <div class="relative bg-white p-8 rounded-2xl shadow-2xl transform transition-all duration-500 group-hover:scale-105 hover:shadow-2xl">
            <img src="assest/img/coatingsystem/CATAPHORESIS-SYSTEMS.webp" alt="Cataphoresis Systems" 
                 class="w-full h-auto max-h-96 object-contain transform transition-all duration-700 group-hover:scale-110 group-hover:rotate-1 animated-img"
                 style="filter: drop-shadow(0 20px 30px rgba(0,0,0,0.15));">
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ✅ Process Explanation -->
<section class="py-16 bg-white relative overflow-hidden">
  <!-- Background Pattern -->
  <div class="absolute top-10 right-10 w-32 h-32 bg-blue-50 rounded-full opacity-20"></div>
  <div class="absolute bottom-10 left-10 w-28 h-28 bg-cyan-50 rounded-full opacity-20"></div>
  
  <div class="container mx-auto px-6 relative z-10">
    <div class="flex flex-col lg:flex-row items-center gap-12">
      <div class="lg:w-1/2 order-2 lg:order-1" data-aos="fade-right">
        <h3 class="text-3xl font-bold text-gray-800 mb-6">How It Works</h3>
        <div class="space-y-4 text-gray-700 leading-relaxed">
          <p>
            The process begins with cleaning surfaces of dirt, oils, and oxides. 
            Materials are then immersed in an electrically charged cataphoresis bath 
            where the electrical potential difference attracts paint particles, 
            creating a strong and uniform bond on the surface.
          </p>
          <div class="bg-blue-50 p-4 rounded-xl border-l-4 border-blue-500">
            <h5 class="font-bold text-blue-700 mb-2">Electrical Potential Difference</h5>
            <p class="text-blue-600">Creates strong adhesion through controlled electrical charge distribution.</p>
          </div>
        </div>
      </div>
      
      <div class="lg:w-1/2 order-1 lg:order-2 flex justify-center" data-aos="zoom-in">
        <div class="relative group">
          <div class="absolute -inset-4 bg-gradient-to-r from-blue-400 to-cyan-500 rounded-2xl blur-lg opacity-30 group-hover:opacity-50 transition duration-1000"></div>
          <div class="relative bg-white p-6 rounded-2xl shadow-xl transform transition-all duration-500 group-hover:scale-105">
            <img src="assest\img\efeed\E-FEED+3-PM1.webp" alt="Cataphoresis Process"
                 class="w-full h-auto max-h-96 object-contain transform transition-all duration-700 group-hover:scale-110 animated-img">
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ✅ Features Section -->
<section class="py-16 bg-gradient-to-br from-green-50 to-emerald-50 relative overflow-hidden">
  <!-- Background Pattern -->
  <div class="absolute top-10 left-10 w-28 h-28 bg-green-100 rounded-full opacity-20"></div>
  <div class="absolute bottom-10 right-10 w-36 h-36 bg-emerald-100 rounded-full opacity-20"></div>
  
  <div class="container mx-auto px-6 relative z-10">
    <h3 class="text-3xl font-bold text-center mb-12 text-gray-800" data-aos="fade-up">
      Key Features
    </h3>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
      <!-- Homogeneous Surface Distribution -->
      <div class="group" data-aos="fade-right">
        <div class="bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 h-full transform hover:-translate-y-2 border border-green-100 overflow-hidden">
          <div class="p-6">
            <div class="flex items-center mb-4">
              <div class="w-12 h-12 bg-gradient-to-r from-green-500 to-emerald-600 rounded-lg flex items-center justify-center text-white text-xl mr-4 group-hover:scale-110 transition-transform">
                <i class="fas fa-wave-square"></i>
              </div>
              <h5 class="text-xl font-bold text-gray-800">Homogeneous Surface Distribution</h5>
            </div>
            <p class="text-gray-600">Electrical charge ensures paint spreads equally across the metal surface.</p>
          </div>
        </div>
      </div>

      <!-- High Transfer Efficiency -->
      <div class="group" data-aos="fade-left">
        <div class="bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 h-full transform hover:-translate-y-2 border border-green-100 overflow-hidden">
          <div class="p-6">
            <div class="flex items-center mb-4">
              <div class="w-12 h-12 bg-gradient-to-r from-green-500 to-emerald-600 rounded-lg flex items-center justify-center text-white text-xl mr-4 group-hover:scale-110 transition-transform">
                <i class="fas fa-chart-line"></i>
              </div>
              <h5 class="text-xl font-bold text-gray-800">High Transfer Efficiency</h5>
            </div>
            <p class="text-gray-600">Minimizes paint waste and maximizes coating material usage.</p>
          </div>
        </div>
      </div>

      <!-- High Energy Efficiency -->
      <div class="group" data-aos="fade-right">
        <div class="bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 h-full transform hover:-translate-y-2 border border-green-100 overflow-hidden">
          <div class="p-6">
            <div class="flex items-center mb-4">
              <div class="w-12 h-12 bg-gradient-to-r from-green-500 to-emerald-600 rounded-lg flex items-center justify-center text-white text-xl mr-4 group-hover:scale-110 transition-transform">
                <i class="fas fa-bolt"></i>
              </div>
              <h5 class="text-xl font-bold text-gray-800">High Energy Efficiency</h5>
            </div>
            <p class="text-gray-600">Eco-friendly with reduced energy consumption.</p>
          </div>
        </div>
      </div>

      <!-- Customizable Design -->
      <div class="group" data-aos="fade-left">
        <div class="bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 h-full transform hover:-translate-y-2 border border-green-100 overflow-hidden">
          <div class="p-6">
            <div class="flex items-center mb-4">
              <div class="w-12 h-12 bg-gradient-to-r from-green-500 to-emerald-600 rounded-lg flex items-center justify-center text-white text-xl mr-4 group-hover:scale-110 transition-transform">
                <i class="fas fa-cogs"></i>
              </div>
              <h5 class="text-xl font-bold text-gray-800">Customizable Design</h5>
            </div>
            <p class="text-gray-600">Each system tailored to customer requirements for maximum durability.</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Additional Benefits -->
    <div class="mt-12 bg-white rounded-2xl shadow-lg border border-green-200 overflow-hidden" data-aos="zoom-in">
      <div class="p-8">
        <h4 class="text-2xl font-bold text-center mb-6 text-gray-800">Industry Applications</h4>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-center">
          <div class="group hover:scale-105 transition-transform">
            <i class="fas fa-car text-4xl text-green-500 mb-3 group-hover:scale-110 transition-transform"></i>
            <h6 class="font-bold text-gray-800">Automotive</h6>
            <p class="text-gray-600 text-sm">Vehicle chassis and components</p>
          </div>
          <div class="group hover:scale-105 transition-transform">
            <i class="fas fa-tractor text-4xl text-green-500 mb-3 group-hover:scale-110 transition-transform"></i>
            <h6 class="font-bold text-gray-800">Heavy Machinery</h6>
            <p class="text-gray-600 text-sm">Construction equipment</p>
          </div>
          <div class="group hover:scale-105 transition-transform">
            <i class="fas fa-industry text-4xl text-green-500 mb-3 group-hover:scale-110 transition-transform"></i>
            <h6 class="font-bold text-gray-800">Industrial</h6>
            <p class="text-gray-600 text-sm">Metal fabrication</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ✅ CTA Section -->
<section class="py-16 bg-gradient-to-r from-green-500 to-emerald-600 relative overflow-hidden">
  <!-- Background Animated Elements -->
  <div class="absolute top-0 left-0 w-full h-1 bg-white/30 animate-pulse"></div>
  <div class="absolute bottom-0 left-0 w-full h-1 bg-white/30 animate-pulse"></div>
  
  <div class="container mx-auto px-6 text-center relative z-10">
    <h4 class="text-2xl md:text-3xl font-bold text-white mb-6" data-aos="fade-up">
      Ready to Enhance Your Coating Process?
    </h4>
    <p class="text-xl text-white/90 mb-8 max-w-2xl mx-auto" data-aos="fade-up" data-aos-delay="100">
      Discover how our Cataphoresis Systems can provide superior corrosion resistance and primer coating solutions for your applications.
    </p>
    <a href="contact.php" 
       class="inline-flex items-center bg-white text-green-600 font-bold px-8 py-4 rounded-full shadow-2xl hover:shadow-3xl transform hover:scale-105 transition-all duration-300 group"
       data-aos="zoom-in">
       <span>Get Expert Consultation</span>
       <i class="fas fa-arrow-right ml-3 group-hover:translate-x-1 transition-transform"></i>
    </a>
    
    <!-- Technical Benefits -->
    <div class="mt-12 grid grid-cols-1 md:grid-cols-3 gap-6 text-white" data-aos="fade-up" data-aos-delay="200">
      <div class="flex items-center justify-center group hover:scale-105 transition-transform">
        <i class="fas fa-shield-alt text-2xl mr-3 group-hover:scale-110 transition-transform"></i>
        <span>Superior Corrosion Protection</span>
      </div>
      <div class="flex items-center justify-center group hover:scale-105 transition-transform">
        <i class="fas fa-bolt text-2xl mr-3 group-hover:scale-110 transition-transform"></i>
        <span>Electrical Adhesion Technology</span>
      </div>
      <div class="flex items-center justify-center group hover:scale-105 transition-transform">
        <i class="fas fa-leaf text-2xl mr-3 group-hover:scale-110 transition-transform"></i>
        <span>Eco-Friendly Process</span>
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