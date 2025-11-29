<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pulsar Coating - Advanced Header</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        /* Custom styles for enhanced visual effects */
        .logo-gradient {
            background: linear-gradient(135deg, #FF7A00 0%, #FF9A3D 100%);
        }
        
        .nav-shadow {
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        }
        
        .dropdown-shadow {
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        }
        
        .mobile-menu {
            transition: all 0.3s ease;
        }
        
        .sticky-nav {
            position: sticky;
            top: 0;
            z-index: 1000;
            backdrop-filter: blur(10px);
            background-color: rgba(255, 255, 255, 0.95);
        }
        
        .icon-container {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .icon-container::before {
            content: '';
            position: absolute;
            width: 40px;
            height: 40px;
            background: rgba(255, 122, 0, 0.1);
            border-radius: 50%;
            z-index: 0;
            transition: all 0.3s ease;
        }
        
        .icon-container:hover::before {
            transform: scale(1.2);
            background: rgba(255, 122, 0, 0.2);
        }
        
        .pulse-animation {
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
        
        .floating-icon {
            animation: float 3s ease-in-out infinite;
        }
        
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-5px); }
            100% { transform: translateY(0px); }
        }
    </style>
</head>
<body class="bg-gray-50">

<!-- TOP BAR -->
<div class="w-full bg-black text-white text-xs sm:text-sm py-2">
    <div class="max-w-[1200px] mx-auto flex flex-col sm:flex-row justify-between items-center gap-2 px-4">
        <!-- LEFT -->
        <div class="flex flex-wrap justify-center sm:justify-start items-center gap-2 sm:gap-4">
            <a href="tel:+919266729135" class="flex items-center gap-1 hover:text-orange-200 transition-all duration-200 group">
                <div class="icon-container">
                    <i class="bi bi-telephone-fill text-orange-200 group-hover:scale-110 transition-transform z-10 relative"></i> 
                </div>
                <span class="group-hover:underline font-medium">+91 92667 29135</span>
            </a>

            <span class="w-[1px] h-4 bg-orange-400 hidden sm:block"></span>

            <a href="mailto:Contact@pulsarcoating.in" class="flex items-center gap-1 hover:text-orange-200 transition-all duration-200 group">
                <div class="icon-container">
                    <i class="bi bi-envelope-fill text-orange-200 group-hover:scale-110 transition-transform z-10 relative"></i> 
                </div>
                <span class="group-hover:underline font-medium">Contact@pulsarcoating.in</span>
            </a>

            <span class="w-[1px] h-4 bg-orange-400 hidden sm:block"></span>

            <div class="flex items-center gap-2">
                <span class="w-2 h-2 bg-green-300 animate-pulse rounded-full"></span> 
                <span class="font-semibold">Open Now</span>
            </div>
        </div>

        <!-- RIGHT -->
        <div class="flex flex-wrap justify-center sm:justify-end items-center gap-2 sm:gap-4">
            <div class="flex items-center gap-1">
                <div class="icon-container">
                    <i class="bi bi-clock-fill text-orange-200 z-10 relative"></i> 
                </div>
                <span class="font-medium">Mon–Sat: 9AM - 6PM</span>
            </div>

            <div class="flex items-center gap-2 sm:gap-3 text-base sm:text-lg">
                <a class="hover:text-blue-200 transition-all duration-200 transform hover:scale-110" href="#">
                    <div class="icon-container">
                        <i class="fab fa-facebook-f z-10 relative"></i>
                    </div>
                </a>
                <a class="hover:text-cyan-200 transition-all duration-200 transform hover:scale-110" href="#">
                    <div class="icon-container">
                        <i class="fab fa-twitter z-10 relative"></i>
                    </div>
                </a>
                <a class="hover:text-blue-300 transition-all duration-200 transform hover:scale-110" href="#">
                    <div class="icon-container">
                        <i class="fab fa-linkedin-in z-10 relative"></i>
                    </div>
                </a>
                <a class="hover:text-pink-200 transition-all duration-200 transform hover:scale-110" href="#">
                    <div class="icon-container">
                        <i class="fab fa-instagram z-10 relative"></i>
                    </div>
                </a>
                <a class="hover:text-green-300 transition-all duration-200 transform hover:scale-110" href="#">
                    <div class="icon-container">
                        <i class="fab fa-whatsapp z-10 relative"></i>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- ADVANCED NAVBAR -->
<nav class="sticky-nav bg-orange-500 nav-shadowz" style="z-index: 1000;">
    <div class="max-w-[1400px] mx-auto px-4 py-3 md:py-4">
        <div class="flex justify-between items-center">
            <!-- LOGO - LEFT SIDE -->
            <div class="flex items-center">
                <a href="index.php" class="flex items-center gap-3 group pulse-animation">
                       <!-- LOGO -->
       <div class="flex items-center justify-start">
    <a href="index.php">
        <img src="assest/img/pulsarcosting.webp" 
             class="w-[80px] sm:w-[90px] md:w-[95px] rounded-xl" 
             alt="Pulsar Coating Logo">
    </a>
</div>
                    <div class="flex flex-col">
                        <span class="text-xl font-bold text-white group-hover:text-orange-100 transition-colors duration-300"></span>
                        <span class="text-xs text-orange-100"></span>
                    </div>
                </a>
            </div>

            <!-- DESKTOP MENU - CENTER -->
            <ul class="hidden lg:flex items-center gap-1 xl:gap-2 font-medium">
                <li>
                    <a href="index.php" class="px-4 py-2 rounded-lg text-white hover:bg-orange-600 hover:text-orange-50 transition-all duration-200 flex items-center gap-2">
                        <div class="icon-container">
                            <i class="fas fa-home text-sm z-10 relative"></i>
                        </div>
                        <span>Home</span>
                    </a>
                </li>
                
                <li>
                    <a href="about.php" class="px-4 py-2 rounded-lg text-white hover:bg-orange-600 hover:text-orange-50 transition-all duration-200 flex items-center gap-2">
                        <div class="icon-container">
                            <i class="fas fa-info-circle text-sm z-10 relative"></i>
                        </div>
                        <span>About Us</span>
                    </a>
                </li>

                <!-- PRODUCT DROPDOWN -->
                <li class="relative group">
                    <button class="px-4 py-2 rounded-lg text-white hover:bg-orange-600 hover:text-orange-50 transition-all duration-200 flex items-center gap-2">
                        <div class="icon-container">
                            <i class="fas fa-box text-sm z-10 relative"></i>
                        </div>
                        <span>Products</span>
                        <i class="fas fa-chevron-down text-xs ml-1 transition-transform group-hover:rotate-180"></i>
                    </button>

                    <div class="absolute hidden group-hover:block left-0 top-full pt-2 w-96 z-50">
                        <div class="bg-white rounded-xl dropdown-shadow overflow-hidden border border-orange-200">
                            <div class="p-4 bg-gradient-to-r from-orange-500 to-orange-600 text-white">
                                <h3 class="font-bold text-lg flex items-center gap-2">
                                    <i class="fas fa-box-open"></i>
                                    Our Products
                                </h3>
                                <p class="text-orange-100 text-sm mt-1">Complete coating solutions for all industries</p>
                            </div>
                            
                            <div class="max-h-96 overflow-y-auto py-2">
                                <!-- E-COAT Series -->
                                <a href="feature.php" class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-orange-50 transition-colors duration-200 border-b border-orange-100">
                                    <div class="w-10 h-10 rounded-full bg-orange-100 flex items-center justify-center">
                                        <i class="fas fa-paint-roller text-orange-500 text-lg"></i>
                                    </div>
                                    <div>
                                        <span class="font-medium">E-COAT+3 SERIES</span>
                                        <p class="text-xs text-gray-500 mt-1">Advanced coating technology</p>
                                    </div>
                                </a>
                                
                                <a href="E-GUN+3.php" class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-orange-50 transition-colors duration-200 border-b border-orange-100">
                                    <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center">
                                        <i class="fas fa-toolbox text-blue-500 text-lg"></i>
                                    </div>
                                    <div>
                                        <span class="font-medium">E-GUN+3 SERIES</span>
                                        <p class="text-xs text-gray-500 mt-1">Precision application tools</p>
                                    </div>
                                </a>
                                
                                <a href="E-FEED+3.php" class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-orange-50 transition-colors duration-200 border-b border-orange-100">
                                    <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center">
                                        <i class="fas fa-tint text-green-500 text-lg"></i>
                                    </div>
                                    <div>
                                        <span class="font-medium">E-FEED+3 SERIES</span>
                                        <p class="text-xs text-gray-500 mt-1">Automated feeding systems</p>
                                    </div>
                                </a>
                                
                                <a href="E-CONTROL+3.php" class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-orange-50 transition-colors duration-200 border-b border-orange-100">
                                    <div class="w-10 h-10 rounded-full bg-purple-100 flex items-center justify-center">
                                        <i class="fas fa-sliders-h text-purple-500 text-lg"></i>
                                    </div>
                                    <div>
                                        <span class="font-medium">E-CONTROL+3 SERIES</span>
                                        <p class="text-xs text-gray-500 mt-1">Control and monitoring</p>
                                    </div>
                                </a>
                                
                                <a href="E-ROBOT+3.php" class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-orange-50 transition-colors duration-200 border-b border-orange-100">
                                    <div class="w-10 h-10 rounded-full bg-red-100 flex items-center justify-center">
                                        <i class="fas fa-robot text-red-500 text-lg"></i>
                                    </div>
                                    <div>
                                        <span class="font-medium">E-ROBOT+3 SERIES</span>
                                        <p class="text-xs text-gray-500 mt-1">Automated robotic systems</p>
                                    </div>
                                </a>
                                
                                <!-- Additional Systems -->
                                <a href="pretreatment.php" class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-orange-50 transition-colors duration-200 border-b border-orange-100">
                                    <div class="w-10 h-10 rounded-full bg-indigo-100 flex items-center justify-center">
                                        <i class="fas fa-spray-can text-indigo-500 text-lg"></i>
                                    </div>
                                    <div>
                                        <span class="font-medium">Pretreatment Systems</span>
                                        <p class="text-xs text-gray-500 mt-1">Surface preparation</p>
                                    </div>
                                </a>
                                
                                <a href="Drying.php" class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-orange-50 transition-colors duration-200 border-b border-orange-100">
                                    <div class="w-10 h-10 rounded-full bg-yellow-100 flex items-center justify-center">
                                        <i class="fas fa-fire text-yellow-500 text-lg"></i>
                                    </div>
                                    <div>
                                        <span class="font-medium">Drying & Curing Ovens</span>
                                        <p class="text-xs text-gray-500 mt-1">Heat treatment solutions</p>
                                    </div>
                                </a>
                                
                                <a href="Cataphoresis.php" class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-orange-50 transition-colors duration-200 border-b border-orange-100">
                                    <div class="w-10 h-10 rounded-full bg-teal-100 flex items-center justify-center">
                                        <i class="fas fa-vial text-teal-500 text-lg"></i>
                                    </div>
                                    <div>
                                        <span class="font-medium">Cataphoresis Systems</span>
                                        <p class="text-xs text-gray-500 mt-1">Electrocoating solutions</p>
                                    </div>
                                </a>
                                
                                <a href="powercoating.php" class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-orange-50 transition-colors duration-200 border-b border-orange-100">
                                    <div class="w-10 h-10 rounded-full bg-pink-100 flex items-center justify-center">
                                        <i class="fas fa-fan text-pink-500 text-lg"></i>
                                    </div>
                                    <div>
                                        <span class="font-medium">Powder Coating Booths</span>
                                        <p class="text-xs text-gray-500 mt-1">Application environments</p>
                                    </div>
                                </a>
                                
                                <a href="conveyor.php" class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-orange-50 transition-colors duration-200 border-b border-orange-100">
                                    <div class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center">
                                        <i class="fas fa-conveyor-belt text-gray-500 text-lg"></i>
                                    </div>
                                    <div>
                                        <span class="font-medium">Conveyor Systems</span>
                                        <p class="text-xs text-gray-500 mt-1">Material handling solutions</p>
                                    </div>
                                </a>
                                
                                <a href="liquid.php" class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-orange-50 transition-colors duration-200">
                                    <div class="w-10 h-10 rounded-full bg-cyan-100 flex items-center justify-center">
                                        <i class="fas fa-fill-drip text-cyan-500 text-lg"></i>
                                    </div>
                                    <div>
                                        <span class="font-medium">Liquid Painting Booths</span>
                                        <p class="text-xs text-gray-500 mt-1">Wet coating application</p>
                                    </div>
                                </a>
                            </div>
                            
                            <div class="p-3 bg-orange-50 border-t border-orange-200 text-center">
                                <a href="#" class="text-orange-600 hover:text-orange-700 font-medium text-sm flex items-center justify-center gap-2">
                                    <i class="fas fa-arrow-right"></i>
                                    View All Products
                                </a>
                            </div>
                        </div>
                    </div>
                </li>

                <li>
                    <a href="testimonal.php" class="px-4 py-2 rounded-lg text-white hover:bg-orange-600 hover:text-orange-50 transition-all duration-200 flex items-center gap-2">
                        <div class="icon-container">
                            <i class="fas fa-star text-sm z-10 relative"></i>
                        </div>
                        <span>Testimonials</span>
                    </a>
                </li>

                <li>
                    <a href="contact.php" class="px-4 py-2 rounded-lg text-white hover:bg-orange-600 hover:text-orange-50 transition-all duration-200 flex items-center gap-2">
                        <div class="icon-container">
                            <i class="fas fa-phone-alt text-sm z-10 relative"></i>
                        </div>
                        <span>Contact Us</span>
                    </a>
                </li>
            </ul>

            <!-- CTA BUTTONS - RIGHT SIDE -->
            <div class="hidden md:flex items-center gap-3">
                <a href="tel:+919266729135" class="px-4 py-2 bg-white hover:bg-orange-50 text-orange-600 rounded-lg font-semibold transition-all duration-200 flex items-center gap-2 shadow-md hover:shadow-lg pulse-animation">
                    <i class="fas fa-phone-alt"></i> Call Now
                </a>
                
                <a href="contact.php" class="px-4 py-2 border border-white text-white hover:bg-orange-600 rounded-lg font-semibold transition-all duration-200 flex items-center gap-2">
                    <i class="fas fa-envelope"></i> Get Quote
                </a>
            </div>

            <!-- MOBILE TOGGLE -->
            <button id="menuBtn" class="lg:hidden text-white text-2xl focus:outline-none bg-orange-600 w-12 h-12 rounded-lg flex items-center justify-center hover:bg-orange-700 transition-colors shadow-md" style="touch-action: manipulation; -webkit-tap-highlight-color: transparent; z-index: 1001;">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </div>
</nav>

<!-- MOBILE MENU -->
<div id="mobileMenu" class="mobile-menu hidden lg:hidden bg-orange-500 fixed top-16 left-0 w-full z-[99999] shadow-lg">
    <div class="max-w-[1400px] mx-auto px-4 py-4">
        <ul class="flex flex-col gap-1">
            <li>  
                <a href="index.php" class="flex items-center gap-3 px-4 py-3 rounded-lg text-white hover:bg-orange-600 transition-all duration-200" style="touch-action: manipulation; -webkit-tap-highlight-color: transparent;">
                    <div class="w-10 h-10 rounded-full bg-orange-400 flex items-center justify-center">
                        <i class="fas fa-home text-white text-lg"></i>
                    </div>
                    <span class="font-medium text-lg">Home</span>
                </a>
            </li>
            
            <li>
                <a href="about.php" class="flex items-center gap-3 px-4 py-3 rounded-lg text-white hover:bg-orange-600 transition-all duration-200" style="touch-action: manipulation; -webkit-tap-highlight-color: transparent;">
                    <div class="w-10 h-10 rounded-full bg-orange-400 flex items-center justify-center">
                        <i class="fas fa-info-circle text-white text-lg"></i>
                    </div>
                    <span class="font-medium text-lg">About Us</span>
                </a>
            </li>

            <!-- Mobile Product Dropdown -->
            <li>
                <button id="mobileProductToggle" class="w-full flex items-center justify-between px-4 py-3 rounded-lg text-white hover:bg-orange-600 transition-all duration-200" style="touch-action: manipulation; -webkit-tap-highlight-color: transparent;">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-orange-400 flex items-center justify-center">
                            <i class="fas fa-box text-white text-lg"></i>
                        </div>
                        <span class="font-medium text-lg">Products</span>
                    </div>
                    <i class="fas fa-chevron-down text-sm transition-transform duration-200"></i>
                </button>

                <div id="mobileProductMenu" class="hidden pl-14 pr-4 pt-2 pb-1 bg-orange-400 rounded-lg mt-1 ml-4">
                    <div class="flex flex-col gap-2 max-h-[40vh] overflow-y-auto">
                        <a href="feature.php" class="py-3 text-white hover:text-orange-100 transition-colors duration-200 flex items-center gap-3 border-b border-orange-300" style="touch-action: manipulation; -webkit-tap-highlight-color: transparent;">
                            <i class="fas fa-paint-roller text-lg"></i> 
                            <div>
                                <div class="font-medium">E-COAT+3 SERIES</div>
                                <div class="text-xs text-orange-100">Advanced coating technology</div>
                            </div>
                        </a>
                        <a href="E-GUN+3.php" class="py-3 text-white hover:text-orange-100 transition-colors duration-200 flex items-center gap-3 border-b border-orange-300" style="touch-action: manipulation; -webkit-tap-highlight-color: transparent;">
                            <i class="fas fa-toolbox text-lg"></i> 
                            <div>
                                <div class="font-medium">E-GUN+3 SERIES</div>
                                <div class="text-xs text-orange-100">Precision application tools</div>
                            </div>
                        </a>
                        <a href="E-FEED+3.php" class="py-3 text-white hover:text-orange-100 transition-colors duration-200 flex items-center gap-3 border-b border-orange-300" style="touch-action: manipulation; -webkit-tap-highlight-color: transparent;">
                            <i class="fas fa-tint text-lg"></i> 
                            <div>
                                <div class="font-medium">E-FEED+3 SERIES</div>
                                <div class="text-xs text-orange-100">Automated feeding systems</div>
                            </div>
                        </a>
                        <a href="E-CONTROL+3.php" class="py-3 text-white hover:text-orange-100 transition-colors duration-200 flex items-center gap-3 border-b border-orange-300" style="touch-action: manipulation; -webkit-tap-highlight-color: transparent;">
                            <i class="fas fa-sliders-h text-lg"></i> 
                            <div>
                                <div class="font-medium">E-CONTROL+3 SERIES</div>
                                <div class="text-xs text-orange-100">Control and monitoring</div>
                            </div>
                        </a>
                        <a href="E-ROBOT+3.php" class="py-3 text-white hover:text-orange-100 transition-colors duration-200 flex items-center gap-3 border-b border-orange-300" style="touch-action: manipulation; -webkit-tap-highlight-color: transparent;">
                            <i class="fas fa-robot text-lg"></i> 
                            <div>
                                <div class="font-medium">E-ROBOT+3 SERIES</div>
                                <div class="text-xs text-orange-100">Automated robotic systems</div>
                            </div>
                        </a>
                        <a href="pretreatment.php" class="py-3 text-white hover:text-orange-100 transition-colors duration-200 flex items-center gap-3 border-b border-orange-300" style="touch-action: manipulation; -webkit-tap-highlight-color: transparent;">
                            <i class="fas fa-spray-can text-lg"></i> 
                            <div>
                                <div class="font-medium">Pretreatment Systems</div>
                                <div class="text-xs text-orange-100">Surface preparation</div>
                            </div>
                        </a>
                        <a href="Drying.php" class="py-3 text-white hover:text-orange-100 transition-colors duration-200 flex items-center gap-3 border-b border-orange-300" style="touch-action: manipulation; -webkit-tap-highlight-color: transparent;">
                            <i class="fas fa-fire text-lg"></i> 
                            <div>
                                <div class="font-medium">Drying & Curing Ovens</div>
                                <div class="text-xs text-orange-100">Heat treatment solutions</div>
                            </div>
                        </a>
                        <a href="Cataphoresis.php" class="py-3 text-white hover:text-orange-100 transition-colors duration-200 flex items-center gap-3 border-b border-orange-300" style="touch-action: manipulation; -webkit-tap-highlight-color: transparent;">
                            <i class="fas fa-vial text-lg"></i> 
                            <div>
                                <div class="font-medium">Cataphoresis Systems</div>
                                <div class="text-xs text-orange-100">Electrocoating solutions</div>
                            </div>
                        </a>
                        <a href="powercoating.php" class="py-3 text-white hover:text-orange-100 transition-colors duration-200 flex items-center gap-3 border-b border-orange-300" style="touch-action: manipulation; -webkit-tap-highlight-color: transparent;">
                            <i class="fas fa-fan text-lg"></i> 
                            <div>
                                <div class="font-medium">Powder Coating Booths</div>
                                <div class="text-xs text-orange-100">Application environments</div>
                            </div>
                        </a>
                        <a href="conveyor.php" class="py-3 text-white hover:text-orange-100 transition-colors duration-200 flex items-center gap-3 border-b border-orange-300" style="touch-action: manipulation; -webkit-tap-highlight-color: transparent;">
                            <i class="fas fa-conveyor-belt text-lg"></i> 
                            <div>
                                <div class="font-medium">Conveyor Systems</div>
                                <div class="text-xs text-orange-100">Material handling solutions</div>
                            </div>
                        </a>
                        <a href="liquid.php" class="py-3 text-white hover:text-orange-100 transition-colors duration-200" style="touch-action: manipulation; -webkit-tap-highlight-color: transparent;">
                            <i class="fas fa-fill-drip text-lg"></i> 
                            <div>
                                <div class="font-medium">Liquid Painting Booths</div>
                                <div class="text-xs text-orange-100">Wet coating application</div>
                            </div>
                        </a>
                    </div>
                </div>
            </li>

            <li>
                <a href="testimonal.php" class="flex items-center gap-3 px-4 py-3 rounded-lg text-white hover:bg-orange-600 transition-all duration-200" style="touch-action: manipulation; -webkit-tap-highlight-color: transparent;">
                    <div class="w-10 h-10 rounded-full bg-orange-400 flex items-center justify-center">
                        <i class="fas fa-star text-white text-lg"></i>
                    </div>
                    <span class="font-medium text-lg">Testimonials</span>
                </a>
            </li>

            <li>
                <a href="contact.php" class="flex items-center gap-3 px-4 py-3 rounded-lg text-white hover:bg-orange-600 transition-all duration-200" style="touch-action: manipulation; -webkit-tap-highlight-color: transparent;">
                    <div class="w-10 h-10 rounded-full bg-orange-400 flex items-center justify-center">
                        <i class="fas fa-phone-alt text-white text-lg"></i>
                    </div>
                    <span class="font-medium text-lg">Contact Us</span>
                </a>
            </li>
        </ul>
        
        <div class="mt-6 pt-4 border-t border-orange-400 flex flex-col gap-3">
            <a href="tel:+919266729135" class="w-full px-4 py-3 bg-white hover:bg-orange-50 text-orange-600 rounded-lg font-semibold transition-all duration-200 flex items-center justify-center gap-2 shadow-md text-lg" style="touch-action: manipulation; -webkit-tap-highlight-color: transparent;">
                <i class="fas fa-phone-alt"></i> Call Now
            </a>
            
            <a href="contact.php" class="w-full px-4 py-3 border border-white text-white hover:bg-orange-600 rounded-lg font-semibold transition-all duration-200 flex items-center justify-center gap-2 text-lg" style="touch-action: manipulation; -webkit-tap-highlight-color: transparent;">
                <i class="fas fa-envelope"></i> Get Quote
            </a>
        </div>
    </div>
</div>

<!-- SCRIPT -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const menuBtn = document.getElementById("menuBtn");
        const mobileMenu = document.getElementById("mobileMenu");
        const mobileProductToggle = document.getElementById("mobileProductToggle");
        const mobileProductMenu = document.getElementById("mobileProductMenu");

        menuBtn.addEventListener("click", function(e) {
            e.stopPropagation();
            mobileMenu.classList.toggle("hidden");
            // Reset product menu when closing mobile menu
            if (mobileMenu.classList.contains("hidden")) {
                mobileProductMenu.classList.add("hidden");
                const icon = mobileProductToggle.querySelector('i');
                icon.classList.remove('fa-chevron-up');
                icon.classList.add('fa-chevron-down');
            }
        });

        mobileProductToggle.addEventListener("click", function(e) {
            e.stopPropagation();
            mobileProductMenu.classList.toggle("hidden");
            const icon = mobileProductToggle.querySelector('i');
            if (mobileProductMenu.classList.contains("hidden")) {
                icon.classList.remove('fa-chevron-up');
                icon.classList.add('fa-chevron-down');
            } else {
                icon.classList.remove('fa-chevron-down');
                icon.classList.add('fa-chevron-up');
            }
        });

        // Close mobile menu when clicking a link
        const mobileLinks = mobileMenu.querySelectorAll('a');
        mobileLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                e.stopPropagation();
                mobileMenu.classList.add("hidden");
                mobileProductMenu.classList.add("hidden");
                const icon = mobileProductToggle.querySelector('i');
                icon.classList.remove('fa-chevron-up');
                icon.classList.add('fa-chevron-down');
            });
        });

        // Close mobile menu when clicking outside
        document.addEventListener('click', function(e) {
            if (!mobileMenu.contains(e.target) && !menuBtn.contains(e.target)) {
                mobileMenu.classList.add("hidden");
                mobileProductMenu.classList.add("hidden");
                const icon = mobileProductToggle.querySelector('i');
                icon.classList.remove('fa-chevron-up');
                icon.classList.add('fa-chevron-down');
            }
        });

        // Prevent mobile menu from closing when clicking inside it
        mobileMenu.addEventListener('click', function(e) {
            e.stopPropagation();
        });
    });
</script>

</body>
</html>