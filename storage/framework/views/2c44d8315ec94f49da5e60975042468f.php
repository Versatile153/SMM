<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instapadi - Social Media Growth Engine</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
                    }
                }
            }
        }
    </script>
    <style>
        body { 
            background-color: #FAF5FF; 
            color: #1E1B4B; 
            font-size: 0.875rem; 
            line-height: 1.5; 
        }
        
        .glass {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(139, 45, 197, 0.1);
        }
        
        .glass-card {
            background: rgba(255, 255, 255, 0.9);
            border: 1px solid rgba(139, 45, 197, 0.08);
            box-shadow: 0 2px 8px rgba(139, 45, 197, 0.05);
        }
        
        .compact-card { 
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); 
        }
        
        .compact-card:hover { 
            transform: translateY(-4px) scale(1.02);
            box-shadow: 0 12px 24px rgba(139, 45, 197, 0.15);
            border-color: rgba(139, 45, 197, 0.2);
        }
        
        .gradient-text {
            background: linear-gradient(135deg, #8B2DC5 0%, #A855F7 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .section-title { 
            font-size: 1.5rem; 
            font-weight: 700; 
            letter-spacing: -0.02em; 
            color: #1E1B4B;
        }
        
        .micro-label { 
            font-size: 0.65rem; 
            text-transform: uppercase; 
            letter-spacing: 0.15em; 
            color: #8B2DC5; 
            font-weight: 700; 
        }
        
        .stat-value { 
            font-size: 1.25rem; 
            font-weight: 800; 
            color: #1E1B4B; 
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #F97316 0%, #EA580C 100%);
            padding: 0.5rem 1.25rem;
            font-size: 0.8rem;
            font-weight: 600;
            border-radius: 0.5rem;
            color: white;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(249, 115, 22, 0.3);
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(249, 115, 22, 0.4);
        }
        
        .btn-secondary {
            background: rgba(139, 45, 197, 0.1);
            color: #8B2DC5;
            padding: 0.5rem 1.25rem;
            font-size: 0.8rem;
            font-weight: 600;
            border-radius: 0.5rem;
            border: 1px solid rgba(139, 45, 197, 0.2);
            transition: all 0.3s ease;
        }
        
        .btn-secondary:hover {
            background: rgba(139, 45, 197, 0.2);
            transform: translateY(-1px);
        }
        
        .icon-box {
            width: 2.25rem;
            height: 2.25rem;
            border-radius: 0.625rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.875rem;
            transition: all 0.3s ease;
        }
        
        .scroll-reveal {
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .scroll-reveal.active {
            opacity: 1;
            transform: translateY(0);
        }
        
        .text-sub { 
            color: #64748B; 
            font-size: 0.8rem; 
            line-height: 1.5; 
        }
        
        .nav-link { 
            font-size: 0.8rem; 
            color: #64748B; 
            transition: all 0.3s ease; 
            padding: 0.25rem 0.75rem;
            border-radius: 0.375rem;
        }
        
        .nav-link:hover { 
            color: #8B2DC5;
            background: rgba(139, 45, 197, 0.05);
        }
        
        .tag {
            display: inline-flex;
            align-items: center;
            gap: 0.375rem;
            padding: 0.2rem 0.625rem;
            background: rgba(139, 45, 197, 0.1);
            border: 1px solid rgba(139, 45, 197, 0.15);
            border-radius: 9999px;
            font-size: 0.7rem;
            color: #8B2DC5;
            font-weight: 600;
            animation: pulse-soft 2s infinite;
        }
        
        @keyframes pulse-soft {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.8; }
        }
        
        .platform-icon {
            width: 3rem;
            height: 3rem;
            border-radius: 50%;
            background: white;
            border: 2px solid rgba(139, 45, 197, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .platform-icon:hover {
            transform: translateY(-4px) scale(1.1);
            box-shadow: 0 8px 20px rgba(139, 45, 197, 0.2);
            border-color: rgba(139, 45, 197, 0.3);
        }
        
        .hero-bg {
            background: linear-gradient(135deg, #FAF5FF 0%, #F3E8FF 50%, #FAF5FF 100%);
            position: relative;
            overflow: hidden;
        }
        
        .hero-bg::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(139, 45, 197, 0.08) 0%, transparent 70%);
            animation: float 20s infinite ease-in-out;
        }
        
        .hero-bg::after {
            content: '';
            position: absolute;
            bottom: -30%;
            left: -10%;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(249, 115, 22, 0.06) 0%, transparent 70%);
            animation: float 15s infinite ease-in-out reverse;
        }
        
        @keyframes float {
            0%, 100% { transform: translate(0, 0) scale(1); }
            33% { transform: translate(30px, -30px) scale(1.05); }
            66% { transform: translate(-20px, 20px) scale(0.95); }
        }
        
        .counter {
            background: linear-gradient(135deg, #8B2DC5 0%, #A855F7 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 800;
        }
        
        .service-card {
            background: white;
            border: 1px solid rgba(139, 45, 197, 0.08);
            border-radius: 0.75rem;
            padding: 1rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .service-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 40px rgba(139, 45, 197, 0.12);
            border-color: rgba(139, 45, 197, 0.2);
        }
        
        .step-number {
            width: 2rem;
            height: 2rem;
            border-radius: 50%;
            background: linear-gradient(135deg, #8B2DC5 0%, #A855F7 100%);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            font-weight: 700;
            position: relative;
            z-index: 10;
            box-shadow: 0 4px 12px rgba(139, 45, 197, 0.3);
            transition: all 0.3s ease;
        }
        
        .step-number:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 16px rgba(139, 45, 197, 0.4);
        }
        
        .timeline-line {
            position: absolute;
            top: 1rem;
            left: 0;
            right: 0;
            height: 2px;
            background: linear-gradient(90deg, #8B2DC5 0%, #A855F7 50%, #C084FC 100%);
            opacity: 0.2;
        }
        
        .testimonial-card {
            background: white;
            border: 1px solid rgba(139, 45, 197, 0.06);
            border-radius: 0.75rem;
            padding: 1rem;
            transition: all 0.3s ease;
        }
        
        .testimonial-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px rgba(139, 45, 197, 0.08);
        }
        
        .avatar {
            width: 2rem;
            height: 2rem;
            border-radius: 50%;
            background: linear-gradient(135deg, #8B2DC5 0%, #A855F7 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 0.7rem;
            font-weight: 700;
        }
        
        .cta-section {
            background: linear-gradient(135deg, #8B2DC5 0%, #A855F7 100%);
            border-radius: 1rem;
            position: relative;
            overflow: hidden;
        }
        
        .cta-section::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: rotate 20s linear infinite;
        }
        
        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        
        .floating {
            animation: floating 6s ease-in-out infinite;
        }
        
        @keyframes floating {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        
        .stagger-1 { transition-delay: 0.1s; }
        .stagger-2 { transition-delay: 0.2s; }
        .stagger-3 { transition-delay: 0.3s; }
        .stagger-4 { transition-delay: 0.4s; }
    </style>
</head>
<body class="antialiased">

    <!-- Navigation -->
    <nav class="fixed w-full z-50 glass border-b border-purple-100 top-0 transition-all duration-300" id="navbar">
        <div class="max-w-6xl mx-auto px-3 sm:px-4 lg:px-6">
            <div class="flex justify-between items-center h-14">
                <div class="flex items-center gap-2 cursor-pointer group">
                    <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-brand-purple to-brand-light flex items-center justify-center transform group-hover:rotate-12 transition-transform duration-300 shadow-lg shadow-purple-200">
                        <i class="fas fa-rocket text-white text-sm"></i>
                    </div>
                    <span class="font-bold text-lg tracking-tight text-dark">INSTAPAD<span class="text-brand-purple">I</span></span>
                    <span class="tag ml-2 hidden sm:flex">PRO</span>
                </div>
                
                <div class="hidden md:flex items-center gap-1">
                    <a href="#services" class="nav-link">Services</a>
                    <a href="#why-us" class="nav-link">Why Us</a>
                    <a href="#how-it-works" class="nav-link">Process</a>
                    <a href="#testimonials" class="nav-link">Reviews</a>
                </div>

                <div class="flex items-center gap-2">
    
    <a href="/login" class="text-xs text-gray-600 hover:text-brand-purple hidden sm:block px-3 py-1.5 rounded-lg hover:bg-purple-50 transition-all duration-300">
        Sign In
    </a>

    <a href="/register" class="btn-primary flex items-center gap-1.5 group">
        Get Started 
        <i class="fas fa-arrow-right text-xs group-hover:translate-x-1 transition-transform duration-300"></i>
    </a>

    <button class="md:hidden text-brand-purple p-2 hover:bg-purple-50 rounded-lg transition-colors" onclick="toggleMobileMenu()">
        <i class="fas fa-bars"></i>
    </button>

</div>
            </div>
        </div>
        
        <div id="mobile-menu" class="hidden md:hidden glass border-t border-purple-100 bg-white/95">
            <div class="px-3 py-2 space-y-1">
                <a href="#services" class="block px-3 py-2 text-sm text-gray-600 hover:text-brand-purple hover:bg-purple-50 rounded-lg transition-all">Services</a>
                <a href="#why-us" class="block px-3 py-2 text-sm text-gray-600 hover:text-brand-purple hover:bg-purple-50 rounded-lg transition-all">Why Us</a>
                <a href="#how-it-works" class="block px-3 py-2 text-sm text-gray-600 hover:text-brand-purple hover:bg-purple-50 rounded-lg transition-all">Process</a>
                <a href="#testimonials" class="block px-3 py-2 text-sm text-gray-600 hover:text-brand-purple hover:bg-purple-50 rounded-lg transition-all">Reviews</a>
            </div>
        </div>
    </nav>

    <!-- Compact Hero -->
    <section class="hero-bg relative min-h-[85vh] flex items-center pt-16 pb-8">
        <div class="relative z-10 max-w-6xl mx-auto px-3 sm:px-4 lg:px-6 w-full">
            <div class="grid lg:grid-cols-2 gap-8 items-center">
                <div class="scroll-reveal">
                    <div class="flex items-center gap-2 mb-3 floating">
                        <span class="tag">
                            <span class="w-1.5 h-1.5 bg-green-500 rounded-full animate-pulse"></span>
                            10k+ Active Users
                        </span>
                        <span class="tag bg-orange-100 border-orange-200 text-cta-orange">New Features</span>
                    </div>
                    
                    <h1 class="text-3xl sm:text-4xl font-bold mb-3 leading-tight text-dark">
                        Social Media <br>
                        <span class="gradient-text">Growth Engine</span>
                    </h1>
                    
                    <p class="text-sub mb-5 max-w-md">
                        Transform your online presence with cutting-edge SMM services. Trusted by creators and brands worldwide for rapid, secure growth.
                    </p>

                    <div class="flex flex-wrap gap-2 mb-6">
                        <button class="btn-primary flex items-center gap-1.5 group">
                            Start Growing 
                            <i class="fas fa-arrow-right text-xs group-hover:translate-x-1 transition-transform duration-300"></i>
                        </button>
                        <button class="btn-secondary flex items-center gap-1.5 group">
                            <i class="fas fa-play text-xs group-hover:scale-110 transition-transform"></i> 
                            Watch Demo
                        </button>
                    </div>

                    <div class="flex items-center gap-4 text-xs text-gray-500">
                        <span class="flex items-center gap-1.5 bg-white/80 px-2 py-1 rounded-full border border-purple-100">
                            <i class="fas fa-check text-green-500 text-[10px]"></i> 
                            No Password
                        </span>
                        <span class="flex items-center gap-1.5 bg-white/80 px-2 py-1 rounded-full border border-purple-100">
                            <i class="fas fa-check text-green-500 text-[10px]"></i> 
                            Instant Delivery
                        </span>
                        <span class="flex items-center gap-1.5 bg-white/80 px-2 py-1 rounded-full border border-purple-100">
                            <i class="fas fa-check text-green-500 text-[10px]"></i> 
                            24/7 Support
                        </span>
                    </div>
                </div>

                <!-- Dashboard Preview Style Stats -->
                <div class="grid grid-cols-2 gap-3 scroll-reveal stagger-1">
                    <div class="glass-card rounded-xl p-4 compact-card bg-gradient-to-br from-white to-purple-50/50">
                        <div class="flex items-center justify-between mb-2">
                            <i class="fas fa-users text-brand-purple text-lg"></i>
                            <span class="text-[10px] text-green-600 bg-green-100 px-1.5 py-0.5 rounded-full">+12%</span>
                        </div>
                        <div class="counter text-2xl mb-0.5" data-target="10000">0</div>
                        <div class="text-xs text-gray-500">Active Users</div>
                    </div>
                    
                    <div class="glass-card rounded-xl p-4 compact-card bg-gradient-to-br from-white to-orange-50/50">
                        <div class="flex items-center justify-between mb-2">
                            <i class="fas fa-shopping-cart text-cta-orange text-lg"></i>
                            <span class="text-[10px] text-green-600 bg-green-100 px-1.5 py-0.5 rounded-full">+8%</span>
                        </div>
                        <div class="counter text-2xl mb-0.5" data-target="500000">0</div>
                        <div class="text-xs text-gray-500">Orders</div>
                    </div>
                    
                    <div class="glass-card rounded-xl p-4 compact-card bg-gradient-to-br from-white to-purple-50/50">
                        <div class="flex items-center justify-between mb-2">
                            <i class="fas fa-heart text-pink-500 text-lg"></i>
                            <span class="text-[10px] text-green-600 bg-green-100 px-1.5 py-0.5 rounded-full">+5%</span>
                        </div>
                        <div class="text-2xl font-bold text-dark mb-0.5">99%</div>
                        <div class="text-xs text-gray-500">Satisfaction</div>
                    </div>
                    
                    <div class="glass-card rounded-xl p-4 compact-card bg-gradient-to-br from-white to-blue-50/50">
                        <div class="flex items-center justify-between mb-2">
                            <i class="fas fa-bolt text-blue-500 text-lg"></i>
                            <span class="text-[10px] text-green-600 bg-green-100 px-1.5 py-0.5 rounded-full">Fast</span>
                        </div>
                        <div class="text-2xl font-bold text-dark mb-0.5">0.2s</div>
                        <div class="text-xs text-gray-500">Avg. Speed</div>
                    </div>

                    <!-- Platform Selector (Like Dashboard) -->
                    <div class="col-span-2 glass-card rounded-xl p-4 mt-1 bg-white border-purple-100">
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-xs font-semibold text-dark">Select Platform</span>
                            <a href="/platform">
  <span class="text-[10px] text-brand-purple cursor-pointer hover:underline">View All</span>
</a>
                        </div>
                        <div class="grid grid-cols-4 gap-2">
                            <div class="platform-icon text-pink-600 hover:bg-pink-50">
                                <i class="fab fa-instagram"></i>
                            </div>
                            <div class="platform-icon text-black hover:bg-gray-100">
                                <i class="fab fa-tiktok"></i>
                            </div>
                            <div class="platform-icon text-red-600 hover:bg-red-50">
                                <i class="fab fa-youtube"></i>
                            </div>
                            <div class="platform-icon text-blue-500 hover:bg-blue-50">
                                <i class="fab fa-twitter"></i>
                            </div>
                        </div>
                        <div class="grid grid-cols-3 gap-2 mt-2">
                            <div class="bg-purple-50 rounded-lg p-2 text-center cursor-pointer hover:bg-purple-100 transition-colors group">
                                <div class="text-xs font-semibold text-dark group-hover:text-brand-purple transition-colors">IG Followers</div>
                                <div class="text-[10px] text-gray-500">From <span class="text-cta-orange font-bold">₦299</span></div>
                            </div>
                            <div class="bg-orange-50 rounded-lg p-2 text-center cursor-pointer hover:bg-orange-100 transition-colors group">
                                <div class="text-xs font-semibold text-dark group-hover:text-cta-orange transition-colors">TK Views</div>
                                <div class="text-[10px] text-gray-500">From <span class="text-cta-orange font-bold">₦149</span></div>
                            </div>
                            <div class="bg-red-50 rounded-lg p-2 text-center cursor-pointer hover:bg-red-100 transition-colors group">
                                <div class="text-xs font-semibold text-dark group-hover:text-red-600 transition-colors">YT Subs</div>
                                <div class="text-[10px] text-gray-500">From <span class="text-cta-orange font-bold">₦499</span></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Grid -->
    <section id="services" class="py-10 relative bg-white">
        <div class="max-w-6xl mx-auto px-3 sm:px-4 lg:px-6">
            <div class="flex items-end justify-between mb-6 scroll-reveal">
                <div>
                    <div class="micro-label mb-1">Services</div>
                    <h2 class="section-title">Platform Solutions</h2>
                </div>
               <button type="button" onclick="window.location.href='/platform'" class="text-xs text-brand-purple hover:text-cta-orange transition-colors flex items-center gap-1 font-medium group">
    Browse All 
    <i class="fas fa-arrow-right text-[10px] group-hover:translate-x-1 transition-transform duration-300"></i>
</button>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                <div class="service-card cursor-pointer group scroll-reveal">
                    <div class="flex items-start justify-between mb-3">
                        <div class="icon-box bg-gradient-to-br from-pink-500 to-purple-600 text-white group-hover:scale-110 transition-transform duration-300 shadow-lg shadow-pink-200">
                            <i class="fab fa-instagram text-xs"></i>
                        </div>
                        <span class="text-[10px] bg-green-100 text-green-700 px-2 py-0.5 rounded-full font-medium">Hot</span>
                    </div>
                    <h4 class="text-sm font-bold mb-1 text-dark group-hover:text-brand-purple transition-colors">Instagram</h4>
                    <p class="text-[11px] text-gray-500 leading-tight mb-3">Followers, likes, views & comments</p>
                    <div class="flex items-center justify-between pt-2 border-t border-gray-100">
                        <span class="text-xs font-bold text-cta-orange">From ₦299</span>
                        <i class="fas fa-chevron-right text-[10px] text-gray-300 group-hover:text-brand-purple group-hover:translate-x-1 transition-all duration-300"></i>
                    </div>
                </div>

                <div class="service-card cursor-pointer group scroll-reveal stagger-1">
                    <div class="flex items-start justify-between mb-3">
                        <div class="icon-box bg-gradient-to-br from-gray-800 to-black text-white group-hover:scale-110 transition-transform duration-300 shadow-lg shadow-gray-200">
                            <i class="fab fa-tiktok text-xs"></i>
                        </div>
                        <span class="text-[10px] bg-blue-100 text-blue-700 px-2 py-0.5 rounded-full font-medium">Trend</span>
                    </div>
                    <h4 class="text-sm font-bold mb-1 text-dark group-hover:text-brand-purple transition-colors">TikTok</h4>
                    <p class="text-[11px] text-gray-500 leading-tight mb-3">Viral growth & engagement boost</p>
                    <div class="flex items-center justify-between pt-2 border-t border-gray-100">
                        <span class="text-xs font-bold text-cta-orange">From ₦149</span>
                        <i class="fas fa-chevron-right text-[10px] text-gray-300 group-hover:text-brand-purple group-hover:translate-x-1 transition-all duration-300"></i>
                    </div>
                </div>

                <div class="service-card cursor-pointer group scroll-reveal stagger-2">
                    <div class="flex items-start justify-between mb-3">
                        <div class="icon-box bg-gradient-to-br from-red-600 to-red-800 text-white group-hover:scale-110 transition-transform duration-300 shadow-lg shadow-red-200">
                            <i class="fab fa-youtube text-xs"></i>
                        </div>
                    </div>
                    <h4 class="text-sm font-bold mb-1 text-dark group-hover:text-brand-purple transition-colors">YouTube</h4>
                    <p class="text-[11px] text-gray-500 leading-tight mb-3">Subs, views & watch time</p>
                    <div class="flex items-center justify-between pt-2 border-t border-gray-100">
                        <span class="text-xs font-bold text-cta-orange">From ₦499</span>
                        <i class="fas fa-chevron-right text-[10px] text-gray-300 group-hover:text-brand-purple group-hover:translate-x-1 transition-all duration-300"></i>
                    </div>
                </div>

                <div class="service-card cursor-pointer group scroll-reveal stagger-3">
                    <div class="flex items-start justify-between mb-3">
                        <div class="icon-box bg-gradient-to-br from-blue-400 to-blue-600 text-white group-hover:scale-110 transition-transform duration-300 shadow-lg shadow-blue-200">
                            <i class="fab fa-twitter text-xs"></i>
                        </div>
                    </div>
                    <h4 class="text-sm font-bold mb-1 text-dark group-hover:text-brand-purple transition-colors">Twitter/X</h4>
                    <p class="text-[11px] text-gray-500 leading-tight mb-3">Followers, RTs & impressions</p>
                    <div class="flex items-center justify-between pt-2 border-t border-gray-100">
                        <span class="text-xs font-bold text-cta-orange">From ₦199</span>
                        <i class="fas fa-chevron-right text-[10px] text-gray-300 group-hover:text-brand-purple group-hover:translate-x-1 transition-all duration-300"></i>
                    </div>
                </div>
            </div>

            <!-- Additional Platforms -->
            <div class="grid grid-cols-4 gap-2 mt-3 scroll-reveal">
                <div class="glass-card rounded-lg p-2.5 flex items-center justify-center gap-2 cursor-pointer hover:bg-purple-50 transition-all duration-300 group border-transparent hover:border-purple-200">
                    <i class="fab fa-facebook text-blue-600 text-sm group-hover:scale-110 transition-transform"></i>
                    <span class="text-xs font-medium text-gray-600 group-hover:text-brand-purple">Facebook</span>
                </div>
                <div class="glass-card rounded-lg p-2.5 flex items-center justify-center gap-2 cursor-pointer hover:bg-green-50 transition-all duration-300 group border-transparent hover:border-green-200">
                    <i class="fab fa-spotify text-green-600 text-sm group-hover:scale-110 transition-transform"></i>
                    <span class="text-xs font-medium text-gray-600 group-hover:text-green-600">Spotify</span>
                </div>
                <div class="glass-card rounded-lg p-2.5 flex items-center justify-center gap-2 cursor-pointer hover:bg-blue-50 transition-all duration-300 group border-transparent hover:border-blue-200">
                    <i class="fab fa-linkedin text-blue-700 text-sm group-hover:scale-110 transition-transform"></i>
                    <span class="text-xs font-medium text-gray-600 group-hover:text-blue-700">LinkedIn</span>
                </div>
                <div class="glass-card rounded-lg p-2.5 flex items-center justify-center gap-2 cursor-pointer hover:bg-purple-50 transition-all duration-300 group border-transparent hover:border-purple-200">
                    <i class="fab fa-twitch text-purple-600 text-sm group-hover:scale-110 transition-transform"></i>
                    <span class="text-xs font-medium text-gray-600 group-hover:text-purple-600">Twitch</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose Us -->
    <section id="why-us" class="py-10 relative bg-purple-50/50 border-y border-purple-100">
        <div class="max-w-6xl mx-auto px-3 sm:px-4 lg:px-6">
            <div class="text-center mb-6 scroll-reveal">
                <div class="micro-label mb-1">Advantages</div>
                <h2 class="section-title">Why Instapadi?</h2>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                <div class="flex items-start gap-3 p-3 rounded-xl hover:bg-white transition-all duration-300 cursor-pointer group scroll-reveal border border-transparent hover:border-purple-100 hover:shadow-lg hover:shadow-purple-100">
                    <div class="icon-box bg-orange-100 text-cta-orange shrink-0 group-hover:scale-110 transition-transform duration-300">
                        <i class="fas fa-bolt text-xs"></i>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold mb-0.5 text-dark">Rapid Growth</h4>
                        <p class="text-[11px] text-gray-500 leading-snug">Proven strategies for instant results</p>
                    </div>
                </div>

                <div class="flex items-start gap-3 p-3 rounded-xl hover:bg-white transition-all duration-300 cursor-pointer group scroll-reveal stagger-1 border border-transparent hover:border-purple-100 hover:shadow-lg hover:shadow-purple-100">
                    <div class="icon-box bg-purple-100 text-brand-purple shrink-0 group-hover:scale-110 transition-transform duration-300">
                        <i class="fas fa-shield-alt text-xs"></i>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold mb-0.5 text-dark">Secure & Safe</h4>
                        <p class="text-[11px] text-gray-500 leading-snug">Enterprise-grade protection</p>
                    </div>
                </div>

                <div class="flex items-start gap-3 p-3 rounded-xl hover:bg-white transition-all duration-300 cursor-pointer group scroll-reveal stagger-2 border border-transparent hover:border-purple-100 hover:shadow-lg hover:shadow-purple-100">
                    <div class="icon-box bg-pink-100 text-pink-600 shrink-0 group-hover:scale-110 transition-transform duration-300">
                        <i class="fas fa-headset text-xs"></i>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold mb-0.5 text-dark">24/7 Support</h4>
                        <p class="text-[11px] text-gray-500 leading-snug">Always here to help you</p>
                    </div>
                </div>

                <div class="flex items-start gap-3 p-3 rounded-xl hover:bg-white transition-all duration-300 cursor-pointer group scroll-reveal stagger-3 border border-transparent hover:border-purple-100 hover:shadow-lg hover:shadow-purple-100">
                    <div class="icon-box bg-green-100 text-green-600 shrink-0 group-hover:scale-110 transition-transform duration-300">
                        <i class="fas fa-users text-xs"></i>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold mb-0.5 text-dark">10k+ Trusted</h4>
                        <p class="text-[11px] text-gray-500 leading-snug">Join successful creators</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works -->
    <section id="how-it-works" class="py-10 relative bg-white">
        <div class="max-w-6xl mx-auto px-3 sm:px-4 lg:px-6">
            <div class="flex items-end justify-between mb-6 scroll-reveal">
                <div>
                    <div class="micro-label mb-1">Process</div>
                    <h2 class="section-title">How It Works</h2>
                </div>
                <div class="text-xs text-gray-500 bg-purple-50 px-3 py-1 rounded-full">Takes less than 2 minutes</div>
            </div>

            <div class="relative">
                <div class="hidden md:block timeline-line"></div>
                
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div class="relative scroll-reveal group">
                        <div class="step-number mb-3 group-hover:scale-110 transition-transform duration-300">1</div>
                        <h4 class="text-sm font-bold mb-1 text-dark">Create Account</h4>
                        <p class="text-[11px] text-gray-500 leading-snug">Sign up in seconds with email or social login</p>
                    </div>

                    <div class="relative scroll-reveal stagger-1 group">
                        <div class="step-number mb-3 group-hover:scale-110 transition-transform duration-300" style="background: linear-gradient(135deg, #A855F7 0%, #C084FC 100%);">2</div>
                        <h4 class="text-sm font-bold mb-1 text-dark">Select Service</h4>
                        <p class="text-[11px] text-gray-500 leading-snug">Choose platform and package that fits</p>
                    </div>

                    <div class="relative scroll-reveal stagger-2 group">
                        <div class="step-number mb-3 group-hover:scale-110 transition-transform duration-300" style="background: linear-gradient(135deg, #C084FC 0%, #E879F9 100%);">3</div>
                        <h4 class="text-sm font-bold mb-1 text-dark">Secure Payment</h4>
                        <p class="text-[11px] text-gray-500 leading-snug">Crypto, Cards, or PayPal accepted</p>
                    </div>

                    <div class="relative scroll-reveal stagger-3 group">
                        <div class="step-number mb-3 group-hover:scale-110 transition-transform duration-300" style="background: linear-gradient(135deg, #F97316 0%, #FB923C 100%);">4</div>
                        <h4 class="text-sm font-bold mb-1 text-dark">Track Growth</h4>
                        <p class="text-[11px] text-gray-500 leading-snug">Monitor real-time dashboard analytics</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Mission & Journey -->
    <section class="py-10 border-y border-purple-100 bg-purple-50/30">
        <div class="max-w-6xl mx-auto px-3 sm:px-4 lg:px-6">
            <div class="grid md:grid-cols-2 gap-6 items-start">
                <div class="scroll-reveal">
                    <div class="micro-label mb-1">Our Mission</div>
                    <h3 class="text-lg font-bold mb-2 text-dark">Empowering creators since 2023</h3>
                    <p class="text-xs text-gray-600 leading-relaxed mb-3">
                        Revolutionizing social media marketing by providing powerful, safe, and accessible tools to amplify online presence. We believe in empowering clients through strategic growth and authentic engagement.
                    </p>
                    <button class="btn-secondary text-xs">Learn Our Story</button>
                </div>

                <div class="scroll-reveal stagger-1">
                    <div class="micro-label mb-2">Journey</div>
                    <div class="space-y-2">
                        <div class="flex items-center gap-3 p-2 rounded-lg hover:bg-white transition-all duration-300 cursor-pointer group border border-transparent hover:border-purple-100">
                            <div class="text-[10px] text-brand-purple font-bold w-10">2023</div>
                            <div class="h-px flex-1 bg-purple-200 group-hover:bg-brand-purple transition-colors"></div>
                            <div class="flex-1">
                                <div class="text-xs font-bold text-dark">Founded</div>
                                <div class="text-[10px] text-gray-500">Vision to transform growth</div>
                            </div>
                        </div>
                        <div class="flex items-center gap-3 p-2 rounded-lg hover:bg-white transition-all duration-300 cursor-pointer group border border-transparent hover:border-purple-100">
                            <div class="text-[10px] text-brand-light font-bold w-10">2024</div>
                            <div class="h-px flex-1 bg-purple-200 group-hover:bg-brand-light transition-colors"></div>
                            <div class="flex-1">
                                <div class="text-xs font-bold text-dark">1,000 Clients</div>
                                <div class="text-[10px] text-gray-500">Global creator network</div>
                            </div>
                        </div>
                        <div class="flex items-center gap-3 p-2 rounded-lg hover:bg-white transition-all duration-300 cursor-pointer group border border-transparent hover:border-purple-100">
                            <div class="text-[10px] text-cta-orange font-bold w-10">2025</div>
                            <div class="h-px flex-1 bg-orange-200 group-hover:bg-cta-orange transition-colors"></div>
                            <div class="flex-1">
                                <div class="text-xs font-bold text-dark">Global Expansion</div>
                                <div class="text-[10px] text-gray-500">Multi-platform support</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section id="testimonials" class="py-10 relative bg-white">
        <div class="max-w-6xl mx-auto px-3 sm:px-4 lg:px-6">
            <div class="flex items-end justify-between mb-6 scroll-reveal">
                <div>
                    <div class="micro-label mb-1">Social Proof</div>
                    <h2 class="section-title">User Reviews</h2>
                </div>
                <div class="flex items-center gap-2 bg-purple-50 px-3 py-1.5 rounded-full">
                    <div class="flex text-yellow-400 text-[10px]">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>
                    <span class="text-xs font-bold text-dark">4.9/5</span>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                <div class="testimonial-card scroll-reveal hover:border-purple-200 transition-all duration-300">
                    <div class="flex items-center gap-2 mb-2">
                        <div class="avatar">SK</div>
                        <div>
                            <div class="text-xs font-bold text-dark">Sarah K.</div>
                            <div class="text-[10px] text-gray-500">Influencer • 50k followers</div>
                        </div>
                    </div>
                    <div class="flex text-yellow-400 text-[8px] mb-1.5 gap-0.5">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>
                    <p class="text-xs text-gray-600 leading-snug">"Transformed my Instagram growth overnight. Highly recommend their services!"</p>
                </div>

                <div class="testimonial-card scroll-reveal stagger-1 hover:border-purple-200 transition-all duration-300">
                    <div class="flex items-center gap-2 mb-2">
                        <div class="avatar" style="background: linear-gradient(135deg, #F97316 0%, #FB923C 100%);">MT</div>
                        <div>
                            <div class="text-xs font-bold text-dark">Mark T.</div>
                            <div class="text-[10px] text-gray-500">Business Owner</div>
                        </div>
                    </div>
                    <div class="flex text-yellow-400 text-[8px] mb-1.5 gap-0.5">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>
                    <p class="text-xs text-gray-600 leading-snug">"Easiest way to boost engagement. Support team is fantastic and responsive."</p>
                </div>

                <div class="testimonial-card scroll-reveal stagger-2 hover:border-purple-200 transition-all duration-300">
                    <div class="flex items-center gap-2 mb-2">
                        <div class="avatar" style="background: linear-gradient(135deg, #EC4899 0%, #F472B6 100%);">EL</div>
                        <div>
                            <div class="text-xs font-bold text-dark">Emma L.</div>
                            <div class="text-[10px] text-gray-500">Content Creator</div>
                        </div>
                    </div>
                    <div class="flex text-yellow-400 text-[8px] mb-1.5 gap-0.5">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>
                    <p class="text-xs text-gray-600 leading-snug">"Doubled my TikTok followers in a week. Instapadi delivers real results fast."</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-10 relative bg-purple-50/30">
        <div class="max-w-6xl mx-auto px-3 sm:px-4 lg:px-6">
            <div class="cta-section p-6 md:p-8 flex flex-col md:flex-row items-center justify-between gap-4 scroll-reveal text-white">
                <div class="relative z-10">
                    <h3 class="text-lg font-bold mb-1">Ready to grow your audience?</h3>
                    <p class="text-xs text-purple-100">Join 10,000+ creators using Instapadi today.</p>
                </div>
                <div class="flex gap-2 shrink-0 relative z-10">
                   <button type="button" onclick="window.location.href='/login'" class="bg-white text-brand-purple px-4 py-2 rounded-lg font-bold text-xs hover:bg-purple-50 transition-all duration-300 hover:scale-105 shadow-lg">
    Get Started
</button>
                    <button class="bg-white/20 text-white border border-white/30 px-4 py-2 rounded-lg font-bold text-xs hover:bg-white/30 transition-all duration-300 flex items-center gap-1.5 backdrop-blur-sm">
                        <i class="fab fa-whatsapp"></i> WhatsApp
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="border-t border-purple-100 pt-8 pb-6 bg-white">
        <div class="max-w-6xl mx-auto px-3 sm:px-4 lg:px-6">
            <div class="grid grid-cols-2 md:grid-cols-5 gap-6 mb-6">
                <div class="col-span-2">
                    <div class="flex items-center gap-1.5 mb-2">
                        <div class="w-6 h-6 rounded bg-gradient-to-br from-brand-purple to-brand-light flex items-center justify-center">
                            <i class="fas fa-rocket text-white text-[10px]"></i>
                        </div>
                        <span class="font-bold text-sm text-dark">INSTAPAD<span class="text-brand-purple">I</span></span>
                    </div>
                    <p class="text-[11px] text-gray-500 mb-3 max-w-xs leading-relaxed">Premium SMM services for creators and brands. Fast, secure, reliable growth solutions.</p>
                    <div class="flex gap-2">
                        <a href="#" class="w-7 h-7 rounded-lg bg-purple-50 flex items-center justify-center hover:bg-brand-purple hover:text-white transition-all duration-300 text-brand-purple text-xs">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="w-7 h-7 rounded-lg bg-purple-50 flex items-center justify-center hover:bg-brand-purple hover:text-white transition-all duration-300 text-brand-purple text-xs">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="w-7 h-7 rounded-lg bg-purple-50 flex items-center justify-center hover:bg-brand-purple hover:text-white transition-all duration-300 text-brand-purple text-xs">
                            <i class="fab fa-telegram"></i>
                        </a>
                    </div>
                </div>
                
                <div>
                    <h4 class="text-xs font-bold mb-2 text-dark">Services</h4>
                    <ul class="space-y-1.5 text-[11px] text-gray-500">
                        <li><a href="#" class="hover:text-brand-purple transition-colors">Instagram</a></li>
                        <li><a href="#" class="hover:text-brand-purple transition-colors">TikTok</a></li>
                        <li><a href="#" class="hover:text-brand-purple transition-colors">YouTube</a></li>
                        <li><a href="#" class="hover:text-brand-purple transition-colors">Twitter/X</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-xs font-bold mb-2 text-dark">Company</h4>
                    <ul class="space-y-1.5 text-[11px] text-gray-500">
                        <li><a href="#" class="hover:text-brand-purple transition-colors">About</a></li>
                        <li><a href="#" class="hover:text-brand-purple transition-colors">Pricing</a></li>
                        <li><a href="/contact" class="hover:text-brand-purple transition-colors">Contact</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-xs font-bold mb-2 text-dark">Legal</h4>
                    <ul class="space-y-1.5 text-[11px] text-gray-500">
                        <li><a href="/privacy" class="hover:text-brand-purple transition-colors">Privacy</a></li>
                        <li><a href="/terms" class="hover:text-brand-purple transition-colors">Terms</a></li>
                        <li><a href="/refund" class="hover:text-brand-purple transition-colors">Refund</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="border-t border-purple-100 pt-4 flex flex-col md:flex-row justify-between items-center gap-2">
                <p class="text-[10px] text-gray-400">© 2025 Instapadi. All rights reserved.</p>
                <div class="flex items-center gap-4 text-[10px] text-gray-400">
                    <span class="flex items-center gap-1"><i class="fas fa-lock text-[10px] text-green-500"></i> SSL Secured</span>
                    <span class="flex items-center gap-1"><i class="fas fa-shield-alt text-[10px] text-brand-purple"></i> Verified</span>
                </div>
            </div>
        </div>
    </footer>

    <script>
        // Mobile Menu Toggle
        function toggleMobileMenu() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        }

        // Navbar Background
        window.addEventListener('scroll', () => {
            const nav = document.getElementById('navbar');
            if (window.scrollY > 10) {
                nav.classList.add('bg-white/95', 'shadow-sm');
            } else {
                nav.classList.remove('bg-white/95', 'shadow-sm');
            }
        });

        // Scroll Reveal with Intersection Observer
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('active');
                    
                    // Animate counters
                    const counters = entry.target.querySelectorAll('.counter');
                    counters.forEach(counter => {
                        const target = parseInt(counter.getAttribute('data-target'));
                        const duration = 2000;
                        const step = target / (duration / 16);
                        let current = 0;
                        
                        const updateCounter = () => {
                            current += step;
                            if (current < target) {
                                counter.textContent = Math.floor(current).toLocaleString();
                                requestAnimationFrame(updateCounter);
                            } else {
                                counter.textContent = target >= 1000 ? (target/1000) + 'k+' : target.toLocaleString() + '+';
                            }
                        };
                        updateCounter();
                    });
                }
            });
        }, observerOptions);

        document.querySelectorAll('.scroll-reveal').forEach(el => observer.observe(el));

        // Smooth Scroll
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    document.getElementById('mobile-menu').classList.add('hidden');
                }
            });
        });

        // Add hover ripple effect to buttons
        document.querySelectorAll('button').forEach(button => {
            button.addEventListener('mouseenter', function(e) {
                this.style.transform = 'translateY(-2px)';
            });
            button.addEventListener('mouseleave', function(e) {
                this.style.transform = 'translateY(0)';
            });
        });
    </script>
</body>
</html><?php /**PATH /home/aujcshxx/instapadi.digitalonlineproducts.com/resources/views/welcome.blade.php ENDPATH**/ ?>