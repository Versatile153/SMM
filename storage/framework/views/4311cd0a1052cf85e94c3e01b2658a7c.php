<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Instapadi - Social Media Growth Engine</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] },
                    colors: {
                        brand: {
                            purple: '#8B2DC5',
                            light: '#A855F7',
                            lighter: '#C084FC',
                            bg: '#FAF5FF',
                            surface: '#FFFFFF',
                        },
                        cta: {
                            orange: '#F97316',
                            hover: '#EA580C',
                        },
                        dark: '#1E1B4B',
                    },
                    animation: {
                        float: 'float 20s infinite ease-in-out',
                        'pulse-soft': 'pulse-soft 2s infinite',
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': { transform: 'translate(0, 0) scale(1)' },
                            '33%': { transform: 'translate(30px, -30px) scale(1.05)' },
                            '66%': { transform: 'translate(-20px, 20px) scale(0.95)' },
                        },
                        'pulse-soft': {
                            '0%, 100%': { opacity: 1 },
                            '50%': { opacity: 0.8 },
                        },
                    },
                }
            }
        }
    </script>

    <style>
        body {
            background-color: #FAF5FF;
            color: #1E1B4B;
        }

        .glass {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(139, 45, 197, 0.1);
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.9);
            border: 1px solid rgba(139, 45, 197, 0.08);
            box-shadow: 0 2px 8px rgba(139, 45, 197, 0.05);
        }

        .gradient-text {
            background: linear-gradient(135deg, #8B2DC5 0%, #A855F7 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .btn-primary {
            background: linear-gradient(135deg, #F97316 0%, #EA580C 100%);
            box-shadow: 0 4px 12px rgba(249, 115, 22, 0.3);
        }

        .btn-primary:hover {
            box-shadow: 0 8px 20px rgba(249, 115, 22, 0.4);
        }

        .scroll-reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .scroll-reveal.active {
            opacity: 1;
            transform: translateY(0);
        }

        .counter {
            background: linear-gradient(135deg, #8B2DC5 0%, #A855F7 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 800;
        }

        .tag {
            animation: pulse-soft 2s infinite;
        }

        @keyframes pulse-soft {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.8; }
        }

        .floating {
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        /* Responsive adjustments */
        @media (max-width: 640px) {
            .section-title { font-size: 1.75rem; }
            .micro-label { font-size: 0.7rem; }
            .stat-value { font-size: 1.5rem; }
            .btn-primary { padding: 0.6rem 1.25rem; font-size: 0.875rem; }
        }

        @media (min-width: 1024px) {
            .hero-bg { min-height: 90vh; }
        }
    </style>
</head>
<body class="antialiased">

    <!-- ─── NAVBAR ──────────────────────────────────────────────── -->
    <nav id="navbar" class="fixed w-full z-50 glass border-b border-purple-100 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16 md:h-20">
                <!-- Logo -->
                <div class="flex items-center gap-2.5 cursor-pointer group">
                    <div class="w-9 h-9 md:w-11 md:h-11 rounded-xl bg-gradient-to-br from-brand-purple to-brand-light flex items-center justify-center shadow-lg group-hover:rotate-12 transition-transform">
                        <i class="fas fa-rocket text-white text-base md:text-lg"></i>
                    </div>
                    <span class="font-bold text-xl md:text-2xl tracking-tight text-dark">
                        INSTAPAD<span class="text-brand-purple">I</span>
                    </span>
                    <span class="tag ml-2 hidden sm:inline-flex">PRO</span>
                </div>

                <!-- Desktop Nav -->
                <div class="hidden lg:flex items-center gap-1.5 xl:gap-3">
                    <a href="#services" class="nav-link px-3 py-2 text-sm xl:text-base">Services</a>
                    <a href="#why-us" class="nav-link px-3 py-2 text-sm xl:text-base">Why Us</a>
                    <a href="#how-it-works" class="nav-link px-3 py-2 text-sm xl:text-base">Process</a>
                    <a href="#testimonials" class="nav-link px-3 py-2 text-sm xl:text-base">Reviews</a>
                </div>

                <!-- Actions -->
                <div class="flex items-center gap-3 md:gap-4">
                    <button class="hidden md:block text-sm text-gray-600 hover:text-brand-purple px-4 py-2 rounded-lg hover:bg-purple-50 transition">
                        Sign In
                    </button>
                    <button class="btn-primary px-5 py-2.5 md:px-7 md:py-3 text-sm md:text-base flex items-center gap-2 group">
                        Get Started
                        <i class="fas fa-arrow-right text-xs md:text-sm group-hover:translate-x-1 transition-transform"></i>
                    </button>
                    <button class="lg:hidden text-brand-purple text-2xl focus:outline-none p-2" onclick="document.getElementById('mobile-menu').classList.toggle('hidden')">
                        <i class="fas fa-bars"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden lg:hidden glass border-t border-purple-100 bg-white/95 backdrop-blur-lg">
            <div class="px-5 py-6 space-y-4">
                <a href="#services" class="block py-3 text-base font-medium text-gray-700 hover:text-brand-purple transition">Services</a>
                <a href="#why-us" class="block py-3 text-base font-medium text-gray-700 hover:text-brand-purple transition">Why Us</a>
                <a href="#how-it-works" class="block py-3 text-base font-medium text-gray-700 hover:text-brand-purple transition">Process</a>
                <a href="#testimonials" class="block py-3 text-base font-medium text-gray-700 hover:text-brand-purple transition">Reviews</a>
                <hr class="my-4 border-purple-100" />
                <div class="flex flex-col gap-3">
                    <button class="py-3 text-center text-brand-purple font-medium border border-brand-purple/30 rounded-xl hover:bg-purple-50 transition">Sign In</button>
                    <button class="btn-primary py-3.5 text-center text-base">Get Started</button>
                </div>
            </div>
        </div>
    </nav>

    <!-- ─── HERO ────────────────────────────────────────────────── -->
    <section class="hero-bg relative pt-28 pb-16 md:pt-40 md:pb-32 min-h-[85vh] flex items-center">
        <div class="relative z-10 max-w-7xl mx-auto px-5 sm:px-8 lg:px-12 w-full">
            <div class="grid lg:grid-cols-2 gap-12 xl:gap-16 items-center">
                <!-- Left – Text + CTA -->
                <div class="reveal">
                    <div class="flex flex-wrap items-center gap-3 mb-6 floating">
                        <span class="tag inline-flex items-center gap-1.5">
                            <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                            10k+ Active Users
                        </span>
                        <span class="tag bg-orange-100 border-orange-200 text-cta-orange">New Features</span>
                    </div>

                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold leading-tight tracking-tight text-dark mb-6">
                        Social Media<br class="hidden sm:block" />
                        <span class="gradient-text">Growth Engine</span>
                    </h1>

                    <p class="text-base sm:text-lg lg:text-xl text-gray-700 max-w-xl mb-8 leading-relaxed">
                        Transform your online presence with cutting-edge SMM services. Trusted by creators and brands worldwide for rapid, secure growth.
                    </p>

                    <div class="flex flex-wrap gap-4 mb-10">
                        <button class="btn-primary px-7 py-3.5 md:px-9 md:py-4 text-base md:text-lg flex items-center gap-2 group">
                            Start Growing
                            <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                        </button>
                        <button class="inline-flex items-center gap-2 px-6 py-3.5 md:px-8 md:py-4 text-base border-2 border-brand-purple/40 text-brand-purple rounded-xl hover:bg-brand-purple/5 transition">
                            <i class="fas fa-play"></i> Watch Demo
                        </button>
                    </div>

                    <div class="flex flex-wrap gap-5 text-sm text-gray-600">
                        <span class="flex items-center gap-2 bg-white/80 px-3 py-1.5 rounded-full border border-purple-100 shadow-sm">
                            <i class="fas fa-check text-green-500 text-sm"></i>
                            No Password Required
                        </span>
                        <span class="flex items-center gap-2 bg-white/80 px-3 py-1.5 rounded-full border border-purple-100 shadow-sm">
                            <i class="fas fa-check text-green-500 text-sm"></i>
                            Instant Delivery
                        </span>
                        <span class="flex items-center gap-2 bg-white/80 px-3 py-1.5 rounded-full border border-purple-100 shadow-sm">
                            <i class="fas fa-check text-green-500 text-sm"></i>
                            24/7 Support
                        </span>
                    </div>
                </div>

                <!-- Right – Stats + Quick Platforms -->
                <div class="grid grid-cols-2 gap-4 lg:gap-6 reveal stagger-1">
                    <div class="glass-card rounded-2xl p-5 lg:p-6 card-hover">
                        <div class="flex items-center justify-between mb-3">
                            <i class="fas fa-users text-3xl text-brand-purple opacity-80"></i>
                            <span class="text-xs bg-green-100 text-green-700 px-2.5 py-1 rounded-full font-medium">+12%</span>
                        </div>
                        <div class="counter text-3xl lg:text-4xl mb-1" data-target="10000">0</div>
                        <div class="text-sm text-gray-600">Active Users</div>
                    </div>

                    <div class="glass-card rounded-2xl p-5 lg:p-6 card-hover stagger-2">
                        <div class="flex items-center justify-between mb-3">
                            <i class="fas fa-shopping-cart text-3xl text-cta-orange opacity-80"></i>
                            <span class="text-xs bg-green-100 text-green-700 px-2.5 py-1 rounded-full font-medium">+8%</span>
                        </div>
                        <div class="counter text-3xl lg:text-4xl mb-1" data-target="500000">0</div>
                        <div class="text-sm text-gray-600">Orders Completed</div>
                    </div>

                    <div class="glass-card rounded-2xl p-5 lg:p-6 card-hover stagger-3">
                        <div class="flex items-center justify-between mb-3">
                            <i class="fas fa-heart text-3xl text-pink-500 opacity-80"></i>
                            <span class="text-xs bg-green-100 text-green-700 px-2.5 py-1 rounded-full font-medium">+5%</span>
                        </div>
                        <div class="text-3xl lg:text-4xl font-extrabold text-dark mb-1">99%</div>
                        <div class="text-sm text-gray-600">Satisfaction Rate</div>
                    </div>

                    <div class="glass-card rounded-2xl p-5 lg:p-6 card-hover stagger-4">
                        <div class="flex items-center justify-between mb-3">
                            <i class="fas fa-bolt text-3xl text-blue-500 opacity-80"></i>
                            <span class="text-xs bg-green-100 text-green-700 px-2.5 py-1 rounded-full font-medium">Fast</span>
                        </div>
                        <div class="text-3xl lg:text-4xl font-extrabold text-dark mb-1">0.2s</div>
                        <div class="text-sm text-gray-600">Avg Start Time</div>
                    </div>

                    <!-- Quick Platform Access -->
                    <div class="col-span-2 glass-card rounded-2xl p-5 lg:p-6 mt-2 card-hover">
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-sm font-semibold text-dark">Quick Start Platforms</span>
                            <a href="platform.html" class="text-xs text-brand-purple hover:underline flex items-center gap-1">
                                View All <i class="fas fa-arrow-right text-xs"></i>
                            </a>
                        </div>
                        <div class="grid grid-cols-4 gap-3 mb-4">
                            <div class="platform-icon text-pink-600 hover:bg-pink-50"><i class="fab fa-instagram"></i></div>
                            <div class="platform-icon text-black hover:bg-gray-100"><i class="fab fa-tiktok"></i></div>
                            <div class="platform-icon text-red-600 hover:bg-red-50"><i class="fab fa-youtube"></i></div>
                            <div class="platform-icon text-blue-500 hover:bg-blue-50"><i class="fab fa-twitter"></i></div>
                        </div>
                        <div class="grid grid-cols-3 gap-3">
                            <div class="bg-purple-50 rounded-xl p-3 text-center cursor-pointer hover:bg-purple-100 transition group">
                                <div class="text-xs md:text-sm font-semibold text-dark group-hover:text-brand-purple">IG Followers</div>
                                <div class="text-[11px] md:text-xs text-gray-500 mt-1">From <span class="text-cta-orange font-bold">₦299</span></div>
                            </div>
                            <div class="bg-orange-50 rounded-xl p-3 text-center cursor-pointer hover:bg-orange-100 transition group">
                                <div class="text-xs md:text-sm font-semibold text-dark group-hover:text-cta-orange">TK Views</div>
                                <div class="text-[11px] md:text-xs text-gray-500 mt-1">From <span class="text-cta-orange font-bold">₦149</span></div>
                            </div>
                            <div class="bg-red-50 rounded-xl p-3 text-center cursor-pointer hover:bg-red-100 transition group">
                                <div class="text-xs md:text-sm font-semibold text-dark group-hover:text-red-600">YT Subs</div>
                                <div class="text-[11px] md:text-xs text-gray-500 mt-1">From <span class="text-cta-orange font-bold">₦499</span></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Grid -->
    <section id="services" class="py-16 md:py-24 bg-white">
        <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-10">
            <div class="flex flex-col sm:flex-row items-start sm:items-end justify-between mb-10 md:mb-14 reveal">
                <div>
                    <div class="micro-label mb-2">SERVICES</div>
                    <h2 class="section-title text-3xl sm:text-4xl lg:text-5xl">Platform Solutions</h2>
                </div>
                <button onclick="window.location.href='platform.html'" class="mt-4 sm:mt-0 btn-secondary text-sm md:text-base flex items-center gap-2 group">
                    Browse All
                    <i class="fas fa-arrow-right text-xs group-hover:translate-x-1 transition-transform"></i>
                </button>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5 md:gap-6 lg:gap-8">
                <!-- Instagram -->
                <div class="service-card cursor-pointer group reveal">
                    <div class="flex items-center justify-between mb-4">
                        <div class="icon-box bg-gradient-to-br from-pink-500 to-purple-600 text-white group-hover:scale-110 transition-transform shadow-lg">
                            <i class="fab fa-instagram text-lg"></i>
                        </div>
                        <span class="text-xs bg-green-100 text-green-700 px-2.5 py-1 rounded-full font-medium">Hot</span>
                    </div>
                    <h4 class="text-base md:text-lg font-bold mb-2 text-dark group-hover:text-brand-purple transition-colors">Instagram</h4>
                    <p class="text-xs md:text-sm text-gray-600 mb-4">Followers, likes, views & comments</p>
                    <div class="flex items-center justify-between pt-3 border-t border-gray-100">
                        <span class="text-base font-bold text-cta-orange">From ₦299</span>
                        <i class="fas fa-chevron-right text-sm text-gray-400 group-hover:text-brand-purple group-hover:translate-x-1 transition-all"></i>
                    </div>
                </div>

                <!-- TikTok -->
                <div class="service-card cursor-pointer group reveal stagger-1">
                    <div class="flex items-center justify-between mb-4">
                        <div class="icon-box bg-gradient-to-br from-gray-800 to-black text-white group-hover:scale-110 transition-transform shadow-lg">
                            <i class="fab fa-tiktok text-lg"></i>
                        </div>
                        <span class="text-xs bg-blue-100 text-blue-700 px-2.5 py-1 rounded-full font-medium">Trend</span>
                    </div>
                    <h4 class="text-base md:text-lg font-bold mb-2 text-dark group-hover:text-brand-purple transition-colors">TikTok</h4>
                    <p class="text-xs md:text-sm text-gray-600 mb-4">Viral growth & engagement boost</p>
                    <div class="flex items-center justify-between pt-3 border-t border-gray-100">
                        <span class="text-base font-bold text-cta-orange">From ₦149</span>
                        <i class="fas fa-chevron-right text-sm text-gray-400 group-hover:text-brand-purple group-hover:translate-x-1 transition-all"></i>
                    </div>
                </div>

                <!-- YouTube -->
                <div class="service-card cursor-pointer group reveal stagger-2">
                    <div class="flex items-center justify-between mb-4">
                        <div class="icon-box bg-gradient-to-br from-red-600 to-red-800 text-white group-hover:scale-110 transition-transform shadow-lg">
                            <i class="fab fa-youtube text-lg"></i>
                        </div>
                    </div>
                    <h4 class="text-base md:text-lg font-bold mb-2 text-dark group-hover:text-brand-purple transition-colors">YouTube</h4>
                    <p class="text-xs md:text-sm text-gray-600 mb-4">Subs, views & watch time</p>
                    <div class="flex items-center justify-between pt-3 border-t border-gray-100">
                        <span class="text-base font-bold text-cta-orange">From ₦499</span>
                        <i class="fas fa-chevron-right text-sm text-gray-400 group-hover:text-brand-purple group-hover:translate-x-1 transition-all"></i>
                    </div>
                </div>

                <!-- Twitter/X -->
                <div class="service-card cursor-pointer group reveal stagger-3">
                    <div class="flex items-center justify-between mb-4">
                        <div class="icon-box bg-gradient-to-br from-blue-400 to-blue-600 text-white group-hover:scale-110 transition-transform shadow-lg">
                            <i class="fab fa-twitter text-lg"></i>
                        </div>
                    </div>
                    <h4 class="text-base md:text-lg font-bold mb-2 text-dark group-hover:text-brand-purple transition-colors">Twitter/X</h4>
                    <p class="text-xs md:text-sm text-gray-600 mb-4">Followers, RTs & impressions</p>
                    <div class="flex items-center justify-between pt-3 border-t border-gray-100">
                        <span class="text-base font-bold text-cta-orange">From ₦199</span>
                        <i class="fas fa-chevron-right text-sm text-gray-400 group-hover:text-brand-purple group-hover:translate-x-1 transition-all"></i>
                    </div>
                </div>
            </div>

            <!-- More platforms row -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mt-6 md:mt-10 reveal stagger-4">
                <div class="glass-card rounded-xl p-4 flex items-center justify-center gap-3 cursor-pointer hover:bg-purple-50 transition-all group">
                    <i class="fab fa-facebook text-xl text-blue-600 group-hover:scale-110 transition-transform"></i>
                    <span class="text-sm font-medium text-gray-700 group-hover:text-brand-purple">Facebook</span>
                </div>
                <div class="glass-card rounded-xl p-4 flex items-center justify-center gap-3 cursor-pointer hover:bg-green-50 transition-all group">
                    <i class="fab fa-spotify text-xl text-green-600 group-hover:scale-110 transition-transform"></i>
                    <span class="text-sm font-medium text-gray-700 group-hover:text-green-600">Spotify</span>
                </div>
                <div class="glass-card rounded-xl p-4 flex items-center justify-center gap-3 cursor-pointer hover:bg-blue-50 transition-all group">
                    <i class="fab fa-linkedin text-xl text-blue-700 group-hover:scale-110 transition-transform"></i>
                    <span class="text-sm font-medium text-gray-700 group-hover:text-blue-700">LinkedIn</span>
                </div>
                <div class="glass-card rounded-xl p-4 flex items-center justify-center gap-3 cursor-pointer hover:bg-purple-50 transition-all group">
                    <i class="fab fa-twitch text-xl text-purple-600 group-hover:scale-110 transition-transform"></i>
                    <span class="text-sm font-medium text-gray-700 group-hover:text-purple-600">Twitch</span>
                </div>
            </div>
        </div>
    </section>

    <!-- ─── WHY CHOOSE US ───────────────────────────────────────── -->
    <section id="why-us" class="py-16 md:py-24 relative bg-purple-50/50 border-y border-purple-100">
        <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-10">
            <div class="text-center mb-12 md:mb-16 reveal">
                <div class="micro-label mb-3">ADVANTAGES</div>
                <h2 class="section-title text-3xl sm:text-4xl lg:text-5xl">Why Instapadi?</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-8">
                <div class="flex items-start gap-4 p-6 rounded-2xl hover:bg-white transition-all card-hover reveal border border-transparent hover:border-purple-100 hover:shadow-xl">
                    <div class="icon-box bg-orange-100 text-cta-orange shrink-0 group-hover:scale-110 transition-transform">
                        <i class="fas fa-bolt text-xl"></i>
                    </div>
                    <div>
                        <h4 class="text-lg font-bold mb-2 text-dark">Rapid Growth</h4>
                        <p class="text-sm text-gray-600">Proven strategies for instant results</p>
                    </div>
                </div>

                <div class="flex items-start gap-4 p-6 rounded-2xl hover:bg-white transition-all card-hover reveal stagger-1 border border-transparent hover:border-purple-100 hover:shadow-xl">
                    <div class="icon-box bg-purple-100 text-brand-purple shrink-0 group-hover:scale-110 transition-transform">
                        <i class="fas fa-shield-alt text-xl"></i>
                    </div>
                    <div>
                        <h4 class="text-lg font-bold mb-2 text-dark">Secure & Safe</h4>
                        <p class="text-sm text-gray-600">Enterprise-grade protection</p>
                    </div>
                </div>

                <div class="flex items-start gap-4 p-6 rounded-2xl hover:bg-white transition-all card-hover reveal stagger-2 border border-transparent hover:border-purple-100 hover:shadow-xl">
                    <div class="icon-box bg-pink-100 text-pink-600 shrink-0 group-hover:scale-110 transition-transform">
                        <i class="fas fa-headset text-xl"></i>
                    </div>
                    <div>
                        <h4 class="text-lg font-bold mb-2 text-dark">24/7 Support</h4>
                        <p class="text-sm text-gray-600">Always here to help you</p>
                    </div>
                </div>

                <div class="flex items-start gap-4 p-6 rounded-2xl hover:bg-white transition-all card-hover reveal stagger-3 border border-transparent hover:border-purple-100 hover:shadow-xl">
                    <div class="icon-box bg-green-100 text-green-600 shrink-0 group-hover:scale-110 transition-transform">
                        <i class="fas fa-users text-xl"></i>
                    </div>
                    <div>
                        <h4 class="text-lg font-bold mb-2 text-dark">10k+ Trusted</h4>
                        <p class="text-sm text-gray-600">Join successful creators</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ─── HOW IT WORKS ────────────────────────────────────────── -->
    <section id="how-it-works" class="py-16 md:py-24 bg-white">
        <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-10">
            <div class="flex flex-col md:flex-row items-start md:items-end justify-between mb-12 md:mb-16 reveal">
                <div>
                    <div class="micro-label mb-3">PROCESS</div>
                    <h2 class="section-title text-3xl sm:text-4xl lg:text-5xl">How It Works</h2>
                </div>
                <div class="mt-4 md:mt-0 text-sm md:text-base bg-purple-50 px-4 py-2 rounded-full text-gray-700">
                    Takes less than 2 minutes
                </div>
            </div>

            <div class="relative">
                <div class="hidden lg:block absolute top-8 left-0 right-0 h-0.5 bg-gradient-to-r from-brand-purple via-brand-light to-brand-lighter opacity-30"></div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-10">
                    <div class="relative reveal group text-center md:text-left">
                        <div class="step-number mx-auto md:mx-0 mb-5 group-hover:scale-110 transition-transform">1</div>
                        <h4 class="text-lg md:text-xl font-bold mb-3 text-dark">Create Account</h4>
                        <p class="text-sm text-gray-600">Sign up in seconds with email or social login</p>
                    </div>

                    <div class="relative reveal stagger-1 group text-center md:text-left">
                        <div class="step-number mx-auto md:mx-0 mb-5 group-hover:scale-110 transition-transform" style="background: linear-gradient(135deg, #A855F7 0%, #C084FC 100%);">2</div>
                        <h4 class="text-lg md:text-xl font-bold mb-3 text-dark">Select Service</h4>
                        <p class="text-sm text-gray-600">Choose platform and package that fits</p>
                    </div>

                    <div class="relative reveal stagger-2 group text-center md:text-left">
                        <div class="step-number mx-auto md:mx-0 mb-5 group-hover:scale-110 transition-transform" style="background: linear-gradient(135deg, #C084FC 0%, #E879F9 100%);">3</div>
                        <h4 class="text-lg md:text-xl font-bold mb-3 text-dark">Secure Payment</h4>
                        <p class="text-sm text-gray-600">Crypto, Cards, or PayPal accepted</p>
                    </div>

                    <div class="relative reveal stagger-3 group text-center md:text-left">
                        <div class="step-number mx-auto md:mx-0 mb-5 group-hover:scale-110 transition-transform" style="background: linear-gradient(135deg, #F97316 0%, #FB923C 100%);">4</div>
                        <h4 class="text-lg md:text-xl font-bold mb-3 text-dark">Track Growth</h4>
                        <p class="text-sm text-gray-600">Monitor real-time dashboard analytics</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ─── MISSION & JOURNEY ───────────────────────────────────── -->
    <section class="py-16 md:py-24 border-y border-purple-100 bg-purple-50/30">
        <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-10">
            <div class="grid lg:grid-cols-2 gap-12 lg:gap-16">
                <div class="reveal">
                    <div class="micro-label mb-3">OUR MISSION</div>
                    <h3 class="text-2xl md:text-3xl font-bold mb-5 text-dark">Empowering creators since 2023</h3>
                    <p class="text-base md:text-lg text-gray-700 leading-relaxed mb-6">
                        Revolutionizing social media marketing by providing powerful, safe, and accessible tools to amplify online presence. We believe in empowering clients through strategic growth and authentic engagement.
                    </p>
                    <button class="btn-secondary px-6 py-3 text-sm md:text-base">Learn Our Story</button>
                </div>

                <div class="reveal stagger-1">
                    <div class="micro-label mb-4">Journey</div>
                    <div class="space-y-5">
                        <div class="flex items-center gap-4 p-4 rounded-xl hover:bg-white transition-all card-hover border border-transparent hover:border-purple-100">
                            <div class="text-sm md:text-base text-brand-purple font-bold w-12">2023</div>
                            <div class="flex-1">
                                <div class="text-base font-bold text-dark">Founded</div>
                                <div class="text-sm text-gray-600">Vision to transform growth</div>
                            </div>
                        </div>
                        <div class="flex items-center gap-4 p-4 rounded-xl hover:bg-white transition-all card-hover border border-transparent hover:border-purple-100">
                            <div class="text-sm md:text-base text-brand-light font-bold w-12">2024</div>
                            <div class="flex-1">
                                <div class="text-base font-bold text-dark">1,000 Clients</div>
                                <div class="text-sm text-gray-600">Global creator network</div>
                            </div>
                        </div>
                        <div class="flex items-center gap-4 p-4 rounded-xl hover:bg-white transition-all card-hover border border-transparent hover:border-purple-100">
                            <div class="text-sm md:text-base text-cta-orange font-bold w-12">2025</div>
                            <div class="flex-1">
                                <div class="text-base font-bold text-dark">Global Expansion</div>
                                <div class="text-sm text-gray-600">Multi-platform support</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ─── TESTIMONIALS ────────────────────────────────────────── -->
    <section id="testimonials" class="py-16 md:py-24 bg-white">
        <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-10">
            <div class="flex flex-col md:flex-row items-start md:items-end justify-between mb-12 md:mb-16 reveal">
                <div>
                    <div class="micro-label mb-3">SOCIAL PROOF</div>
                    <h2 class="section-title text-3xl sm:text-4xl lg:text-5xl">User Reviews</h2>
                </div>
                <div class="mt-4 md:mt-0 flex items-center gap-3 bg-purple-50 px-5 py-3 rounded-full">
                    <div class="flex text-yellow-400 text-lg">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>
                    <span class="text-base font-bold text-dark">4.9 / 5</span>
                </div>
            </div>

            <div class="grid md:grid-cols-3 gap-6 lg:gap-8">
                <div class="testimonial-card reveal hover:border-purple-200 transition-all duration-300">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="avatar">SK</div>
                        <div>
                            <div class="text-sm font-bold text-dark">Sarah K.</div>
                            <div class="text-xs text-gray-500">Influencer • 50k followers</div>
                        </div>
                    </div>
                    <div class="flex text-yellow-400 text-sm mb-3 gap-0.5">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>
                    <p class="text-sm text-gray-600 leading-relaxed">"Transformed my Instagram growth overnight. Highly recommend their services!"</p>
                </div>

                <div class="testimonial-card reveal stagger-1 hover:border-purple-200 transition-all duration-300">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="avatar" style="background: linear-gradient(135deg, #F97316 0%, #FB923C 100%);">MT</div>
                        <div>
                            <div class="text-sm font-bold text-dark">Mark T.</div>
                            <div class="text-xs text-gray-500">Business Owner</div>
                        </div>
                    </div>
                    <div class="flex text-yellow-400 text-sm mb-3 gap-0.5">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>
                    <p class="text-sm text-gray-600 leading-relaxed">"Easiest way to boost engagement. Support team is fantastic and responsive."</p>
                </div>

                <div class="testimonial-card reveal stagger-2 hover:border-purple-200 transition-all duration-300">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="avatar" style="background: linear-gradient(135deg, #EC4899 0%, #F472B6 100%);">EL</div>
                        <div>
                            <div class="text-sm font-bold text-dark">Emma L.</div>
                            <div class="text-xs text-gray-500">Content Creator</div>
                        </div>
                    </div>
                    <div class="flex text-yellow-400 text-sm mb-3 gap-0.5">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>
                    <p class="text-sm text-gray-600 leading-relaxed">"Doubled my TikTok followers in a week. Instapadi delivers real results fast."</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ─── FINAL CTA ───────────────────────────────────────────── -->
    <section class="py-20 md:py-32 relative overflow-hidden bg-gradient-to-br from-purple-50 via-white to-orange-50/20">
        <div class="relative max-w-5xl mx-auto px-5 text-center reveal">
            <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-dark mb-6 leading-tight">
                Ready to <span class="gradient-text">Skyrocket</span> Your Growth?
            </h2>
            <p class="text-lg md:text-xl text-gray-700 mb-10 max-w-3xl mx-auto">
                Join 10,000+ creators and brands already growing faster, safer, and smarter with Instapadi.
            </p>
            <div class="flex flex-col sm:flex-row justify-center gap-5 md:gap-6">
                <a href="/register" class="btn-primary px-10 py-4 md:px-12 md:py-5 text-lg shadow-2xl flex items-center justify-center gap-3 group">
                    Get Started Free
                    <i class="fas fa-rocket group-hover:rotate-12 transition-transform"></i>
                </a>
                <a href="/contact" class="inline-flex items-center gap-3 px-8 py-4 md:px-10 md:py-5 text-lg border-2 border-brand-purple text-brand-purple rounded-xl hover:bg-brand-purple/5 transition">
                    <i class="fab fa-whatsapp text-xl"></i>
                    Talk on WhatsApp
                </a>
            </div>
        </div>
    </section>

    <!-- ─── FOOTER ──────────────────────────────────────────────── -->
    <footer class="bg-dark text-gray-300 pt-16 pb-12">
        <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-10">
            <div class="grid md:grid-cols-4 gap-10 lg:gap-12 mb-12">
                <div class="md:col-span-2">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-brand-purple to-brand-light flex items-center justify-center">
                            <i class="fas fa-rocket text-white"></i>
                        </div>
                        <span class="text-2xl font-bold text-white">INSTAPAD<span class="text-brand-light">I</span></span>
                    </div>
                    <p class="text-gray-400 mb-6 max-w-md">
                        Premium social media marketing services — fast, safe, affordable.
                    </p>
                    <div class="flex gap-4">
                        <a href="#" class="text-gray-400 hover:text-white text-xl transition"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-gray-400 hover:text-white text-xl transition"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-gray-400 hover:text-white text-xl transition"><i class="fab fa-telegram"></i></a>
                    </div>
                </div>

                <div>
                    <h4 class="text-white text-lg font-semibold mb-5">Services</h4>
                    <ul class="space-y-3 text-gray-400 text-sm">
                        <li><a href="#" class="hover:text-brand-light transition">Instagram Growth</a></li>
                        <li><a href="#" class="hover:text-brand-light transition">TikTok Viral</a></li>
                        <li><a href="#" class="hover:text-brand-light transition">YouTube Boost</a></li>
                        <li><a href="#" class="hover:text-brand-light transition">Twitter / X</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-white text-lg font-semibold mb-5">Company</h4>
                    <ul class="space-y-3 text-gray-400 text-sm">
                        <li><a href="#" class="hover:text-brand-light transition">About Us</a></li>
                        <li><a href="#" class="hover:text-brand-light transition">Pricing</a></li>
                        <li><a href="#" class="hover:text-brand-light transition">Blog</a></li>
                        <li><a href="#" class="hover:text-brand-light transition">Contact</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-white text-lg font-semibold mb-5">Legal</h4>
                    <ul class="space-y-3 text-gray-400 text-sm">
                        <li><a href="#" class="hover:text-brand-light transition">Terms of Service</a></li>
                        <li><a href="#" class="hover:text-brand-light transition">Privacy Policy</a></li>
                        <li><a href="#" class="hover:text-brand-light transition">Refund Policy</a></li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-gray-800 pt-8 text-center text-sm text-gray-500">
                © 2025 Instapadi. All rights reserved.
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script>
        // Navbar scroll effect
        window.addEventListener('scroll', () => {
            const nav = document.getElementById('navbar');
            if (window.scrollY > 50) {
                nav.classList.add('bg-white/95', 'shadow-md', 'backdrop-blur-md');
                nav.classList.remove('glass');
            } else {
                nav.classList.remove('bg-white/95', 'shadow-md', 'backdrop-blur-md');
                nav.classList.add('glass');
            }
        });

        // Mobile menu toggle
        function toggleMobileMenu() {
            document.getElementById('mobile-menu').classList.toggle('hidden');
        }

        // Scroll reveal + counter animation
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('active');

                    // Counter animation
                    const counters = entry.target.querySelectorAll('.counter');
                    counters.forEach(counter => {
                        const target = parseInt(counter.getAttribute('data-target') || '0');
                        const duration = 2000;
                        const step = target / (duration / 16);
                        let current = 0;

                        const update = () => {
                            current += step;
                            if (current < target) {
                                counter.textContent = Math.floor(current).toLocaleString();
                                requestAnimationFrame(update);
                            } else {
                                counter.textContent = target >= 1000 ? Math.floor(target/1000) + 'k+' : target.toLocaleString() + '+';
                            }
                        };
                        update();
                    });
                }
            });
        }, { threshold: 0.1 });

        document.querySelectorAll('.reveal').forEach(el => observer.observe(el));

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', e => {
                e.preventDefault();
                const target = document.querySelector(anchor.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    document.getElementById('mobile-menu')?.classList.add('hidden');
                }
            });
        });
    </script>
</body>
</html><?php /**PATH /home/aujcshxx/instapadi.digitalonlineproducts.com/resources/views/welcome2.blade.php ENDPATH**/ ?>