<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pulsar Coating - Advanced Footer</title>

    <!-- ✅ Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- ✅ Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
    <style>
        /* Custom animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes pulseGlow {
            0%, 100% {
                box-shadow: 0 0 5px rgba(255, 133, 0, 0.5);
            }
            50% {
                box-shadow: 0 0 20px rgba(255, 133, 0, 0.8);
            }
        }
        
        @keyframes float {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-10px);
            }
        }
        
        .animate-fadeInUp {
            animation: fadeInUp 0.6s ease-out forwards;
        }
        
        .animate-pulse-glow {
            animation: pulseGlow 2s infinite;
        }
        
        .animate-float {
            animation: float 3s ease-in-out infinite;
        }
        
        .delay-100 {
            animation-delay: 0.1s;
        }
        
        .delay-200 {
            animation-delay: 0.2s;
        }
        
        .delay-300 {
            animation-delay: 0.3s;
        }
        
        .delay-400 {
            animation-delay: 0.4s;
        }
        
        /* Hover effects */
        .link-hover {
            position: relative;
            transition: all 0.3s ease;
        }
        
        .link-hover:after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -5px;
            left: 0;
            background-color: #FF8500;
            transition: width 0.3s ease;
        }
        
        .link-hover:hover:after {
            width: 100%;
        }
        
        .social-hover {
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .social-hover:before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }
        
        .social-hover:hover:before {
            left: 100%;
        }
        
        /* Background pattern */
        .footer-bg {
            background-color: #062F4F;
            background-image: 
                radial-gradient(circle at 25% 25%, rgba(255, 133, 0, 0.1) 0%, transparent 55%),
                radial-gradient(circle at 75% 75%, rgba(255, 133, 0, 0.1) 0%, transparent 55%);
        }
    </style>
</head>
<body class="bg-gray-100">

    <!-- ✅ Demo Content (Just for scrolling) -->
    <div class="py-15 text-center">
        <h1 class="text-4xl font-bold text-[#062F4F]"></h1>
        
    </div>


    <!-- ✅ Advanced Footer Starts -->
    <footer class="footer-bg text-white pt-16 pb-8 relative overflow-hidden">
        <!-- Decorative elements -->
        <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-transparent via-[#FF8500] to-transparent"></div>
        
        <!-- Floating elements -->
        <div class="absolute top-20 left-10 w-4 h-4 rounded-full bg-[#FF8500] opacity-20 animate-float"></div>
        <div class="absolute top-40 right-20 w-6 h-6 rounded-full bg-[#FF8500] opacity-30 animate-float" style="animation-delay: 1s;"></div>
        <div class="absolute bottom-32 left-1/4 w-3 h-3 rounded-full bg-[#FF8500] opacity-25 animate-float" style="animation-delay: 2s;"></div>
        
        <div class="max-w-[1200px] mx-auto px-4 relative z-10">
            <!-- Main footer content -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-10 mb-12">
                <!-- Company -->
                <div class="animate-fadeInUp">
                    <div class="flex items-center mb-4">
                        <div class="w-10 h-10 rounded-full bg-[#FF8500] flex items-center justify-center mr-3 animate-pulse-glow">
                            <i class="fas fa-industry text-white"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-[#FF8500]">Pulsar Coating</h3>
                    </div>
                    <p class="text-gray-300 mb-4">
                        Innovative powder coating systems with energy efficiency & automation solutions for modern manufacturing.
                    </p>
                    <div class="flex space-x-2">
                        <span class="px-3 py-1 bg-[#FF8500] text-white text-xs rounded-full">ISO 9001</span>
                        <span class="px-3 py-1 bg-[#1b455f] text-gray-300 text-xs rounded-full">Certified</span>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="animate-fadeInUp delay-100">
                    <h4 class="text-xl font-bold text-[#FF8500] mb-5 relative inline-block">
                        Quick Links
                        <span class="absolute -bottom-1 left-0 w-1/2 h-0.5 bg-[#FF8500]"></span>
                    </h4>
                    <ul class="space-y-3">
                        <li>
                            <a href="index.php" class="link-hover flex items-center text-gray-300 hover:text-white group">
                                <i class="fas fa-chevron-right text-[#FF8500] text-xs mr-2 group-hover:translate-x-1 transition-transform"></i>
                                Home
                            </a>
                        </li>
                        <li>
                            <a href="about.php" class="link-hover flex items-center text-gray-300 hover:text-white group">
                                <i class="fas fa-chevron-right text-[#FF8500] text-xs mr-2 group-hover:translate-x-1 transition-transform"></i>
                                About
                            </a>
                        </li>
                        <li>
                            <a href="feature.php" class="link-hover flex items-center text-gray-300 hover:text-white group">
                                <i class="fas fa-chevron-right text-[#FF8500] text-xs mr-2 group-hover:translate-x-1 transition-transform"></i>
                                Products
                            </a>
                        </li>
                        <li>
                            <a href="contact.php" class="link-hover flex items-center text-gray-300 hover:text-white group">
                                <i class="fas fa-chevron-right text-[#FF8500] text-xs mr-2 group-hover:translate-x-1 transition-transform"></i>
                                Contact
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Products -->
              <div class="animate-fadeInUp delay-200">
    <h4 class="text-xl font-bold text-[#FF8500] mb-5 relative inline-block">
        Products
        <span class="absolute -bottom-1 left-0 w-1/2 h-0.5 bg-[#FF8500]"></span>
    </h4>
    <ul class="space-y-3">
        <li>
            <a href="feature.php" class="link-hover flex items-center text-gray-300 hover:text-white group">
                <i class="fas fa-cog text-[#FF8500] text-sm mr-2 group-hover:rotate-90 transition-transform"></i>
                E-COAT+3 SERIES
            </a>
        </li>
        <li>
            <a href="E-GUN+3.php" class="link-hover flex items-center text-gray-300 hover:text-white group">
                <i class="fas fa-cog text-[#FF8500] text-sm mr-2 group-hover:rotate-90 transition-transform"></i>
                E-GUN+3 SERIES
            </a>
        </li>
        <li>
            <a href="E-FEED+3.php" class="link-hover flex items-center text-gray-300 hover:text-white group">
                <i class="fas fa-cog text-[#FF8500] text-sm mr-2 group-hover:rotate-90 transition-transform"></i>
                E-FEED+3 SERIES
            </a>
        </li>
        <li>
            <a href="E-CONTROL+3.php" class="link-hover flex items-center text-gray-300 hover:text-white group">
                <i class="fas fa-cog text-[#FF8500] text-sm mr-2 group-hover:rotate-90 transition-transform"></i>
                E-CONTROL+3 SERIES
            </a>
        </li>
        <li>
            <a href="E-ROBOT+3.php" class="link-hover flex items-center text-gray-300 hover:text-white group">
                <i class="fas fa-cog text-[#FF8500] text-sm mr-2 group-hover:rotate-90 transition-transform"></i>
                E-ROBOT+3 SERIES
            </a>
        </li>
        <li>
            <a href="pretreatment.php" class="link-hover flex items-center text-gray-300 hover:text-white group">
                <i class="fas fa-cog text-[#FF8500] text-sm mr-2 group-hover:rotate-90 transition-transform"></i>
                Pretreatment Systems
            </a>
        </li>
        <li>
            <a href="Drying.php" class="link-hover flex items-center text-gray-300 hover:text-white group">
                <i class="fas fa-cog text-[#FF8500] text-sm mr-2 group-hover:rotate-90 transition-transform"></i>
                Drying and Curing Ovens
            </a>
        </li>
        <li>
            <a href="Cataphoresis.php" class="link-hover flex items-center text-gray-300 hover:text-white group">
                <i class="fas fa-cog text-[#FF8500] text-sm mr-2 group-hover:rotate-90 transition-transform"></i>
                Cataphoresis Systems
            </a>
        </li>
        <li>
            <a href="powercoating.php" class="link-hover flex items-center text-gray-300 hover:text-white group">
                <i class="fas fa-cog text-[#FF8500] text-sm mr-2 group-hover:rotate-90 transition-transform"></i>
                Powder Coating Application Booths
            </a>
        </li>
        <li>
            <a href="conveyor.php" class="link-hover flex items-center text-gray-300 hover:text-white group">
                <i class="fas fa-cog text-[#FF8500] text-sm mr-2 group-hover:rotate-90 transition-transform"></i>
                Conveyor Systems
            </a>
        </li>
        <li>
            <a href="liquid.php" class="link-hover flex items-center text-gray-300 hover:text-white group">
                <i class="fas fa-cog text-[#FF8500] text-sm mr-2 group-hover:rotate-90 transition-transform"></i>
                Liquid Painting Application Booths
            </a>
        </li>
    </ul>
</div>

<!-- Contact -->
<div class="animate-fadeInUp delay-300">
    <h4 class="text-xl font-bold text-[#FF8500] mb-5 relative inline-block">
        Contact
        <span class="absolute -bottom-1 left-0 w-1/2 h-0.5 bg-[#FF8500]"></span>
    </h4>
    <div class="space-y-3 mb-6">
        <div class="flex items-start">
            <i class="fas fa-map-marker-alt text-[#FF8500] mt-1 mr-3"></i>
            <p class="text-gray-300">Delhi, India</p>
        </div>
        <div class="flex items-start">
            <i class="fas fa-envelope text-[#FF8500] mt-1 mr-3"></i>
            <a href="mailto:info@pulsarcoating.com" class="text-gray-300">info@pulsarcoating.com</a>
        </div>
        <div class="flex items-start">
            <i class="fas fa-phone text-[#FF8500] mt-1 mr-3"></i>
            <p class="text-gray-300">+91 98765 43210</p>
        </div>
    </div>

    <!-- Social -->
    <div>
        <p class="text-gray-300 text-sm mb-2">Follow Us</p>
        <div class="flex space-x-3">
            <a href="#" class="social-hover w-10 h-10 flex items-center justify-center rounded-full border border-[#FF8500] text-[#FF8500] hover:bg-[#FF8500] hover:text-white transition-all duration-300 transform hover:-translate-y-1">
                <i class="fab fa-facebook-f"></i>
            </a>
            <a href="#" class="social-hover w-10 h-10 flex items-center justify-center rounded-full border border-[#FF8500] text-[#FF8500] hover:bg-[#FF8500] hover:text-white transition-all duration-300 transform hover:-translate-y-1">
                <i class="fab fa-linkedin-in"></i>
            </a>
            <a href="#" class="social-hover w-10 h-10 flex items-center justify-center rounded-full border border-[#FF8500] text-[#FF8500] hover:bg-[#FF8500] hover:text-white transition-all duration-300 transform hover:-translate-y-1">
                <i class="fab fa-instagram"></i>
            </a>
            <a href="#" class="social-hover w-10 h-10 flex items-center justify-center rounded-full border border-[#FF8500] text-[#FF8500] hover:bg-[#FF8500] hover:text-white transition-all duration-300 transform hover:-translate-y-1">
                <i class="fab fa-youtube"></i>
            </a>
        </div>
    </div>
</div>
</div>

<!-- Bottom section -->
<div class="border-t border-[#1b455f] pt-6">
    <div class="flex flex-col md:flex-row justify-between items-center">
        <div class="text-center md:text-left text-gray-300 text-sm mb-4 md:mb-0">
            © 2025 Pulsar Coating. All Rights Reserved.
        </div>
        <div class="flex space-x-6 text-sm">
            <a href="#" class="text-gray-300 hover:text-[#FF8500] transition-colors link-hover">Privacy Policy</a>
            <a href="#" class="text-gray-300 hover:text-[#FF8500] transition-colors link-hover">Terms of Service</a>
            <a href="#" class="text-gray-300 hover:text-[#FF8500] transition-colors link-hover">Sitemap</a>
        </div>
    </div>
</div>
</div>
    </footer>
    <!-- ✅ Advanced Footer Ends -->


    <!-- ✅ Enhanced Floating Action Buttons -->
    <div class="fixed right-4 bottom-20 flex flex-col space-y-3 z-[999]">
        <a href="https://wa.me/919266729135" target="_blank"
           class="w-14 h-14 bg-[#25D366] text-white flex items-center justify-center rounded-full shadow-lg hover:scale-110 transition-all duration-300 group relative overflow-hidden"
           title="WhatsApp">
            <i class="fab fa-whatsapp text-2xl"></i>
            <span class="absolute -right-14 bg-[#25D366] text-white text-xs px-2 py-1 rounded-l transition-all duration-300 group-hover:right-0">
               
            </span>
        </a>

        <a href="tel:+919266729135"
           class="w-14 h-14 bg-[#FF8500] text-white flex items-center justify-center rounded-full shadow-lg hover:scale-110 transition-all duration-300 group relative overflow-hidden"
           title="Call">
           <i class="fas fa-phone text-xl"></i>
           <span class="absolute -right-14 bg-[#FF8500] text-white text-xs px-2 py-1 rounded-l transition-all duration-300 group-hover:right-0">
               
            </span>
        </a>

        <a href="mailto:contact@pulsarcoating.in"
           class="w-14 h-14 bg-blue-600 text-white flex items-center justify-center rounded-full shadow-lg hover:scale-110 transition-all duration-300 group relative overflow-hidden"
           title="Email">
           <i class="fas fa-envelope text-xl"></i>
           <span class="absolute -right-14 bg-blue-600 text-white text-xs px-2 py-1 rounded-l transition-all duration-300 group-hover:right-0">
             
            </span>
        </a>

        <button id="backToTop"
            class="hidden w-14 h-14 bg-black text-white flex items-center justify-center rounded-full shadow-lg hover:scale-110 transition-all duration-300 group relative overflow-hidden"
            title="Back To Top">
            <i class="fas fa-arrow-up text-lg"></i>
            <span class="absolute -right-20 bg-black text-white text-xs px-2 py-1 rounded-l transition-all duration-300 group-hover:right-0">
               
            </span>
        </button>
    </div>


    <!-- ✅ Enhanced Back to top Script -->
    <script>
        const topBtn = document.getElementById("backToTop");

        window.addEventListener("scroll", () => {
            if (window.scrollY > 200) {
                topBtn.classList.remove("hidden");
                topBtn.classList.add("flex");
            } else {
                topBtn.classList.remove("flex");
                topBtn.classList.add("hidden");
            }
        });

        topBtn.addEventListener("click", () => {
            window.scrollTo({ top: 0, behavior: "smooth" });
        });
        
        // Add intersection observer for animations
        document.addEventListener('DOMContentLoaded', function() {
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };
            
            const observer = new IntersectionObserver(function(entries) {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('animate-fadeInUp');
                    }
                });
            }, observerOptions);
            
            // Observe all footer sections
            const footerSections = document.querySelectorAll('footer > div > div > div > div');
            footerSections.forEach(section => {
                observer.observe(section);
            });
        });
    </script>

</body>
</html>