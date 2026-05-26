<!-- contact.html -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Instapadi</title>
    <meta name="description" content="Get in touch with Instapadi support. 24/7 customer service for all your social media marketing needs.">
    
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
        
        .icon-box-lg {
            width: 3rem;
            height: 3rem;
            border-radius: 0.75rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.125rem;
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
        
        @keyframes float {
            0%, 100% { transform: translate(0, 0) scale(1); }
            33% { transform: translate(30px, -30px) scale(1.05); }
            66% { transform: translate(-20px, 20px) scale(0.95); }
        }
        
        .contact-card {
            background: white;
            border: 1px solid rgba(139, 45, 197, 0.08);
            border-radius: 0.75rem;
            padding: 1.25rem;
            transition: all 0.3s ease;
        }
        
        .contact-card:hover {
            border-color: rgba(139, 45, 197, 0.2);
            box-shadow: 0 8px 24px rgba(139, 45, 197, 0.08);
        }
        
        .input-field {
            width: 100%;
            padding: 0.625rem 0.875rem;
            border: 1px solid rgba(139, 45, 197, 0.15);
            border-radius: 0.5rem;
            font-size: 0.8rem;
            transition: all 0.3s ease;
            background: white;
        }
        
        .input-field:focus {
            outline: none;
            border-color: #8B2DC5;
            box-shadow: 0 0 0 3px rgba(139, 45, 197, 0.1);
        }
        
        .input-field::placeholder {
            color: #9CA3AF;
        }
        
        .form-label {
            display: block;
            font-size: 0.7rem;
            font-weight: 600;
            color: #374151;
            margin-bottom: 0.375rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        
        .status-online {
            width: 0.5rem;
            height: 0.5rem;
            background: #10B981;
            border-radius: 50%;
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }
        
        .chat-bubble {
            background: white;
            border: 1px solid rgba(139, 45, 197, 0.1);
            border-radius: 1rem;
            padding: 0.75rem 1rem;
            font-size: 0.8rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            position: relative;
        }
        
        .chat-bubble::before {
            content: '';
            position: absolute;
            bottom: -6px;
            left: 20px;
            width: 12px;
            height: 12px;
            background: white;
            border-bottom: 1px solid rgba(139, 45, 197, 0.1);
            border-right: 1px solid rgba(139, 45, 197, 0.1);
            transform: rotate(45deg);
        }
        
        .stagger-1 { transition-delay: 0.1s; }
        .stagger-2 { transition-delay: 0.2s; }
        .stagger-3 { transition-delay: 0.3s; }
        
        .social-btn {
            width: 2.5rem;
            height: 2.5rem;
            border-radius: 0.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            font-size: 1rem;
        }
        
        .social-btn:hover {
            transform: translateY(-2px);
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
                </a>
                
                <div class="hidden md:flex items-center gap-1">
                    <a href="/" class="nav-link">Home</a>
                    <a href="/#services" class="nav-link">Services</a>
                    <a href="/#how-it-works" class="nav-link">Process</a>
                    <a href="/contact" class="nav-link text-brand-purple bg-purple-50">Contact</a>
                </div>

                <div class="flex items-center gap-2">
                    <a href="/login" class="text-xs text-gray-600 hover:text-brand-purple hidden sm:block px-3 py-1.5 rounded-lg hover:bg-purple-50 transition-all duration-300">Sign In</a>
                    <a href="/register" class="btn-primary flex items-center gap-1.5 group">
                        Get Started 
                        <i class="fas fa-arrow-right text-xs group-hover:translate-x-1 transition-transform duration-300"></i>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero -->
    <section class="hero-bg relative pt-24 pb-10">
        <div class="relative z-10 max-w-6xl mx-auto px-3 sm:px-4 lg:px-6">
            <div class="text-center max-w-2xl mx-auto scroll-reveal">
                <div class="tag mb-3 mx-auto w-fit">
                    <i class="fas fa-headset text-[10px]"></i>
                    24/7 Support
                </div>
                <h1 class="text-3xl sm:text-4xl font-bold mb-3 leading-tight text-dark">
                    Get in <span class="gradient-text">Touch</span>
                </h1>
                <p class="text-sub mb-6">
                    Have questions? Our support team is here to help you 24/7. Reach out through any channel below for instant assistance.
                </p>
                <div class="flex flex-wrap gap-2 justify-center">
                    <a href="#contact-form" class="btn-primary">Send Message</a>
                    <a href="#live-chat" class="btn-secondary">Live Chat</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Quick Contact Cards -->
    <section class="py-6 bg-white border-y border-purple-100">
        <div class="max-w-6xl mx-auto px-3 sm:px-4 lg:px-6">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3 scroll-reveal">
                <div class="glass-card rounded-lg p-4 text-center compact-card cursor-pointer group">
                    <div class="icon-box bg-purple-100 text-brand-purple mx-auto mb-2 group-hover:scale-110 transition-transform">
                        <i class="fas fa-envelope text-xs"></i>
                    </div>
                    <div class="text-xs font-bold text-dark mb-0.5">Email Us</div>
                    <div class="text-[10px] text-gray-500">support@instapadi.com</div>
                </div>
                
                <div class="glass-card rounded-lg p-4 text-center compact-card cursor-pointer group">
                    <div class="icon-box bg-green-100 text-green-600 mx-auto mb-2 group-hover:scale-110 transition-transform">
                        <i class="fab fa-whatsapp text-xs"></i>
                    </div>
                    <div class="text-xs font-bold text-dark mb-0.5">WhatsApp</div>
                    <div class="text-[10px] text-gray-500">+1 (555) 123-4567</div>
                </div>
                
                <div class="glass-card rounded-lg p-4 text-center compact-card cursor-pointer group">
                    <div class="icon-box bg-blue-100 text-blue-600 mx-auto mb-2 group-hover:scale-110 transition-transform">
                        <i class="fab fa-telegram text-xs"></i>
                    </div>
                    <div class="text-xs font-bold text-dark mb-0.5">Telegram</div>
                    <div class="text-[10px] text-gray-500">@instapadi_support</div>
                </div>
                
                <div class="glass-card rounded-lg p-4 text-center compact-card cursor-pointer group">
                    <div class="icon-box bg-orange-100 text-cta-orange mx-auto mb-2 group-hover:scale-110 transition-transform">
                        <i class="fas fa-clock text-xs"></i>
                    </div>
                    <div class="text-xs font-bold text-dark mb-0.5">Response Time</div>
                    <div class="text-[10px] text-gray-500">&lt; 15 minutes</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Form & Info -->
    <section id="contact-form" class="py-10 bg-white">
        <div class="max-w-6xl mx-auto px-3 sm:px-4 lg:px-6">
            <div class="grid lg:grid-cols-5 gap-6">
                <!-- Form -->
                <div class="lg:col-span-3 scroll-reveal">
                    <div class="contact-card">
                        <div class="flex items-center gap-2 mb-4">
                            <div class="icon-box bg-purple-100 text-brand-purple">
                                <i class="fas fa-paper-plane text-xs"></i>
                            </div>
                            <div>
                                <h3 class="text-sm font-bold text-dark">Send us a Message</h3>
                                <p class="text-[10px] text-gray-500">We'll get back to you within 24 hours</p>
                            </div>
                        </div>

                        <form class="space-y-4">
                            <div class="grid md:grid-cols-2 gap-4">
                                <div>
                                    <label class="form-label">Your Name</label>
                                    <input type="text" class="input-field" placeholder="John Doe" required>
                                </div>
                                <div>
                                    <label class="form-label">Email Address</label>
                                    <input type="email" class="input-field" placeholder="john@example.com" required>
                                </div>
                            </div>

                            <div class="grid md:grid-cols-2 gap-4">
                                <div>
                                    <label class="form-label">Order ID (Optional)</label>
                                    <input type="text" class="input-field" placeholder="#ORD-12345">
                                </div>
                                <div>
                                    <label class="form-label">Subject</label>
                                    <select class="input-field cursor-pointer">
                                        <option>General Inquiry</option>
                                        <option>Order Issue</option>
                                        <option>Refund Request</option>
                                        <option>Technical Support</option>
                                        <option>Partnership</option>
                                        <option>Other</option>
                                    </select>
                                </div>
                            </div>

                            <div>
                                <label class="form-label">Message</label>
                                <textarea class="input-field" rows="4" placeholder="Describe your issue or question in detail..." required></textarea>
                            </div>

                            <div class="flex items-center gap-2 p-3 bg-purple-50 rounded-lg">
                                <input type="checkbox" id="priority" class="w-4 h-4 rounded border-purple-300 text-brand-purple focus:ring-brand-purple">
                                <label for="priority" class="text-[11px] text-gray-600 cursor-pointer">
                                    This is urgent - I need a response within 2 hours
                                </label>
                            </div>

                            <button type="submit" class="btn-primary w-full py-3 flex items-center justify-center gap-2">
                                <i class="fas fa-paper-plane text-xs"></i>
                                Send Message
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Side Info -->
                <div class="lg:col-span-2 space-y-4">
                    <!-- Live Chat Card -->
                    <div id="live-chat" class="contact-card scroll-reveal stagger-1 bg-gradient-to-br from-purple-50 to-white border-purple-200">
                        <div class="flex items-center gap-2 mb-3">
                            <div class="relative">
                                <div class="icon-box-lg bg-brand-purple text-white">
                                    <i class="fas fa-comments"></i>
                                </div>
                                <div class="absolute -bottom-0.5 -right-0.5 w-3 h-3 bg-green-500 border-2 border-white rounded-full"></div>
                            </div>
                            <div>
                                <h3 class="text-sm font-bold text-dark">Live Chat</h3>
                                <div class="flex items-center gap-1.5">
                                    <div class="status-online"></div>
                                    <span class="text-[10px] text-green-600 font-medium">Online Now</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="chat-bubble mb-3 text-gray-600">
                            Hi there! 👋 How can we help you grow your social media today?
                        </div>
                        
                        <button class="btn-primary w-full flex items-center justify-center gap-2">
                            <i class="fas fa-comment-dots text-xs"></i>
                            Start Chat
                        </button>
                    </div>

                    <!-- Office Hours -->
                    <div class="contact-card scroll-reveal stagger-2">
                        <div class="flex items-center gap-2 mb-3">
                            <div class="icon-box bg-orange-100 text-cta-orange">
                                <i class="fas fa-clock text-xs"></i>
                            </div>
                            <h3 class="text-sm font-bold text-dark">Support Hours</h3>
                        </div>
                        
                        <div class="space-y-2 text-[11px]">
                            <div class="flex justify-between items-center py-1.5 border-b border-gray-100">
                                <span class="text-gray-600">Monday - Friday</span>
                                <span class="font-semibold text-dark">24 Hours</span>
                            </div>
                            <div class="flex justify-between items-center py-1.5 border-b border-gray-100">
                                <span class="text-gray-600">Saturday</span>
                                <span class="font-semibold text-dark">24 Hours</span>
                            </div>
                            <div class="flex justify-between items-center py-1.5">
                                <span class="text-gray-600">Sunday</span>
                                <span class="font-semibold text-dark">24 Hours</span>
                            </div>
                        </div>
                        
                        <div class="mt-3 p-2 bg-green-50 rounded-lg text-[10px] text-green-700 flex items-center gap-2">
                            <i class="fas fa-check-circle"></i>
                            All timezones supported
                        </div>
                    </div>

                    <!-- Quick Links -->
                    <div class="contact-card scroll-reveal stagger-3">
                        <div class="flex items-center gap-2 mb-3">
                            <div class="icon-box bg-blue-100 text-blue-600">
                                <i class="fas fa-link text-xs"></i>
                            </div>
                            <h3 class="text-sm font-bold text-dark">Quick Links</h3>
                        </div>
                        
                        <div class="space-y-2">
                            <a href="/refund" class="flex items-center justify-between p-2 hover:bg-purple-50 rounded-lg transition-colors group">
                                <span class="text-[11px] text-gray-600 group-hover:text-brand-purple">Refund Policy</span>
                                <i class="fas fa-chevron-right text-[10px] text-gray-400 group-hover:text-brand-purple"></i>
                            </a>
                            <a href="#" class="flex items-center justify-between p-2 hover:bg-purple-50 rounded-lg transition-colors group">
                                <span class="text-[11px] text-gray-600 group-hover:text-brand-purple">Track Order</span>
                                <i class="fas fa-chevron-right text-[10px] text-gray-400 group-hover:text-brand-purple"></i>
                            </a>
                            <a href="#" class="flex items-center justify-between p-2 hover:bg-purple-50 rounded-lg transition-colors group">
                                <span class="text-[11px] text-gray-600 group-hover:text-brand-purple">FAQ Center</span>
                                <i class="fas fa-chevron-right text-[10px] text-gray-400 group-hover:text-brand-purple"></i>
                            </a>
                            <a href="#" class="flex items-center justify-between p-2 hover:bg-purple-50 rounded-lg transition-colors group">
                                <span class="text-[11px] text-gray-600 group-hover:text-brand-purple">API Documentation</span>
                                <i class="fas fa-chevron-right text-[10px] text-gray-400 group-hover:text-brand-purple"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Social Connect -->
    <section class="py-10 bg-purple-50/30 border-y border-purple-100">
        <div class="max-w-6xl mx-auto px-3 sm:px-4 lg:px-6">
            <div class="text-center mb-6 scroll-reveal">
                <div class="micro-label mb-2">Follow Us</div>
                <h2 class="section-title mb-2">Stay Connected</h2>
                <p class="text-[11px] text-gray-500">Follow us for updates, tips, and exclusive offers</p>
            </div>

            <div class="flex justify-center gap-3 scroll-reveal">
                <a href="#" class="social-btn bg-blue-600 text-white hover:bg-blue-700 shadow-lg shadow-blue-200">
                    <i class="fab fa-facebook-f"></i>
                </a>
                <a href="#" class="social-btn bg-sky-500 text-white hover:bg-sky-600 shadow-lg shadow-sky-200">
                    <i class="fab fa-twitter"></i>
                </a>
                <a href="#" class="social-btn bg-pink-600 text-white hover:bg-pink-700 shadow-lg shadow-pink-200">
                    <i class="fab fa-instagram"></i>
                </a>
                <a href="#" class="social-btn bg-red-600 text-white hover:bg-red-700 shadow-lg shadow-red-200">
                    <i class="fab fa-youtube"></i>
                </a>
                <a href="#" class="social-btn bg-slate-800 text-white hover:bg-slate-900 shadow-lg shadow-slate-200">
                    <i class="fab fa-tiktok"></i>
                </a>
                <a href="#" class="social-btn bg-blue-700 text-white hover:bg-blue-800 shadow-lg shadow-blue-200">
                    <i class="fab fa-linkedin-in"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- Map Section -->
    <section class="py-10 bg-white">
        <div class="max-w-6xl mx-auto px-3 sm:px-4 lg:px-6">
            <div class="grid md:grid-cols-3 gap-4 scroll-reveal">
                <div class="md:col-span-2 contact-card p-0 overflow-hidden">
                    <div class="bg-gray-100 h-64 w-full flex items-center justify-center relative group cursor-pointer">
                        <div class="absolute inset-0 bg-gradient-to-br from-purple-100 to-blue-50 opacity-50"></div>
                        <div class="relative z-10 text-center">
                            <div class="icon-box-lg bg-brand-purple text-white mx-auto mb-2 shadow-lg shadow-purple-200">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <p class="text-xs font-semibold text-dark">Global Operations</p>
                            <p class="text-[10px] text-gray-500">Serving clients worldwide</p>
                        </div>
                        <!-- Simulated Map Overlay -->
                        <div class="absolute inset-0 opacity-20" style="background-image: radial-gradient(circle at 20% 50%, rgba(139, 45, 197, 0.3) 0%, transparent 50%), radial-gradient(circle at 80% 80%, rgba(249, 115, 22, 0.3) 0%, transparent 50%), radial-gradient(circle at 40% 20%, rgba(139, 45, 197, 0.2) 0%, transparent 50%);"></div>
                    </div>
                </div>

                <div class="space-y-3">
                    <div class="contact-card h-full flex flex-col justify-center">
                        <div class="icon-box bg-purple-100 text-brand-purple mb-2">
                            <i class="fas fa-globe text-xs"></i>
                        </div>
                        <h4 class="text-sm font-bold text-dark mb-1">Global Reach</h4>
                        <p class="text-[11px] text-gray-600 mb-3">Serving customers in 150+ countries with localized support.</p>
                        
                        <div class="space-y-2">
                            <div class="flex items-center gap-2 text-[11px] text-gray-600">
                                <i class="fas fa-check text-green-500 text-[10px]"></i>
                                <span>Multi-language support</span>
                            </div>
                            <div class="flex items-center gap-2 text-[11px] text-gray-600">
                                <i class="fas fa-check text-green-500 text-[10px]"></i>
                                <span>Local payment methods</span>
                            </div>
                            <div class="flex items-center gap-2 text-[11px] text-gray-600">
                                <i class="fas fa-check text-green-500 text-[10px]"></i>
                                <span>Regional service optimization</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Preview -->
    <section class="py-10 bg-purple-50/30 border-y border-purple-100">
        <div class="max-w-6xl mx-auto px-3 sm:px-4 lg:px-6">
            <div class="flex items-end justify-between mb-6 scroll-reveal">
                <div>
                    <div class="micro-label mb-1">FAQ</div>
                    <h2 class="section-title">Common Questions</h2>
                </div>
                <a href="#" class="text-[11px] text-brand-purple font-semibold hover:underline">View All FAQs</a>
            </div>

            <div class="grid md:grid-cols-2 gap-3">
                <div class="contact-card scroll-reveal cursor-pointer hover:border-brand-purple/30">
                    <div class="flex items-start gap-3">
                        <div class="icon-box bg-purple-100 text-brand-purple shrink-0">
                            <i class="fas fa-question text-xs"></i>
                        </div>
                        <div>
                            <h4 class="text-sm font-bold text-dark mb-1">How do I track my order?</h4>
                            <p class="text-[11px] text-gray-600">Log into your dashboard and navigate to the Orders section for real-time status updates.</p>
                        </div>
                    </div>
                </div>
                
                <div class="contact-card scroll-reveal stagger-1 cursor-pointer hover:border-brand-purple/30">
                    <div class="flex items-start gap-3">
                        <div class="icon-box bg-orange-100 text-cta-orange shrink-0">
                            <i class="fas fa-bolt text-xs"></i>
                        </div>
                        <div>
                            <h4 class="text-sm font-bold text-dark mb-1">Why is my order delayed?</h4>
                            <p class="text-[11px] text-gray-600">High demand or platform updates may cause delays. Check your email for updates or contact support.</p>
                        </div>
                    </div>
                </div>
                
                <div class="contact-card scroll-reveal stagger-2 cursor-pointer hover:border-brand-purple/30">
                    <div class="flex items-start gap-3">
                        <div class="icon-box bg-green-100 text-green-600 shrink-0">
                            <i class="fas fa-shield-alt text-xs"></i>
                        </div>
                        <div>
                            <h4 class="text-sm font-bold text-dark mb-1">Is my account safe?</h4>
                            <p class="text-[11px] text-gray-600">Yes! We use secure methods that comply with platform guidelines. No password required.</p>
                        </div>
                    </div>
                </div>
                
                <div class="contact-card scroll-reveal stagger-3 cursor-pointer hover:border-brand-purple/30">
                    <div class="flex items-start gap-3">
                        <div class="icon-box bg-blue-100 text-blue-600 shrink-0">
                            <i class="fas fa-credit-card text-xs"></i>
                        </div>
                        <div>
                            <h4 class="text-sm font-bold text-dark mb-1">What payment methods do you accept?</h4>
                            <p class="text-[11px] text-gray-600">We accept cards, PayPal, crypto, and various local payment methods worldwide.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="py-10 relative bg-white">
        <div class="max-w-6xl mx-auto px-3 sm:px-4 lg:px-6">
            <div class="bg-gradient-to-r from-brand-purple to-brand-light rounded-xl p-6 md:p-8 flex flex-col md:flex-row items-center justify-between gap-4 relative overflow-hidden scroll-reveal text-white">
                <div class="relative z-10">
                    <h3 class="text-lg font-bold mb-1">Ready to grow?</h3>
                    <p class="text-xs text-purple-100">Join thousands of satisfied customers boosting their social presence.</p>
                </div>
                <div class="flex gap-2 shrink-0 relative z-10">
                    <a href="/register" class="bg-white text-brand-purple px-4 py-2 rounded-lg font-bold text-xs hover:bg-purple-50 transition-all">Create Account</a>
                    <a href="/#services" class="bg-white/20 text-white border border-white/30 px-4 py-2 rounded-lg font-bold text-xs hover:bg-white/30 transition-all">View Services</a>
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
                </div>
                
                <div>
                    <h4 class="text-xs font-bold mb-2 text-dark">Services</h4>
                    <ul class="space-y-1.5 text-[11px] text-gray-500">
                        <li><a href="/#services" class="hover:text-brand-purple transition-colors">Instagram</a></li>
                        <li><a href="/#services" class="hover:text-brand-purple transition-colors">TikTok</a></li>
                        <li><a href="/#services" class="hover:text-brand-purple transition-colors">YouTube</a></li>
                        <li><a href="/#services" class="hover:text-brand-purple transition-colors">Twitter/X</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-xs font-bold mb-2 text-dark">Support</h4>
                    <ul class="space-y-1.5 text-[11px] text-gray-500">
                        <li><a href="/contact" class="text-brand-purple font-medium">Contact</a></li>
                        <li><a href="#" class="hover:text-brand-purple transition-colors">Help Center</a></li>
                        <li><a href="/refund" class="hover:text-brand-purple transition-colors">Refund Policy</a></li>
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
        // Scroll Reveal
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) entry.target.classList.add('active');
            });
        }, { threshold: 0.1 });

        document.querySelectorAll('.scroll-reveal').forEach(el => observer.observe(el));

        // Form submission handler (prevent default for demo)
        document.querySelector('form').addEventListener('submit', function(e) {
            e.preventDefault();
            const btn = this.querySelector('button[type="submit"]');
            const originalText = btn.innerHTML;
            
            btn.innerHTML = '<i class="fas fa-spinner fa-spin text-xs"></i> Sending...';
            btn.disabled = true;
            
            setTimeout(() => {
                btn.innerHTML = '<i class="fas fa-check text-xs"></i> Message Sent!';
                btn.classList.remove('btn-primary');
                btn.classList.add('bg-green-500', 'text-white');
                
                setTimeout(() => {
                    btn.innerHTML = originalText;
                    btn.classList.add('btn-primary');
                    btn.classList.remove('bg-green-500', 'text-white');
                    btn.disabled = false;
                    this.reset();
                }, 2000);
            }, 1500);
        });
    </script>
</body>
</html><?php /**PATH /home/aujcshxx/instapadi.digitalonlineproducts.com/resources/views/contact.blade.php ENDPATH**/ ?>