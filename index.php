<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BlackNet - Your Premium Internet Service Provider</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Swiper CSS for Carousel -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>

    <!-- AOS Animation Library -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <!-- Tailwind Config -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            DEFAULT: '#0066cc',
                            dark: '#004999',
                            light: '#3399ff',
                        }
                    },
                    fontFamily: {
                        sans: ['Poppins', 'sans-serif'],
                    },
                }
            }
        }
    </script>

    <!-- Custom Styles -->
    <style type="text/tailwindcss">
        @layer utilities {
            .text-gradient {
                @apply bg-gradient-to-r from-white to-primary-light bg-clip-text text-transparent;
            }

            .btn-primary {
                @apply bg-gradient-to-br from-primary to-primary-dark text-white font-semibold py-3 px-8 rounded-full transition-all duration-300 hover:shadow-xl hover:-translate-y-1 inline-block;
            }

            .btn-outline {
                @apply border-2 border-white text-white font-semibold py-3 px-8 rounded-full transition-all duration-300 hover:bg-white hover:text-primary inline-block;
            }
        }
    </style>

    <!-- Additional Custom Styles -->
    <style>
        /* Fix Swiper height to prevent content cutoff */
        .heroSwiper {
            height: 100vh;
            width: 100%;
        }

        .heroSwiper .swiper-wrapper {
            height: 100%;
        }

        .heroSwiper .swiper-slide {
            height: 100%;
        }

        /* Smooth slide transitions */
        .swiper-slide {
            transition: transform 1s ease-in-out;
        }
    </style>
</head>
<body class="font-sans text-gray-800 overflow-x-hidden">

    <!-- Navigation -->
    <nav class="fixed top-0 left-0 right-0 z-50 bg-black/95 backdrop-blur-md shadow-lg">
        <div class="container mx-auto px-4 py-3">
            <div class="flex items-center justify-between">
                <!-- Logo -->
                <a href="#home" class="flex items-center">
                    <div class="bg-white rounded-full w-12 h-12 md:w-14 md:h-14 flex items-center justify-center p-1 shadow-md hover:shadow-lg transition-all duration-300 hover:scale-105">
                        <img src="./images/logo.png" alt="BlackNet" class="w-full h-full object-contain">
                    </div>
                </a>

                <!-- Mobile Menu Button -->
                <button id="mobileMenuBtn" class="lg:hidden text-white p-2">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path id="menuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        <path id="menuClose" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>

                <!-- Desktop Menu -->
                <ul class="hidden lg:flex items-center space-x-6">
                    <li><a href="#home" class="text-white hover:text-primary-light transition-colors font-medium">HOME</a></li>
                    <li><a href="#internet" class="text-white hover:text-primary-light transition-colors font-medium">INTERNET</a></li>
                    <li><a href="https://shop.vox.co.za/blacknet/connectivity/check" target="_blank" class="text-white hover:text-primary-light transition-colors font-medium">CHECK COVERAGE</a></li>
                    <li><a href="#about" class="text-white hover:text-primary-light transition-colors font-medium">ABOUT US</a></li>
                    <li><a href="#contact" class="text-white hover:text-primary-light transition-colors font-medium">CONTACT</a></li>
                </ul>
            </div>

            <!-- Mobile Menu -->
            <div id="mobileMenu" class="hidden lg:hidden mt-4 pb-4">
                <ul class="flex flex-col space-y-3">
                    <li><a href="#home" class="block text-white hover:text-primary-light transition-colors font-medium py-2 border-b border-gray-700">HOME</a></li>
                    <li><a href="#internet" class="block text-white hover:text-primary-light transition-colors font-medium py-2 border-b border-gray-700">INTERNET</a></li>
                    <li><a href="https://shop.vox.co.za/blacknet/connectivity/check" target="_blank" class="block text-white hover:text-primary-light transition-colors font-medium py-2 border-b border-gray-700">CHECK COVERAGE</a></li>
                    <li><a href="#about" class="block text-white hover:text-primary-light transition-colors font-medium py-2 border-b border-gray-700">ABOUT US</a></li>
                    <li><a href="#contact" class="block text-white hover:text-primary-light transition-colors font-medium py-2">CONTACT</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section with Swiper Slider -->
    <section id="home" class="relative">
        <div class="swiper heroSwiper">
            <div class="swiper-wrapper">
                <!-- Slide 1 -->
                <div class="swiper-slide">
                    <div class="relative min-h-screen flex items-center">
                        <!-- Background Image -->
                        <div class="absolute inset-0 z-0">
                            <img src="./images/blue-router.jpg"
                                 alt="Students using laptop"
                                 class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-br from-black/70 via-black/50 to-primary/40"></div>
                        </div>

                        <!-- Content -->
                        <div class="container mx-auto px-4 relative z-10">
                            <div class="grid lg:grid-cols-12 gap-8 items-center">
                                <div class="lg:col-span-7" data-aos="fade-right">
                                    <p class="text-primary-light text-xs md:text-sm font-semibold tracking-widest mb-3">FAST INTERNET. PURE NAVIGATION.</p>
                                    <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold text-white mb-4 leading-tight">
                                        FIBRE TO THE HOME
                                    </h1>
                                    <div class="mb-6">
                                        <span class="text-white text-2xl md:text-3xl font-light">From </span>
                                        <span class="text-primary text-4xl md:text-5xl font-extrabold">R299</span>
                                        <span class="text-white text-2xl md:text-3xl font-light"> p/m</span>
                                    </div>
                                    <p class="text-white/90 text-base md:text-lg mb-6 leading-relaxed max-w-2xl">
                                        Blazingly fast, ultra-reliable fibre solutions designed to keep you connected with high-definition streaming, seamless browsing, and crystal-clear VoIP calls.
                                    </p>
                                    <ul class="space-y-3 mb-8">
                                        <li class="flex items-center text-white">
                                            <svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                            </svg>
                                            Fast and efficient streaming
                                        </li>
                                        <li class="flex items-center text-white">
                                            <svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                            </svg>
                                            Available line speeds up to 1000Mbps
                                        </li>
                                        <li class="flex items-center text-white">
                                            <svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                            </svg>
                                            HD telephone calls via fibre line
                                        </li>
                                    </ul>
                                    <div class="flex flex-col sm:flex-row gap-4">
                                        <a href="#internet" class="btn-primary text-center">GET FIBRE</a>
                                        <a href="#contact" class="btn-outline text-center">CONTACT US</a>
                                    </div>
                                </div>

                                <div class="lg:col-span-5" data-aos="fade-left" data-aos-delay="200">
                                    <div class="grid grid-cols-2 gap-4">
                                        <div class="bg-black/70 backdrop-blur-md border border-white/10 rounded-2xl p-6 text-center hover:bg-primary/20 hover:border-primary transition-all duration-300 hover:scale-105" data-aos="zoom-in" data-aos-delay="300">
                                            <h3 class="text-white font-bold text-sm mb-2">VUMATEL</h3>
                                            <p class="text-white/70 text-xs mb-1">FROM</p>
                                            <p class="text-primary text-2xl font-extrabold">R499pm</p>
                                        </div>
                                        <div class="bg-black/70 backdrop-blur-md border border-white/10 rounded-2xl p-6 text-center hover:bg-primary/20 hover:border-primary transition-all duration-300 hover:scale-105" data-aos="zoom-in" data-aos-delay="400">
                                            <h3 class="text-white font-bold text-sm mb-2">OPENSERVE</h3>
                                            <p class="text-white/70 text-xs mb-1">FROM</p>
                                            <p class="text-primary text-2xl font-extrabold">R659pm</p>
                                        </div>
                                        <div class="bg-black/70 backdrop-blur-md border border-white/10 rounded-2xl p-6 text-center hover:bg-primary/20 hover:border-primary transition-all duration-300 hover:scale-105" data-aos="zoom-in" data-aos-delay="500">
                                            <h3 class="text-white font-bold text-sm mb-2">OCTOTEL</h3>
                                            <p class="text-white/70 text-xs mb-1">FROM</p>
                                            <p class="text-primary text-2xl font-extrabold">R475pm</p>
                                        </div>
                                        <div class="bg-gradient-to-br from-primary to-primary-dark rounded-2xl p-6 text-center hover:scale-105 transition-all duration-300 cursor-pointer" data-aos="zoom-in" data-aos-delay="600">
                                            <svg class="w-8 h-8 text-white mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                            </svg>
                                            <p class="text-white font-bold text-xs">LET'S TALK</p>
                                            <p class="text-white/80 text-xs mt-1">CONTACT US</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Slide 2 -->
                <div class="swiper-slide">
                    <div class="relative min-h-screen flex items-center">
                        <div class="absolute inset-0 z-0">
                            <img src="./images/kid-on-tablet.jpg"
                                 alt="Family streaming"
                                 class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-br from-black/70 via-black/50 to-primary/40"></div>
                        </div>
                        <div class="container mx-auto px-4 relative z-10 text-center">
                            <p class="text-primary-light text-sm font-semibold tracking-widest mb-4">UNCAPPED • UNSHAPED • UNTHROTTLED</p>
                            <h1 class="text-4xl md:text-6xl font-extrabold text-white mb-6">EXPERIENCE TRUE FREEDOM</h1>
                            <div class="mb-8">
                                <span class="text-white text-2xl font-light">Line speeds up to </span>
                                <span class="text-primary text-5xl font-extrabold">1000Mbps</span>
                            </div>
                            <p class="text-white/90 text-lg mb-8 max-w-3xl mx-auto">
                                No thresholds, no limitations. Pure, unrestricted internet access designed for the modern digital lifestyle.
                            </p>
                            <a href="#internet" class="btn-primary">EXPLORE PACKAGES</a>
                        </div>
                    </div>
                </div>

                <!-- Slide 3 -->
                <div class="swiper-slide">
                    <div class="relative min-h-screen flex items-center">
                        <div class="absolute inset-0 z-0">
                            <img src="./images/free-installation.jpg"
                                 alt="Person browsing internet"
                                 class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-br from-black/70 via-black/50 to-primary/40"></div>
                        </div>
                        <div class="container mx-auto px-4 relative z-10 text-center">
                            <p class="text-primary-light text-sm font-semibold tracking-widest mb-4">FREE INSTALLATION • ZERO SETUP COSTS</p>
                            <h1 class="text-4xl md:text-6xl font-extrabold text-white mb-6">GET CONNECTED FOR FREE</h1>
                            <div class="mb-8">
                                <span class="text-white text-2xl font-light">Packages from </span>
                                <span class="text-primary text-5xl font-extrabold">R299</span>
                                <span class="text-white text-2xl font-light"> p/m</span>
                            </div>
                            <p class="text-white/90 text-lg mb-8 max-w-3xl mx-auto">
                                Start enjoying blazing-fast fibre internet with free professional installation. No hidden costs, no surprises—just pure connectivity from day one.
                            </p>
                            <a href="#internet" class="btn-primary">EXPLORE PACKAGES</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Navigation -->
            <div class="swiper-button-next !text-white"></div>
            <div class="swiper-button-prev !text-white"></div>
            <div class="swiper-pagination !bottom-8"></div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-12 md:py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <div class="text-center p-6 border-2 border-gray-100 rounded-2xl hover:border-primary hover:shadow-xl transition-all duration-300 hover:-translate-y-2" data-aos="fade-up" data-aos-delay="100">
                    <div class="text-5xl mb-4">∞</div>
                    <h4 class="text-lg font-bold mb-2">Uncapped</h4>
                    <p class="text-gray-600 text-sm">No data limits, browse freely</p>
                </div>
                <div class="text-center p-6 border-2 border-gray-100 rounded-2xl hover:border-primary hover:shadow-xl transition-all duration-300 hover:-translate-y-2" data-aos="fade-up" data-aos-delay="200">
                    <div class="text-5xl mb-4">⚡</div>
                    <h4 class="text-lg font-bold mb-2">Unshaped</h4>
                    <p class="text-gray-600 text-sm">Full speed, all the time</p>
                </div>
                <div class="text-center p-6 border-2 border-gray-100 rounded-2xl hover:border-primary hover:shadow-xl transition-all duration-300 hover:-translate-y-2" data-aos="fade-up" data-aos-delay="300">
                    <div class="text-5xl mb-4">📈</div>
                    <h4 class="text-lg font-bold mb-2">Unthrottled</h4>
                    <p class="text-gray-600 text-sm">Consistent performance</p>
                </div>
                <div class="text-center p-6 border-2 border-gray-100 rounded-2xl hover:border-primary hover:shadow-xl transition-all duration-300 hover:-translate-y-2" data-aos="fade-up" data-aos-delay="400">
                    <div class="text-5xl mb-4">🛡️</div>
                    <h4 class="text-lg font-bold mb-2">No Thresholds</h4>
                    <p class="text-gray-600 text-sm">Pure unlimited access</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Internet Packages Section -->
    <section id="internet" class="py-16 md:py-24 bg-gradient-to-br from-gray-50 to-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12" data-aos="fade-up">
                <h2 class="text-3xl md:text-4xl font-extrabold mb-4 relative inline-block">
                    Fibre Internet Packages
                    <span class="absolute bottom-0 left-1/2 transform -translate-x-1/2 w-20 h-1 bg-gradient-to-r from-primary to-primary-light rounded-full"></span>
                </h2>
                <p class="text-gray-600 mt-6 text-lg">Choose the perfect speed for your needs</p>
            </div>

            <!-- Provider Selection Grid -->
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-6 gap-4 mb-12" data-aos="fade-up">
                <!-- Vumatel -->
                <button class="provider-tab active group relative bg-white rounded-2xl p-6 border-2 border-primary shadow-lg hover:shadow-2xl transition-all duration-300 hover:-translate-y-1" data-provider="vumatel">
                    <div class="flex flex-col items-center text-center">
                        <div class="w-12 h-12 bg-gradient-to-br from-primary to-primary-dark rounded-xl flex items-center justify-center mb-3 group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                        </div>
                        <h4 class="font-bold text-gray-800 mb-1">Vumatel</h4>
                        <p class="text-xs text-gray-500">From <span class="text-primary font-bold">R499</span>/pm</p>
                    </div>
                </button>

                <!-- Openserve -->
                <button class="provider-tab group relative bg-white rounded-2xl p-6 border-2 border-gray-200 hover:border-primary shadow-md hover:shadow-2xl transition-all duration-300 hover:-translate-y-1" data-provider="openserve">
                    <div class="flex flex-col items-center text-center">
                        <div class="w-12 h-12 bg-gradient-to-br from-gray-400 to-gray-600 group-hover:from-primary group-hover:to-primary-dark rounded-xl flex items-center justify-center mb-3 group-hover:scale-110 transition-all">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/>
                            </svg>
                        </div>
                        <h4 class="font-bold text-gray-800 mb-1">Openserve</h4>
                        <p class="text-xs text-gray-500">From <span class="text-primary font-bold">R659</span>/pm</p>
                    </div>
                </button>

                <!-- Octotel -->
                <button class="provider-tab group relative bg-white rounded-2xl p-6 border-2 border-gray-200 hover:border-primary shadow-md hover:shadow-2xl transition-all duration-300 hover:-translate-y-1" data-provider="octotel">
                    <div class="flex flex-col items-center text-center">
                        <div class="w-12 h-12 bg-gradient-to-br from-gray-400 to-gray-600 group-hover:from-primary group-hover:to-primary-dark rounded-xl flex items-center justify-center mb-3 group-hover:scale-110 transition-all">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/>
                            </svg>
                        </div>
                        <h4 class="font-bold text-gray-800 mb-1">Octotel</h4>
                        <p class="text-xs text-gray-500">From <span class="text-primary font-bold">R475</span>/pm</p>
                    </div>
                </button>

                <!-- Zoom Fibre -->
                <button class="provider-tab group relative bg-white rounded-2xl p-6 border-2 border-gray-200 hover:border-primary shadow-md hover:shadow-2xl transition-all duration-300 hover:-translate-y-1" data-provider="zoom">
                    <div class="flex flex-col items-center text-center">
                        <div class="w-12 h-12 bg-gradient-to-br from-gray-400 to-gray-600 group-hover:from-primary group-hover:to-primary-dark rounded-xl flex items-center justify-center mb-3 group-hover:scale-110 transition-all">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                        </div>
                        <h4 class="font-bold text-gray-800 mb-1">Zoom Fibre</h4>
                        <p class="text-xs text-gray-500">From <span class="text-primary font-bold">R299</span>/pm</p>
                    </div>
                </button>

                <!-- Frogfoot -->
                <button class="provider-tab group relative bg-white rounded-2xl p-6 border-2 border-gray-200 hover:border-primary shadow-md hover:shadow-2xl transition-all duration-300 hover:-translate-y-1" data-provider="frogfoot">
                    <div class="flex flex-col items-center text-center">
                        <div class="w-12 h-12 bg-gradient-to-br from-gray-400 to-gray-600 group-hover:from-primary group-hover:to-primary-dark rounded-xl flex items-center justify-center mb-3 group-hover:scale-110 transition-all">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                            </svg>
                        </div>
                        <h4 class="font-bold text-gray-800 mb-1">Frogfoot</h4>
                        <p class="text-xs text-gray-500">From <span class="text-primary font-bold">R729</span>/pm</p>
                    </div>
                </button>

                <!-- Hyperhood -->
                <button class="provider-tab group relative bg-white rounded-2xl p-6 border-2 border-gray-200 hover:border-primary shadow-md hover:shadow-2xl transition-all duration-300 hover:-translate-y-1" data-provider="hyperhood">
                    <div class="flex flex-col items-center text-center">
                        <div class="w-12 h-12 bg-gradient-to-br from-gray-400 to-gray-600 group-hover:from-primary group-hover:to-primary-dark rounded-xl flex items-center justify-center mb-3 group-hover:scale-110 transition-all">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                            </svg>
                        </div>
                        <h4 class="font-bold text-gray-800 mb-1">Hyperhood</h4>
                        <p class="text-xs text-gray-500">From <span class="text-primary font-bold">R449</span>/pm</p>
                    </div>
                </button>

                <!-- Link Layer -->
                <button class="provider-tab group relative bg-white rounded-2xl p-6 border-2 border-gray-200 hover:border-primary shadow-md hover:shadow-2xl transition-all duration-300 hover:-translate-y-1" data-provider="linklayer">
                    <div class="flex flex-col items-center text-center">
                        <div class="w-12 h-12 bg-gradient-to-br from-gray-400 to-gray-600 group-hover:from-primary group-hover:to-primary-dark rounded-xl flex items-center justify-center mb-3 group-hover:scale-110 transition-all">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                            </svg>
                        </div>
                        <h4 class="font-bold text-gray-800 mb-1">Link Layer</h4>
                        <p class="text-xs text-gray-500">From <span class="text-primary font-bold">R690</span>/pm</p>
                    </div>
                </button>

                <!-- Mitsol -->
                <button class="provider-tab group relative bg-white rounded-2xl p-6 border-2 border-gray-200 hover:border-primary shadow-md hover:shadow-2xl transition-all duration-300 hover:-translate-y-1" data-provider="mitsol">
                    <div class="flex flex-col items-center text-center">
                        <div class="w-12 h-12 bg-gradient-to-br from-gray-400 to-gray-600 group-hover:from-primary group-hover:to-primary-dark rounded-xl flex items-center justify-center mb-3 group-hover:scale-110 transition-all">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                            </svg>
                        </div>
                        <h4 class="font-bold text-gray-800 mb-1">Mitsol</h4>
                        <p class="text-xs text-gray-500">From <span class="text-primary font-bold">R699</span>/pm</p>
                    </div>
                </button>

                <!-- Metro Fibre -->
                <button class="provider-tab group relative bg-white rounded-2xl p-6 border-2 border-gray-200 hover:border-primary shadow-md hover:shadow-2xl transition-all duration-300 hover:-translate-y-1" data-provider="metrofibre">
                    <div class="flex flex-col items-center text-center">
                        <div class="w-12 h-12 bg-gradient-to-br from-gray-400 to-gray-600 group-hover:from-primary group-hover:to-primary-dark rounded-xl flex items-center justify-center mb-3 group-hover:scale-110 transition-all">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                        </div>
                        <h4 class="font-bold text-gray-800 mb-1">Metro Fibre</h4>
                        <p class="text-xs text-gray-500">From <span class="text-primary font-bold">R585</span>/pm</p>
                    </div>
                </button>

                <!-- Open Fibre Networks -->
                <button class="provider-tab group relative bg-white rounded-2xl p-6 border-2 border-gray-200 hover:border-primary shadow-md hover:shadow-2xl transition-all duration-300 hover:-translate-y-1" data-provider="ofn">
                    <div class="flex flex-col items-center text-center">
                        <div class="w-12 h-12 bg-gradient-to-br from-gray-400 to-gray-600 group-hover:from-primary group-hover:to-primary-dark rounded-xl flex items-center justify-center mb-3 group-hover:scale-110 transition-all">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/>
                            </svg>
                        </div>
                        <h4 class="font-bold text-gray-800 mb-1 text-sm">Open Fibre</h4>
                        <p class="text-xs text-gray-500">From <span class="text-primary font-bold">R479</span>/pm</p>
                    </div>
                </button>

                <!-- Clear Access -->
                <button class="provider-tab group relative bg-white rounded-2xl p-6 border-2 border-gray-200 hover:border-primary shadow-md hover:shadow-2xl transition-all duration-300 hover:-translate-y-1" data-provider="clearaccess">
                    <div class="flex flex-col items-center text-center">
                        <div class="w-12 h-12 bg-gradient-to-br from-gray-400 to-gray-600 group-hover:from-primary group-hover:to-primary-dark rounded-xl flex items-center justify-center mb-3 group-hover:scale-110 transition-all">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                        </div>
                        <h4 class="font-bold text-gray-800 mb-1 text-sm">Clear Access</h4>
                        <p class="text-xs text-gray-500">From <span class="text-primary font-bold">R929</span>/pm</p>
                    </div>
                </button>

                <!-- Ebanzi -->
                <button class="provider-tab group relative bg-white rounded-2xl p-6 border-2 border-gray-200 hover:border-primary shadow-md hover:shadow-2xl transition-all duration-300 hover:-translate-y-1" data-provider="ebanzi">
                    <div class="flex flex-col items-center text-center">
                        <div class="w-12 h-12 bg-gradient-to-br from-gray-400 to-gray-600 group-hover:from-primary group-hover:to-primary-dark rounded-xl flex items-center justify-center mb-3 group-hover:scale-110 transition-all">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <h4 class="font-bold text-gray-800 mb-1">Ebanzi</h4>
                        <p class="text-xs text-gray-500">From <span class="text-primary font-bold">R299</span>/pm</p>
                    </div>
                </button>
            </div>

            <!-- Vumatel Packages -->
            <div class="provider-content active" data-provider="vumatel">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div class="bg-white rounded-2xl p-8 border-2 border-gray-100 hover:border-primary hover:shadow-2xl transition-all duration-300 hover:-translate-y-2" data-aos="flip-left" data-aos-delay="100">
                        <div class="text-center border-b-2 border-gray-100 pb-6 mb-6">
                            <h3 class="text-xl font-bold mb-4">30/30 Mbps</h3>
                            <div class="flex items-start justify-center">
                                <span class="text-primary text-2xl font-bold mt-2">R</span>
                                <span class="text-primary text-5xl font-extrabold">499</span>
                                <span class="text-gray-500 text-sm self-end mb-2">/month</span>
                            </div>
                        </div>
                        <ul class="space-y-3 mb-8">
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>30Mbps Download</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>30Mbps Upload</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Uncapped Data</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Free Installation</li>
                        </ul>
                        <a href="#contact" class="block w-full bg-gradient-to-br from-primary to-primary-dark text-white font-semibold py-3 rounded-full text-center hover:shadow-xl transition-all duration-300 hover:-translate-y-1">Get Started</a>
                    </div>

                    <div class="bg-white rounded-2xl p-8 border-2 border-gray-100 hover:border-primary hover:shadow-2xl transition-all duration-300 hover:-translate-y-2" data-aos="flip-left" data-aos-delay="200">
                        <div class="text-center border-b-2 border-gray-100 pb-6 mb-6">
                            <h3 class="text-xl font-bold mb-4">50/50 Mbps</h3>
                            <div class="flex items-start justify-center">
                                <span class="text-primary text-2xl font-bold mt-2">R</span>
                                <span class="text-primary text-5xl font-extrabold">789</span>
                                <span class="text-gray-500 text-sm self-end mb-2">/month</span>
                            </div>
                        </div>
                        <ul class="space-y-3 mb-8">
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>50Mbps Download</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>50Mbps Upload</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Uncapped Data</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Free Installation</li>
                        </ul>
                        <a href="#contact" class="block w-full bg-gradient-to-br from-primary to-primary-dark text-white font-semibold py-3 rounded-full text-center hover:shadow-xl transition-all duration-300 hover:-translate-y-1">Get Started</a>
                    </div>

                    <div class="bg-white rounded-2xl p-8 border-2 border-primary hover:shadow-2xl transition-all duration-300 hover:-translate-y-2 relative" data-aos="flip-left" data-aos-delay="300">
                        <div class="absolute top-0 right-0 bg-gradient-to-br from-primary to-primary-dark text-white text-xs font-bold px-4 py-1 rounded-bl-xl rounded-tr-xl">Popular</div>
                        <div class="text-center border-b-2 border-gray-100 pb-6 mb-6">
                            <h3 class="text-xl font-bold mb-4">100/100 Mbps</h3>
                            <div class="flex items-start justify-center">
                                <span class="text-primary text-2xl font-bold mt-2">R</span>
                                <span class="text-primary text-5xl font-extrabold">949</span>
                                <span class="text-gray-500 text-sm self-end mb-2">/month</span>
                            </div>
                        </div>
                        <ul class="space-y-3 mb-8">
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>100Mbps Download</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>100Mbps Upload</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Uncapped Data</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Free Installation</li>
                        </ul>
                        <a href="#contact" class="block w-full bg-gradient-to-br from-primary to-primary-dark text-white font-semibold py-3 rounded-full text-center hover:shadow-xl transition-all duration-300 hover:-translate-y-1">Get Started</a>
                    </div>

                    <div class="bg-white rounded-2xl p-8 border-2 border-gray-100 hover:border-primary hover:shadow-2xl transition-all duration-300 hover:-translate-y-2" data-aos="flip-left" data-aos-delay="400">
                        <div class="text-center border-b-2 border-gray-100 pb-6 mb-6">
                            <h3 class="text-xl font-bold mb-4">200/200 Mbps</h3>
                            <div class="flex items-start justify-center">
                                <span class="text-primary text-2xl font-bold mt-2">R</span>
                                <span class="text-primary text-5xl font-extrabold">1095</span>
                                <span class="text-gray-500 text-sm self-end mb-2">/month</span>
                            </div>
                        </div>
                        <ul class="space-y-3 mb-8">
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>200Mbps Download</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>200Mbps Upload</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Uncapped Data</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Free Installation</li>
                        </ul>
                        <a href="#contact" class="block w-full bg-gradient-to-br from-primary to-primary-dark text-white font-semibold py-3 rounded-full text-center hover:shadow-xl transition-all duration-300 hover:-translate-y-1">Get Started</a>
                    </div>
                </div>
            </div>

            <!-- Openserve Packages -->
            <div class="provider-content hidden" data-provider="openserve">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div class="bg-white rounded-2xl p-8 border-2 border-gray-100 hover:border-primary hover:shadow-2xl transition-all duration-300 hover:-translate-y-2" data-aos="flip-left" data-aos-delay="100">
                        <div class="text-center border-b-2 border-gray-100 pb-6 mb-6">
                            <h3 class="text-xl font-bold mb-4">50/25 Mbps</h3>
                            <div class="flex items-start justify-center">
                                <span class="text-primary text-2xl font-bold mt-2">R</span>
                                <span class="text-primary text-5xl font-extrabold">659</span>
                                <span class="text-gray-500 text-sm self-end mb-2">/month</span>
                            </div>
                        </div>
                        <ul class="space-y-3 mb-8">
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>50Mbps Download</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>25Mbps Upload</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Uncapped Data</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Free Installation</li>
                        </ul>
                        <a href="#contact" class="block w-full bg-gradient-to-br from-primary to-primary-dark text-white font-semibold py-3 rounded-full text-center hover:shadow-xl transition-all duration-300 hover:-translate-y-1">Get Started</a>
                    </div>
                    <div class="bg-white rounded-2xl p-8 border-2 border-primary hover:shadow-2xl transition-all duration-300 hover:-translate-y-2 relative" data-aos="flip-left" data-aos-delay="200">
                        <div class="absolute top-0 right-0 bg-gradient-to-br from-primary to-primary-dark text-white text-xs font-bold px-4 py-1 rounded-bl-xl rounded-tr-xl">Popular</div>
                        <div class="text-center border-b-2 border-gray-100 pb-6 mb-6">
                            <h3 class="text-xl font-bold mb-4">50/50 Mbps</h3>
                            <div class="flex items-start justify-center">
                                <span class="text-primary text-2xl font-bold mt-2">R</span>
                                <span class="text-primary text-5xl font-extrabold">769</span>
                                <span class="text-gray-500 text-sm self-end mb-2">/month</span>
                            </div>
                        </div>
                        <ul class="space-y-3 mb-8">
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>50Mbps Download</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>50Mbps Upload</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Uncapped Data</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Free Installation</li>
                        </ul>
                        <a href="#contact" class="block w-full bg-gradient-to-br from-primary to-primary-dark text-white font-semibold py-3 rounded-full text-center hover:shadow-xl transition-all duration-300 hover:-translate-y-1">Get Started</a>
                    </div>
                    <div class="bg-white rounded-2xl p-8 border-2 border-gray-100 hover:border-primary hover:shadow-2xl transition-all duration-300 hover:-translate-y-2" data-aos="flip-left" data-aos-delay="300">
                        <div class="text-center border-b-2 border-gray-100 pb-6 mb-6">
                            <h3 class="text-xl font-bold mb-4">100/100 Mbps</h3>
                            <div class="flex items-start justify-center">
                                <span class="text-primary text-2xl font-bold mt-2">R</span>
                                <span class="text-primary text-5xl font-extrabold">1049</span>
                                <span class="text-gray-500 text-sm self-end mb-2">/month</span>
                            </div>
                        </div>
                        <ul class="space-y-3 mb-8">
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>100Mbps Download</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>100Mbps Upload</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Uncapped Data</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Free Installation</li>
                        </ul>
                        <a href="#contact" class="block w-full bg-gradient-to-br from-primary to-primary-dark text-white font-semibold py-3 rounded-full text-center hover:shadow-xl transition-all duration-300 hover:-translate-y-1">Get Started</a>
                    </div>
                    <div class="bg-white rounded-2xl p-8 border-2 border-gray-100 hover:border-primary hover:shadow-2xl transition-all duration-300 hover:-translate-y-2" data-aos="flip-left" data-aos-delay="400">
                        <div class="text-center border-b-2 border-gray-100 pb-6 mb-6">
                            <h3 class="text-xl font-bold mb-4">200/200 Mbps</h3>
                            <div class="flex items-start justify-center">
                                <span class="text-primary text-2xl font-bold mt-2">R</span>
                                <span class="text-primary text-5xl font-extrabold">1249</span>
                                <span class="text-gray-500 text-sm self-end mb-2">/month</span>
                            </div>
                        </div>
                        <ul class="space-y-3 mb-8">
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>200Mbps Download</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>200Mbps Upload</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Uncapped Data</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Free Installation</li>
                        </ul>
                        <a href="#contact" class="block w-full bg-gradient-to-br from-primary to-primary-dark text-white font-semibold py-3 rounded-full text-center hover:shadow-xl transition-all duration-300 hover:-translate-y-1">Get Started</a>
                    </div>
                </div>
            </div>

            <!-- Octotel Packages -->
            <div class="provider-content hidden" data-provider="octotel">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div class="bg-white rounded-2xl p-8 border-2 border-gray-100 hover:border-primary hover:shadow-2xl transition-all duration-300 hover:-translate-y-2" data-aos="flip-left" data-aos-delay="100">
                        <div class="text-center border-b-2 border-gray-100 pb-6 mb-6">
                            <h3 class="text-xl font-bold mb-4">55/25 Mbps</h3>
                            <div class="flex items-start justify-center">
                                <span class="text-primary text-2xl font-bold mt-2">R</span>
                                <span class="text-primary text-5xl font-extrabold">475</span>
                                <span class="text-gray-500 text-sm self-end mb-2">/month</span>
                            </div>
                        </div>
                        <ul class="space-y-3 mb-8">
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>55Mbps Download</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>25Mbps Upload</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Uncapped Data</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Free Installation</li>
                        </ul>
                        <a href="#contact" class="block w-full bg-gradient-to-br from-primary to-primary-dark text-white font-semibold py-3 rounded-full text-center hover:shadow-xl transition-all duration-300 hover:-translate-y-1">Get Started</a>
                    </div>
                    <div class="bg-white rounded-2xl p-8 border-2 border-gray-100 hover:border-primary hover:shadow-2xl transition-all duration-300 hover:-translate-y-2" data-aos="flip-left" data-aos-delay="200">
                        <div class="text-center border-b-2 border-gray-100 pb-6 mb-6">
                            <h3 class="text-xl font-bold mb-4">75/75 Mbps</h3>
                            <div class="flex items-start justify-center">
                                <span class="text-primary text-2xl font-bold mt-2">R</span>
                                <span class="text-primary text-5xl font-extrabold">849</span>
                                <span class="text-gray-500 text-sm self-end mb-2">/month</span>
                            </div>
                        </div>
                        <ul class="space-y-3 mb-8">
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>75Mbps Download</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>75Mbps Upload</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Uncapped Data</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Free Installation</li>
                        </ul>
                        <a href="#contact" class="block w-full bg-gradient-to-br from-primary to-primary-dark text-white font-semibold py-3 rounded-full text-center hover:shadow-xl transition-all duration-300 hover:-translate-y-1">Get Started</a>
                    </div>
                    <div class="bg-white rounded-2xl p-8 border-2 border-gray-100 hover:border-primary hover:shadow-2xl transition-all duration-300 hover:-translate-y-2" data-aos="flip-left" data-aos-delay="300">
                        <div class="text-center border-b-2 border-gray-100 pb-6 mb-6">
                            <h3 class="text-xl font-bold mb-4">150/150 Mbps</h3>
                            <div class="flex items-start justify-center">
                                <span class="text-primary text-2xl font-bold mt-2">R</span>
                                <span class="text-primary text-5xl font-extrabold">999</span>
                                <span class="text-gray-500 text-sm self-end mb-2">/month</span>
                            </div>
                        </div>
                        <ul class="space-y-3 mb-8">
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>150Mbps Download</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>150Mbps Upload</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Uncapped Data</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Free Installation</li>
                        </ul>
                        <a href="#contact" class="block w-full bg-gradient-to-br from-primary to-primary-dark text-white font-semibold py-3 rounded-full text-center hover:shadow-xl transition-all duration-300 hover:-translate-y-1">Get Started</a>
                    </div>
                    <div class="bg-white rounded-2xl p-8 border-2 border-gray-100 hover:border-primary hover:shadow-2xl transition-all duration-300 hover:-translate-y-2" data-aos="flip-left" data-aos-delay="400">
                        <div class="text-center border-b-2 border-gray-100 pb-6 mb-6">
                            <h3 class="text-xl font-bold mb-4">400/200 Mbps</h3>
                            <div class="flex items-start justify-center">
                                <span class="text-primary text-2xl font-bold mt-2">R</span>
                                <span class="text-primary text-5xl font-extrabold">1349</span>
                                <span class="text-gray-500 text-sm self-end mb-2">/month</span>
                            </div>
                        </div>
                        <ul class="space-y-3 mb-8">
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>400Mbps Download</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>200Mbps Upload</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Uncapped Data</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Free Installation</li>
                        </ul>
                        <a href="#contact" class="block w-full bg-gradient-to-br from-primary to-primary-dark text-white font-semibold py-3 rounded-full text-center hover:shadow-xl transition-all duration-300 hover:-translate-y-1">Get Started</a>
                    </div>
                </div>
            </div>

            <!-- Zoom Fibre Packages -->
            <div class="provider-content hidden" data-provider="zoom">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div class="bg-white rounded-2xl p-8 border-2 border-gray-100 hover:border-primary hover:shadow-2xl transition-all duration-300 hover:-translate-y-2" data-aos="flip-left" data-aos-delay="100">
                        <div class="text-center border-b-2 border-gray-100 pb-6 mb-6">
                            <h3 class="text-xl font-bold mb-4">20/20 Mbps</h3>
                            <div class="flex items-start justify-center">
                                <span class="text-primary text-2xl font-bold mt-2">R</span>
                                <span class="text-primary text-5xl font-extrabold">299</span>
                                <span class="text-gray-500 text-sm self-end mb-2">/month</span>
                            </div>
                        </div>
                        <ul class="space-y-3 mb-8">
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>20Mbps Download</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>20Mbps Upload</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Uncapped Data</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Free Installation</li>
                        </ul>
                        <a href="#contact" class="block w-full bg-gradient-to-br from-primary to-primary-dark text-white font-semibold py-3 rounded-full text-center hover:shadow-xl transition-all duration-300 hover:-translate-y-1">Get Started</a>
                    </div>
                    <div class="bg-white rounded-2xl p-8 border-2 border-gray-100 hover:border-primary hover:shadow-2xl transition-all duration-300 hover:-translate-y-2" data-aos="flip-left" data-aos-delay="200">
                        <div class="text-center border-b-2 border-gray-100 pb-6 mb-6">
                            <h3 class="text-xl font-bold mb-4">30/30 Mbps</h3>
                            <div class="flex items-start justify-center">
                                <span class="text-primary text-2xl font-bold mt-2">R</span>
                                <span class="text-primary text-5xl font-extrabold">499</span>
                                <span class="text-gray-500 text-sm self-end mb-2">/month</span>
                            </div>
                        </div>
                        <ul class="space-y-3 mb-8">
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>30Mbps Download</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>30Mbps Upload</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Uncapped Data</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Free Installation</li>
                        </ul>
                        <a href="#contact" class="block w-full bg-gradient-to-br from-primary to-primary-dark text-white font-semibold py-3 rounded-full text-center hover:shadow-xl transition-all duration-300 hover:-translate-y-1">Get Started</a>
                    </div>
                    <div class="bg-white rounded-2xl p-8 border-2 border-gray-100 hover:border-primary hover:shadow-2xl transition-all duration-300 hover:-translate-y-2" data-aos="flip-left" data-aos-delay="300">
                        <div class="text-center border-b-2 border-gray-100 pb-6 mb-6">
                            <h3 class="text-xl font-bold mb-4">100/100 Mbps</h3>
                            <div class="flex items-start justify-center">
                                <span class="text-primary text-2xl font-bold mt-2">R</span>
                                <span class="text-primary text-5xl font-extrabold">849</span>
                                <span class="text-gray-500 text-sm self-end mb-2">/month</span>
                            </div>
                        </div>
                        <ul class="space-y-3 mb-8">
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>100Mbps Download</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>100Mbps Upload</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Uncapped Data</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Free Installation</li>
                        </ul>
                        <a href="#contact" class="block w-full bg-gradient-to-br from-primary to-primary-dark text-white font-semibold py-3 rounded-full text-center hover:shadow-xl transition-all duration-300 hover:-translate-y-1">Get Started</a>
                    </div>
                    <div class="bg-white rounded-2xl p-8 border-2 border-gray-100 hover:border-primary hover:shadow-2xl transition-all duration-300 hover:-translate-y-2" data-aos="flip-left" data-aos-delay="400">
                        <div class="text-center border-b-2 border-gray-100 pb-6 mb-6">
                            <h3 class="text-xl font-bold mb-4">200/200 Mbps</h3>
                            <div class="flex items-start justify-center">
                                <span class="text-primary text-2xl font-bold mt-2">R</span>
                                <span class="text-primary text-5xl font-extrabold">999</span>
                                <span class="text-gray-500 text-sm self-end mb-2">/month</span>
                            </div>
                        </div>
                        <ul class="space-y-3 mb-8">
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>200Mbps Download</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>200Mbps Upload</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Uncapped Data</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Free Installation</li>
                        </ul>
                        <a href="#contact" class="block w-full bg-gradient-to-br from-primary to-primary-dark text-white font-semibold py-3 rounded-full text-center hover:shadow-xl transition-all duration-300 hover:-translate-y-1">Get Started</a>
                    </div>
                </div>
            </div>

            <!-- Frogfoot Packages -->
            <div class="provider-content hidden" data-provider="frogfoot">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div class="bg-white rounded-2xl p-8 border-2 border-gray-100 hover:border-primary hover:shadow-2xl transition-all duration-300 hover:-translate-y-2" data-aos="flip-left" data-aos-delay="100">
                        <div class="text-center border-b-2 border-gray-100 pb-6 mb-6">
                            <h3 class="text-xl font-bold mb-4">60/30 Mbps</h3>
                            <div class="flex items-start justify-center">
                                <span class="text-primary text-2xl font-bold mt-2">R</span>
                                <span class="text-primary text-5xl font-extrabold">729</span>
                                <span class="text-gray-500 text-sm self-end mb-2">/month</span>
                            </div>
                        </div>
                        <ul class="space-y-3 mb-8">
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>60Mbps Download</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>30Mbps Upload</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Uncapped Data</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Free Installation</li>
                        </ul>
                        <a href="#contact" class="block w-full bg-gradient-to-br from-primary to-primary-dark text-white font-semibold py-3 rounded-full text-center hover:shadow-xl transition-all duration-300 hover:-translate-y-1">Get Started</a>
                    </div>
                    <div class="bg-white rounded-2xl p-8 border-2 border-primary hover:shadow-2xl transition-all duration-300 hover:-translate-y-2 relative" data-aos="flip-left" data-aos-delay="200">
                        <div class="absolute top-0 right-0 bg-gradient-to-br from-primary to-primary-dark text-white text-xs font-bold px-4 py-1 rounded-bl-xl rounded-tr-xl">Popular</div>
                        <div class="text-center border-b-2 border-gray-100 pb-6 mb-6">
                            <h3 class="text-xl font-bold mb-4">60/60 Mbps</h3>
                            <div class="flex items-start justify-center">
                                <span class="text-primary text-2xl font-bold mt-2">R</span>
                                <span class="text-primary text-5xl font-extrabold">849</span>
                                <span class="text-gray-500 text-sm self-end mb-2">/month</span>
                            </div>
                        </div>
                        <ul class="space-y-3 mb-8">
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>60Mbps Download</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>60Mbps Upload</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Uncapped Data</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Free Installation</li>
                        </ul>
                        <a href="#contact" class="block w-full bg-gradient-to-br from-primary to-primary-dark text-white font-semibold py-3 rounded-full text-center hover:shadow-xl transition-all duration-300 hover:-translate-y-1">Get Started</a>
                    </div>
                    <div class="bg-white rounded-2xl p-8 border-2 border-gray-100 hover:border-primary hover:shadow-2xl transition-all duration-300 hover:-translate-y-2" data-aos="flip-left" data-aos-delay="300">
                        <div class="text-center border-b-2 border-gray-100 pb-6 mb-6">
                            <h3 class="text-xl font-bold mb-4">120/120 Mbps</h3>
                            <div class="flex items-start justify-center">
                                <span class="text-primary text-2xl font-bold mt-2">R</span>
                                <span class="text-primary text-5xl font-extrabold">1099</span>
                                <span class="text-gray-500 text-sm self-end mb-2">/month</span>
                            </div>
                        </div>
                        <ul class="space-y-3 mb-8">
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>120Mbps Download</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>120Mbps Upload</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Uncapped Data</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Free Installation</li>
                        </ul>
                        <a href="#contact" class="block w-full bg-gradient-to-br from-primary to-primary-dark text-white font-semibold py-3 rounded-full text-center hover:shadow-xl transition-all duration-300 hover:-translate-y-1">Get Started</a>
                    </div>
                    <div class="bg-white rounded-2xl p-8 border-2 border-gray-100 hover:border-primary hover:shadow-2xl transition-all duration-300 hover:-translate-y-2" data-aos="flip-left" data-aos-delay="400">
                        <div class="text-center border-b-2 border-gray-100 pb-6 mb-6">
                            <h3 class="text-xl font-bold mb-4">240/240 Mbps</h3>
                            <div class="flex items-start justify-center">
                                <span class="text-primary text-2xl font-bold mt-2">R</span>
                                <span class="text-primary text-5xl font-extrabold">1345</span>
                                <span class="text-gray-500 text-sm self-end mb-2">/month</span>
                            </div>
                        </div>
                        <ul class="space-y-3 mb-8">
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>240Mbps Download</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>240Mbps Upload</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Uncapped Data</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Free Installation</li>
                        </ul>
                        <a href="#contact" class="block w-full bg-gradient-to-br from-primary to-primary-dark text-white font-semibold py-3 rounded-full text-center hover:shadow-xl transition-all duration-300 hover:-translate-y-1">Get Started</a>
                    </div>
                </div>
            </div>

            <!-- Hyperhood Packages -->
            <div class="provider-content hidden" data-provider="hyperhood">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div class="bg-white rounded-2xl p-8 border-2 border-gray-100 hover:border-primary hover:shadow-2xl transition-all duration-300 hover:-translate-y-2" data-aos="flip-left" data-aos-delay="100">
                        <div class="text-center border-b-2 border-gray-100 pb-6 mb-6">
                            <h3 class="text-xl font-bold mb-4">25/25 Mbps</h3>
                            <div class="flex items-start justify-center">
                                <span class="text-primary text-2xl font-bold mt-2">R</span>
                                <span class="text-primary text-5xl font-extrabold">449</span>
                                <span class="text-gray-500 text-sm self-end mb-2">/month</span>
                            </div>
                        </div>
                        <ul class="space-y-3 mb-8">
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>25Mbps Download</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>25Mbps Upload</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Uncapped Data</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Free Installation</li>
                        </ul>
                        <a href="#contact" class="block w-full bg-gradient-to-br from-primary to-primary-dark text-white font-semibold py-3 rounded-full text-center hover:shadow-xl transition-all duration-300 hover:-translate-y-1">Get Started</a>
                    </div>
                    <div class="bg-white rounded-2xl p-8 border-2 border-primary hover:shadow-2xl transition-all duration-300 hover:-translate-y-2 relative" data-aos="flip-left" data-aos-delay="200">
                        <div class="absolute top-0 right-0 bg-gradient-to-br from-primary to-primary-dark text-white text-xs font-bold px-4 py-1 rounded-bl-xl rounded-tr-xl">Popular</div>
                        <div class="text-center border-b-2 border-gray-100 pb-6 mb-6">
                            <h3 class="text-xl font-bold mb-4">50/50 Mbps</h3>
                            <div class="flex items-start justify-center">
                                <span class="text-primary text-2xl font-bold mt-2">R</span>
                                <span class="text-primary text-5xl font-extrabold">669</span>
                                <span class="text-gray-500 text-sm self-end mb-2">/month</span>
                            </div>
                        </div>
                        <ul class="space-y-3 mb-8">
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>50Mbps Download</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>50Mbps Upload</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Uncapped Data</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Free Installation</li>
                        </ul>
                        <a href="#contact" class="block w-full bg-gradient-to-br from-primary to-primary-dark text-white font-semibold py-3 rounded-full text-center hover:shadow-xl transition-all duration-300 hover:-translate-y-1">Get Started</a>
                    </div>
                    <div class="bg-white rounded-2xl p-8 border-2 border-gray-100 hover:border-primary hover:shadow-2xl transition-all duration-300 hover:-translate-y-2" data-aos="flip-left" data-aos-delay="300">
                        <div class="text-center border-b-2 border-gray-100 pb-6 mb-6">
                            <h3 class="text-xl font-bold mb-4">100/100 Mbps</h3>
                            <div class="flex items-start justify-center">
                                <span class="text-primary text-2xl font-bold mt-2">R</span>
                                <span class="text-primary text-5xl font-extrabold">785</span>
                                <span class="text-gray-500 text-sm self-end mb-2">/month</span>
                            </div>
                        </div>
                        <ul class="space-y-3 mb-8">
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>100Mbps Download</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>100Mbps Upload</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Uncapped Data</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Free Installation</li>
                        </ul>
                        <a href="#contact" class="block w-full bg-gradient-to-br from-primary to-primary-dark text-white font-semibold py-3 rounded-full text-center hover:shadow-xl transition-all duration-300 hover:-translate-y-1">Get Started</a>
                    </div>
                    <div class="bg-white rounded-2xl p-8 border-2 border-gray-100 hover:border-primary hover:shadow-2xl transition-all duration-300 hover:-translate-y-2" data-aos="flip-left" data-aos-delay="400">
                        <div class="text-center border-b-2 border-gray-100 pb-6 mb-6">
                            <h3 class="text-xl font-bold mb-4">200/200 Mbps</h3>
                            <div class="flex items-start justify-center">
                                <span class="text-primary text-2xl font-bold mt-2">R</span>
                                <span class="text-primary text-5xl font-extrabold">949</span>
                                <span class="text-gray-500 text-sm self-end mb-2">/month</span>
                            </div>
                        </div>
                        <ul class="space-y-3 mb-8">
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>200Mbps Download</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>200Mbps Upload</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Uncapped Data</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Free Installation</li>
                        </ul>
                        <a href="#contact" class="block w-full bg-gradient-to-br from-primary to-primary-dark text-white font-semibold py-3 rounded-full text-center hover:shadow-xl transition-all duration-300 hover:-translate-y-1">Get Started</a>
                    </div>
                </div>
            </div>

            <!-- Link Layer Packages -->
            <div class="provider-content hidden" data-provider="linklayer">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div class="bg-white rounded-2xl p-8 border-2 border-gray-100 hover:border-primary hover:shadow-2xl transition-all duration-300 hover:-translate-y-2" data-aos="flip-left" data-aos-delay="100">
                        <div class="text-center border-b-2 border-gray-100 pb-6 mb-6">
                            <h3 class="text-xl font-bold mb-4">30/30 Mbps</h3>
                            <div class="flex items-start justify-center">
                                <span class="text-primary text-2xl font-bold mt-2">R</span>
                                <span class="text-primary text-5xl font-extrabold">690</span>
                                <span class="text-gray-500 text-sm self-end mb-2">/month</span>
                            </div>
                        </div>
                        <ul class="space-y-3 mb-8">
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>30Mbps Download</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>30Mbps Upload</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Uncapped Data</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Free Installation</li>
                        </ul>
                        <a href="#contact" class="block w-full bg-gradient-to-br from-primary to-primary-dark text-white font-semibold py-3 rounded-full text-center hover:shadow-xl transition-all duration-300 hover:-translate-y-1">Get Started</a>
                    </div>

                    <div class="bg-white rounded-2xl p-8 border-2 border-gray-100 hover:border-primary hover:shadow-2xl transition-all duration-300 hover:-translate-y-2" data-aos="flip-left" data-aos-delay="200">
                        <div class="text-center border-b-2 border-gray-100 pb-6 mb-6">
                            <h3 class="text-xl font-bold mb-4">50/50 Mbps</h3>
                            <div class="flex items-start justify-center">
                                <span class="text-primary text-2xl font-bold mt-2">R</span>
                                <span class="text-primary text-5xl font-extrabold">920</span>
                                <span class="text-gray-500 text-sm self-end mb-2">/month</span>
                            </div>
                        </div>
                        <ul class="space-y-3 mb-8">
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>50Mbps Download</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>50Mbps Upload</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Uncapped Data</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Free Installation</li>
                        </ul>
                        <a href="#contact" class="block w-full bg-gradient-to-br from-primary to-primary-dark text-white font-semibold py-3 rounded-full text-center hover:shadow-xl transition-all duration-300 hover:-translate-y-1">Get Started</a>
                    </div>

                    <div class="bg-white rounded-2xl p-8 border-2 border-primary hover:shadow-2xl transition-all duration-300 hover:-translate-y-2 relative" data-aos="flip-left" data-aos-delay="300">
                        <div class="absolute top-0 right-0 bg-gradient-to-br from-primary to-primary-dark text-white text-xs font-bold px-4 py-1 rounded-bl-xl rounded-tr-xl">Popular</div>
                        <div class="text-center border-b-2 border-gray-100 pb-6 mb-6">
                            <h3 class="text-xl font-bold mb-4">100/100 Mbps</h3>
                            <div class="flex items-start justify-center">
                                <span class="text-primary text-2xl font-bold mt-2">R</span>
                                <span class="text-primary text-5xl font-extrabold">1120</span>
                                <span class="text-gray-500 text-sm self-end mb-2">/month</span>
                            </div>
                        </div>
                        <ul class="space-y-3 mb-8">
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>100Mbps Download</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>100Mbps Upload</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Uncapped Data</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Free Installation</li>
                        </ul>
                        <a href="#contact" class="block w-full bg-gradient-to-br from-primary to-primary-dark text-white font-semibold py-3 rounded-full text-center hover:shadow-xl transition-all duration-300 hover:-translate-y-1">Get Started</a>
                    </div>

                    <div class="bg-white rounded-2xl p-8 border-2 border-gray-100 hover:border-primary hover:shadow-2xl transition-all duration-300 hover:-translate-y-2" data-aos="flip-left" data-aos-delay="400">
                        <div class="text-center border-b-2 border-gray-100 pb-6 mb-6">
                            <h3 class="text-xl font-bold mb-4">200/200 Mbps</h3>
                            <div class="flex items-start justify-center">
                                <span class="text-primary text-2xl font-bold mt-2">R</span>
                                <span class="text-primary text-5xl font-extrabold">1235</span>
                                <span class="text-gray-500 text-sm self-end mb-2">/month</span>
                            </div>
                        </div>
                        <ul class="space-y-3 mb-8">
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>200Mbps Download</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>200Mbps Upload</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Uncapped Data</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Free Installation</li>
                        </ul>
                        <a href="#contact" class="block w-full bg-gradient-to-br from-primary to-primary-dark text-white font-semibold py-3 rounded-full text-center hover:shadow-xl transition-all duration-300 hover:-translate-y-1">Get Started</a>
                    </div>

                    <div class="bg-white rounded-2xl p-8 border-2 border-gray-100 hover:border-primary hover:shadow-2xl transition-all duration-300 hover:-translate-y-2" data-aos="flip-left" data-aos-delay="500">
                        <div class="text-center border-b-2 border-gray-100 pb-6 mb-6">
                            <h3 class="text-xl font-bold mb-4">500/500 Mbps</h3>
                            <div class="flex items-start justify-center">
                                <span class="text-primary text-2xl font-bold mt-2">R</span>
                                <span class="text-primary text-5xl font-extrabold">1455</span>
                                <span class="text-gray-500 text-sm self-end mb-2">/month</span>
                            </div>
                        </div>
                        <ul class="space-y-3 mb-8">
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>500Mbps Download</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>500Mbps Upload</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Uncapped Data</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Free Installation</li>
                        </ul>
                        <a href="#contact" class="block w-full bg-gradient-to-br from-primary to-primary-dark text-white font-semibold py-3 rounded-full text-center hover:shadow-xl transition-all duration-300 hover:-translate-y-1">Get Started</a>
                    </div>
                </div>
            </div>
            <!-- Mitsol Packages -->
            <div class="provider-content hidden" data-provider="mitsol">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div class="bg-white rounded-2xl p-8 border-2 border-gray-100 hover:border-primary hover:shadow-2xl transition-all duration-300 hover:-translate-y-2" data-aos="flip-left" data-aos-delay="100">
                        <div class="text-center border-b-2 border-gray-100 pb-6 mb-6">
                            <h3 class="text-xl font-bold mb-4">20/20 Mbps</h3>
                            <div class="flex items-start justify-center">
                                <span class="text-primary text-2xl font-bold mt-2">R</span>
                                <span class="text-primary text-5xl font-extrabold">699</span>
                                <span class="text-gray-500 text-sm self-end mb-2">/month</span>
                            </div>
                        </div>
                        <ul class="space-y-3 mb-8">
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>20Mbps Download</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>20Mbps Upload</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Uncapped Data</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Free Installation</li>
                        </ul>
                        <a href="#contact" class="block w-full bg-gradient-to-br from-primary to-primary-dark text-white font-semibold py-3 rounded-full text-center hover:shadow-xl transition-all duration-300 hover:-translate-y-1">Get Started</a>
                    </div>

                    <div class="bg-white rounded-2xl p-8 border-2 border-gray-100 hover:border-primary hover:shadow-2xl transition-all duration-300 hover:-translate-y-2" data-aos="flip-left" data-aos-delay="200">
                        <div class="text-center border-b-2 border-gray-100 pb-6 mb-6">
                            <h3 class="text-xl font-bold mb-4">30/15 Mbps</h3>
                            <div class="flex items-start justify-center">
                                <span class="text-primary text-2xl font-bold mt-2">R</span>
                                <span class="text-primary text-5xl font-extrabold">749</span>
                                <span class="text-gray-500 text-sm self-end mb-2">/month</span>
                            </div>
                        </div>
                        <ul class="space-y-3 mb-8">
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>30Mbps Download</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>15Mbps Upload</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Uncapped Data</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Free Installation</li>
                        </ul>
                        <a href="#contact" class="block w-full bg-gradient-to-br from-primary to-primary-dark text-white font-semibold py-3 rounded-full text-center hover:shadow-xl transition-all duration-300 hover:-translate-y-1">Get Started</a>
                    </div>

                    <div class="bg-white rounded-2xl p-8 border-2 border-primary hover:shadow-2xl transition-all duration-300 hover:-translate-y-2 relative" data-aos="flip-left" data-aos-delay="300">
                        <div class="absolute top-0 right-0 bg-gradient-to-br from-primary to-primary-dark text-white text-xs font-bold px-4 py-1 rounded-bl-xl rounded-tr-xl">Popular</div>
                        <div class="text-center border-b-2 border-gray-100 pb-6 mb-6">
                            <h3 class="text-xl font-bold mb-4">50/25 Mbps</h3>
                            <div class="flex items-start justify-center">
                                <span class="text-primary text-2xl font-bold mt-2">R</span>
                                <span class="text-primary text-5xl font-extrabold">799</span>
                                <span class="text-gray-500 text-sm self-end mb-2">/month</span>
                            </div>
                        </div>
                        <ul class="space-y-3 mb-8">
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>50Mbps Download</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>25Mbps Upload</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Uncapped Data</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Free Installation</li>
                        </ul>
                        <a href="#contact" class="block w-full bg-gradient-to-br from-primary to-primary-dark text-white font-semibold py-3 rounded-full text-center hover:shadow-xl transition-all duration-300 hover:-translate-y-1">Get Started</a>
                    </div>

                    <div class="bg-white rounded-2xl p-8 border-2 border-gray-100 hover:border-primary hover:shadow-2xl transition-all duration-300 hover:-translate-y-2" data-aos="flip-left" data-aos-delay="400">
                        <div class="text-center border-b-2 border-gray-100 pb-6 mb-6">
                            <h3 class="text-xl font-bold mb-4">120/60 Mbps</h3>
                            <div class="flex items-start justify-center">
                                <span class="text-primary text-2xl font-bold mt-2">R</span>
                                <span class="text-primary text-5xl font-extrabold">949</span>
                                <span class="text-gray-500 text-sm self-end mb-2">/month</span>
                            </div>
                        </div>
                        <ul class="space-y-3 mb-8">
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>120Mbps Download</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>60Mbps Upload</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Uncapped Data</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Free Installation</li>
                        </ul>
                        <a href="#contact" class="block w-full bg-gradient-to-br from-primary to-primary-dark text-white font-semibold py-3 rounded-full text-center hover:shadow-xl transition-all duration-300 hover:-translate-y-1">Get Started</a>
                    </div>
                </div>
            </div>
            <!-- Metro Fibre Packages -->
            <div class="provider-content hidden" data-provider="metrofibre">
                <!-- Nova Packages Section -->
                <div class="mb-8">
                    <h3 class="text-2xl font-bold text-center mb-6 text-gray-800">Nova Packages</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                        <div class="bg-white rounded-2xl p-8 border-2 border-gray-100 hover:border-primary hover:shadow-2xl transition-all duration-300 hover:-translate-y-2" data-aos="flip-left" data-aos-delay="100">
                            <div class="text-center border-b-2 border-gray-100 pb-6 mb-6">
                                <h3 class="text-xl font-bold mb-4">20/20 Mbps</h3>
                                <div class="flex items-start justify-center">
                                    <span class="text-primary text-2xl font-bold mt-2">R</span>
                                    <span class="text-primary text-5xl font-extrabold">585</span>
                                    <span class="text-gray-500 text-sm self-end mb-2">/month</span>
                                </div>
                            </div>
                            <ul class="space-y-3 mb-8">
                                <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>20Mbps Download</li>
                                <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>20Mbps Upload</li>
                                <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Uncapped Data</li>
                                <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Free Installation</li>
                            </ul>
                            <a href="#contact" class="block w-full bg-gradient-to-br from-primary to-primary-dark text-white font-semibold py-3 rounded-full text-center hover:shadow-xl transition-all duration-300 hover:-translate-y-1">Get Started</a>
                        </div>

                        <div class="bg-white rounded-2xl p-8 border-2 border-gray-100 hover:border-primary hover:shadow-2xl transition-all duration-300 hover:-translate-y-2" data-aos="flip-left" data-aos-delay="200">
                            <div class="text-center border-b-2 border-gray-100 pb-6 mb-6">
                                <h3 class="text-xl font-bold mb-4">60/60 Mbps</h3>
                                <div class="flex items-start justify-center">
                                    <span class="text-primary text-2xl font-bold mt-2">R</span>
                                    <span class="text-primary text-5xl font-extrabold">759</span>
                                    <span class="text-gray-500 text-sm self-end mb-2">/month</span>
                                </div>
                            </div>
                            <ul class="space-y-3 mb-8">
                                <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>60Mbps Download</li>
                                <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>60Mbps Upload</li>
                                <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Uncapped Data</li>
                                <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Free Installation</li>
                            </ul>
                            <a href="#contact" class="block w-full bg-gradient-to-br from-primary to-primary-dark text-white font-semibold py-3 rounded-full text-center hover:shadow-xl transition-all duration-300 hover:-translate-y-1">Get Started</a>
                        </div>

                        <div class="bg-white rounded-2xl p-8 border-2 border-gray-100 hover:border-primary hover:shadow-2xl transition-all duration-300 hover:-translate-y-2" data-aos="flip-left" data-aos-delay="300">
                            <div class="text-center border-b-2 border-gray-100 pb-6 mb-6">
                                <h3 class="text-xl font-bold mb-4">150/150 Mbps</h3>
                                <div class="flex items-start justify-center">
                                    <span class="text-primary text-2xl font-bold mt-2">R</span>
                                    <span class="text-primary text-5xl font-extrabold">969</span>
                                    <span class="text-gray-500 text-sm self-end mb-2">/month</span>
                                </div>
                            </div>
                            <ul class="space-y-3 mb-8">
                                <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>150Mbps Download</li>
                                <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>150Mbps Upload</li>
                                <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Uncapped Data</li>
                                <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Free Installation</li>
                            </ul>
                            <a href="#contact" class="block w-full bg-gradient-to-br from-primary to-primary-dark text-white font-semibold py-3 rounded-full text-center hover:shadow-xl transition-all duration-300 hover:-translate-y-1">Get Started</a>
                        </div>

                        <div class="bg-white rounded-2xl p-8 border-2 border-gray-100 hover:border-primary hover:shadow-2xl transition-all duration-300 hover:-translate-y-2" data-aos="flip-left" data-aos-delay="400">
                            <div class="text-center border-b-2 border-gray-100 pb-6 mb-6">
                                <h3 class="text-xl font-bold mb-4">500/500 Mbps</h3>
                                <div class="flex items-start justify-center">
                                    <span class="text-primary text-2xl font-bold mt-2">R</span>
                                    <span class="text-primary text-5xl font-extrabold">1299</span>
                                    <span class="text-gray-500 text-sm self-end mb-2">/month</span>
                                </div>
                            </div>
                            <ul class="space-y-3 mb-8">
                                <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>500Mbps Download</li>
                                <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>500Mbps Upload</li>
                                <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Uncapped Data</li>
                                <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Free Installation</li>
                            </ul>
                            <a href="#contact" class="block w-full bg-gradient-to-br from-primary to-primary-dark text-white font-semibold py-3 rounded-full text-center hover:shadow-xl transition-all duration-300 hover:-translate-y-1">Get Started</a>
                        </div>
                    </div>
                </div>

                <!-- Nexus Packages Section -->
                <div class="mb-8">
                    <h3 class="text-2xl font-bold text-center mb-6 text-gray-800">Nexus Packages</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                        <div class="bg-white rounded-2xl p-8 border-2 border-gray-100 hover:border-primary hover:shadow-2xl transition-all duration-300 hover:-translate-y-2" data-aos="flip-left" data-aos-delay="100">
                            <div class="text-center border-b-2 border-gray-100 pb-6 mb-6">
                                <h3 class="text-xl font-bold mb-4">25/25 Mbps</h3>
                                <div class="flex items-start justify-center">
                                    <span class="text-primary text-2xl font-bold mt-2">R</span>
                                    <span class="text-primary text-5xl font-extrabold">615</span>
                                    <span class="text-gray-500 text-sm self-end mb-2">/month</span>
                                </div>
                            </div>
                            <ul class="space-y-3 mb-8">
                                <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>25Mbps Download</li>
                                <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>25Mbps Upload</li>
                                <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Uncapped Data</li>
                                <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Free Installation</li>
                            </ul>
                            <a href="#contact" class="block w-full bg-gradient-to-br from-primary to-primary-dark text-white font-semibold py-3 rounded-full text-center hover:shadow-xl transition-all duration-300 hover:-translate-y-1">Get Started</a>
                        </div>

                        <div class="bg-white rounded-2xl p-8 border-2 border-primary hover:shadow-2xl transition-all duration-300 hover:-translate-y-2 relative" data-aos="flip-left" data-aos-delay="200">
                            <div class="absolute top-0 right-0 bg-gradient-to-br from-primary to-primary-dark text-white text-xs font-bold px-4 py-1 rounded-bl-xl rounded-tr-xl">Popular</div>
                            <div class="text-center border-b-2 border-gray-100 pb-6 mb-6">
                                <h3 class="text-xl font-bold mb-4">75/75 Mbps</h3>
                                <div class="flex items-start justify-center">
                                    <span class="text-primary text-2xl font-bold mt-2">R</span>
                                    <span class="text-primary text-5xl font-extrabold">895</span>
                                    <span class="text-gray-500 text-sm self-end mb-2">/month</span>
                                </div>
                            </div>
                            <ul class="space-y-3 mb-8">
                                <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>75Mbps Download</li>
                                <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>75Mbps Upload</li>
                                <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Uncapped Data</li>
                                <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Free Installation</li>
                            </ul>
                            <a href="#contact" class="block w-full bg-gradient-to-br from-primary to-primary-dark text-white font-semibold py-3 rounded-full text-center hover:shadow-xl transition-all duration-300 hover:-translate-y-1">Get Started</a>
                        </div>

                        <div class="bg-white rounded-2xl p-8 border-2 border-gray-100 hover:border-primary hover:shadow-2xl transition-all duration-300 hover:-translate-y-2" data-aos="flip-left" data-aos-delay="300">
                            <div class="text-center border-b-2 border-gray-100 pb-6 mb-6">
                                <h3 class="text-xl font-bold mb-4">150/150 Mbps</h3>
                                <div class="flex items-start justify-center">
                                    <span class="text-primary text-2xl font-bold mt-2">R</span>
                                    <span class="text-primary text-5xl font-extrabold">969</span>
                                    <span class="text-gray-500 text-sm self-end mb-2">/month</span>
                                </div>
                            </div>
                            <ul class="space-y-3 mb-8">
                                <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>150Mbps Download</li>
                                <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>150Mbps Upload</li>
                                <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Uncapped Data</li>
                                <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Free Installation</li>
                            </ul>
                            <a href="#contact" class="block w-full bg-gradient-to-br from-primary to-primary-dark text-white font-semibold py-3 rounded-full text-center hover:shadow-xl transition-all duration-300 hover:-translate-y-1">Get Started</a>
                        </div>

                        <div class="bg-white rounded-2xl p-8 border-2 border-gray-100 hover:border-primary hover:shadow-2xl transition-all duration-300 hover:-translate-y-2" data-aos="flip-left" data-aos-delay="400">
                            <div class="text-center border-b-2 border-gray-100 pb-6 mb-6">
                                <h3 class="text-xl font-bold mb-4">500/500 Mbps</h3>
                                <div class="flex items-start justify-center">
                                    <span class="text-primary text-2xl font-bold mt-2">R</span>
                                    <span class="text-primary text-5xl font-extrabold">1299</span>
                                    <span class="text-gray-500 text-sm self-end mb-2">/month</span>
                                </div>
                            </div>
                            <ul class="space-y-3 mb-8">
                                <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>500Mbps Download</li>
                                <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>500Mbps Upload</li>
                                <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Uncapped Data</li>
                                <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Free Installation</li>
                            </ul>
                            <a href="#contact" class="block w-full bg-gradient-to-br from-primary to-primary-dark text-white font-semibold py-3 rounded-full text-center hover:shadow-xl transition-all duration-300 hover:-translate-y-1">Get Started</a>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Open Fibre Networks Packages -->
            <div class="provider-content hidden" data-provider="ofn">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div class="bg-white rounded-2xl p-8 border-2 border-gray-100 hover:border-primary hover:shadow-2xl transition-all duration-300 hover:-translate-y-2" data-aos="flip-left" data-aos-delay="100">
                        <div class="text-center border-b-2 border-gray-100 pb-6 mb-6">
                            <h3 class="text-xl font-bold mb-4">10/10 Mbps</h3>
                            <div class="flex items-start justify-center">
                                <span class="text-primary text-2xl font-bold mt-2">R</span>
                                <span class="text-primary text-5xl font-extrabold">479</span>
                                <span class="text-gray-500 text-sm self-end mb-2">/month</span>
                            </div>
                        </div>
                        <ul class="space-y-3 mb-8">
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>10Mbps Download</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>10Mbps Upload</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Uncapped Data</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Free Installation</li>
                        </ul>
                        <a href="#contact" class="block w-full bg-gradient-to-br from-primary to-primary-dark text-white font-semibold py-3 rounded-full text-center hover:shadow-xl transition-all duration-300 hover:-translate-y-1">Get Started</a>
                    </div>

                    <div class="bg-white rounded-2xl p-8 border-2 border-gray-100 hover:border-primary hover:shadow-2xl transition-all duration-300 hover:-translate-y-2" data-aos="flip-left" data-aos-delay="200">
                        <div class="text-center border-b-2 border-gray-100 pb-6 mb-6">
                            <h3 class="text-xl font-bold mb-4">30/30 Mbps</h3>
                            <div class="flex items-start justify-center">
                                <span class="text-primary text-2xl font-bold mt-2">R</span>
                                <span class="text-primary text-5xl font-extrabold">689</span>
                                <span class="text-gray-500 text-sm self-end mb-2">/month</span>
                            </div>
                        </div>
                        <ul class="space-y-3 mb-8">
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>30Mbps Download</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>30Mbps Upload</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Uncapped Data</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Free Installation</li>
                        </ul>
                        <a href="#contact" class="block w-full bg-gradient-to-br from-primary to-primary-dark text-white font-semibold py-3 rounded-full text-center hover:shadow-xl transition-all duration-300 hover:-translate-y-1">Get Started</a>
                    </div>

                    <div class="bg-white rounded-2xl p-8 border-2 border-primary hover:shadow-2xl transition-all duration-300 hover:-translate-y-2 relative" data-aos="flip-left" data-aos-delay="300">
                        <div class="absolute top-0 right-0 bg-gradient-to-br from-primary to-primary-dark text-white text-xs font-bold px-4 py-1 rounded-bl-xl rounded-tr-xl">Popular</div>
                        <div class="text-center border-b-2 border-gray-100 pb-6 mb-6">
                            <h3 class="text-xl font-bold mb-4">50/50 Mbps</h3>
                            <div class="flex items-start justify-center">
                                <span class="text-primary text-2xl font-bold mt-2">R</span>
                                <span class="text-primary text-5xl font-extrabold">920</span>
                                <span class="text-gray-500 text-sm self-end mb-2">/month</span>
                            </div>
                        </div>
                        <ul class="space-y-3 mb-8">
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>50Mbps Download</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>50Mbps Upload</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Uncapped Data</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Free Installation</li>
                        </ul>
                        <a href="#contact" class="block w-full bg-gradient-to-br from-primary to-primary-dark text-white font-semibold py-3 rounded-full text-center hover:shadow-xl transition-all duration-300 hover:-translate-y-1">Get Started</a>
                    </div>

                    <div class="bg-white rounded-2xl p-8 border-2 border-gray-100 hover:border-primary hover:shadow-2xl transition-all duration-300 hover:-translate-y-2" data-aos="flip-left" data-aos-delay="400">
                        <div class="text-center border-b-2 border-gray-100 pb-6 mb-6">
                            <h3 class="text-xl font-bold mb-4">100/100 Mbps</h3>
                            <div class="flex items-start justify-center">
                                <span class="text-primary text-2xl font-bold mt-2">R</span>
                                <span class="text-primary text-5xl font-extrabold">1099</span>
                                <span class="text-gray-500 text-sm self-end mb-2">/month</span>
                            </div>
                        </div>
                        <ul class="space-y-3 mb-8">
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>100Mbps Download</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>100Mbps Upload</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Uncapped Data</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Free Installation</li>
                        </ul>
                        <a href="#contact" class="block w-full bg-gradient-to-br from-primary to-primary-dark text-white font-semibold py-3 rounded-full text-center hover:shadow-xl transition-all duration-300 hover:-translate-y-1">Get Started</a>
                    </div>
                </div>
            </div>
            <!-- Clear Access Packages -->
            <div class="provider-content hidden" data-provider="clearaccess">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div class="bg-white rounded-2xl p-8 border-2 border-gray-100 hover:border-primary hover:shadow-2xl transition-all duration-300 hover:-translate-y-2" data-aos="flip-left" data-aos-delay="100">
                        <div class="text-center border-b-2 border-gray-100 pb-6 mb-6">
                            <h3 class="text-xl font-bold mb-4">25/25 Mbps</h3>
                            <div class="flex items-start justify-center">
                                <span class="text-primary text-2xl font-bold mt-2">R</span>
                                <span class="text-primary text-5xl font-extrabold">929</span>
                                <span class="text-gray-500 text-sm self-end mb-2">/month</span>
                            </div>
                        </div>
                        <ul class="space-y-3 mb-8">
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>25Mbps Download</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>25Mbps Upload</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Uncapped Data</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Free Installation</li>
                        </ul>
                        <a href="#contact" class="block w-full bg-gradient-to-br from-primary to-primary-dark text-white font-semibold py-3 rounded-full text-center hover:shadow-xl transition-all duration-300 hover:-translate-y-1">Get Started</a>
                    </div>

                    <div class="bg-white rounded-2xl p-8 border-2 border-primary hover:shadow-2xl transition-all duration-300 hover:-translate-y-2 relative" data-aos="flip-left" data-aos-delay="200">
                        <div class="absolute top-0 right-0 bg-gradient-to-br from-primary to-primary-dark text-white text-xs font-bold px-4 py-1 rounded-bl-xl rounded-tr-xl">Popular</div>
                        <div class="text-center border-b-2 border-gray-100 pb-6 mb-6">
                            <h3 class="text-xl font-bold mb-4">50/50 Mbps</h3>
                            <div class="flex items-start justify-center">
                                <span class="text-primary text-2xl font-bold mt-2">R</span>
                                <span class="text-primary text-5xl font-extrabold">1099</span>
                                <span class="text-gray-500 text-sm self-end mb-2">/month</span>
                            </div>
                        </div>
                        <ul class="space-y-3 mb-8">
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>50Mbps Download</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>50Mbps Upload</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Uncapped Data</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Free Installation</li>
                        </ul>
                        <a href="#contact" class="block w-full bg-gradient-to-br from-primary to-primary-dark text-white font-semibold py-3 rounded-full text-center hover:shadow-xl transition-all duration-300 hover:-translate-y-1">Get Started</a>
                    </div>

                    <div class="bg-white rounded-2xl p-8 border-2 border-gray-100 hover:border-primary hover:shadow-2xl transition-all duration-300 hover:-translate-y-2" data-aos="flip-left" data-aos-delay="300">
                        <div class="text-center border-b-2 border-gray-100 pb-6 mb-6">
                            <h3 class="text-xl font-bold mb-4">100/100 Mbps</h3>
                            <div class="flex items-start justify-center">
                                <span class="text-primary text-2xl font-bold mt-2">R</span>
                                <span class="text-primary text-5xl font-extrabold">1349</span>
                                <span class="text-gray-500 text-sm self-end mb-2">/month</span>
                            </div>
                        </div>
                        <ul class="space-y-3 mb-8">
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>100Mbps Download</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>100Mbps Upload</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Uncapped Data</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Free Installation</li>
                        </ul>
                        <a href="#contact" class="block w-full bg-gradient-to-br from-primary to-primary-dark text-white font-semibold py-3 rounded-full text-center hover:shadow-xl transition-all duration-300 hover:-translate-y-1">Get Started</a>
                    </div>

                    <div class="bg-white rounded-2xl p-8 border-2 border-gray-100 hover:border-primary hover:shadow-2xl transition-all duration-300 hover:-translate-y-2" data-aos="flip-left" data-aos-delay="400">
                        <div class="text-center border-b-2 border-gray-100 pb-6 mb-6">
                            <h3 class="text-xl font-bold mb-4">200/200 Mbps</h3>
                            <div class="flex items-start justify-center">
                                <span class="text-primary text-2xl font-bold mt-2">R</span>
                                <span class="text-primary text-5xl font-extrabold">1599</span>
                                <span class="text-gray-500 text-sm self-end mb-2">/month</span>
                            </div>
                        </div>
                        <ul class="space-y-3 mb-8">
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>200Mbps Download</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>200Mbps Upload</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Uncapped Data</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Free Installation</li>
                        </ul>
                        <a href="#contact" class="block w-full bg-gradient-to-br from-primary to-primary-dark text-white font-semibold py-3 rounded-full text-center hover:shadow-xl transition-all duration-300 hover:-translate-y-1">Get Started</a>
                    </div>
                </div>
            </div>
            <!-- Ebanzi Packages -->
            <div class="provider-content hidden" data-provider="ebanzi">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div class="bg-white rounded-2xl p-8 border-2 border-primary hover:shadow-2xl transition-all duration-300 hover:-translate-y-2 relative" data-aos="flip-left" data-aos-delay="100">
                        <div class="absolute top-0 right-0 bg-gradient-to-br from-primary to-primary-dark text-white text-xs font-bold px-4 py-1 rounded-bl-xl rounded-tr-xl">Best Price</div>
                        <div class="text-center border-b-2 border-gray-100 pb-6 mb-6">
                            <h3 class="text-xl font-bold mb-4">30/30 Mbps</h3>
                            <div class="flex items-start justify-center">
                                <span class="text-primary text-2xl font-bold mt-2">R</span>
                                <span class="text-primary text-5xl font-extrabold">299</span>
                                <span class="text-gray-500 text-sm self-end mb-2">/month</span>
                            </div>
                        </div>
                        <ul class="space-y-3 mb-8">
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>30Mbps Download</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>30Mbps Upload</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Unlimited Data</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>No Fair Usage</li>
                        </ul>
                        <a href="#contact" class="block w-full bg-gradient-to-br from-primary to-primary-dark text-white font-semibold py-3 rounded-full text-center hover:shadow-xl transition-all duration-300 hover:-translate-y-1">Get Started</a>
                    </div>

                    <div class="bg-white rounded-2xl p-8 border-2 border-gray-100 hover:border-primary hover:shadow-2xl transition-all duration-300 hover:-translate-y-2" data-aos="flip-left" data-aos-delay="200">
                        <div class="text-center border-b-2 border-gray-100 pb-6 mb-6">
                            <h3 class="text-xl font-bold mb-4">100/100 Mbps</h3>
                            <div class="flex items-start justify-center">
                                <span class="text-primary text-2xl font-bold mt-2">R</span>
                                <span class="text-primary text-5xl font-extrabold">499</span>
                                <span class="text-gray-500 text-sm self-end mb-2">/month</span>
                            </div>
                        </div>
                        <ul class="space-y-3 mb-8">
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>100Mbps Download</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>100Mbps Upload</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>Unlimited Data</li>
                            <li class="flex items-center"><svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>No Fair Usage</li>
                        </ul>
                        <a href="#contact" class="block w-full bg-gradient-to-br from-primary to-primary-dark text-white font-semibold py-3 rounded-full text-center hover:shadow-xl transition-all duration-300 hover:-translate-y-1">Get Started</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose Us Section -->
    <section id="about" class="py-16 md:py-24 bg-white">
        <div class="container mx-auto px-4">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div data-aos="fade-right">
                    <img src="https://images.pexels.com/photos/8117438/pexels-photo-8117438.jpeg?auto=compress&cs=tinysrgb&w=1200" alt="Why Choose Us" class="rounded-3xl shadow-2xl">
                </div>
                <div data-aos="fade-left">
                    <h2 class="text-3xl md:text-4xl font-extrabold mb-6">Why Choose Us?</h2>
                    <p class="text-lg text-gray-600 mb-8">We're more than just an internet service provider. We're your partner in staying connected to what matters most.</p>

                    <div class="space-y-6">
                        <div class="flex gap-4">
                            <div class="flex-shrink-0 w-14 h-14 bg-gradient-to-br from-primary to-primary-dark rounded-xl flex items-center justify-center">
                                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                </svg>
                            </div>
                            <div>
                                <h4 class="text-xl font-bold mb-2">Lightning Fast Speeds</h4>
                                <p class="text-gray-600">Experience internet speeds up to 1000Mbps with our cutting-edge fibre infrastructure.</p>
                            </div>
                        </div>

                        <div class="flex gap-4">
                            <div class="flex-shrink-0 w-14 h-14 bg-gradient-to-br from-primary to-primary-dark rounded-xl flex items-center justify-center">
                                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                </svg>
                            </div>
                            <div>
                                <h4 class="text-xl font-bold mb-2">24/7 Support</h4>
                                <p class="text-gray-600">Our dedicated support team is always available to assist you whenever you need help.</p>
                            </div>
                        </div>

                        <div class="flex gap-4">
                            <div class="flex-shrink-0 w-14 h-14 bg-gradient-to-br from-primary to-primary-dark rounded-xl flex items-center justify-center">
                                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                                </svg>
                            </div>
                            <div>
                                <h4 class="text-xl font-bold mb-2">Award-Winning Service</h4>
                                <p class="text-gray-600">Recognized for excellence in customer satisfaction and service delivery.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 bg-gradient-to-br from-primary-dark to-primary relative overflow-hidden">
        <div class="absolute top-0 right-0 w-96 h-96 bg-white/10 rounded-full -translate-y-1/2 translate-x-1/2"></div>
        <div class="absolute bottom-0 left-0 w-96 h-96 bg-white/5 rounded-full translate-y-1/2 -translate-x-1/2"></div>
        <div class="container mx-auto px-4 relative z-10 text-center" data-aos="zoom-in">
            <h2 class="text-3xl md:text-5xl font-extrabold text-white mb-6">Ready to Experience True Speed?</h2>
            <p class="text-white/90 text-lg md:text-xl mb-8 max-w-2xl mx-auto">Join thousands of satisfied customers enjoying lightning-fast fibre internet.</p>
            <a href="#contact" class="inline-block bg-white text-primary font-semibold py-4 px-10 rounded-full hover:shadow-2xl transition-all duration-300 hover:-translate-y-1">Get Connected Today</a>
        </div>
    </section>

    <!-- Footer -->
    <footer id="contact" class="bg-gray-900 text-white py-12">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-8">
                <!-- Brand -->
                <div data-aos="fade-up">
                    <div class="bg-white rounded-full w-20 h-20 flex items-center justify-center p-1 shadow-lg mb-4">
                        <img src="./images/logo.png" alt="BlackNet" class="w-full h-full object-contain">
                    </div>
                    <p class="text-gray-400 mb-6">Your Internet Service Provider of choice. Your experience and quality service is important to us.</p>
                    <div>
                        <h5 class="text-primary font-bold mb-3">Operating Hours:</h5>
                        <p class="text-sm text-gray-400">Monday-Friday: 6am to 10pm</p>
                        <p class="text-sm text-gray-400">Saturday: 8am to 10pm</p>
                        <p class="text-sm text-gray-400">Sunday: 8am to 10pm</p>
                        <p class="text-sm text-gray-400">Public Holidays: 8am to 10pm</p>
                    </div>
                </div>

                <!-- Quick Links -->
                <div data-aos="fade-up" data-aos-delay="100">
                    <h5 class="text-white font-bold mb-4">Quick Links</h5>
                    <ul class="space-y-2">
                        <li><a href="#home" class="text-gray-400 hover:text-primary transition-colors">Home</a></li>
                        <li><a href="#internet" class="text-gray-400 hover:text-primary transition-colors">Internet</a></li>
                        <li><a href="#about" class="text-gray-400 hover:text-primary transition-colors">About Us</a></li>
                        <li><a href="#contact" class="text-gray-400 hover:text-primary transition-colors">Contact</a></li>
                    </ul>
                </div>

                <!-- Legal -->
                <div data-aos="fade-up" data-aos-delay="200">
                    <h5 class="text-white font-bold mb-4">Legal</h5>
                    <ul class="space-y-2">
                        <li><a href="terms-conditions.php" class="text-gray-400 hover:text-primary transition-colors">Terms & Conditions</a></li>
                        <li><a href="privacy-policy.php" class="text-gray-400 hover:text-primary transition-colors">Privacy Policy</a></li>
                        <li><a href="paia-manual.php" class="text-gray-400 hover:text-primary transition-colors">PAIA Manual</a></li>
                        <li><a href="ispa-details.php" class="text-gray-400 hover:text-primary transition-colors">ISPA</a></li>
                    </ul>
                </div>

                <!-- Contact Form -->
                <div data-aos="fade-up" data-aos-delay="300">
                    <h5 class="text-white font-bold mb-4">Need a Call Back?</h5>
                    <form class="space-y-3">
                        <input type="text" placeholder="Full Name" class="w-full px-4 py-2 bg-white/10 border border-white/20 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:border-primary">
                        <input type="tel" placeholder="Contact Number" class="w-full px-4 py-2 bg-white/10 border border-white/20 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:border-primary">
                        <textarea placeholder="Message" rows="3" class="w-full px-4 py-2 bg-white/10 border border-white/20 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:border-primary"></textarea>
                        <button type="submit" class="w-full bg-primary hover:bg-primary-dark text-white font-semibold py-2 rounded-lg transition-colors">Request A Call Back</button>
                    </form>
                    <div class="mt-6 space-y-2">
                        <h5 class="text-primary font-bold mb-3">Contact Details:</h5>
                        <p class="text-sm text-gray-400 flex items-center gap-2">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"/></svg>
                            087 808 3482
                        </p>
                        <p class="text-sm text-gray-400 flex items-center gap-2">
                            <svg class="w-4 h-4 text-green-500" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                            0814711466
                        </p>
                        <p class="text-sm text-gray-400 flex items-center gap-2">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/><path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/></svg>
                            support@blacknet.co.za
                        </p>
                    </div>
                </div>
            </div>

            <hr class="border-gray-800 my-8">

            <div class="flex flex-col md:flex-row justify-between items-center">
                <p class="text-gray-500 text-sm mb-4 md:mb-0">&copy; 2026 All Rights Reserved by BlackNet.</p>
                <div class="flex gap-4">
                    <a href="https://www.facebook.com/blacknet.co.za/" target="_blank" class="w-10 h-10 bg-white/10 rounded-full flex items-center justify-center hover:bg-blue-600 transition-colors">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                    </a>
                    <a href="https://wa.me/27814711466?text=Hi,%20I%27m%20interested%20in%20BlackNet%20fibre%20packages" target="_blank" class="w-10 h-10 bg-white/10 rounded-full flex items-center justify-center hover:bg-green-500 transition-colors">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Floating WhatsApp Button -->
    <a href="https://wa.me/27814711466?text=Hi,%20I%27m%20interested%20in%20BlackNet%20fibre%20packages" target="_blank" class="fixed bottom-20 right-6 z-50 w-14 h-14 bg-green-500 rounded-full flex items-center justify-center shadow-lg hover:bg-green-600 transition-all hover:scale-110 animate-pulse">
        <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 24 24">
            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
        </svg>
    </a>

    <!-- Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <!-- AOS JS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <!-- Custom JS -->
    <script src="script-tailwind.js"></script>
</body>
</html>
