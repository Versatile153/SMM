<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - Instapadi</title>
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

        /* Form specific styles */
        .form-input {
            width: 100%;
            padding: 0.625rem 0.875rem;
            font-size: 0.8rem;
            border: 1px solid rgba(139, 45, 197, 0.15);
            border-radius: 0.5rem;
            background: white;
            transition: all 0.3s ease;
            color: #1E1B4B;
        }
        
        .form-input:focus {
            outline: none;
            border-color: #8B2DC5;
            box-shadow: 0 0 0 3px rgba(139, 45, 197, 0.1);
        }
        
        .form-input::placeholder {
            color: #94a3b8;
        }
        
        .form-label {
            display: block;
            font-size: 0.7rem;
            font-weight: 600;
            color: #1E1B4B;
            margin-bottom: 0.25rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        
        .social-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            border: 1px solid rgba(139, 45, 197, 0.15);
            border-radius: 0.5rem;
            font-size: 0.75rem;
            font-weight: 600;
            color: #1E1B4B;
            background: white;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .social-btn:hover {
            border-color: #8B2DC5;
            background: rgba(139, 45, 197, 0.02);
            transform: translateY(-1px);
        }
        
        .divider {
            display: flex;
            align-items: center;
            text-align: center;
            color: #94a3b8;
            font-size: 0.7rem;
        }
        
        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid rgba(139, 45, 197, 0.1);
        }
        
        .divider::before {
            margin-right: 0.5rem;
        }
        
        .divider::after {
            margin-left: 0.5rem;
        }
        
        .checkbox-wrapper {
            display: flex;
            align-items: flex-start;
            gap: 0.5rem;
        }
        
        .checkbox-wrapper input[type="checkbox"] {
            width: 1rem;
            height: 1rem;
            border: 1px solid rgba(139, 45, 197, 0.3);
            border-radius: 0.25rem;
            accent-color: #8B2DC5;
            cursor: pointer;
        }
        
        .checkbox-wrapper label {
            font-size: 0.7rem;
            color: #64748B;
            line-height: 1.4;
        }
        
        .checkbox-wrapper a {
            color: #8B2DC5;
            font-weight: 600;
        }
        
        .checkbox-wrapper a:hover {
            text-decoration: underline;
        }
        
        .benefit-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.625rem;
            border-radius: 0.5rem;
            transition: all 0.3s ease;
        }
        
        .benefit-item:hover {
            background: rgba(139, 45, 197, 0.03);
        }
        
        .benefit-icon {
            width: 1.75rem;
            height: 1.75rem;
            border-radius: 0.375rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            flex-shrink: 0;
        }
    </style>
</head>
<body class="antialiased">

    <!-- Navigation -->
    <nav class="fixed w-full z-50 glass border-b border-purple-100 top-0 transition-all duration-300" id="navbar">
        <div class="max-w-6xl mx-auto px-3 sm:px-4 lg:px-6">
            <div class="flex justify-between items-center h-14">
                <a href="/" class="flex items-center gap-2 cursor-pointer group">
                    <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-brand-purple to-brand-light flex items-center justify-center transform group-hover:rotate-12 transition-transform duration-300 shadow-lg shadow-purple-200">
                        <i class="fas fa-rocket text-white text-sm"></i>
                    </div>
                    <span class="font-bold text-lg tracking-tight text-dark">INSTAPAD<span class="text-brand-purple">I</span></span>
                    <span class="tag ml-2 hidden sm:flex">PRO</span>
                </a>
                
                <div class="hidden md:flex items-center gap-1">
                    <a href="/#services" class="nav-link">Services</a>
                    <a href="/#why-us" class="nav-link">Why Us</a>
                    <a href="/#how-it-works" class="nav-link">Process</a>
                    <a href="/#testimonials" class="nav-link">Reviews</a>
                </div>

                <div class="flex items-center gap-2">
                    <a href="/login" class="text-xs text-gray-600 hover:text-brand-purple hidden sm:block px-3 py-1.5 rounded-lg hover:bg-purple-50 transition-all duration-300">Sign In</a>
                    <button class="btn-primary flex items-center gap-1.5 group">
                        Get Started 
                        <i class="fas fa-arrow-right text-xs group-hover:translate-x-1 transition-transform duration-300"></i>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Sign Up Section -->
    <section class="hero-bg relative min-h-screen flex items-center pt-20 pb-12">
        <div class="relative z-10 max-w-6xl mx-auto px-3 sm:px-4 lg:px-6 w-full">
            <div class="grid lg:grid-cols-2 gap-8 items-center">
                
                <!-- Left Side - Benefits -->
                <div class="hidden lg:block scroll-reveal">
                    <div class="flex items-center gap-2 mb-4 floating">
                        <span class="tag">
                            <i class="fas fa-gift text-[10px]"></i>
                            Free Trial Available
                        </span>
                    </div>
                    
                    <h1 class="text-3xl sm:text-4xl font-bold mb-3 leading-tight text-dark">
                        Join <span class="gradient-text">10,000+</span><br>
                        Creators Growing<br>
                        With Instapadi
                    </h1>
                    
                    <p class="text-sub mb-6 max-w-md">
                        Create your account in seconds and unlock powerful social media growth tools trusted by influencers and brands worldwide.
                    </p>

                    <div class="space-y-2">
                        <div class="benefit-item">
                            <div class="benefit-icon bg-green-100 text-green-600">
                                <i class="fas fa-check"></i>
                            </div>
                            <div>
                                <div class="text-xs font-bold text-dark">No Credit Card Required</div>
                                <div class="text-[11px] text-gray-500">Start with free credits to test our services</div>
                            </div>
                        </div>
                        
                        <div class="benefit-item">
                            <div class="benefit-icon bg-purple-100 text-brand-purple">
                                <i class="fas fa-bolt"></i>
                            </div>
                            <div>
                                <div class="text-xs font-bold text-dark">Instant Account Activation</div>
                                <div class="text-[11px] text-gray-500">Start growing immediately after signup</div>
                            </div>
                        </div>
                        
                        <div class="benefit-item">
                            <div class="benefit-icon bg-orange-100 text-cta-orange">
                                <i class="fas fa-shield-alt"></i>
                            </div>
                            <div>
                                <div class="text-xs font-bold text-dark">Secure & Encrypted</div>
                                <div class="text-[11px] text-gray-500">Your data is protected with bank-level security</div>
                            </div>
                        </div>
                        
                        <div class="benefit-item">
                            <div class="benefit-icon bg-blue-100 text-blue-600">
                                <i class="fas fa-headset"></i>
                            </div>
                            <div>
                                <div class="text-xs font-bold text-dark">24/7 Priority Support</div>
                                <div class="text-[11px] text-gray-500">Get help anytime via chat or WhatsApp</div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 flex items-center gap-4">
                        <div class="flex -space-x-2">
                            <div class="w-8 h-8 rounded-full bg-gradient-to-br from-pink-500 to-purple-600 flex items-center justify-center text-white text-[10px] font-bold border-2 border-white">SK</div>
                            <div class="w-8 h-8 rounded-full bg-gradient-to-br from-orange-500 to-red-600 flex items-center justify-center text-white text-[10px] font-bold border-2 border-white">MT</div>
                            <div class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-500 to-cyan-600 flex items-center justify-center text-white text-[10px] font-bold border-2 border-white">EL</div>
                            <div class="w-8 h-8 rounded-full bg-gradient-to-br from-green-500 to-emerald-600 flex items-center justify-center text-white text-[10px] font-bold border-2 border-white">+9k</div>
                        </div>
                        <div class="text-xs text-gray-500">
                            <span class="font-bold text-dark">Trusted by creators</span><br>
                            <span class="text-[10px]">Join the community today</span>
                        </div>
                    </div>
                </div>

                <!-- Right Side - Form -->
                <div class="scroll-reveal stagger-1">
                    <div class="glass-card rounded-2xl p-6 md:p-8 max-w-md mx-auto lg:mx-0 lg:ml-auto">
                        <div class="text-center mb-6">
                            <div class="micro-label mb-1">Create Account</div>
                            <h2 class="text-xl font-bold text-dark">Get Started Free</h2>
                            <p class="text-xs text-gray-500 mt-1">No credit card required</p>
                        </div>

                        <!-- Social Sign Up -->
                        <div class="grid grid-cols-2 gap-2 mb-4">
                            <button class="social-btn">
                                <i class="fab fa-google text-red-500"></i>
                                Google
                            </button>
                            <button class="social-btn">
                                <i class="fab fa-apple text-gray-800"></i>
                                Apple
                            </button>
                        </div>

                        <div class="divider mb-4">or continue with email</div>

                        <!-- Form -->
                        <form class="space-y-3" onsubmit="handleSignup(event)">
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="form-label">First Name</label>
                                    <input type="text" class="form-input" placeholder="John" required>
                                </div>
                                <div>
                                    <label class="form-label">Last Name</label>
                                    <input type="text" class="form-input" placeholder="Doe" required>
                                </div>
                            </div>

                            <div>
                                <label class="form-label">Email Address</label>
                                <div class="relative">
                                    <i class="fas fa-envelope absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 text-xs"></i>
                                    <input type="email" class="form-input pl-9" placeholder="you@example.com" required>
                                </div>
                            </div>

                            <div>
                                <label class="form-label">Username</label>
                                <div class="relative">
                                    <i class="fas fa-at absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 text-xs"></i>
                                    <input type="text" class="form-input pl-9" placeholder="johndoe" required>
                                </div>
                            </div>

                            <div>
                                <label class="form-label">Password</label>
                                <div class="relative">
                                    <i class="fas fa-lock absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 text-xs"></i>
                                    <input type="password" class="form-input pl-9" placeholder="••••••••" id="password" required>
                                    <button type="button" class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-brand-purple transition-colors" onclick="togglePassword()">
                                        <i class="fas fa-eye text-xs" id="toggleIcon"></i>
                                    </button>
                                </div>
                                <div class="mt-1.5 flex gap-1">
                                    <div class="h-1 flex-1 rounded-full bg-gray-200" id="strength-1"></div>
                                    <div class="h-1 flex-1 rounded-full bg-gray-200" id="strength-2"></div>
                                    <div class="h-1 flex-1 rounded-full bg-gray-200" id="strength-3"></div>
                                    <div class="h-1 flex-1 rounded-full bg-gray-200" id="strength-4"></div>
                                </div>
                                <p class="text-[10px] text-gray-500 mt-1" id="password-hint">Use 8+ characters with mix of letters, numbers & symbols</p>
                            </div>

                            <div>
                                <label class="form-label">Confirm Password</label>
                                <div class="relative">
                                    <i class="fas fa-lock absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 text-xs"></i>
                                    <input type="password" class="form-input pl-9" placeholder="••••••••" id="confirmPassword" required>
                                </div>
                            </div>

                            <div class="checkbox-wrapper pt-1">
                                <input type="checkbox" id="terms" required>
                                <label for="terms">
                                    I agree to the <a href="terms.html">Terms of Service</a> and <a href="privacy.html">Privacy Policy</a>. I also agree to receive marketing emails.
                                </label>
                            </div>

                            <button type="submit" class="btn-primary w-full py-3 text-sm mt-2 group">
                                Create Free Account
                                <i class="fas fa-arrow-right ml-1 group-hover:translate-x-1 transition-transform duration-300"></i>
                            </button>
                        </form>

                        <div class="mt-4 text-center">
                            <p class="text-xs text-gray-500">
                                Already have an account? 
                                <a href="/login" class="text-brand-purple font-semibold hover:underline">Sign In</a>
                            </p>
                        </div>

                        <div class="mt-4 pt-4 border-t border-purple-100">
                            <div class="flex items-center justify-center gap-4 text-[10px] text-gray-400">
                                <span class="flex items-center gap-1"><i class="fas fa-lock text-green-500"></i> SSL Secured</span>
                                <span class="flex items-center gap-1"><i class="fas fa-shield-alt text-brand-purple"></i> GDPR Ready</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="border-t border-purple-100 pt-6 pb-4 bg-white">
        <div class="max-w-6xl mx-auto px-3 sm:px-4 lg:px-6">
            <div class="flex flex-col md:flex-row justify-between items-center gap-3">
                <div class="flex items-center gap-1.5">
                    <div class="w-6 h-6 rounded bg-gradient-to-br from-brand-purple to-brand-light flex items-center justify-center">
                        <i class="fas fa-rocket text-white text-[10px]"></i>
                    </div>
                    <span class="font-bold text-sm text-dark">INSTAPAD<span class="text-brand-purple">I</span></span>
                </div>
                
                <div class="flex items-center gap-4 text-[11px] text-gray-500">
                    <a href="/privacy" class="hover:text-brand-purple transition-colors">Privacy</a>
                    <a href="/terms" class="hover:text-brand-purple transition-colors">Terms</a>
                    <a href="/contact" class="hover:text-brand-purple transition-colors">Support</a>
                </div>

                <p class="text-[10px] text-gray-400">© 2025 Instapadi. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // Navbar Background
        window.addEventListener('scroll', () => {
            const nav = document.getElementById('navbar');
            if (window.scrollY > 10) {
                nav.classList.add('bg-white/95', 'shadow-sm');
            } else {
                nav.classList.remove('bg-white/95', 'shadow-sm');
            }
        });

        // Scroll Reveal
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('active');
                }
            });
        }, observerOptions);

        document.querySelectorAll('.scroll-reveal').forEach(el => observer.observe(el));

        // Password Toggle
        function togglePassword() {
            const password = document.getElementById('password');
            const toggleIcon = document.getElementById('toggleIcon');
            
            if (password.type === 'password') {
                password.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                password.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }

        // Password Strength Indicator
        document.getElementById('password').addEventListener('input', function(e) {
            const password = e.target.value;
            const strengthBars = [
                document.getElementById('strength-1'),
                document.getElementById('strength-2'),
                document.getElementById('strength-3'),
                document.getElementById('strength-4')
            ];
            
            let strength = 0;
            if (password.length >= 8) strength++;
            if (password.match(/[a-z]/) && password.match(/[A-Z]/)) strength++;
            if (password.match(/\d/)) strength++;
            if (password.match(/[^a-zA-Z\d]/)) strength++;

            const colors = ['bg-red-500', 'bg-orange-500', 'bg-yellow-500', 'bg-green-500'];
            
            strengthBars.forEach((bar, index) => {
                if (index < strength) {
                    bar.className = `h-1 flex-1 rounded-full ${colors[strength - 1]}`;
                } else {
                    bar.className = 'h-1 flex-1 rounded-full bg-gray-200';
                }
            });
        });

        // Form Submission
        function handleSignup(e) {
            e.preventDefault();
            
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirmPassword').value;
            
            if (password !== confirmPassword) {
                alert('Passwords do not match!');
                return;
            }
            
            if (password.length < 8) {
                alert('Password must be at least 8 characters long!');
                return;
            }
            
            // Simulate signup success
            const btn = e.target.querySelector('button[type="submit"]');
            const originalText = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Creating Account...';
            btn.disabled = true;
            
            setTimeout(() => {
                btn.innerHTML = '<i class="fas fa-check"></i> Account Created!';
                btn.classList.remove('btn-primary');
                btn.classList.add('bg-green-500', 'text-white');
                
                setTimeout(() => {
                    window.location.href = 'dashboard.html'; // Redirect to dashboard
                }, 1000);
            }, 1500);
        }

        // Add hover effects to buttons
        document.querySelectorAll('button').forEach(button => {
            button.addEventListener('mouseenter', function(e) {
                if (!this.disabled) {
                    this.style.transform = 'translateY(-2px)';
                }
            });
            button.addEventListener('mouseleave', function(e) {
                this.style.transform = 'translateY(0)';
            });
        });
    </script>
</body>
</html><?php /**PATH /home/aujcshxx/instapadi.digitalonlineproducts.com/resources/views/auth/register.blade.php ENDPATH**/ ?>