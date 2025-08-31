<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- SEO Meta Tags -->
    <title>Open Source for All | Experience Open Source. Build Your Future.</title>
    <meta name="description"
        content="Join Africa's leading open source initiative. Build skills, contribute to impactful projects, and shape the future of technology in Africa through our guided internship program.">
    <meta name="keywords"
        content="open source, africa, programming, internship, technology, development, software, learning">

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="https://res.cloudinary.com/dpofk8xy0/image/upload/v1750206324/osfa/icejxhg3php8yzpljipp.png">
    <link rel="apple-touch-icon" href="https://res.cloudinary.com/dpofk8xy0/image/upload/v1750206324/osfa/icejxhg3php8yzpljipp.png">
    
    <!-- Open Graph / Social Media Meta Tags -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url('/') }}">
    <meta property="og:title" content="Open Source for All - Empowering African Tech Talent">
    <meta property="og:description"
        content="Join Africa's premier open source initiative. Get mentored, contribute to meaningful projects, and launch your tech career.">
    <meta property="og:image" content="{{ asset('seo.png') }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:type" content="image/png">

    <!-- Twitter Meta Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Open Source for All - Experience Open Source. Build Your Future">
    <meta name="twitter:description"
        content="Transform your tech career through guided open source contribution. Join Africa's leading tech internship program.">
    <meta name="twitter:image" content="{{ asset('seo.png') }}">
    <meta name="twitter:image:width" content="1200">
    <meta name="twitter:image:height" content="630">

    <!-- Canonical URL -->
    <link rel="canonical" href="{{ url('/') }}">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#f6eefb',
                            100: '#edddf8',
                            200: '#dcbcf1',
                            300: '#c897e9',
                            400: '#b06ee2',
                            500: '#951ee0',
                            600: '#8219c7',
                            700: '#6c15a5',
                            800: '#561183',
                            900: '#400d61',
                        },
                        secondary: {
                            900: 'FF8409'
                        }
                    },
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                    },
                }
            }
        }
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@200;300;400;500;600;700;800&display=swap');

        .text-gradient {
            background: linear-gradient(135deg, #951ee0, #b06ee2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero-pattern {
            background-image: url("data:image/svg+xml,%3Csvg width='100' height='100' viewBox='0 0 100 100' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M11 18c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm48 25c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm-43-7c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm63 31c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM34 90c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm56-76c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM12 86c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm28-65c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm23-11c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-6 60c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm29 22c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zM32 63c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm57-13c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-9-21c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM60 91c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM35 41c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2z" fill="%23951ee0" fill-opacity='0.03' fill-rule='evenodd' /%3E%3C/svg%3E");
        }

        .parallax {
            perspective: 1000px;
            transform-style: preserve-3d;
        }

        .parallax-layer {
            transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .feature-card {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(99, 91, 255, 0.1);
            transition: all 0.3s ease;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(149, 30, 224, 0.15);
            border-color: rgba(149, 30, 224, 0.3);
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in {
            animation: fadeIn 0.6s ease-out forwards;
        }
    </style>
</head>

<body class="font-sans antialiased hero-pattern" x-data="{ open: false }">
    <!-- Navigation -->
    <nav class="fixed w-full z-50 bg-white/80 backdrop-blur-md border-b border-gray-200/20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <div class="flex items-center">
                    <img src="https://res.cloudinary.com/dpofk8xy0/image/upload/v1750206325/osfa/tcbn1isgrdnho9odmkf5.png" alt="OSFA Logo" class="h-12">
                </div>
                <div class="hidden sm:ml-6 sm:flex sm:items-center sm:space-x-6">
                    <a href="#about" class="text-gray-600 hover:text-primary-600 px-3 py-2 text-sm font-medium transition-colors duration-200">About</a>
                    <a href="#program" class="text-gray-600 hover:text-primary-600 px-3 py-2 text-sm font-medium transition-colors duration-200">Process</a>
                    <a href="#themes" class="text-gray-600 hover:text-primary-600 px-3 py-2 text-sm font-medium transition-colors duration-200">Themes</a>
                    <a href="#contact" class="ml-4 bg-gradient-to-r from-primary-600 to-purple-600 hover:from-primary-700 hover:to-purple-700 text-white px-5 py-2.5 rounded-lg text-sm font-medium shadow-md hover:shadow-lg transition-all duration-200">Apply Now</a>
                </div>
                <div class="-mr-2 flex items-center sm:hidden">
                    <button @click="open = !open" type="button" class="inline-flex items-center justify-center p-2 rounded-md text-gray-600 hover:text-gray-900 hover:bg-gray-100 focus:outline-none transition-colors duration-200">
                        <span class="sr-only">Open main menu</span>
                        <svg class="block h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile menu -->
        <div x-show="open" x-cloak class="sm:hidden bg-white/95 backdrop-blur-sm" id="mobile-menu">
            <div class="pt-2 pb-4 space-y-1 px-4">
                <a href="#about" @click="open = false" class="block px-3 py-3 rounded-lg text-base font-medium text-gray-600 hover:text-primary-600 hover:bg-gray-50/50 transition-colors duration-200">About</a>
                <a href="#program" @click="open = false" class="block px-3 py-3 rounded-lg text-base font-medium text-gray-600 hover:text-primary-600 hover:bg-gray-50/50 transition-colors duration-200">Process</a>
                <a href="#themes" @click="open = false" class="block px-3 py-3 rounded-lg text-base font-medium text-gray-600 hover:text-primary-600 hover:bg-gray-50/50 transition-colors duration-200">Themes</a>
                <a href="#contact" @click="open = false" class="block px-3 py-3 rounded-lg text-base font-medium text-white bg-gradient-to-r from-primary-600 to-purple-600 mt-2">Apply Now</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="min-h-screen relative overflow-hidden pt-20 bg-gradient-to-br from-white via-primary-50/50 to-white">
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute right-0 top-1/4 w-1/2 h-1/2 bg-primary-100/30 rounded-full filter blur-[100px]"></div>
            <div class="absolute -left-1/4 top-1/4 w-1/2 h-1/2 bg-primary-200/20 rounded-full filter blur-[100px]"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-24 pb-16 md:pt-32 relative">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div class="text-left">
                    <div class="inline-flex items-center space-x-2 bg-primary-100/20 backdrop-blur-sm rounded-full px-5 py-2.5 text-primary-600 mb-6 border border-primary-100/30">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                        </svg>
                        <span class="text-sm font-semibold">Experience Open Source. Build Your Future.</span>
                    </div>

                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold tracking-tight text-gray-900">
                        <span class="block">Empowering Africa</span>
                        <span class="block bg-gradient-to-r from-primary-600 to-purple-600 bg-clip-text text-transparent mt-2">Through Open Source</span>
                    </h1>

                    <p class="mt-6 text-lg sm:text-xl text-gray-600 max-w-2xl">
                        Join a transformative journey into open source development. Build skills, contribute to impactful projects, and shape the future of technology in Africa.
                    </p>

                    <div class="mt-10 flex flex-col sm:flex-row gap-4">
                        <a href="#contact" class="inline-flex items-center justify-center px-8 py-4 text-base sm:text-lg font-medium text-white bg-gradient-to-r from-primary-600 to-purple-600 rounded-lg shadow-lg hover:from-primary-700 hover:to-purple-700 transition-all duration-200 hover:shadow-xl">
                            Join the next cohort
                            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                            </svg>
                        </a>
                    </div>
                </div>

                <div class="relative lg:block mt-10 lg:mt-0">
                    <div class="relative rounded-2xl overflow-hidden w-xl h-3xl">
                        <img src="https://res.cloudinary.com/dpofk8xy0/image/upload/v1750286295/qcdlsumhogkyz5dye0zz.svg" alt="African developers collaborating" class="w-full h-auto">
                    </div>
                </div>
            </div>
        </div>

        <div class="absolute bottom-0 left-0 right-0 h-32 bg-gradient-to-t from-white to-transparent pointer-events-none"></div>
    </div>

    <!-- About Section -->
    <div id="about" class="py-16 bg-gradient-to-b from-white to-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="lg:text-center">
                <div class="inline-flex items-center justify-center space-x-3 bg-primary-100/50 backdrop-blur-sm rounded-full px-5 py-3 text-primary-600 mb-8 animate-fade-in border border-gray-200/60 shadow-sm hover:shadow-md transition-shadow duration-300">
                    <svg width="22px" height="22px" viewBox="-51.2 -51.2 614.40 614.40" fill="currentColor" class="text-primary-500 shrink-0">
                        <path d="M213.333333,3.55271368e-14 C331.154987,3.55271368e-14 426.666667,95.51168 426.666667,213.333333 C426.666667,331.153707 331.154987,426.666667 213.333333,426.666667 C95.51296,426.666667 3.55271368e-14,331.153707 3.55271368e-14,213.333333 C3.55271368e-14,95.51168 95.51296,3.55271368e-14 213.333333,3.55271368e-14 Z M234.713387,192 L192.04672,192 L192.04672,320 L234.713387,320 L234.713387,192 Z M213.55008,101.333333 C197.99616,101.333333 186.713387,112.5536 186.713387,127.704107 C186.713387,143.46752 197.698773,154.666667 213.55008,154.666667 C228.785067,154.666667 240.04672,143.46752 240.04672,128 C240.04672,112.5536 228.785067,101.333333 213.55008,101.333333 Z"></path>
                    </svg>
                    <span class="text-sm font-medium tracking-wider text-primary-700">OPEN SOURCE FOR ALL PROGRAM</span>
                </div>
                
                <h1 class="mt-4 text-3xl font-bold tracking-tight text-gray-900 sm:text-3xl lg:text-5xl">
                    <span class="inline-block bg-gradient-to-r from-primary-600 to-purple-600 bg-clip-text text-transparent">Empowering Africa</span>
                    <span class="inline-block mt-2">Through Open Source</span>
                </h1>
                
                <p class="mt-8 max-w-3xl text-xl text-gray-600 lg:mx-auto relative">
                    <span class="absolute -left-8 top-1/2 transform -translate-y-1/2 text-5xl text-gray-200 font-serif">"</span>
                    We provide training, mentorship, and real-world experience in Open Source contribution to build the next generation of African tech talent.
                    <span class="absolute -right-8 top-1/2 transform -translate-y-1/2 text-5xl text-gray-200 font-serif">"</span>
                </p>
                
                <div class="mt-12 flex justify-center gap-4">
                    <a href="#contact" class="px-8 py-3 rounded-lg bg-gradient-to-r from-primary-600 to-purple-600 text-white font-medium shadow-lg hover:shadow-xl transition-all hover:-translate-y-0.5">
                        Join the Program
                    </a>
                </div>
            </div>

            <div class="mt-16">
                <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-4">
                    <div class="group relative bg-white p-6 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-1 border border-gray-100">
                        <div class="absolute -top-5 left-6 flex items-center justify-center h-12 w-12 rounded-lg bg-gradient-to-r from-primary-500 to-purple-600 text-white shadow-md">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </div>
                        <h3 class="mt-8 text-lg font-semibold text-gray-900">Who is it for?</h3>
                        <p class="mt-4 text-base text-gray-600">
                            Students, young graduates, self-taught beginners, and professionals in career transition - anyone motivated to learn and contribute.
                        </p>
                    </div>

                    <div class="group relative bg-white p-6 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-1 border border-gray-100">
                        <div class="absolute -top-5 left-6 flex items-center justify-center h-12 w-12 rounded-lg bg-gradient-to-r from-primary-500 to-purple-600 text-white shadow-md">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            </svg>
                        </div>
                        <h3 class="mt-8 text-lg font-semibold text-gray-900">Our Objectives</h3>
                        <p class="mt-4 text-base text-gray-600">
                            Train participants in Open Source tools and values, help them contribute to impactful projects, and boost their employability.
                        </p>
                    </div>

                    <div class="group relative bg-white p-6 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-1 border border-gray-100">
                        <div class="absolute -top-5 left-6 flex items-center justify-center h-12 w-12 rounded-lg bg-gradient-to-r from-primary-500 to-purple-600 text-white shadow-md">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                            </svg>
                        </div>
                        <h3 class="mt-8 text-lg font-semibold text-gray-900">What You Gain</h3>
                        <p class="mt-4 text-base text-gray-600">
                            Hands-on experience, mentorship, public portfolio, certificates, badges, and networking opportunities.
                        </p>
                    </div>

                    <div class="group relative bg-white p-6 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-1 border border-gray-100">
                        <div class="absolute -top-5 left-6 flex items-center justify-center h-12 w-12 rounded-lg bg-gradient-to-r from-primary-500 to-purple-600 text-white shadow-md">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z" />
                            </svg>
                        </div>
                        <h3 class="mt-8 text-lg font-semibold text-gray-900">Impact Areas</h3>
                        <p class="mt-4 text-base text-gray-600">
                            Education, Health, Environment, Agriculture, Blockchain, AI, and Civic Tech projects with real societal impact.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Contact Section -->
    <section id="contact" class="bg-gray-50 py-16 lg:py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-gray-900 mb-4">
                    Apply for <span class="text-gradient">Cohort 1</span>
                </h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Ready to start your open source journey? Apply now for Cohort 1 of our transformative program and join Africa's next generation of tech contributors.
                </p>
            </div>
            
            <div class="max-w-4xl mx-auto">
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                    <!-- Google Form Taking Full Width -->
                    <div class="p-8 lg:p-12">
                        
                        <!-- Google Form Embed -->
                        <div class="w-full">
                            <iframe 
                                src="https://docs.google.com/forms/d/e/1FAIpQLScUGmS2GQa8HgF5Cp6o-NauCxaSOJBjDEbt8M4WYR9sEWG4ew/viewform?embedded=true" 
                                width="100%" 
                                height="800" 
                                frameborder="0" 
                                marginheight="0" 
                                marginwidth="0"
                                class="rounded-lg shadow-sm">
                                Loading…
                            </iframe>
                        </div>
                        
                        <!-- Additional info -->
                        <div class="mt-8 text-center">
                            <p class="text-gray-600 text-sm">
                                Having trouble with the form? 
                                <a href="https://docs.google.com/forms/d/e/1FAIpQLScUGmS2GQa8HgF5Cp6o-NauCxaSOJBjDEbt8M4WYR9sEWG4ew/viewform" 
                                   target="_blank" 
                                   class="text-primary-600 hover:text-primary-700 font-medium">
                                    Open in new tab
                                </a>
                                or email us at 
                                <a href="mailto:hello@osfa.hyver.org" class="text-primary-600 hover:text-primary-700 font-medium">
                                    contact@osfa.hyver.org
                                </a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-white">
        <div class="max-w-7xl mx-auto py-12 px-4 overflow-hidden sm:px-6 lg:px-8">
            <nav class="-mx-5 -my-2 flex flex-wrap justify-center" aria-label="Footer">
                <div class="px-5 py-2">
                    <a href="#about" class="text-base text-gray-500 hover:text-primary-600">About</a>
                </div>
                <div class="px-5 py-2">
                    <a href="#program" class="text-base text-gray-500 hover:text-primary-600">Program</a>
                </div>
                <div class="px-5 py-2">
                    <a href="#themes" class="text-base text-gray-500 hover:text-primary-600">Themes</a>
                </div>
                <div class="px-5 py-2">
                    <a href="#" class="text-base text-gray-500 hover:text-primary-600">FAQ</a>
                </div>
                <div class="px-5 py-2">
                    <a href="#contact" class="text-base text-gray-500 hover:text-primary-600">Contact</a>
                </div>
            </nav>
            <div class="mt-8 flex justify-center space-x-6">
                <a href="#" class="text-gray-400 hover:text-primary-600">
                    <span class="sr-only">Twitter</span>
                    <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path
                            d="M8.29 20.251c7.547 0 11.675-6.253 11.675-11.675 0-.178 0-.355-.012-.53A8.348 8.348 0 0022 5.92a8.19 8.19 0 01-2.357.646 4.118 4.118 0 001.804-2.27 8.224 8.224 0 01-2.605.996 4.107 4.107 0 00-6.993 3.743 11.65 11.65 0 01-8.457-4.287 4.106 4.106 0 001.27 5.477A4.072 4.072 0 012.8 9.713v.052a4.105 4.105 0 003.292 4.022 4.095 4.095 0 01-1.853.07 4.108 4.108 0 003.834 2.85A8.233 8.233 0 012 18.407a11.616 11.616 0 006.29 1.84" />
                    </svg>
                </a>
                <a href="https://www.linkedin.com/company/open-source-all" class="text-gray-400 hover:text-primary-600">
                    <span class="sr-only">LinkedIn</span>
                    <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path fill-rule="evenodd"
                            d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"
                            clip-rule="evenodd" />
                    </svg>
                </a>
            </div>
            <div class="mt-8 text-center">
                <p class="text-base text-gray-400">
                    &copy;
                    <script>document.write(new Date().getFullYear())</script> Open Source for All. All rights reserved.
                </p>
                <div class="mt-4 flex items-center justify-center">
                    <span class="text-sm text-gray-400">Powered by</span>
                    <a href="https://hyver.org" class="ml-2">
                        <img src="https://res.cloudinary.com/dpofk8xy0/image/upload/v1756600819/hyver/Group_123_lxtvjp.png" alt="Hyver Organization" class="h-6">
                    </a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('app', () => ({
                open: false,
            }))
        })
    </script>
</body>

</html>
