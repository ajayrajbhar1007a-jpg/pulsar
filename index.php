<?php include 'include/header.php' ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Full Screen Advanced Slider</title>

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- ✅ AOS CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />

    <!-- Slick CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css" />

    <style>
        /* ✅ Soft Floating Animation */
        @keyframes smoothFloat {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-6px);
            }
        }

        .float-card:hover {
            animation: smoothFloat 2s ease-in-out infinite;
        }

        /* ✅ Ripple Button Effect */
        .ripple-btn {
            position: relative;
            overflow: hidden;
        }

        .ripple-btn:after {
            content: "";
            position: absolute;
            width: 0px;
            height: 0px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.3);
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            transition: 0.5s;
        }

        .ripple-btn:hover:after {
            width: 200px;
            height: 200px;
        }

        /* Slick slider customization */
        .testimonial-slider .slick-prev:before,
        .testimonial-slider .slick-next:before {
            color: #0055aa;
            font-size: 24px;
        }

        .testimonial-slider .slick-dots li button:before {
            font-size: 12px;
            color: #0055aa;
        }

        .testimonial-slider .slick-dots li.slick-active button:before {
            color: #0055aa;
        }
    </style>
</head>

<body class="overflow-x-hidden">

<!-- FULL PAGE LOADER -->
<div id="page-loader" class="fixed inset-0 bg-white flex items-center justify-center z-[99999]">
    <div class="flex flex-col items-center gap-4">
        <!-- Spinner -->
        <div class="w-14 h-14 border-4 border-blue-500 border-t-transparent rounded-full animate-spin"></div>
        
        <!-- Loading Text -->
        <p class="text-gray-700 text-lg font-semibold animate-pulse">Loading...</p>
    </div>
</div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>

    <!-- SLIDER MAIN CONTAINER -->
    <div class="relative w-full h-[300px] md:h-[550px] lg:h-[500px] overflow-hidden">

        <!-- Slide Items -->
        <div class="slide active absolute inset-0 opacity-100 transition-all duration-600 ease-out" id="slide-0">
            <img class="w-full h-full object-cover scale-100 transition-all duration-[200ms] ease-in-out" src="assest\img\ecoat\v2E-COAT+3-MASTER.webp" alt="Majestic Mountains">
            <div class="absolute inset-0 bg-gradient-to-r from-black/80 via-black/40 to-transparent"></div>

            <div class="absolute bottom-24 left-5 right-5 text-white max-w-lg opacity-100 slide-content transition-all duration-700"
                data-aos="fade-up" data-aos-duration="900">
                <h3 class="text-2xl sm:text-3xl md:text-5xl font-extrabold mb-4 drop-shadow-lg">We Are Leader In</h3>
                <p class="text-sm sm:text-base md:text-xl mb-6 drop-shadow-lg">High-Quality Powder Coating Services</p>
                <a href="about.php" class="bg-indigo-500 hover:bg-indigo-600 px-6 py-2 md:px-8 md:py-3 rounded-full font-bold inline-block shadow-lg text-sm md:text-base">Explore Now</a>
            </div>
        </div>

        <div class="slide absolute inset-0 opacity-0 transition-all duration-700 ease-out" id="slide-1">
            <img class="w-full h-full object-cover" src="assest\img\coatingsystem\conveyor-system.webp" alt="Tropical Paradise">
            <div class="absolute inset-0 bg-gradient-to-r from-black/80 via-black/40 to-transparent"></div>

            <div class="absolute bottom-24 left-5 right-5 text-white max-w-lg opacity-0 slide-content transition-all duration-700"
                data-aos="fade-up" data-aos-duration="900">
                <h3 class="text-2xl sm:text-3xl md:text-5xl font-extrabold mb-4 drop-shadow-lg">Industry Expert</h3>
                <p class="text-sm sm:text-base md:text-xl mb-6 drop-shadow-lg">Advanced Coating Technology Solutions</p>
                <a href="contact.php" class="bg-indigo-500 hover:bg-indigo-600 px-6 py-2 md:px-8 md:py-3 rounded-full font-bold inline-block shadow-lg text-sm md:text-base">Explore Now</a>
            </div>
        </div>

        <div class="slide absolute inset-0 opacity-0 transition-all duration-700 ease-out" id="slide-2">
            <img class="w-full h-full object-cover" src="assest/img/homeimg/slide3.webp" alt="Enchanted Forest">
            <div class="absolute inset-0 bg-gradient-to-r from-black/80 via-black/40 to-transparent"></div>

            <div class="absolute bottom-24 left-5 right-5 text-white max-w-lg opacity-0 slide-content transition-all duration-700"
                data-aos="fade-up" data-aos-duration="900">
                <h3 class="text-2xl sm:text-3xl md:text-5xl font-extrabold mb-4 drop-shadow-lg">Durable & Professional Finishes</h3>
                <p class="text-sm sm:text-base md:text-xl mb-6 drop-shadow-lg">Discover the Technology Solutions.</p>
                <a href="about.php" class="bg-indigo-500 hover:bg-indigo-600 px-6 py-2 md:px-8 md:py-3 rounded-full font-bold inline-block shadow-lg text-sm md:text-base">Explore Now</a>
            </div>
        </div>

        <div class="slide absolute inset-0 opacity-0 transition-all duration-700 ease-out" id="slide-3">
            <img class="w-full h-full object-cover" src="assest/img/homeimg/slide4.webp" alt="Aurora Borealis">
            <div class="absolute inset-0 bg-gradient-to-r from-black/80 via-black/40 to-transparent"></div>

            <div class="absolute bottom-24 left-5 right-5 text-white max-w-lg opacity-0 slide-content transition-all duration-700"
                data-aos="fade-up" data-aos-duration="900">
                <h3 class="text-2xl sm:text-3xl md:text-5xl font-extrabold mb-4 drop-shadow-lg">Aurora Borealis</h3>
                <p class="text-sm sm:text-base md:text-xl mb-6 drop-shadow-lg">Witness the spectacular Arctic night sky.</p>
                <a href="contact.php" class="bg-indigo-500 hover:bg-indigo-600 px-6 py-2 md:px-8 md:py-3 rounded-full font-bold inline-block shadow-lg text-sm md:text-base">Explore Now</a>
            </div>
        </div>
        <!-- Navigation Buttons -->
      <!-- Navigation Buttons - REMOVED -->
<!-- 
<button
    id="prev-btn"
    class="absolute top-1/3 left-2 md:left-8 
     -translate-y-1/2 bg-white/20 backdrop-blur-md 
     border border-white/30 text-white 
     w-12 h-12 md:w-14 md:h-14 
     rounded-full flex items-center justify-center 
     hover:bg-white/40 hover:scale-110 transition-all duration-300 shadow-lg">
    <i class="fas fa-chevron-left text-xl md:text-3xl"></i>
</button>

<button
    id="next-btn"
    class="absolute top-1/3 right-2 md:right-8 
     -translate-y-1/2 bg-white/20 backdrop-blur-md 
     border border-white/30 text-white 
     w-12 h-12 md:w-14 md:h-14 
     rounded-full flex items-center justify-center 
     hover:bg-white/40 hover:scale-110 transition-all duration-300 shadow-lg">
    <i class="fas fa-chevron-right text-xl md:text-3xl"></i>
</button>
-->

<!-- Slide Counter -->
<div
    class="absolute top-6 right-4 md:right-8 
     bg-black/50 backdrop-blur-md text-white 
     px-4 py-1 md:px-6 md:py-2 
     rounded-full text-sm md:text-base font-semibold shadow-lg z-10">
    <span id="current-slide">1</span> / 4
</div>


        <!-- Thumbnails -->
        <div class="absolute bottom-6 left-1/2 -translate-x-1/2 flex gap-2 sm:gap-4">
            <div class="thumbnail active border-2 border-sky-500 rounded-lg w-16 h-12 sm:w-28 sm:h-20 overflow-hidden cursor-pointer" data-slide="0">
                <img class="w-full h-full object-cover" src="assest\img\ecoat\v2E-COAT+3-MASTER.webp" alt="Thumbnail 1">
            </div>
            <div class="thumbnail w-16 h-12 sm:w-28 sm:h-20 overflow-hidden rounded-lg cursor-pointer opacity-70 hover:opacity-100 border-2 border-sky-500" data-slide="1">
                <img class="w-full h-full object-cover" src="assest\img\coatingsystem\conveyor-system.webp" alt="Thumbnail 2">
            </div>
            <div class="thumbnail w-16 h-12 sm:w-28 sm:h-20 overflow-hidden rounded-lg cursor-pointer opacity-70 hover:opacity-100 border-2 border-sky-500" data-slide="2">
                <img class="w-full h-full object-cover" src="assest/img/homeimg/slide3.webp" alt="Thumbnail 3">
            </div>
            <div class="thumbnail w-16 h-12 sm:w-28 sm:h-20 overflow-hidden rounded-lg cursor-pointer opacity-70 hover:opacity-100 border-2 border-sky-500" data-slide="3">
                <img class="w-full h-full object-cover" src="assest/img/homeimg/slide4.webp" alt="Thumbnail 4">
            </div>
        </div>

    </div>


    <!-- About Start -->
    <div class="w-full py-12 bg-gray-100">
        <div class="container mx-auto px-4">
            <div class="grid lg:grid-cols-2 gap-10">

                <!-- Left Image -->
                <div class="flex justify-center items-center"
                    data-aos="fade-right"
                    data-aos-duration="1000"
                    data-aos-delay="100">
                    <img class="w-full h-auto rounded-lg shadow-sm hover:scale-105 transition-transform duration-500"
                        src="assest\img\egun\E-GUN+3.png" alt="">
                </div>

                <!-- Right Content -->
                <div data-aos="fade-left"
                    data-aos-duration="1000"
                    data-aos-delay="200">

                    <h6 class="text-start text-[#0055aa] bg-white inline-block px-2"
                        data-aos="fade-down"
                        data-aos-duration="800"
                        data-aos-delay="300"></h6>

                    <h1 class="text-3xl lg:text-4xl font-bold mb-4 text-gray-800 animate__animated animate__heartBeat animate__slow">
                        Welcome To Pulsar Coating
                    </h1>

                    <p class="text-gray-600 mb-4"
                        data-aos="fade-up"
                        data-aos-duration="1000"
                        data-aos-delay="500">
                        At Pulsar Coating, we specialize in high-quality powder coating services that transform and protect
                        a wide range of surfaces. Our mission is to provide exceptional finishes that enhance both
                        the aesthetic appeal and durability of your projects. From the initial consultation to the final product,
                        we work closely with our clients to bring their visions to life.
                        Our skilled team is dedicated to using the latest technologies and techniques to ensure that every project meets the
                        highest standards of quality and precision
                    </p>

                    <p class="text-gray-600 mb-6"
                        data-aos="fade-up"
                        data-aos-duration="1000"
                        data-aos-delay="600">
                        Whether you're a business owner looking to revitalize your products or an individual seeking a custom touch for your personal items, we
                        have the expertise and equipment to meet your needs. Pulsar Coating Equipments Private Limited, an Indian company that manufactures and supplies equipment for liquid
                        and powder coating, or to the conformal coating services offered by Pulsar Manufacturing,
                        .and
                        finishes to ensure a perfect match for every application.
                    </p>

                    <p class="text-gray-600 mb-6"
                        data-aos="fade-up"
                        data-aos-duration="1000"
                        data-aos-delay="600">
                        Leveraging on our expertise of manufacturing, supplying and exporting quality paint shop equipments, we are gaining a commendable foothold in the national
                        and international markets. Our range includes Powder Coating Equipment, Electrostatic paint/lacquer spraying Equipment, Diaphragm Pump, Paint Regulator and Paint Stirrer.
                        Manufactured using quality raw material these are being widely accepted for various applications in paint shop industry.
                    </p>

                    <a href="about.php"
                        data-aos="flip-up"
                        data-aos-duration="1000"
                        data-aos-delay="700"
                        class="inline-block bg-[#0055aa] text-white font-medium py-3 px-8 rounded-full hover:bg-[#003d7a] hover:scale-110 transition-all duration-300 shadow-lg hover:shadow-xl">
                        Read More
                    </a>
                </div>

            </div>
        </div>
    </div>
    <!----about end------>

    <!-- Why Choose Us Section -->
    <section class="w-full py-16 bg-gray-100">
        <div class="max-w-7xl mx-auto px-6 lg:px-12">
            <div class="grid lg:grid-cols-2 gap-12 items-center">

                <!-- Left Content -->
                <div data-aos="fade-right">

                    <h6 class="text-lg font-semibold text-[#0055aa] bg-white/80 inline-block px-3 py-1 rounded-md shadow animate-zoom-in">
                        Why Choose Us
                    </h6>

                    <h1 class="text-4xl font-extrabold text-gray-800 mt-3 animate__animated animate__tada">
                        Why People Trust Us?
                    </h1>

                    <div class="mt-6 space-y-6">

                        <div data-aos="fade-up" data-aos-delay="200">
                            <h4 class="text-xl font-bold text-gray-800 flex items-center gap-2 animate__animated rubberBand">
                                <i class="fas fa-star text-[#0055aa] "></i>
                                Exceptional Quality
                            </h4>
                            <p class="text-gray-600">
                                We deliver premium powder coating finishes that are stunning and long-lasting, crafted with expert precision.
                            </p>
                        </div>

                        <div data-aos="fade-up" data-aos-delay="300">
                            <h4 class="text-xl font-bold text-gray-800 flex items-center gap-2 animate__animated animate__rubberBand">
                                <i class="fas fa-tools text-[#0055aa]"></i>
                                Custom Solutions
                            </h4>
                            <p class="text-gray-600">
                                From businesses to individuals, our wide range of colors, textures, and finishes bring your ideas to life.
                            </p>
                        </div>

                        <div data-aos="fade-up" data-aos-delay="400">
                            <h4 class="text-xl font-bold text-gray-800 flex items-center gap-2 animate__animated animate__rubberBand">
                                <i class="fas fa-leaf text-[#0055aa]"></i>
                                Eco-Friendly Practices
                            </h4>
                            <p class="text-gray-600">
                                We follow sustainable coating methods that protect products while reducing environmental impact.
                            </p>
                        </div>

                    </div>
                </div>

                <!-- Right Image -->
                <div class="flex justify-center" data-aos="fade-left" data-aos-delay="300">
                    <img src="assest\img\coatingsystem\CATAPHORESIS-SYSTEMS.webp"
                        class="w-full rounded-xl shadow-xl hover:scale-105 transition-all duration-700">
                </div>

            </div>
        </div>
    </section>

    <!---------section end----->

    <!-- ✅ Cards Container -->
    <div class="max-w-7xl mx-auto flex flex-wrap justify-center gap-8 py-12">

        <!-- ========================================= -->
        <!--               CARD 1                     -->
        <!-- ========================================= -->
        <div
            data-aos="zoom-in-up"
            data-aos-duration="900"
            class="group w-full max-w-sm bg-white border-2 border-green-300 rounded-3xl overflow-hidden 
             transition-all duration-700 hover:shadow-2xl hover:scale-105 hover:-rotate-1">

            <!-- Image -->
            <div class="relative overflow-hidden">
                <img src="assest/img/ecoat/E-LAB.webp"
                    class="p-8 rounded-t-3xl transition-all duration-700 group-hover:scale-110 group-hover:rotate-3">
            </div>

            <!-- Content -->
            <div class="px-6 pb-6">
                <h5 class="text-xl font-bold mb-4 group-hover:text-green-700 transition-colors">
                    Welcome To Pulsar Coating
                </h5>

                <div class="flex items-center mb-5">
                    <div class="flex items-center space-x-1">
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                        </svg>
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                        </svg>
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                        </svg>
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                        </svg>
                        <svg class="w-5 h-5 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                        </svg>
                    </div>
                    <span class="bg-green-100 text-green-800 text-sm font-bold px-3 py-1 rounded-full ml-3">4.0</span>
                </div>

                <!-- Stars -->
                <div class="flex items-center mb-5">
                    <div class="flex space-x-1">
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 ..." />
                        </svg>
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 ..." />
                        </svg>
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 ..." />
                        </svg>
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 ..." />
                        </svg>
                        <svg class="w-5 h-5 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 ..." />
                        </svg>
                    </div>

                </div>

                <!-- Button -->
                <a href="contact.php">
                    <button
                        class="w-full text-white bg-gradient-to-r from-green-600 to-emerald-600 
                         font-bold rounded-xl text-sm px-6 py-3 transition-all duration-500 
                         hover:scale-110 hover:shadow-xl">
                        Order Now
                    </button>
                </a>
            </div>
        </div>


        <!-- ========================================= -->
        <!--               CARD 2                     -->
        <!-- ========================================= -->
        <div
            data-aos="zoom-in-up"
            data-aos-duration="900"
            class="group w-full max-w-sm bg-white border-2 border-green-300 rounded-3xl overflow-hidden 
             transition-all duration-700 hover:shadow-2xl hover:scale-105 hover:-rotate-1">

            <div class="relative overflow-hidden">
                <img src="assest/img/ecoat/E-COAT+3-MASTER.webp"
                    class="p-8 rounded-t-3xl transition-all duration-700 group-hover:scale-110 group-hover:rotate-3">
            </div>

            <div class="px-6 pb-6">
                <h5 class="text-xl font-bold mb-4 group-hover:text-green-700 transition-colors">
                    Welcome To Pulsar Coating
                </h5>

                <div class="flex items-center mb-5">
                    <div class="flex items-center space-x-1">
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                        </svg>
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                        </svg>
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                        </svg>
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                        </svg>
                        <svg class="w-5 h-5 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                        </svg>
                    </div>
                    <span class="bg-green-100 text-green-800 text-sm font-bold px-3 py-1 rounded-full ml-3">4.0</span>
                </div>

                <div class="flex items-center mb-5">
                    <div class="flex space-x-1">
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 ..." />
                        </svg>
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 ..." />
                        </svg>
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 ..." />
                        </svg>
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 ..." />
                        </svg>
                        <svg class="w-5 h-5 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 ..." />
                        </svg>
                    </div>

                </div>

                <a href="contact.php">
                    <button
                        class="w-full text-white bg-gradient-to-r from-green-600 to-emerald-600 
                         font-bold rounded-xl text-sm px-6 py-3 transition-all duration-500 
                         hover:scale-110 hover:shadow-xl">
                        Order Now
                    </button>
                </a>
            </div>
        </div>


        <!-- ========================================= -->
        <!--               CARD 3                     -->
        <!-- ========================================= -->
        <div
            data-aos="zoom-in-up"
            data-aos-duration="900"
            class="group w-full max-w-sm bg-white border-2 border-green-300 rounded-3xl overflow-hidden 
             transition-all duration-700 hover:shadow-2xl hover:scale-105 hover:-rotate-1">

            <div class="relative overflow-hidden">
                <img src="assest/img/erobot/UrunlerToplu-v2-1_result.webp"
                    class="p-8 rounded-t-3xl transition-all duration-700 group-hover:scale-110 group-hover:rotate-3">
            </div>

            <div class="px-6 pb-6">
                <h5 class="text-xl font-bold mb-4 group-hover:text-green-700 transition-colors">
                    Welcome To Pulsar Coating
                </h5>
                <div class="flex items-center mb-5">
                    <div class="flex items-center space-x-1">
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                        </svg>
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                        </svg>
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                        </svg>
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                        </svg>
                        <svg class="w-5 h-5 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                        </svg>
                    </div>
                    <span class="bg-green-100 text-green-800 text-sm font-bold px-3 py-1 rounded-full ml-3">4.0</span>
                </div>

                <div class="flex items-center mb-5">
                    <div class="flex space-x-1">
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 ..." />
                        </svg>
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 ..." />
                        </svg>
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 ..." />
                        </svg>
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 ..." />
                        </svg>
                        <svg class="w-5 h-5 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 ..." />
                        </svg>
                    </div>

                </div>

                <a href="contact.php">
                    <button
                        class="w-full text-white bg-gradient-to-r from-green-600 to-emerald-600 
                         font-bold rounded-xl text-sm px-6 py-3 transition-all duration-500 
                         hover:scale-110 hover:shadow-xl">
                        Order Now
                    </button>
                </a>
            </div>
        </div>


        <!-- ========================================= -->
        <!-- CARD 4 / CARD 5 / CARD 6 (Same Design) -->
        <!-- बस images बदल देना -->
        <!-- ========================================= -->

        <!-- CARD 4 -->
        <div data-aos="zoom-in-up" data-aos-duration="900"
            class="group w-full max-w-sm bg-white border-2 border-green-300 rounded-3xl overflow-hidden 
                transition-all duration-700 hover:shadow-2xl hover:scale-105 hover:-rotate-1">
            <div class="overflow-hidden">
                <img src="assest\img\econtrol\E-CONTROL+3-01_result.webp"
                    class="p-8 rounded-t-3xl transition-all duration-700 group-hover:scale-110 group-hover:rotate-3">
            </div>
            <div class="px-6 pb-6">
                <h5 class="text-xl font-bold mb-4 group-hover:text-green-700">Welcome To Pulsar Coating</h5>

                <div class="flex items-center mb-5">
                    <div class="flex items-center space-x-1">
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                        </svg>
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                        </svg>
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                        </svg>
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                        </svg>
                        <svg class="w-5 h-5 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                        </svg>
                    </div>
                    <span class="bg-green-100 text-green-800 text-sm font-bold px-3 py-1 rounded-full ml-3">4.0</span>
                </div>
                <a href="contact.php"><button class="w-full bg-green-600 text-white font-bold rounded-xl px-6 py-3 hover:scale-110">Order Now</button></a>
            </div>
        </div>

        <!-- CARD 5 -->
        <div data-aos="zoom-in-up" data-aos-duration="900"
            class="group w-full max-w-sm bg-white border-2 border-green-300 rounded-3xl overflow-hidden 
                transition-all duration-700 hover:shadow-2xl hover:scale-105 hover:-rotate-1">
            <div class="overflow-hidden">
                <img src="assest\img\egun\E-GUN+3.png"
                    class="p-8 rounded-t-3xl transition-all duration-700 group-hover:scale-110 group-hover:rotate-3">
            </div>
            <div class="px-6 pb-6">
                <h5 class="text-xl font-bold mb-4 group-hover:text-green-700">Welcome To Pulsar Coating</h5>

                <div class="flex items-center mb-5">
                    <div class="flex items-center space-x-1">
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                        </svg>
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                        </svg>
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                        </svg>
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                        </svg>
                        <svg class="w-5 h-5 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                        </svg>
                    </div>
                    <span class="bg-green-100 text-green-800 text-sm font-bold px-3 py-1 rounded-full ml-3">4.0</span>
                </div>
                <a href="contact.php"><button class="w-full bg-green-600 text-white font-bold rounded-xl px-6 py-3 hover:scale-110">Order Now</button></a>
            </div>
        </div>

        <!-- CARD 6 -->
        <div data-aos="zoom-in-up" data-aos-duration="900"
            class="group w-full max-w-sm bg-white border-2 border-green-300 rounded-3xl overflow-hidden 
                transition-all duration-700 hover:shadow-2xl hover:scale-105 hover:-rotate-1">
            <div class="overflow-hidden">
                <img src="assest\img\erobot\e-sense-2.webp"
                    class="p-8 rounded-t-3xl transition-all duration-700 group-hover:scale-110 group-hover:rotate-3">
            </div>
            <div class="px-6 pb-6">
                <h5 class="text-xl font-bold mb-4 group-hover:text-green-700">Welcome To Pulsar Coating</h5>

                <div class="flex items-center mb-5">
                    <div class="flex items-center space-x-1">
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                        </svg>
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                        </svg>
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                        </svg>
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                        </svg>
                        <svg class="w-5 h-5 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                        </svg>
                    </div>
                    <span class="bg-green-100 text-green-800 text-sm font-bold px-3 py-1 rounded-full ml-3">4.0</span>
                </div>


                <a href="contact.php"><button class="w-full bg-green-600 text-white font-bold rounded-xl px-6 py-3 hover:scale-110">Order Now</button></a>
            </div>
        </div>

    </div>

    <!-- 🌟 Testimonial Section -->
    <section class="py-16 bg-gray-100" id="testimonials">
        <div class="max-w-6xl mx-auto px-6 text-center">
            <h6 class="inline-block bg-white text-[#0055aa] font-semibold px-4 py-1 rounded-full border border-[#0055aa] mb-3">
                Testimonial
            </h6>
            <h1 class="text-4xl md:text-5xl font-bold mb-10 text-gray-800">
                What Our Clients Say!
            </h1>

            <!-- ✅ Slick Slider -->
            <div class="testimonial-slider">

                <!-- Testimonial 1 -->
                <div class="bg-white rounded-2xl shadow-lg p-8 mx-4 animate__animated animate__zoomInDown">
                    <div class="w-24 h-24 mx-auto mb-4 rounded-full overflow-hidden">
                        <img src="https://i.pravatar.cc/150?img=1" alt="Rahul" class="w-full h-full object-cover">
                    </div>
                    <h5 class="text-xl font-bold text-gray-900 mb-1">Rahul Mehta</h5>
                    <p class="text-sm text-gray-500 mb-3">Manufacturing Head</p>
                    <p class="text-gray-600 italic">"Their solutions improved our production efficiency while keeping quality consistent."</p>
                </div>

                <!-- Testimonial 2 -->
                <div class="bg-white rounded-2xl shadow-lg p-8 mx-4 animate__animated animate__zoomInDown">
                    <div class="w-24 h-24 mx-auto mb-4 rounded-full overflow-hidden">
                        <img src="https://i.pravatar.cc/150?img=2" alt="Priya" class="w-full h-full object-cover">
                    </div>
                    <h5 class="text-xl font-bold text-gray-900 mb-1">Priya Sharma</h5>
                    <p class="text-sm text-gray-500 mb-3">Operations Manager</p>
                    <p class="text-gray-600 italic">"Energy-efficient systems that helped us cut costs without compromising performance."</p>
                </div>

                <!-- Testimonial 3 -->
                <div class="bg-white rounded-2xl shadow-lg p-8 mx-4 animate__animated animate__zoomInDown">
                    <div class="w-24 h-24 mx-auto mb-4 rounded-full overflow-hidden">
                        <img src="https://i.pravatar.cc/150?img=3" alt="Amit" class="w-full h-full object-cover">
                    </div>
                    <h5 class="text-xl font-bold text-gray-900 mb-1">Amit Verma</h5>
                    <p class="text-sm text-gray-500 mb-3">Production Supervisor</p>
                    <p class="text-gray-600 italic">"Professional service with advanced technology. The workflow is seamless now."</p>
                </div>

                <!-- Testimonial 4 -->
                <div class="bg-white rounded-2xl shadow-lg p-8 mx-4 animate__animated animate__zoomInDown">
                    <div class="w-24 h-24 mx-auto mb-4 rounded-full overflow-hidden">
                        <img src="https://i.pravatar.cc/150?img=4" alt="Sneha" class="w-full h-full object-cover">
                    </div>
                    <h5 class="text-xl font-bold text-gray-900 mb-1">Sneha Kapoor</h5>
                    <p class="text-sm text-gray-500 mb-3">Quality Analyst</p>
                    <p class="text-gray-600 italic">"High-quality results and timely delivery. Truly exceeded our expectations."</p>
                </div>

                <!-- Testimonial 5 -->
                <div class="bg-white rounded-2xl shadow-lg p-8 mx-4 animate__animated animate__zoomInDown">
                    <div class="w-24 h-24 mx-auto mb-4 rounded-full overflow-hidden">
                        <img src="https://i.pravatar.cc/150?img=5" alt="Vikram" class="w-full h-full object-cover">
                    </div>
                    <h5 class="text-xl font-bold text-gray-900 mb-1">Vikram Singh</h5>
                    <p class="text-sm text-gray-500 mb-3">Plant Manager</p>
                    <p class="text-gray-600 italic">"The best investment we made. Improved productivity and reduced downtime."</p>
                </div>

            </div>
        </div>
    </section>

    <?php include 'include/footer.php'; ?>

    <!-- ✅ AOS JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    <script>
        AOS.init({
            once: true
        });

        AOS.init({
            duration: 900,
            once: true
        });

        $(document).ready(function() {
            $('.testimonial-slider').slick({
                dots: true,
                infinite: true,
                speed: 600,
                slidesToShow: 3,
                slidesToScroll: 1,
                autoplay: true,
                autoplaySpeed: 2500,
                arrows: true,
                responsive: [{
                        breakpoint: 1024,
                        settings: {
                            slidesToShow: 2
                        }
                    },
                    {
                        breakpoint: 640,
                        settings: {
                            slidesToShow: 1
                        }
                    }
                ]
            });
        });


       // <!---JAVASCRIPT---- >

        let currentSlide = 0;
        const totalSlides = 4;
        let autoPlayInterval;

        const slides = document.querySelectorAll('.slide');
        const thumbnails = document.querySelectorAll('.thumbnail');

        function showSlide(index) {
            slides.forEach(slide => slide.classList.add("opacity-0"));
            slides.forEach(slide => slide.classList.remove("opacity-100"));

            slides[index].classList.remove("opacity-0");
            slides[index].classList.add("opacity-100");

            thumbnails.forEach(t => t.classList.remove("border-white", "opacity-100"));
            thumbnails.forEach(t => t.classList.add("opacity-70"));

            thumbnails[index].classList.add("border-2", "border-white", "opacity-100");

            document.getElementById('current-slide').innerText = index + 1;
            currentSlide = index;

            // ✅ Re-trigger AOS on slide change
            AOS.refreshHard();
        }

        function nextSlide() {
            currentSlide = (currentSlide + 1) % totalSlides;
            showSlide(currentSlide);
            resetAuto();
        }

        function prevSlide() {
            currentSlide = (currentSlide - 1 + totalSlides) % totalSlides;
            showSlide(currentSlide);
            resetAuto();
        }

        function autoPlay() {
            autoPlayInterval = setInterval(nextSlide, 2000);
        }

        function resetAuto() {
            clearInterval(autoPlayInterval);
            autoPlay();
        }

        document.addEventListener("DOMContentLoaded", () => {
            showSlide(0);
            autoPlay();

            document.getElementById("next-btn").addEventListener("click", nextSlide);
            document.getElementById("prev-btn").addEventListener("click", prevSlide);

            thumbnails.forEach((thumb, i) => {
                thumb.addEventListener("click", () => showSlide(i));
            });
        });
        
        
        document.addEventListener("DOMContentLoaded", () => {
    let currentIndex = 0;
    const slides = document.querySelectorAll(".slide");
    const thumbnails = document.querySelectorAll(".thumbnail");
    const totalSlides = slides.length;
    const currentSlideIndicator = document.getElementById("current-slide");

    let startX = 0;
    let isDragging = false;

    const slider = document.querySelector(".relative.w-full");

    // Show Slide Function
    function showSlide(index) {
        slides.forEach((slide, i) => {
            slide.classList.toggle("opacity-100", i === index);
            slide.classList.toggle("opacity-0", i !== index);

            const content = slide.querySelector(".slide-content");
            if (content) {
                content.classList.toggle("opacity-100", i === index);
                content.classList.toggle("opacity-0", i !== index);
            }
        });

        thumbnails.forEach((thumb, i) => {
            thumb.classList.toggle("active", i === index);
            thumb.classList.toggle("opacity-70", i !== index);
        });

        currentSlideIndicator.textContent = index + 1;
    }

    // Thumbnail click
    thumbnails.forEach(thumb => {
        thumb.addEventListener("click", () => {
            currentIndex = parseInt(thumb.dataset.slide);
            showSlide(currentIndex);
        });
    });

    // Touch start (mobile)
    slider.addEventListener("touchstart", (e) => {
        startX = e.touches[0].clientX;
        isDragging = true;
    });

    // Touch move
    slider.addEventListener("touchmove", (e) => {
        if (!isDragging) return;
        let diff = e.touches[0].clientX - startX;

        if (Math.abs(diff) > 80) {
            if (diff < 0) nextSlide();
            else prevSlide();
            isDragging = false;
        }
    });

    // Touch end
    slider.addEventListener("touchend", () => {
        isDragging = false;
    });

    // Mouse drag - Desktop
    slider.addEventListener("mousedown", (e) => {
        startX = e.clientX;
        isDragging = true;
    });

    slider.addEventListener("mousemove", (e) => {
        if (!isDragging) return;

        let diff = e.clientX - startX;

        if (Math.abs(diff) > 100) {
            if (diff < 0) nextSlide();
            else prevSlide();
            isDragging = false;
        }
    });

    slider.addEventListener("mouseup", () => {
        isDragging = false;
    });

    slider.addEventListener("mouseleave", () => {
        isDragging = false;
    });

    // Next & Previous Functions
    function nextSlide() {
        currentIndex = (currentIndex + 1) % totalSlides;
        showSlide(currentIndex);
    }

    function prevSlide() {
        currentIndex = (currentIndex - 1 + totalSlides) % totalSlides;
        showSlide(currentIndex);
    }

});

  window.addEventListener("load", function () {
        const loader = document.getElementById("page-loader");
        loader.classList.add("opacity-0", "transition-all", "duration-700");

        setTimeout(() => {
            loader.style.display = "none";
        }, 700); // Match the fade-out duration
    });
    </script>

</body>


</html>