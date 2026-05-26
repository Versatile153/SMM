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
                    <button class="text-xs text-gray-600 hover:text-brand-purple hidden sm:block px-3 py-1.5 rounded-lg hover:bg-purple-50 transition-all duration-300">Sign In</button>
                    <button class="btn-primary flex items-center gap-1.5 group">
                        Get Started 
                        <i class="fas fa-arrow-right text-xs group-hover:translate-x-1 transition-transform duration-300"></i>
                    </button>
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

            <?php echo $__env->yieldContent('content'); ?>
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
                        <li><a href="contact.html" class="hover:text-brand-purple transition-colors">Contact</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-xs font-bold mb-2 text-dark">Legal</h4>
                    <ul class="space-y-1.5 text-[11px] text-gray-500">
                        <li><a href="privacy.html" class="hover:text-brand-purple transition-colors">Privacy</a></li>
                        <li><a href="term.html" class="hover:text-brand-purple transition-colors">Terms</a></li>
                        <li><a href="refund.html" class="hover:text-brand-purple transition-colors">Refund</a></li>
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
</html><?php /**PATH /home/aujcshxx/instapadi.digitalonlineproducts.com/resources/views/layouts/app2.blade.php ENDPATH**/ ?>