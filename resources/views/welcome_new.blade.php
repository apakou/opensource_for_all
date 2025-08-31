<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Open Source for All - Accelerate Your Journey</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />

        <!-- Styles -->
        <style>
            /* Modern Dark Theme inspired by Polygon */
            @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap');
            
            :root {
                --bg-primary: #0a0a0a;
                --bg-secondary: #111111;
                --bg-card: #1a1a1a;
                --bg-card-hover: #222222;
                --purple-primary: #8b5cf6;
                --purple-secondary: #a855f7;
                --purple-light: #c084fc;
                --text-primary: #ffffff;
                --text-secondary: #a1a1aa;
                --text-muted: #71717a;
                --border-color: #27272a;
                --gradient-1: linear-gradient(135deg, #8b5cf6 0%, #ec4899 100%);
                --gradient-2: linear-gradient(135deg, #6366f1 0%, #8b5cf6 50%, #ec4899 100%);
                --glow-purple: 0 0 40px rgba(139, 92, 246, 0.3);
            }

            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }

            body {
                font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
                background: var(--bg-primary);
                color: var(--text-primary);
                line-height: 1.6;
                overflow-x: hidden;
            }

            /* Background effects */
            .bg-dots {
                background-image: radial-gradient(circle, rgba(139, 92, 246, 0.1) 1px, transparent 1px);
                background-size: 50px 50px;
            }

            .bg-grid {
                background-image: 
                    linear-gradient(rgba(139, 92, 246, 0.05) 1px, transparent 1px),
                    linear-gradient(90deg, rgba(139, 92, 246, 0.05) 1px, transparent 1px);
                background-size: 100px 100px;
            }

            /* Glass morphism */
            .glass {
                background: rgba(26, 26, 26, 0.7);
                backdrop-filter: blur(20px);
                border: 1px solid rgba(139, 92, 246, 0.1);
            }

            .glass-strong {
                background: rgba(26, 26, 26, 0.9);
                backdrop-filter: blur(30px);
                border: 1px solid rgba(139, 92, 246, 0.2);
            }

            /* Animations */
            @keyframes float {
                0%, 100% { transform: translateY(0px) rotateX(0deg) rotateY(0deg); }
                50% { transform: translateY(-20px) rotateX(10deg) rotateY(5deg); }
            }

            @keyframes rotate-cube {
                0% { transform: rotateX(0deg) rotateY(0deg); }
                100% { transform: rotateX(360deg) rotateY(360deg); }
            }

            @keyframes glow-pulse {
                0%, 100% { box-shadow: var(--glow-purple); }
                50% { box-shadow: 0 0 60px rgba(139, 92, 246, 0.5); }
            }

            @keyframes slide-up {
                from { opacity: 0; transform: translateY(50px); }
                to { opacity: 1; transform: translateY(0); }
            }

            @keyframes gradient-shift {
                0% { background-position: 0% 50%; }
                50% { background-position: 100% 50%; }
                100% { background-position: 0% 50%; }
            }

            .animate-float { animation: float 6s ease-in-out infinite; }
            .animate-rotate-cube { animation: rotate-cube 20s linear infinite; }
            .animate-glow-pulse { animation: glow-pulse 3s ease-in-out infinite; }
            .animate-slide-up { animation: slide-up 0.8s ease-out; }
            .animate-gradient { 
                background-size: 200% 200%;
                animation: gradient-shift 4s ease infinite; 
            }

            /* 3D Cube */
            .cube-3d {
                transform-style: preserve-3d;
                position: relative;
            }

            .cube-face {
                position: absolute;
                width: 100px;
                height: 100px;
                background: var(--gradient-1);
                border: 1px solid rgba(139, 92, 246, 0.3);
            }

            .cube-face.front { transform: rotateY(0deg) translateZ(50px); }
            .cube-face.back { transform: rotateY(180deg) translateZ(50px); }
            .cube-face.right { transform: rotateY(90deg) translateZ(50px); }
            .cube-face.left { transform: rotateY(-90deg) translateZ(50px); }
            .cube-face.top { transform: rotateX(90deg) translateZ(50px); }
            .cube-face.bottom { transform: rotateX(-90deg) translateZ(50px); }

            /* Typography */
            .text-gradient {
                background: var(--gradient-1);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
            }

            /* Utility classes */
            .container { max-width: 1200px; margin: 0 auto; padding: 0 2rem; }
            .flex { display: flex; }
            .flex-col { flex-direction: column; }
            .items-center { align-items: center; }
            .justify-center { justify-content: center; }
            .justify-between { justify-content: space-between; }
            .text-center { text-align: center; }
            .relative { position: relative; }
            .absolute { position: absolute; }
            .fixed { position: fixed; }
            .inset-0 { top: 0; right: 0; bottom: 0; left: 0; }
            .z-10 { z-index: 10; }
            .z-20 { z-index: 20; }
            .z-50 { z-index: 50; }

            /* Spacing */
            .p-4 { padding: 1rem; }
            .p-6 { padding: 1.5rem; }
            .p-8 { padding: 2rem; }
            .py-4 { padding-top: 1rem; padding-bottom: 1rem; }
            .py-6 { padding-top: 1.5rem; padding-bottom: 1.5rem; }
            .py-8 { padding-top: 2rem; padding-bottom: 2rem; }
            .py-12 { padding-top: 3rem; padding-bottom: 3rem; }
            .py-16 { padding-top: 4rem; padding-bottom: 4rem; }
            .py-20 { padding-top: 5rem; padding-bottom: 5rem; }
            .py-32 { padding-top: 8rem; padding-bottom: 8rem; }
            .px-4 { padding-left: 1rem; padding-right: 1rem; }
            .px-6 { padding-left: 1.5rem; padding-right: 1.5rem; }
            .px-8 { padding-left: 2rem; padding-right: 2rem; }
            .mx-auto { margin-left: auto; margin-right: auto; }
            .mb-4 { margin-bottom: 1rem; }
            .mb-6 { margin-bottom: 1.5rem; }
            .mb-8 { margin-bottom: 2rem; }
            .mb-12 { margin-bottom: 3rem; }
            .mb-16 { margin-bottom: 4rem; }
            .mt-8 { margin-top: 2rem; }
            .mt-16 { margin-top: 4rem; }

            /* Sizing */
            .w-full { width: 100%; }
            .h-full { height: 100%; }
            .h-screen { height: 100vh; }
            .min-h-screen { min-height: 100vh; }

            /* Grid */
            .grid { display: grid; }
            .grid-cols-1 { grid-template-columns: repeat(1, minmax(0, 1fr)); }
            .grid-cols-2 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .grid-cols-3 { grid-template-columns: repeat(3, minmax(0, 1fr)); }
            .grid-cols-4 { grid-template-columns: repeat(4, minmax(0, 1fr)); }
            .gap-4 { gap: 1rem; }
            .gap-6 { gap: 1.5rem; }
            .gap-8 { gap: 2rem; }

            /* Borders and Rounded */
            .rounded { border-radius: 0.375rem; }
            .rounded-lg { border-radius: 0.5rem; }
            .rounded-xl { border-radius: 0.75rem; }
            .rounded-2xl { border-radius: 1rem; }
            .rounded-3xl { border-radius: 1.5rem; }
            .rounded-full { border-radius: 9999px; }

            /* Text sizes */
            .text-sm { font-size: 0.875rem; }
            .text-base { font-size: 1rem; }
            .text-lg { font-size: 1.125rem; }
            .text-xl { font-size: 1.25rem; }
            .text-2xl { font-size: 1.5rem; }
            .text-3xl { font-size: 1.875rem; }
            .text-4xl { font-size: 2.25rem; }
            .text-5xl { font-size: 3rem; }
            .text-6xl { font-size: 3.75rem; }
            .text-7xl { font-size: 4.5rem; }

            /* Font weights */
            .font-light { font-weight: 300; }
            .font-normal { font-weight: 400; }
            .font-medium { font-weight: 500; }
            .font-semibold { font-weight: 600; }
            .font-bold { font-weight: 700; }
            .font-extrabold { font-weight: 800; }

            /* Colors */
            .text-primary { color: var(--text-primary); }
            .text-secondary { color: var(--text-secondary); }
            .text-muted { color: var(--text-muted); }
            .bg-card { background-color: var(--bg-card); }
            .bg-card-hover { background-color: var(--bg-card-hover); }
            .border-color { border-color: var(--border-color); }

            /* Hover effects */
            .hover-lift:hover { transform: translateY(-10px); transition: all 0.3s ease; }
            .hover-glow:hover { box-shadow: var(--glow-purple); transition: all 0.3s ease; }
            .hover-scale:hover { transform: scale(1.05); transition: all 0.3s ease; }

            /* Button styles */
            .btn {
                padding: 1rem 2rem;
                border-radius: 0.75rem;
                font-weight: 600;
                text-decoration: none;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                transition: all 0.3s ease;
                border: none;
                cursor: pointer;
            }

            .btn-primary {
                background: var(--gradient-1);
                color: white;
            }

            .btn-primary:hover {
                box-shadow: var(--glow-purple);
                transform: translateY(-2px);
            }

            .btn-secondary {
                background: transparent;
                color: var(--purple-primary);
                border: 2px solid var(--purple-primary);
            }

            .btn-secondary:hover {
                background: var(--purple-primary);
                color: white;
                box-shadow: var(--glow-purple);
            }

            /* Card styles */
            .card {
                background: var(--bg-card);
                border: 1px solid var(--border-color);
                border-radius: 1.5rem;
                padding: 2rem;
                transition: all 0.3s ease;
            }

            .card:hover {
                background: var(--bg-card-hover);
                border-color: var(--purple-primary);
                transform: translateY(-5px);
                box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
            }

            /* Responsive */
            @media (max-width: 768px) {
                .container { padding: 0 1rem; }
                .grid-cols-2 { grid-template-columns: 1fr; }
                .grid-cols-3 { grid-template-columns: 1fr; }
                .grid-cols-4 { grid-template-columns: repeat(2, 1fr); }
                .text-7xl { font-size: 3rem; }
                .text-6xl { font-size: 2.5rem; }
                .text-5xl { font-size: 2rem; }
            }

            @media (max-width: 480px) {
                .grid-cols-4 { grid-template-columns: 1fr; }
            }
        </style>
    </head>
    <body class="bg-dots bg-grid min-h-screen">
        <!-- Background Effects -->
        <div class="fixed inset-0 z-0">
            <!-- Gradient overlay -->
            <div class="absolute inset-0 bg-gradient-to-br from-purple-500/10 via-transparent to-purple-700/10"></div>
            <!-- Floating 3D cubes -->
            <div class="absolute top-20 left-10 cube-3d animate-rotate-cube" style="perspective: 1000px;">
                <div class="cube-face front"></div>
                <div class="cube-face back"></div>
                <div class="cube-face right"></div>
                <div class="cube-face left"></div>
                <div class="cube-face top"></div>
                <div class="cube-face bottom"></div>
            </div>
            <div class="absolute top-40 right-20 cube-3d animate-rotate-cube animate-float" style="perspective: 1000px; animation-delay: -2s;">
                <div class="cube-face front"></div>
                <div class="cube-face back"></div>
                <div class="cube-face right"></div>
                <div class="cube-face left"></div>
                <div class="cube-face top"></div>
                <div class="cube-face bottom"></div>
            </div>
            <div class="absolute bottom-40 left-1/4 cube-3d animate-rotate-cube" style="perspective: 1000px; animation-delay: -5s;">
                <div class="cube-face front"></div>
                <div class="cube-face back"></div>
                <div class="cube-face right"></div>
                <div class="cube-face left"></div>
                <div class="cube-face top"></div>
                <div class="cube-face bottom"></div>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="glass-strong fixed w-full z-50 py-4">
            <div class="container flex justify-between items-center">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-gradient-1 rounded-lg flex items-center justify-center mr-3">
                        <span class="text-white font-bold text-xl">O</span>
                    </div>
                    <span class="text-xl font-bold text-gradient">Open Source for All</span>
                </div>
                <div class="hidden md:flex items-center gap-8">
                    <a href="#program" class="text-secondary hover:text-primary transition-all">Program</a>
                    <a href="#benefits" class="text-secondary hover:text-primary transition-all">Benefits</a>
                    <a href="#stats" class="text-secondary hover:text-primary transition-all">Statistics</a>
                    <a href="#apply" class="btn btn-primary">Apply Now</a>
                </div>
            </div>
        </nav>

        <!-- Hero Section -->
        <section class="relative py-32 min-h-screen flex items-center z-10">
            <div class="container">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                    <!-- Left side - Content -->
                    <div class="animate-slide-up">
                        <h1 class="text-6xl md:text-7xl font-extrabold mb-6 leading-tight">
                            <span class="text-gradient">Accelerate</span><br>
                            your open source<br>
                            <span class="text-primary">journey</span>
                        </h1>
                        <p class="text-xl text-secondary mb-8 leading-relaxed max-w-lg">
                            Join our 4-month intensive internship program and contribute to real open source projects while building your developer portfolio.
                        </p>
                        <div class="flex flex-col sm:flex-row gap-4">
                            <a href="#apply" class="btn btn-primary text-lg px-8 py-4 hover-lift animate-glow-pulse">
                                Start Your Journey
                            </a>
                            <a href="#program" class="btn btn-secondary text-lg px-8 py-4 hover-lift">
                                Learn More
                            </a>
                        </div>
                    </div>
                    
                    <!-- Right side - 3D Visual -->
                    <div class="relative animate-float">
                        <div class="relative w-full h-96 flex items-center justify-center">
                            <!-- Main central cube -->
                            <div class="cube-3d animate-rotate-cube animate-glow-pulse" style="perspective: 1000px;">
                                <div class="cube-face front w-32 h-32"></div>
                                <div class="cube-face back w-32 h-32"></div>
                                <div class="cube-face right w-32 h-32"></div>
                                <div class="cube-face left w-32 h-32"></div>
                                <div class="cube-face top w-32 h-32"></div>
                                <div class="cube-face bottom w-32 h-32"></div>
                            </div>
                            <!-- Orbiting smaller cubes -->
                            <div class="absolute inset-0 animate-rotate-cube" style="animation-duration: 30s;">
                                <div class="absolute top-8 left-8 cube-3d" style="perspective: 500px;">
                                    <div class="cube-face front w-16 h-16 opacity-70"></div>
                                    <div class="cube-face back w-16 h-16 opacity-70"></div>
                                    <div class="cube-face right w-16 h-16 opacity-70"></div>
                                    <div class="cube-face left w-16 h-16 opacity-70"></div>
                                    <div class="cube-face top w-16 h-16 opacity-70"></div>
                                    <div class="cube-face bottom w-16 h-16 opacity-70"></div>
                                </div>
                                <div class="absolute bottom-8 right-8 cube-3d" style="perspective: 500px;">
                                    <div class="cube-face front w-20 h-20 opacity-60"></div>
                                    <div class="cube-face back w-20 h-20 opacity-60"></div>
                                    <div class="cube-face right w-20 h-20 opacity-60"></div>
                                    <div class="cube-face left w-20 h-20 opacity-60"></div>
                                    <div class="cube-face top w-20 h-20 opacity-60"></div>
                                    <div class="cube-face bottom w-20 h-20 opacity-60"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Program Overview -->
        <section id="program" class="py-20 relative z-10">
            <div class="container">
                <div class="text-center mb-16 animate-slide-up">
                    <h2 class="text-5xl font-bold mb-6">
                        The most <span class="text-gradient">adopted</span> learning methodology
                    </h2>
                    <p class="text-xl text-secondary max-w-3xl mx-auto">
                        Our proven 4-month program combines hands-on experience with real projects, mentorship, and community support.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-20">
                    <!-- Step 1 -->
                    <div class="card hover-lift animate-slide-up" style="animation-delay: 0.1s;">
                        <div class="cube-3d animate-float mb-6" style="perspective: 400px; animation-delay: 0s;">
                            <div class="cube-face front w-16 h-16"></div>
                            <div class="cube-face back w-16 h-16"></div>
                            <div class="cube-face right w-16 h-16"></div>
                            <div class="cube-face left w-16 h-16"></div>
                            <div class="cube-face top w-16 h-16"></div>
                            <div class="cube-face bottom w-16 h-16"></div>
                        </div>
                        <h3 class="text-2xl font-bold mb-4 text-primary">Learn Foundation</h3>
                        <p class="text-secondary leading-relaxed">
                            Master Git, GitHub workflows, and open source contribution best practices through interactive workshops.
                        </p>
                    </div>

                    <!-- Step 2 -->
                    <div class="card hover-lift animate-slide-up" style="animation-delay: 0.2s;">
                        <div class="cube-3d animate-float mb-6" style="perspective: 400px; animation-delay: -2s;">
                            <div class="cube-face front w-16 h-16"></div>
                            <div class="cube-face back w-16 h-16"></div>
                            <div class="cube-face right w-16 h-16"></div>
                            <div class="cube-face left w-16 h-16"></div>
                            <div class="cube-face top w-16 h-16"></div>
                            <div class="cube-face bottom w-16 h-16"></div>
                        </div>
                        <h3 class="text-2xl font-bold mb-4 text-primary">Build Projects</h3>
                        <p class="text-secondary leading-relaxed">
                            Work on real open source projects with guidance from experienced maintainers and mentors.
                        </p>
                    </div>

                    <!-- Step 3 -->
                    <div class="card hover-lift animate-slide-up" style="animation-delay: 0.3s;">
                        <div class="cube-3d animate-float mb-6" style="perspective: 400px; animation-delay: -4s;">
                            <div class="cube-face front w-16 h-16"></div>
                            <div class="cube-face back w-16 h-16"></div>
                            <div class="cube-face right w-16 h-16"></div>
                            <div class="cube-face left w-16 h-16"></div>
                            <div class="cube-face top w-16 h-16"></div>
                            <div class="cube-face bottom w-16 h-16"></div>
                        </div>
                        <h3 class="text-2xl font-bold mb-4 text-primary">Launch Career</h3>
                        <p class="text-secondary leading-relaxed">
                            Graduate with a strong portfolio, industry connections, and job placement assistance.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Statistics Section -->
        <section id="stats" class="py-20 relative z-10">
            <div class="container">
                <div class="text-center mb-16">
                    <h2 class="text-4xl font-bold mb-4">By the numbers</h2>
                </div>
                
                <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                    <div class="text-center animate-slide-up" style="animation-delay: 0.1s;">
                        <div class="text-5xl font-extrabold text-gradient mb-2">250+</div>
                        <div class="text-secondary text-lg">Total Graduates</div>
                    </div>
                    <div class="text-center animate-slide-up" style="animation-delay: 0.2s;">
                        <div class="text-5xl font-extrabold text-gradient mb-2">96%</div>
                        <div class="text-secondary text-lg">Job Placement Rate</div>
                    </div>
                    <div class="text-center animate-slide-up" style="animation-delay: 0.3s;">
                        <div class="text-5xl font-extrabold text-gradient mb-2">50</div>
                        <div class="text-secondary text-lg">Partner Projects</div>
                    </div>
                    <div class="text-center animate-slide-up" style="animation-delay: 0.4s;">
                        <div class="text-5xl font-extrabold text-gradient mb-2">4.9</div>
                        <div class="text-secondary text-lg">Average Rating</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Benefits Section -->
        <section id="benefits" class="py-20 relative z-10">
            <div class="container">
                <div class="text-center mb-16">
                    <h2 class="text-4xl font-bold mb-4">Time to roll up your sleeves</h2>
                    <p class="text-xl text-secondary max-w-2xl mx-auto">
                        Everything you need to succeed in open source development and beyond.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Mentorship -->
                    <div class="card hover-lift flex items-start gap-6">
                        <div class="cube-3d animate-float" style="perspective: 300px;">
                            <div class="cube-face front w-12 h-12"></div>
                            <div class="cube-face back w-12 h-12"></div>
                            <div class="cube-face right w-12 h-12"></div>
                            <div class="cube-face left w-12 h-12"></div>
                            <div class="cube-face top w-12 h-12"></div>
                            <div class="cube-face bottom w-12 h-12"></div>
                        </div>
                        <div>
                            <h3 class="text-2xl font-bold mb-3 text-primary">1:1 Mentorship</h3>
                            <p class="text-secondary leading-relaxed">
                                Get paired with experienced developers who will guide your learning journey and career development.
                            </p>
                        </div>
                    </div>

                    <!-- Real Projects -->
                    <div class="card hover-lift flex items-start gap-6">
                        <div class="cube-3d animate-float" style="perspective: 300px; animation-delay: -1s;">
                            <div class="cube-face front w-12 h-12"></div>
                            <div class="cube-face back w-12 h-12"></div>
                            <div class="cube-face right w-12 h-12"></div>
                            <div class="cube-face left w-12 h-12"></div>
                            <div class="cube-face top w-12 h-12"></div>
                            <div class="cube-face bottom w-12 h-12"></div>
                        </div>
                        <div>
                            <h3 class="text-2xl font-bold mb-3 text-primary">Real World Projects</h3>
                            <p class="text-secondary leading-relaxed">
                                Work on production codebases used by thousands of developers worldwide.
                            </p>
                        </div>
                    </div>

                    <!-- Community -->
                    <div class="card hover-lift flex items-start gap-6">
                        <div class="cube-3d animate-float" style="perspective: 300px; animation-delay: -2s;">
                            <div class="cube-face front w-12 h-12"></div>
                            <div class="cube-face back w-12 h-12"></div>
                            <div class="cube-face right w-12 h-12"></div>
                            <div class="cube-face left w-12 h-12"></div>
                            <div class="cube-face top w-12 h-12"></div>
                            <div class="cube-face bottom w-12 h-12"></div>
                        </div>
                        <div>
                            <h3 class="text-2xl font-bold mb-3 text-primary">Global Community</h3>
                            <p class="text-secondary leading-relaxed">
                                Join a network of passionate developers from around the world and build lasting connections.
                            </p>
                        </div>
                    </div>

                    <!-- Career Support -->
                    <div class="card hover-lift flex items-start gap-6">
                        <div class="cube-3d animate-float" style="perspective: 300px; animation-delay: -3s;">
                            <div class="cube-face front w-12 h-12"></div>
                            <div class="cube-face back w-12 h-12"></div>
                            <div class="cube-face right w-12 h-12"></div>
                            <div class="cube-face left w-12 h-12"></div>
                            <div class="cube-face top w-12 h-12"></div>
                            <div class="cube-face bottom w-12 h-12"></div>
                        </div>
                        <div>
                            <h3 class="text-2xl font-bold mb-3 text-primary">Career Acceleration</h3>
                            <p class="text-secondary leading-relaxed">
                                Resume reviews, interview prep, and direct connections to hiring partners in tech.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Application Section -->
        <section id="apply" class="py-20 relative z-10">
            <div class="container">
                <div class="max-w-2xl mx-auto">
                    <div class="card text-center">
                        <div class="cube-3d animate-float mx-auto mb-6" style="perspective: 400px;">
                            <div class="cube-face front w-20 h-20"></div>
                            <div class="cube-face back w-20 h-20"></div>
                            <div class="cube-face right w-20 h-20"></div>
                            <div class="cube-face left w-20 h-20"></div>
                            <div class="cube-face top w-20 h-20"></div>
                            <div class="cube-face bottom w-20 h-20"></div>
                        </div>
                        <h2 class="text-4xl font-bold mb-4">Ready to start your journey?</h2>
                        <p class="text-xl text-secondary mb-8">
                            Applications for our next cohort are now open. Limited spots available.
                        </p>
                        <form class="space-y-6 text-left">
                            <div>
                                <label class="block text-sm font-medium mb-2">Full Name</label>
                                <input type="text" class="w-full p-4 rounded-xl bg-card border border-color text-primary focus:border-purple-primary focus:outline-none transition-all">
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-2">Email Address</label>
                                <input type="email" class="w-full p-4 rounded-xl bg-card border border-color text-primary focus:border-purple-primary focus:outline-none transition-all">
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-2">GitHub Profile</label>
                                <input type="url" class="w-full p-4 rounded-xl bg-card border border-color text-primary focus:border-purple-primary focus:outline-none transition-all">
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-2">Tell us about your goals</label>
                                <textarea rows="4" class="w-full p-4 rounded-xl bg-card border border-color text-primary focus:border-purple-primary focus:outline-none transition-all resize-none"></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary w-full text-lg py-4 hover-lift animate-glow-pulse">
                                Submit Application
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="py-16 border-t border-color relative z-10">
            <div class="container">
                <div class="text-center">
                    <div class="flex items-center justify-center mb-6">
                        <div class="w-10 h-10 bg-gradient-1 rounded-lg flex items-center justify-center mr-3">
                            <span class="text-white font-bold text-xl">O</span>
                        </div>
                        <span class="text-xl font-bold text-gradient">Open Source for All</span>
                    </div>
                    <p class="text-secondary mb-8 max-w-md mx-auto">
                        Empowering the next generation of open source contributors through hands-on experience and mentorship.
                    </p>
                    <div class="flex justify-center gap-6 text-secondary">
                        <a href="#" class="hover:text-primary transition-all">About</a>
                        <a href="#" class="hover:text-primary transition-all">Contact</a>
                        <a href="#" class="hover:text-primary transition-all">Privacy</a>
                        <a href="#" class="hover:text-primary transition-all">Terms</a>
                    </div>
                </div>
            </div>
        </footer>

        <!-- JavaScript for enhanced interactions -->
        <script>
            // Smooth scrolling for navigation links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        target.scrollIntoView({ behavior: 'smooth' });
                    }
                });
            });

            // Add animation classes on scroll
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            }, observerOptions);

            // Observe all elements with animation classes
            document.querySelectorAll('.animate-slide-up').forEach(el => {
                el.style.opacity = '0';
                el.style.transform = 'translateY(50px)';
                el.style.transition = 'all 0.8s ease-out';
                observer.observe(el);
            });

            // Random floating animation for background cubes
            document.querySelectorAll('.cube-3d').forEach((cube, index) => {
                const delay = index * 1000;
                setTimeout(() => {
                    cube.style.animationDelay = `${Math.random() * 5}s`;
                }, delay);
            });

            // Form submission (placeholder)
            document.querySelector('form').addEventListener('submit', function(e) {
                e.preventDefault();
                alert('Thank you for your interest! We will contact you soon.');
            });
        </script>
    </body>
</html>
