<?php include 'include/header.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Advanced Testimonial Cards</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    animation: {
                        'fade-in-up': 'fadeInUp 0.8s ease-out forwards',
                        'pulse-slow': 'pulse 4s infinite',
                        'float': 'float 6s ease-in-out infinite',
                        'bounce-gentle': 'bounceGentle 3s infinite',
                        'slide-in-right': 'slideInRight 0.8s ease-out forwards',
                        'slide-in-left': 'slideInLeft 0.8s ease-out forwards',
                        'zoom-in': 'zoomIn 0.6s ease-out forwards',
                        'rotate-in': 'rotateIn 0.8s ease-out forwards',
                        'flip-in': 'flipIn 1s ease-out forwards',
                        'glow': 'glow 2s ease-in-out infinite alternate',
                        'text-shimmer': 'textShimmer 3s ease-in-out infinite',
                        'star-pulse': 'starPulse 2s ease-in-out infinite',
                    },
                    keyframes: {
                        fadeInUp: {
                            '0%': { opacity: '0', transform: 'translateY(40px) scale(0.95)' },
                            '100%': { opacity: '1', transform: 'translateY(0) scale(1)' }
                        },
                        float: {
                            '0%, 100%': { transform: 'translateY(0) rotate(0deg)' },
                            '33%': { transform: 'translateY(-15px) rotate(2deg)' },
                            '66%': { transform: 'translateY(-8px) rotate(-1deg)' }
                        },
                        bounceGentle: {
                            '0%, 100%': { transform: 'translateY(0)' },
                            '50%': { transform: 'translateY(-12px)' }
                        },
                        slideInRight: {
                            '0%': { opacity: '0', transform: 'translateX(50px) skewX(-5deg)' },
                            '100%': { opacity: '1', transform: 'translateX(0) skewX(0)' }
                        },
                        slideInLeft: {
                            '0%': { opacity: '0', transform: 'translateX(-50px) skewX(5deg)' },
                            '100%': { opacity: '1', transform: 'translateX(0) skewX(0)' }
                        },
                        zoomIn: {
                            '0%': { opacity: '0', transform: 'scale(0.8) rotate(-5deg)' },
                            '100%': { opacity: '1', transform: 'scale(1) rotate(0)' }
                        },
                        rotateIn: {
                            '0%': { opacity: '0', transform: 'rotate(-15deg) scale(0.8)' },
                            '100%': { opacity: '1', transform: 'rotate(0) scale(1)' }
                        },
                        flipIn: {
                            '0%': { opacity: '0', transform: 'rotateY(90deg) scale(0.8)' },
                            '100%': { opacity: '1', transform: 'rotateY(0) scale(1)' }
                        },
                        glow: {
                            '0%': { boxShadow: '0 0 20px rgba(59, 130, 246, 0.2)' },
                            '100%': { boxShadow: '0 0 30px rgba(59, 130, 246, 0.4), 0 0 40px rgba(99, 102, 241, 0.2)' }
                        },
                        textShimmer: {
                            '0%': { backgroundPosition: '-200% center' },
                            '100%': { backgroundPosition: '200% center' }
                        },
                        starPulse: {
                            '0%, 100%': { transform: 'scale(1)', opacity: '1' },
                            '50%': { transform: 'scale(1.2)', opacity: '0.8' }
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="min-h-screen bg-gradient-to-br from-gray-50 via-white to-blue-50 py-12 px-4">
    <div class="max-w-7xl mx-auto">
        <!-- Header Section -->
        <div class="text-center mb-16">
            <h1 class="text-4xl md:text-6xl font-bold mb-6 bg-gradient-to-r from-cyan-500 to-blue-600 bg-clip-text text-transparent bg-[length:200%_auto] animate-text-shimmer">
                Client Testimonials
            </h1>
        
        <!-- Testimonial Cards Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            
            <!-- Card 1 - Priya Sharma (Girl) -->
            <div class="group bg-gradient-to-br from-white to-gray-50 rounded-3xl shadow-xl p-8 relative overflow-hidden border border-gray-200 transform transition-all duration-700 hover:-translate-y-4 hover:shadow-2xl hover:glow animate-slide-in-right" style="animation-delay: 0.1s">
                <div class="absolute -top-10 -right-10 text-8xl text-blue-500 opacity-10 group-hover:opacity-20 transition-all duration-1000 group-hover:scale-125 group-hover:rotate-12">
                    <i class="fas fa-quote-right"></i>
                </div>
                <div class="flex items-center mb-6">
                    <div class="relative">
                        <div class="w-20 h-20 rounded-full overflow-hidden border-4 border-blue-500/30 shadow-lg transform transition-all duration-700 group-hover:scale-110 group-hover:rotate-12 group-hover:border-blue-500/60">
                            <img src="https://i.pravatar.cc/150?img=1" alt="Priya Sharma" class="w-full h-full object-cover">
                        </div>
                        <div class="absolute -bottom-2 -right-2 w-8 h-8 bg-green-500 rounded-full flex items-center justify-center border-2 border-white">
                            <i class="fas fa-check text-white text-xs"></i>
                        </div>
                    </div>
                    <div class="ml-6">
                        <h3 class="font-bold text-xl text-gray-800">Priya Sharma</h3>
                        <p class="text-blue-600 text-sm">Marketing Director</p>
                    </div>
                </div>
                <div class="flex mb-6">
                    <span class="text-yellow-400 animate-star-pulse" style="animation-delay: 0s"><i class="fas fa-star"></i></span>
                    <span class="text-yellow-400 animate-star-pulse" style="animation-delay: 0.2s"><i class="fas fa-star"></i></span>
                    <span class="text-yellow-400 animate-star-pulse" style="animation-delay: 0.4s"><i class="fas fa-star"></i></span>
                    <span class="text-yellow-400 animate-star-pulse" style="animation-delay: 0.6s"><i class="fas fa-star"></i></span>
                    <span class="text-yellow-400 animate-star-pulse" style="animation-delay: 0.8s"><i class="fas fa-star"></i></span>
                </div>
                <p class="text-gray-600 mb-6 text-lg leading-relaxed italic">"The service exceeded my expectations. The team was professional, responsive, and delivered outstanding results. I would highly recommend them!"</p>
                <div class="flex items-center text-blue-600 text-sm font-medium">
                    <i class="fas fa-rocket mr-2 animate-bounce-gentle"></i>
                    <span>Project Completed: Brand Strategy</span>
                </div>
            </div>
            
            <!-- Card 2 - Rajesh Kumar (Boy) -->
            <div class="group bg-gradient-to-br from-white to-gray-50 rounded-3xl shadow-xl p-8 relative overflow-hidden border border-gray-200 transform transition-all duration-700 hover:-translate-y-4 hover:shadow-2xl hover:glow animate-slide-in-left" style="animation-delay: 0.2s">
                <div class="absolute -top-10 -right-10 text-8xl text-purple-500 opacity-10 group-hover:opacity-20 transition-all duration-1000 group-hover:scale-125 group-hover:-rotate-12">
                    <i class="fas fa-quote-right"></i>
                </div>
                <div class="flex items-center mb-6">
                    <div class="relative">
                        <div class="w-20 h-20 rounded-full overflow-hidden border-4 border-purple-500/30 shadow-lg transform transition-all duration-700 group-hover:scale-110 group-hover:-rotate-12 group-hover:border-purple-500/60">
                            <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" alt="Rajesh Kumar" class="w-full h-full object-cover">
                        </div>
                        <div class="absolute -bottom-2 -right-2 w-8 h-8 bg-green-500 rounded-full flex items-center justify-center border-2 border-white">
                            <i class="fas fa-check text-white text-xs"></i>
                        </div>
                    </div>
                    <div class="ml-6">
                        <h3 class="font-bold text-xl text-gray-800">Rajesh Kumar</h3>
                        <p class="text-purple-600 text-sm">Software Engineer</p>
                    </div>
                </div>
                <div class="flex mb-6">
                    <span class="text-yellow-400 animate-star-pulse" style="animation-delay: 0s"><i class="fas fa-star"></i></span>
                    <span class="text-yellow-400 animate-star-pulse" style="animation-delay: 0.2s"><i class="fas fa-star"></i></span>
                    <span class="text-yellow-400 animate-star-pulse" style="animation-delay: 0.4s"><i class="fas fa-star"></i></span>
                    <span class="text-yellow-400 animate-star-pulse" style="animation-delay: 0.6s"><i class="fas fa-star"></i></span>
                    <span class="text-yellow-400"><i class="fas fa-star-half-alt"></i></span>
                </div>
                <p class="text-gray-600 mb-6 text-lg leading-relaxed italic">"Outstanding quality and attention to detail. The project was completed ahead of schedule and the communication throughout was excellent."</p>
                <div class="flex items-center text-purple-600 text-sm font-medium">
                    <i class="fas fa-code mr-2 animate-bounce-gentle"></i>
                    <span>Project Completed: Web Application</span>
                </div>
            </div>
            
            <!-- Card 3 - Ananya Patel (Girl) -->
            <div class="group bg-gradient-to-br from-white to-gray-50 rounded-3xl shadow-xl p-8 relative overflow-hidden border border-gray-200 transform transition-all duration-700 hover:-translate-y-4 hover:shadow-2xl hover:glow animate-zoom-in" style="animation-delay: 0.3s">
                <div class="absolute -top-10 -right-10 text-8xl text-cyan-500 opacity-10 group-hover:opacity-20 transition-all duration-1000 group-hover:scale-125 group-hover:rotate-45">
                    <i class="fas fa-quote-right"></i>
                </div>
                <div class="flex items-center mb-6">
                    <div class="relative">
                        <div class="w-20 h-20 rounded-full overflow-hidden border-4 border-cyan-500/30 shadow-lg transform transition-all duration-700 group-hover:scale-110 group-hover:rotate-45 group-hover:border-cyan-500/60">
                            <img src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" alt="Ananya Patel" class="w-full h-full object-cover">
                        </div>
                        <div class="absolute -bottom-2 -right-2 w-8 h-8 bg-green-500 rounded-full flex items-center justify-center border-2 border-white">
                            <i class="fas fa-check text-white text-xs"></i>
                        </div>
                    </div>
                    <div class="ml-6">
                        <h3 class="font-bold text-xl text-gray-800">Ananya Patel</h3>
                        <p class="text-cyan-600 text-sm">Business Owner</p>
                    </div>
                </div>
                <div class="flex mb-6">
                    <span class="text-yellow-400 animate-star-pulse" style="animation-delay: 0s"><i class="fas fa-star"></i></span>
                    <span class="text-yellow-400 animate-star-pulse" style="animation-delay: 0.2s"><i class="fas fa-star"></i></span>
                    <span class="text-yellow-400 animate-star-pulse" style="animation-delay: 0.4s"><i class="fas fa-star"></i></span>
                    <span class="text-yellow-400 animate-star-pulse" style="animation-delay: 0.6s"><i class="fas fa-star"></i></span>
                    <span class="text-yellow-400 animate-star-pulse" style="animation-delay: 0.8s"><i class="fas fa-star"></i></span>
                </div>
                <p class="text-gray-600 mb-6 text-lg leading-relaxed italic">"I've worked with many companies, but this one stands out. Their expertise and dedication helped grow my business by 40% in just 3 months."</p>
                <div class="flex items-center text-cyan-600 text-sm font-medium">
                    <i class="fas fa-chart-line mr-2 animate-bounce-gentle"></i>
                    <span>Project Completed: Business Growth</span>
                </div>
            </div>
            
            <!-- Card 4 - Arjun Singh (Boy) -->
            <div class="group bg-gradient-to-br from-white to-gray-50 rounded-3xl shadow-xl p-8 relative overflow-hidden border border-gray-200 transform transition-all duration-700 hover:-translate-y-4 hover:shadow-2xl hover:glow animate-rotate-in" style="animation-delay: 0.4s">
                <div class="absolute -top-10 -right-10 text-8xl text-green-500 opacity-10 group-hover:opacity-20 transition-all duration-1000 group-hover:scale-125 group-hover:-rotate-45">
                    <i class="fas fa-quote-right"></i>
                </div>
                <div class="flex items-center mb-6">
                    <div class="relative">
                        <div class="w-20 h-20 rounded-full overflow-hidden border-4 border-green-500/30 shadow-lg transform transition-all duration-700 group-hover:scale-110 group-hover:-rotate-45 group-hover:border-green-500/60">
                            <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" alt="Arjun Singh" class="w-full h-full object-cover">
                        </div>
                        <div class="absolute -bottom-2 -right-2 w-8 h-8 bg-green-500 rounded-full flex items-center justify-center border-2 border-white">
                            <i class="fas fa-check text-white text-xs"></i>
                        </div>
                    </div>
                    <div class="ml-6">
                        <h3 class="font-bold text-xl text-gray-800">Arjun Singh</h3>
                        <p class="text-green-600 text-sm">Product Manager</p>
                    </div>
                </div>
                <div class="flex mb-6">
                    <span class="text-yellow-400 animate-star-pulse" style="animation-delay: 0s"><i class="fas fa-star"></i></span>
                    <span class="text-yellow-400 animate-star-pulse" style="animation-delay: 0.2s"><i class="fas fa-star"></i></span>
                    <span class="text-yellow-400 animate-star-pulse" style="animation-delay: 0.4s"><i class="fas fa-star"></i></span>
                    <span class="text-yellow-400 animate-star-pulse" style="animation-delay: 0.6s"><i class="fas fa-star"></i></span>
                    <span class="text-yellow-400"><i class="far fa-star"></i></span>
                </div>
                <p class="text-gray-600 mb-6 text-lg leading-relaxed italic">"Great experience overall. The team was knowledgeable and delivered exactly what we needed. Will definitely work with them again in the future."</p>
                <div class="flex items-center text-green-600 text-sm font-medium">
                    <i class="fas fa-box mr-2 animate-bounce-gentle"></i>
                    <span>Project Completed: Product Launch</span>
                </div>
            </div>
            
            <!-- Card 5 - Kavya Reddy (Girl) -->
            <div class="group bg-gradient-to-br from-white to-gray-50 rounded-3xl shadow-xl p-8 relative overflow-hidden border border-gray-200 transform transition-all duration-700 hover:-translate-y-4 hover:shadow-2xl hover:glow animate-flip-in" style="animation-delay: 0.5s">
                <div class="absolute -top-10 -right-10 text-8xl text-yellow-500 opacity-10 group-hover:opacity-20 transition-all duration-1000 group-hover:scale-125 group-hover:rotate-90">
                    <i class="fas fa-quote-right"></i>
                </div>
                <div class="flex items-center mb-6">
                    <div class="relative">
                        <div class="w-20 h-20 rounded-full overflow-hidden border-4 border-yellow-500/30 shadow-lg transform transition-all duration-700 group-hover:scale-110 group-hover:rotate-90 group-hover:border-yellow-500/60">
                            <img src="https://images.unsplash.com/photo-1544725176-7c40e5a71c5e?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" alt="Kavya Reddy" class="w-full h-full object-cover">
                        </div>
                        <div class="absolute -bottom-2 -right-2 w-8 h-8 bg-green-500 rounded-full flex items-center justify-center border-2 border-white">
                            <i class="fas fa-check text-white text-xs"></i>
                        </div>
                    </div>
                    <div class="ml-6">
                        <h3 class="font-bold text-xl text-gray-800">Kavya Reddy</h3>
                        <p class="text-yellow-600 text-sm">UX Designer</p>
                    </div>
                </div>
                <div class="flex mb-6">
                    <span class="text-yellow-400 animate-star-pulse" style="animation-delay: 0s"><i class="fas fa-star"></i></span>
                    <span class="text-yellow-400 animate-star-pulse" style="animation-delay: 0.2s"><i class="fas fa-star"></i></span>
                    <span class="text-yellow-400 animate-star-pulse" style="animation-delay: 0.4s"><i class="fas fa-star"></i></span>
                    <span class="text-yellow-400 animate-star-pulse" style="animation-delay: 0.6s"><i class="fas fa-star"></i></span>
                    <span class="text-yellow-400 animate-star-pulse" style="animation-delay: 0.8s"><i class="fas fa-star"></i></span>
                </div>
                <p class="text-gray-600 mb-6 text-lg leading-relaxed italic">"The attention to detail and creative approach was impressive. They understood our vision perfectly and delivered beyond our expectations."</p>
                <div class="flex items-center text-yellow-600 text-sm font-medium">
                    <i class="fas fa-palette mr-2 animate-bounce-gentle"></i>
                    <span>Project Completed: UI/UX Design</span>
                </div>
            </div>
            
            <!-- Card 6 - Vikram Joshi (Boy) -->
            <div class="group bg-gradient-to-br from-white to-gray-50 rounded-3xl shadow-xl p-8 relative overflow-hidden border border-gray-200 transform transition-all duration-700 hover:-translate-y-4 hover:shadow-2xl hover:glow animate-float" style="animation-delay: 0.6s">
                <div class="absolute -top-10 -right-10 text-8xl text-red-500 opacity-10 group-hover:opacity-20 transition-all duration-1000 group-hover:scale-125 group-hover:rotate-180">
                    <i class="fas fa-quote-right"></i>
                </div>
                <div class="flex items-center mb-6">
                    <div class="relative">
                        <div class="w-20 h-20 rounded-full overflow-hidden border-4 border-red-500/30 shadow-lg transform transition-all duration-700 group-hover:scale-110 group-hover:rotate-180 group-hover:border-red-500/60">
                            <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" alt="Vikram Joshi" class="w-full h-full object-cover">
                        </div>
                        <div class="absolute -bottom-2 -right-2 w-8 h-8 bg-green-500 rounded-full flex items-center justify-center border-2 border-white">
                            <i class="fas fa-check text-white text-xs"></i>
                        </div>
                    </div>
                    <div class="ml-6">
                        <h3 class="font-bold text-xl text-gray-800">Vikram Joshi</h3>
                        <p class="text-red-600 text-sm">Financial Analyst</p>
                    </div>
                </div>
                <div class="flex mb-6">
                    <span class="text-yellow-400 animate-star-pulse" style="animation-delay: 0s"><i class="fas fa-star"></i></span>
                    <span class="text-yellow-400 animate-star-pulse" style="animation-delay: 0.2s"><i class="fas fa-star"></i></span>
                    <span class="text-yellow-400 animate-star-pulse" style="animation-delay: 0.4s"><i class="fas fa-star"></i></span>
                    <span class="text-yellow-400 animate-star-pulse" style="animation-delay: 0.6s"><i class="fas fa-star"></i></span>
                    <span class="text-yellow-400 animate-star-pulse" style="animation-delay: 0.8s"><i class="fas fa-star"></i></span>
                </div>
                <p class="text-gray-600 mb-6 text-lg leading-relaxed italic">"Professional, efficient, and delivered high-quality work. The team was responsive to feedback and made sure we were happy with the final product."</p>
                <div class="flex items-center text-red-600 text-sm font-medium">
                    <i class="fas fa-chart-bar mr-2 animate-bounce-gentle"></i>
                    <span>Project Completed: Financial Analysis</span>
                </div>
            </div>
            
            <!-- Card 7 - Neha Gupta (Girl) -->
            <div class="group bg-gradient-to-br from-white to-gray-50 rounded-3xl shadow-xl p-8 relative overflow-hidden border border-gray-200 transform transition-all duration-700 hover:-translate-y-4 hover:shadow-2xl hover:glow animate-fade-in-up" style="animation-delay: 0.7s">
                <div class="absolute -top-10 -right-10 text-8xl text-indigo-500 opacity-10 group-hover:opacity-20 transition-all duration-1000 group-hover:scale-125 group-hover:rotate-30">
                    <i class="fas fa-quote-right"></i>
                </div>
                <div class="flex items-center mb-6">
                    <div class="relative">
                        <div class="w-20 h-20 rounded-full overflow-hidden border-4 border-indigo-500/30 shadow-lg transform transition-all duration-700 group-hover:scale-110 group-hover:rotate-30 group-hover:border-indigo-500/60">
                            <img src="https://images.unsplash.com/photo-1517841905240-472988babdf9?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" alt="Neha Gupta" class="w-full h-full object-cover">
                        </div>
                        <div class="absolute -bottom-2 -right-2 w-8 h-8 bg-green-500 rounded-full flex items-center justify-center border-2 border-white">
                            <i class="fas fa-check text-white text-xs"></i>
                        </div>
                    </div>
                    <div class="ml-6">
                        <h3 class="font-bold text-xl text-gray-800">Neha Gupta</h3>
                        <p class="text-indigo-600 text-sm">Content Strategist</p>
                    </div>
                </div>
                <div class="flex mb-6">
                    <span class="text-yellow-400 animate-star-pulse" style="animation-delay: 0s"><i class="fas fa-star"></i></span>
                    <span class="text-yellow-400 animate-star-pulse" style="animation-delay: 0.2s"><i class="fas fa-star"></i></span>
                    <span class="text-yellow-400 animate-star-pulse" style="animation-delay: 0.4s"><i class="fas fa-star"></i></span>
                    <span class="text-yellow-400 animate-star-pulse" style="animation-delay: 0.6s"><i class="fas fa-star"></i></span>
                    <span class="text-yellow-400 animate-star-pulse" style="animation-delay: 0.8s"><i class="fas fa-star"></i></span>
                </div>
                <p class="text-gray-600 mb-6 text-lg leading-relaxed italic">"The content strategy they developed completely transformed our online presence. Our engagement rates have doubled since implementation."</p>
                <div class="flex items-center text-indigo-600 text-sm font-medium">
                    <i class="fas fa-pen-nib mr-2 animate-bounce-gentle"></i>
                    <span>Project Completed: Content Strategy</span>
                </div>
            </div>
            
            <!-- Card 8 - Rohan Malhotra (Boy) -->
            <div class="group bg-gradient-to-br from-white to-gray-50 rounded-3xl shadow-xl p-8 relative overflow-hidden border border-gray-200 transform transition-all duration-700 hover:-translate-y-4 hover:shadow-2xl hover:glow animate-slide-in-right" style="animation-delay: 0.8s">
                <div class="absolute -top-10 -right-10 text-8xl text-pink-500 opacity-10 group-hover:opacity-20 transition-all duration-1000 group-hover:scale-125 group-hover:rotate-15">
                    <i class="fas fa-quote-right"></i>
                </div>
                <div class="flex items-center mb-6">
                    <div class="relative">
                        <div class="w-20 h-20 rounded-full overflow-hidden border-4 border-pink-500/30 shadow-lg transform transition-all duration-700 group-hover:scale-110 group-hover:rotate-15 group-hover:border-pink-500/60">
                            <img src="https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" alt="Rohan Malhotra" class="w-full h-full object-cover">
                        </div>
                        <div class="absolute -bottom-2 -right-2 w-8 h-8 bg-green-500 rounded-full flex items-center justify-center border-2 border-white">
                            <i class="fas fa-check text-white text-xs"></i>
                        </div>
                    </div>
                    <div class="ml-6">
                        <h3 class="font-bold text-xl text-gray-800">Rohan Malhotra</h3>
                        <p class="text-pink-600 text-sm">E-commerce Manager</p>
                    </div>
                </div>
                <div class="flex mb-6">
                    <span class="text-yellow-400 animate-star-pulse" style="animation-delay: 0s"><i class="fas fa-star"></i></span>
                    <span class="text-yellow-400 animate-star-pulse" style="animation-delay: 0.2s"><i class="fas fa-star"></i></span>
                    <span class="text-yellow-400 animate-star-pulse" style="animation-delay: 0.4s"><i class="fas fa-star"></i></span>
                    <span class="text-yellow-400 animate-star-pulse" style="animation-delay: 0.6s"><i class="fas fa-star"></i></span>
                    <span class="text-yellow-400"><i class="fas fa-star-half-alt"></i></span>
                </div>
                <p class="text-gray-600 mb-6 text-lg leading-relaxed italic">"Our e-commerce platform has seen a 60% increase in conversions after their optimizations. The ROI has been incredible."</p>
                <div class="flex items-center text-pink-600 text-sm font-medium">
                    <i class="fas fa-shopping-cart mr-2 animate-bounce-gentle"></i>
                    <span>Project Completed: E-commerce Optimization</span>
                </div>
            </div>
            
            <!-- Card 9 - Sneha Iyer (Girl) -->
            <div class="group bg-gradient-to-br from-white to-gray-50 rounded-3xl shadow-xl p-8 relative overflow-hidden border border-gray-200 transform transition-all duration-700 hover:-translate-y-4 hover:shadow-2xl hover:glow animate-zoom-in" style="animation-delay: 0.9s">
                <div class="absolute -top-10 -right-10 text-8xl text-teal-500 opacity-10 group-hover:opacity-20 transition-all duration-1000 group-hover:scale-125 group-hover:-rotate-30">
                    <i class="fas fa-quote-right"></i>
                </div>
                <div class="flex items-center mb-6">
                    <div class="relative">
                        <div class="w-20 h-20 rounded-full overflow-hidden border-4 border-teal-500/30 shadow-lg transform transition-all duration-700 group-hover:scale-110 group-hover:-rotate-30 group-hover:border-teal-500/60">
                            <img src="https://images.unsplash.com/photo-1580489944761-15a19d654956?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" alt="Sneha Iyer" class="w-full h-full object-cover">
                        </div>
                        <div class="absolute -bottom-2 -right-2 w-8 h-8 bg-green-500 rounded-full flex items-center justify-center border-2 border-white">
                            <i class="fas fa-check text-white text-xs"></i>
                        </div>
                    </div>
                    <div class="ml-6">
                        <h3 class="font-bold text-xl text-gray-800">Sneha Iyer</h3>
                        <p class="text-teal-600 text-sm">Social Media Manager</p>
                    </div>
                </div>
                <div class="flex mb-6">
                    <span class="text-yellow-400 animate-star-pulse" style="animation-delay: 0s"><i class="fas fa-star"></i></span>
                    <span class="text-yellow-400 animate-star-pulse" style="animation-delay: 0.2s"><i class="fas fa-star"></i></span>
                    <span class="text-yellow-400 animate-star-pulse" style="animation-delay: 0.4s"><i class="fas fa-star"></i></span>
                    <span class="text-yellow-400 animate-star-pulse" style="animation-delay: 0.6s"><i class="fas fa-star"></i></span>
                    <span class="text-yellow-400 animate-star-pulse" style="animation-delay: 0.8s"><i class="fas fa-star"></i></span>
                </div>
                <p class="text-gray-600 mb-6 text-lg leading-relaxed italic">"Our social media engagement has skyrocketed since working with this team. Their creative campaigns have brought us thousands of new followers."</p>
                <div class="flex items-center text-teal-600 text-sm font-medium">
                    <i class="fas fa-hashtag mr-2 animate-bounce-gentle"></i>
                    <span>Project Completed: Social Media Campaign</span>
                </div>
            </div>
        </div>
        
        <!-- CTA Button -->
        <div class="text-center mt-20">
          <a href ="index.php">
            <button class="group bg-gradient-to-r from-cyan-500 to-blue-600 hover:from-cyan-600 hover:to-blue-700 text-white font-bold py-4 px-12 rounded-full transition-all duration-500 transform hover:scale-110 shadow-2xl animate-pulse-slow relative overflow-hidden">
                <span class="relative z-10">Read More Testimonials</span>
                <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white to-transparent transform -skew-x-12 -translate-x-full group-hover:translate-x-full transition-transform duration-1000"></div>
            </button>
    </a>
        </div>
    </div>
</body>
</html>