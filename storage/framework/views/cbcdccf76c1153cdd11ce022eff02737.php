<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Privacy Policy - Instapadi</title>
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
            line-height: 1.6; 
            -webkit-text-size-adjust: 100%;
        }
        
        .glass {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(139, 45, 197, 0.1);
        }
        
        .glass-card {
            background: rgba(255, 255, 255, 0.98);
            border: 1px solid rgba(139, 45, 197, 0.08);
            box-shadow: 0 2px 8px rgba(139, 45, 197, 0.05);
        }
        
        .gradient-text {
            background: linear-gradient(135deg, #8B2DC5 0%, #A855F7 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .section-title { 
            font-size: 1.25rem; 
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
            padding: 0.625rem 1.25rem;
            font-size: 0.875rem;
            font-weight: 600;
            border-radius: 0.75rem;
            color: white;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(249, 115, 22, 0.3);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 44px;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(249, 115, 22, 0.4);
        }
        
        .btn-primary:active {
            transform: scale(0.98);
        }
        
        .btn-secondary {
            background: rgba(139, 45, 197, 0.1);
            color: #8B2DC5;
            padding: 0.625rem 1.25rem;
            font-size: 0.875rem;
            font-weight: 600;
            border-radius: 0.75rem;
            border: 1px solid rgba(139, 45, 197, 0.2);
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 44px;
        }
        
        .btn-secondary:hover {
            background: rgba(139, 45, 197, 0.2);
            transform: translateY(-1px);
        }
        
        .tag {
            display: inline-flex;
            align-items: center;
            gap: 0.375rem;
            padding: 0.375rem 0.75rem;
            background: rgba(139, 45, 197, 0.1);
            border: 1px solid rgba(139, 45, 197, 0.15);
            border-radius: 9999px;
            font-size: 0.75rem;
            color: #8B2DC5;
            font-weight: 600;
            white-space: nowrap;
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
        
        .floating {
            animation: floating 6s ease-in-out infinite;
        }
        
        @keyframes floating {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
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
            font-size: 0.875rem; 
            line-height: 1.7; 
        }
        
        .nav-link { 
            font-size: 0.875rem; 
            color: #64748B; 
            transition: all 0.3s ease; 
            padding: 0.5rem 0.75rem;
            border-radius: 0.5rem;
            display: block;
        }
        
        .nav-link:hover { 
            color: #8B2DC5;
            background: rgba(139, 45, 197, 0.05);
        }
        
        /* Mobile Navigation */
        .mobile-menu {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: white;
            z-index: 100;
            transform: translateX(-100%);
            transition: transform 0.3s ease;
            overflow-y: auto;
        }
        
        .mobile-menu.active {
            transform: translateX(0);
        }
        
        /* Content Styles */
        .content-section {
            scroll-margin-top: 5rem;
        }
        
        .content-section h2 {
            font-size: 1.125rem;
            font-weight: 700;
            color: #1E1B4B;
            margin-bottom: 0.875rem;
            margin-top: 1.5rem;
            line-height: 1.3;
        }
        
        .content-section h3 {
            font-size: 1rem;
            font-weight: 600;
            color: #1E1B4B;
            margin-bottom: 0.75rem;
            margin-top: 1.25rem;
            line-height: 1.4;
        }
        
        .content-section p {
            font-size: 0.875rem;
            color: #64748B;
            margin-bottom: 0.875rem;
            line-height: 1.7;
        }
        
        .content-section ul {
            list-style: disc;
            padding-left: 1.25rem;
            margin-bottom: 0.875rem;
        }
        
        .content-section ul li {
            font-size: 0.875rem;
            color: #64748B;
            margin-bottom: 0.5rem;
            line-height: 1.6;
        }
        
        .highlight-box {
            background: linear-gradient(135deg, rgba(139, 45, 197, 0.05) 0%, rgba(168, 85, 247, 0.05) 100%);
            border: 1px solid rgba(139, 45, 197, 0.15);
            border-radius: 0.875rem;
            padding: 1rem;
            margin: 1.25rem 0;
        }
        
        .info-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.375rem 0.75rem;
            background: rgba(139, 45, 197, 0.1);
            border-radius: 0.5rem;
            font-size: 0.75rem;
            color: #8B2DC5;
            font-weight: 600;
            margin-bottom: 0.75rem;
        }

        .last-updated {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            background: white;
            border: 1px solid rgba(139, 45, 197, 0.15);
            border-radius: 9999px;
            font-size: 0.75rem;
            color: #64748B;
            white-space: nowrap;
        }

        .data-type-card {
            background: white;
            border: 1px solid rgba(139, 45, 197, 0.08);
            border-radius: 0.875rem;
            padding: 1rem;
            transition: all 0.3s ease;
        }

        .data-type-card:hover {
            border-color: rgba(139, 45, 197, 0.2);
            box-shadow: 0 4px 12px rgba(139, 45, 197, 0.08);
        }

        .privacy-icon {
            width: 2.5rem;
            height: 2.5rem;
            border-radius: 0.625rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            flex-shrink: 0;
        }

        /* Mobile TOC */
        .mobile-toc {
            position: sticky;
            top: 4rem;
            z-index: 20;
            background: rgba(250, 245, 255, 0.95);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid rgba(139, 45, 197, 0.1);
        }

        .mobile-toc-scroll {
            display: flex;
            gap: 0.5rem;
            overflow-x: auto;
            padding: 0.75rem 1rem;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: none;
        }

        .mobile-toc-scroll::-webkit-scrollbar {
            display: none;
        }

        .mobile-toc-item {
            white-space: nowrap;
            padding: 0.5rem 1rem;
            background: white;
            border: 1px solid rgba(139, 45, 197, 0.15);
            border-radius: 9999px;
            font-size: 0.75rem;
            color: #64748B;
            font-weight: 500;
            transition: all 0.2s ease;
            flex-shrink: 0;
        }

        .mobile-toc-item.active {
            background: #8B2DC5;
            color: white;
            border-color: #8B2DC5;
        }

        /* Ensure proper viewport on mobile */
        @media screen and (max-width: 768px) {
            html, body {
                overflow-x: hidden;
                width: 100%;
            }
            
            .hero-bg {
                min-height: auto;
            }
        }

        /* Touch-friendly improvements */
        @media (hover: none) {
            .btn-primary:hover, .btn-secondary:hover {
                transform: none;
            }
            
            .btn-primary:active, .btn-secondary:active {
                transform: scale(0.98);
            }
        }
    </style>
<base target="_blank">
</head>
<body class="antialiased">

    <!-- Navigation -->
    <nav class="fixed w-full z-50 glass border-b border-purple-100 top-0">
        <div class="max-w-6xl mx-auto px-4 sm:px-4 lg:px-6">
            <div class="flex justify-between items-center h-14">
                <a href="/" class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-brand-purple to-brand-light flex items-center justify-center shadow-lg shadow-purple-200">
                        <i class="fas fa-rocket text-white text-sm"></i>
                    </div>
                    <span class="font-bold text-base sm:text-lg tracking-tight text-dark">INSTAPAD<span class="text-brand-purple">I</span></span>
                </a>
                
                <!-- Desktop Nav -->
                <div class="hidden md:flex items-center gap-1">
                    <a href="/#services" class="nav-link">Services</a>
                    <a href="/#why-us" class="nav-link">Why Us</a>
                    <a href="/#how-it-works" class="nav-link">Process</a>
                    <a href="/#testimonials" class="nav-link">Reviews</a>
                </div>

                <div class="flex items-center gap-2">
                    <a href="/login" class="hidden sm:block text-sm text-gray-600 hover:text-brand-purple px-3 py-2 rounded-lg hover:bg-purple-50 transition-all">Sign In</a>
                    <a href="/register" class="btn-primary text-sm py-2 px-4">
                        Get Started 
                    </a>
                    <!-- Mobile Menu Button -->
                    <button class="md:hidden p-2 text-brand-purple hover:bg-purple-50 rounded-lg" onclick="toggleMobileMenu()">
                        <i class="fas fa-bars text-lg"></i>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Mobile Menu -->
    <div class="mobile-menu" id="mobileMenu">
        <div class="p-4 border-b border-purple-100 flex items-center justify-between">
            <span class="font-bold text-lg">Menu</span>
            <button onclick="toggleMobileMenu()" class="p-2 text-gray-500 hover:text-brand-purple">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        <div class="p-4 space-y-2">
            <a href="/#services" class="nav-link block" onclick="toggleMobileMenu()">Services</a>
            <a href="/#why-us" class="nav-link block" onclick="toggleMobileMenu()">Why Us</a>
            <a href="/#how-it-works" class="nav-link block" onclick="toggleMobileMenu()">Process</a>
            <a href="/#testimonials" class="nav-link block" onclick="toggleMobileMenu()">Reviews</a>
            <div class="border-t border-purple-100 pt-4 mt-4">
                <a href="/login" class="nav-link block">Sign In</a>
                <a href="/register" class="btn-primary w-full mt-2">Get Started</a>
            </div>
        </div>
    </div>

    <!-- Hero Section -->
    <section class="hero-bg relative pt-20 sm:pt-24 pb-8 sm:pb-12">
        <div class="relative z-10 max-w-6xl mx-auto px-4 sm:px-4 lg:px-6">
            <div class="max-w-3xl scroll-reveal">
                <div class="flex flex-wrap items-center gap-2 sm:gap-3 mb-4 floating">
                    <span class="tag">
                        <i class="fas fa-shield-alt text-[10px]"></i>
                        Your Privacy Matters
                    </span>
                    <span class="last-updated">
                        <i class="fas fa-calendar-alt text-brand-purple text-xs"></i>
                        Last Updated: March 6, 2025
                    </span>
                </div>
                
                <h1 class="text-2xl sm:text-3xl lg:text-4xl font-bold mb-3 leading-tight text-dark">
                    Privacy <span class="gradient-text">Policy</span>
                </h1>
                
                <p class="text-sub max-w-2xl">
                    At Instapadi, we take your privacy seriously. This policy explains how we collect, use, store, and protect your personal information when you use our social media growth services.
                </p>

                <div class="mt-4 sm:mt-6 flex flex-wrap gap-2">
                    <a href="#collection" class="btn-secondary text-xs sm:text-sm py-2 px-3">
                        Data Collection
                    </a>
                    <a href="#usage" class="btn-secondary text-xs sm:text-sm py-2 px-3">
                        How We Use Data
                    </a>
                    <a href="#security" class="btn-secondary text-xs sm:text-sm py-2 px-3">
                        Security
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Mobile Table of Contents -->
    <div class="mobile-toc md:hidden">
        <div class="mobile-toc-scroll" id="mobileToc">
            <button class="mobile-toc-item active" onclick="scrollToSection('introduction')">Intro</button>
            <button class="mobile-toc-item" onclick="scrollToSection('collection')">Collection</button>
            <button class="mobile-toc-item" onclick="scrollToSection('usage')">Usage</button>
            <button class="mobile-toc-item" onclick="scrollToSection('sharing')">Sharing</button>
            <button class="mobile-toc-item" onclick="scrollToSection('security')">Security</button>
            <button class="mobile-toc-item" onclick="scrollToSection('rights')">Your Rights</button>
            <button class="mobile-toc-item" onclick="scrollToSection('contact')">Contact</button>
        </div>
    </div>

    <!-- Main Content -->
    <section class="py-8 sm:py-12 relative bg-white">
        <div class="max-w-6xl mx-auto px-4 sm:px-4 lg:px-6">
            <div class="grid lg:grid-cols-4 gap-6 lg:gap-8">
                
                <!-- Desktop Table of Contents Sidebar -->
                <div class="hidden lg:block">
                    <div class="sticky top-20 max-h-[calc(100vh-6rem)] overflow-y-auto glass-card rounded-xl p-4">
                        <div class="text-xs font-bold text-dark mb-3 uppercase tracking-wider">On This Page</div>
                        <nav class="space-y-1">
                            <a href="#introduction" class="block py-2 px-3 text-sm text-brand-purple font-medium bg-purple-50 rounded-lg">Introduction</a>
                            <a href="#collection" class="block py-2 px-3 text-sm text-gray-600 hover:text-brand-purple hover:bg-purple-50 rounded-lg transition-colors">Information We Collect</a>
                            <a href="#personal" class="block py-1.5 px-3 pl-6 text-xs text-gray-500 hover:text-brand-purple transition-colors">Personal Information</a>
                            <a href="#usage-data" class="block py-1.5 px-3 pl-6 text-xs text-gray-500 hover:text-brand-purple transition-colors">Usage Data</a>
                            <a href="#cookies" class="block py-1.5 px-3 pl-6 text-xs text-gray-500 hover:text-brand-purple transition-colors">Cookies</a>
                            <a href="#usage" class="block py-2 px-3 text-sm text-gray-600 hover:text-brand-purple hover:bg-purple-50 rounded-lg transition-colors">How We Use Information</a>
                            <a href="#sharing" class="block py-2 px-3 text-sm text-gray-600 hover:text-brand-purple hover:bg-purple-50 rounded-lg transition-colors">Information Sharing</a>
                            <a href="#security" class="block py-2 px-3 text-sm text-gray-600 hover:text-brand-purple hover:bg-purple-50 rounded-lg transition-colors">Data Security</a>
                            <a href="#rights" class="block py-2 px-3 text-sm text-gray-600 hover:text-brand-purple hover:bg-purple-50 rounded-lg transition-colors">Your Rights</a>
                            <a href="#contact" class="block py-2 px-3 text-sm text-gray-600 hover:text-brand-purple hover:bg-purple-50 rounded-lg transition-colors">Contact Us</a>
                        </nav>
                    </div>
                </div>

                <!-- Content -->
                <div class="lg:col-span-3 scroll-reveal">
                    <div class="prose prose-sm max-w-none">
                        
                        <!-- Section 1 -->
                        <div id="introduction" class="content-section">
                            <div class="info-badge">
                                <i class="fas fa-info-circle"></i>
                                Section 1
                            </div>
                            <h2>Introduction</h2>
                            <p>
                                Instapadi ("we," "our," or "us") is committed to protecting your privacy. This Privacy Policy explains how we collect, use, disclose, and safeguard your information when you visit our website instapadi.com and use our social media marketing services.
                            </p>
                            <p>
                                By accessing or using our Service, you consent to the practices described in this Privacy Policy. If you do not agree with our policies and practices, please do not use our Service.
                            </p>
                            <div class="highlight-box">
                                <p class="text-sm text-brand-purple font-semibold mb-2">
                                    <i class="fas fa-lightbulb mr-2"></i>
                                    Key Principle
                                </p>
                                <p class="text-sm text-gray-600 mb-0">
                                    We collect only the minimum information necessary to provide our services. We never sell your personal data to third parties for marketing purposes.
                                </p>
                            </div>
                        </div>

                        <!-- Section 2 -->
                        <div id="collection" class="content-section">
                            <div class="info-badge">
                                <i class="fas fa-database"></i>
                                Section 2
                            </div>
                            <h2>Information We Collect</h2>
                            <p>
                                We collect several types of information from and about users of our Service, including:
                            </p>

                            <div id="personal" class="mt-6">
                                <h3>2.1 Personal Information</h3>
                                <p>We may collect the following personal information:</p>
                                
                                <div class="grid sm:grid-cols-2 gap-3 my-4">
                                    <div class="data-type-card">
                                        <div class="flex items-center gap-3 mb-3">
                                            <div class="privacy-icon bg-purple-100 text-brand-purple">
                                                <i class="fas fa-user"></i>
                                            </div>
                                            <span class="text-sm font-bold text-dark">Identity Data</span>
                                        </div>
                                        <ul class="text-sm text-gray-600 space-y-1.5">
                                            <li>• First and last name</li>
                                            <li>• Username</li>
                                            <li>• Email address</li>
                                            <li>• Phone number (optional)</li>
                                        </ul>
                                    </div>
                                    
                                    <div class="data-type-card">
                                        <div class="flex items-center gap-3 mb-3">
                                            <div class="privacy-icon bg-orange-100 text-cta-orange">
                                                <i class="fas fa-credit-card"></i>
                                            </div>
                                            <span class="text-sm font-bold text-dark">Financial Data</span>
                                        </div>
                                        <ul class="text-sm text-gray-600 space-y-1.5">
                                            <li>• Payment method details</li>
                                            <li>• Transaction history</li>
                                            <li>• Billing address</li>
                                            <li>• Cryptocurrency wallets</li>
                                        </ul>
                                    </div>
                                    
                                    <div class="data-type-card">
                                        <div class="flex items-center gap-3 mb-3">
                                            <div class="privacy-icon bg-blue-100 text-blue-600">
                                                <i class="fas fa-share-alt"></i>
                                            </div>
                                            <span class="text-sm font-bold text-dark">Social Media Data</span>
                                        </div>
                                        <ul class="text-sm text-gray-600 space-y-1.5">
                                            <li>• Profile URLs/links</li>
                                            <li>• Post/Content URLs</li>
                                            <li>• Platform usernames</li>
                                            <li>• Order specifications</li>
                                        </ul>
                                    </div>
                                    
                                    <div class="data-type-card">
                                        <div class="flex items-center gap-3 mb-3">
                                            <div class="privacy-icon bg-green-100 text-green-600">
                                                <i class="fas fa-cog"></i>
                                            </div>
                                            <span class="text-sm font-bold text-dark">Technical Data</span>
                                        </div>
                                        <ul class="text-sm text-gray-600 space-y-1.5">
                                            <li>• IP address</li>
                                            <li>• Browser type & version</li>
                                            <li>• Device information</li>
                                            <li>• Operating system</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <div id="usage-data" class="mt-6">
                                <h3>2.2 Usage Data</h3>
                                <p>
                                    We automatically collect information about how you interact with our Service. This may include:
                                </p>
                                <ul>
                                    <li>Pages you visit and features you use</li>
                                    <li>Time spent on different sections</li>
                                    <li>Click patterns and navigation paths</li>
                                    <li>Order history and preferences</li>
                                    <li>Support ticket interactions</li>
                                    <li>Referral and affiliate activity</li>
                                </ul>
                            </div>

                            <div id="cookies" class="mt-6">
                                <h3>2.3 Cookies and Similar Technologies</h3>
                                <p>
                                    We use cookies, web beacons, and similar tracking technologies to:
                                </p>
                                <ul>
                                    <li>Keep you logged in and maintain your session</li>
                                    <li>Remember your preferences and settings</li>
                                    <li>Understand how you use our Service</li>
                                    <li>Improve our website performance</li>
                                    <li>Prevent fraudulent activity</li>
                                </ul>
                                <div class="highlight-box">
                                    <p class="text-sm text-brand-purple font-semibold mb-2">
                                        <i class="fas fa-cookie-bite mr-2"></i>
                                        Cookie Control
                                    </p>
                                    <p class="text-sm text-gray-600 mb-0">
                                        You can manage cookie preferences through your browser settings. However, disabling cookies may limit some functionality of our Service.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Section 3 -->
                        <div id="usage" class="content-section">
                            <div class="info-badge">
                                <i class="fas fa-cog"></i>
                                Section 3
                            </div>
                            <h2>How We Use Your Information</h2>
                            <p>
                                We use the information we collect for various purposes, including:
                            </p>
                            <ul>
                                <li><strong>Service Provision:</strong> To process and deliver your orders, manage your account, and provide customer support</li>
                                <li><strong>Payment Processing:</strong> To process transactions, send invoices, and handle refunds</li>
                                <li><strong>Communication:</strong> To send order updates, respond to inquiries, and provide promotional information (with consent)</li>
                                <li><strong>Improvement:</strong> To analyze usage patterns and improve our services</li>
                                <li><strong>Security:</strong> To detect and prevent fraud, abuse, and unauthorized access</li>
                                <li><strong>Legal Compliance:</strong> To comply with applicable laws and regulations</li>
                            </ul>
                        </div>

                        <!-- Section 4 -->
                        <div id="sharing" class="content-section">
                            <div class="info-badge">
                                <i class="fas fa-share-alt"></i>
                                Section 4
                            </div>
                            <h2>Information Sharing and Disclosure</h2>
                            <p>
                                We do not sell, trade, or rent your personal information to third parties. We may share information only in the following circumstances:
                            </p>
                            <ul>
                                <li><strong>Service Providers:</strong> With trusted third parties who assist us in payment processing, cloud hosting, analytics, and customer support</li>
                                <li><strong>Legal Requirements:</strong> If required by law or in response to valid requests by public authorities</li>
                                <li><strong>Business Transfers:</strong> In connection with a merger, acquisition, or asset sale</li>
                            </ul>
                            <p>
                                These providers are contractually obligated to protect your data and use it only for the specified purposes.
                            </p>
                        </div>

                        <!-- Section 5 -->
                        <div id="security" class="content-section">
                            <div class="info-badge">
                                <i class="fas fa-lock"></i>
                                Section 5
                            </div>
                            <h2>Data Security</h2>
                            <p>
                                We implement appropriate technical and organizational measures to protect your personal information:
                            </p>
                            
                            <div class="grid sm:grid-cols-2 gap-3 my-4">
                                <div class="data-type-card">
                                    <div class="flex items-center gap-3 mb-2">
                                        <i class="fas fa-shield-alt text-brand-purple text-lg"></i>
                                        <span class="text-sm font-bold text-dark">Encryption</span>
                                    </div>
                                    <p class="text-sm text-gray-600">SSL/TLS encryption for all data transmission. AES-256 encryption for stored data.</p>
                                </div>
                                <div class="data-type-card">
                                    <div class="flex items-center gap-3 mb-2">
                                        <i class="fas fa-key text-brand-purple text-lg"></i>
                                        <span class="text-sm font-bold text-dark">Access Control</span>
                                    </div>
                                    <p class="text-sm text-gray-600">Role-based access controls and multi-factor authentication for staff.</p>
                                </div>
                                <div class="data-type-card">
                                    <div class="flex items-center gap-3 mb-2">
                                        <i class="fas fa-server text-brand-purple text-lg"></i>
                                        <span class="text-sm font-bold text-dark">Secure Infrastructure</span>
                                    </div>
                                    <p class="text-sm text-gray-600">SOC 2 compliant data centers with 24/7 monitoring.</p>
                                </div>
                                <div class="data-type-card">
                                    <div class="flex items-center gap-3 mb-2">
                                        <i class="fas fa-user-shield text-brand-purple text-lg"></i>
                                        <span class="text-sm font-bold text-dark">Privacy by Design</span>
                                    </div>
                                    <p class="text-sm text-gray-600">Privacy considerations built into all our systems and processes.</p>
                                </div>
                            </div>
                        </div>

                        <!-- Section 6 -->
                        <div id="rights" class="content-section">
                            <div class="info-badge">
                                <i class="fas fa-user-check"></i>
                                Section 6
                            </div>
                            <h2>Your Privacy Rights</h2>
                            <p>
                                Depending on your location, you may have certain rights regarding your personal information:
                            </p>
                            <div class="space-y-3 mt-4">
                                <div class="flex items-start gap-3 p-3 bg-purple-50/50 rounded-lg">
                                    <div class="w-10 h-10 rounded-lg bg-brand-purple/10 flex items-center justify-center text-brand-purple shrink-0">
                                        <i class="fas fa-eye"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm font-bold text-dark">Right to Access</p>
                                        <p class="text-sm text-gray-600">Request copies of your personal data</p>
                                    </div>
                                </div>
                                <div class="flex items-start gap-3 p-3 bg-purple-50/50 rounded-lg">
                                    <div class="w-10 h-10 rounded-lg bg-brand-purple/10 flex items-center justify-center text-brand-purple shrink-0">
                                        <i class="fas fa-edit"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm font-bold text-dark">Right to Rectification</p>
                                        <p class="text-sm text-gray-600">Request correction of inaccurate data</p>
                                    </div>
                                </div>
                                <div class="flex items-start gap-3 p-3 bg-purple-50/50 rounded-lg">
                                    <div class="w-10 h-10 rounded-lg bg-brand-purple/10 flex items-center justify-center text-brand-purple shrink-0">
                                        <i class="fas fa-trash"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm font-bold text-dark">Right to Erasure</p>
                                        <p class="text-sm text-gray-600">Request deletion of your personal data</p>
                                    </div>
                                </div>
                                <div class="flex items-start gap-3 p-3 bg-purple-50/50 rounded-lg">
                                    <div class="w-10 h-10 rounded-lg bg-brand-purple/10 flex items-center justify-center text-brand-purple shrink-0">
                                        <i class="fas fa-download"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm font-bold text-dark">Right to Portability</p>
                                        <p class="text-sm text-gray-600">Request transfer of data to another service</p>
                                    </div>
                                </div>
                            </div>
                            <p class="mt-4">
                                To exercise any of these rights, please contact us using the information below. We will respond to your request within 30 days.
                            </p>
                        </div>

                        <!-- Section 7 - Contact -->
                        <div id="contact" class="content-section">
                            <div class="info-badge">
                                <i class="fas fa-envelope"></i>
                                Section 7
                            </div>
                            <h2>Contact Us</h2>
                            <p>
                                If you have any questions about this Privacy Policy or our data practices, please contact us:
                            </p>
                            
                            <div class="grid sm:grid-cols-2 gap-4 mt-4">
                                <div class="glass-card rounded-xl p-4">
                                    <div class="flex items-center gap-3 mb-3">
                                        <div class="w-12 h-12 rounded-xl bg-purple-100 flex items-center justify-center text-brand-purple">
                                            <i class="fas fa-envelope text-lg"></i>
                                        </div>
                                        <div>
                                            <p class="text-sm font-bold text-dark">Data Protection Officer</p>
                                            <p class="text-xs text-gray-500">Privacy Inquiries</p>
                                        </div>
                                    </div>
                                    <a href="mailto:privacy@instapadi.com" class="text-sm text-brand-purple hover:underline font-medium">privacy@instapadi.com</a>
                                </div>
                                
                                <div class="glass-card rounded-xl p-4">
                                    <div class="flex items-center gap-3 mb-3">
                                        <div class="w-12 h-12 rounded-xl bg-green-100 flex items-center justify-center text-green-600">
                                            <i class="fab fa-whatsapp text-lg"></i>
                                        </div>
                                        <div>
                                            <p class="text-sm font-bold text-dark">WhatsApp</p>
                                            <p class="text-xs text-gray-500">Quick Response</p>
                                        </div>
                                    </div>
                                    <a href="https://wa.me/1234567890" class="text-sm text-brand-purple hover:underline font-medium">+1 (234) 567-890</a>
                                </div>
                            </div>

                            <div class="highlight-box mt-6">
                                <p class="text-sm text-brand-purple font-semibold mb-2">
                                    <i class="fas fa-clock mr-2"></i>
                                    Response Time
                                </p>
                                <p class="text-sm text-gray-600 mb-0">
                                    We aim to respond to all privacy-related inquiries within 48 hours. For urgent matters concerning data breaches or security incidents, please use our WhatsApp line for immediate assistance.
                                </p>
                            </div>
                        </div>

                        <!-- Acceptance Footer -->
                        <div class="mt-8 sm:mt-12 pt-6 sm:pt-8 border-t border-purple-100">
                            <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                                <p class="text-sm text-gray-500 text-center sm:text-left">
                                    By using Instapadi, you acknowledge that you have read and understood this Privacy Policy.
                                </p>
                                <div class="flex gap-3 w-full sm:w-auto">
                                    <a href="/terms" class="btn-secondary flex-1 sm:flex-none justify-center text-sm">
                                        Terms of Service
                                    </a>
                                    <a href="/register" class="btn-primary flex-1 sm:flex-none justify-center text-sm">
                                        I Understand
                                    </a>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="border-t border-purple-100 pt-8 pb-24 sm:pb-8 bg-white">
        <div class="max-w-6xl mx-auto px-4 sm:px-4 lg:px-6">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-6">
                <div class="col-span-2 md:col-span-1">
                    <div class="flex items-center gap-2 mb-3">
                        <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-brand-purple to-brand-light flex items-center justify-center">
                            <i class="fas fa-rocket text-white text-sm"></i>
                        </div>
                        <span class="font-bold text-base text-dark">INSTAPAD<span class="text-brand-purple">I</span></span>
                    </div>
                    <p class="text-xs text-gray-500 mb-3 leading-relaxed">Premium SMM services for creators and brands. Fast, secure, reliable growth solutions.</p>
                    <div class="flex gap-2">
                        <a href="#" class="w-9 h-9 rounded-lg bg-purple-50 flex items-center justify-center hover:bg-brand-purple hover:text-white transition-all text-brand-purple">
                            <i class="fab fa-twitter text-sm"></i>
                        </a>
                        <a href="#" class="w-9 h-9 rounded-lg bg-purple-50 flex items-center justify-center hover:bg-brand-purple hover:text-white transition-all text-brand-purple">
                            <i class="fab fa-instagram text-sm"></i>
                        </a>
                        <a href="#" class="w-9 h-9 rounded-lg bg-purple-50 flex items-center justify-center hover:bg-brand-purple hover:text-white transition-all text-brand-purple">
                            <i class="fab fa-telegram text-sm"></i>
                        </a>
                    </div>
                </div>
                
                <div>
                    <h4 class="text-sm font-bold mb-3 text-dark">Services</h4>
                    <ul class="space-y-2 text-xs text-gray-500">
                        <li><a href="/#services" class="hover:text-brand-purple transition-colors">Instagram</a></li>
                        <li><a href="/#services" class="hover:text-brand-purple transition-colors">TikTok</a></li>
                        <li><a href="/#services" class="hover:text-brand-purple transition-colors">YouTube</a></li>
                        <li><a href="/#services" class="hover:text-brand-purple transition-colors">Twitter/X</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-sm font-bold mb-3 text-dark">Company</h4>
                    <ul class="space-y-2 text-xs text-gray-500">
                        <li><a href="/" class="hover:text-brand-purple transition-colors">About</a></li>
                        <li><a href="/#services" class="hover:text-brand-purple transition-colors">Pricing</a></li>
                        <li><a href="/contact" class="hover:text-brand-purple transition-colors">Contact</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-sm font-bold mb-3 text-dark">Legal</h4>
                    <ul class="space-y-2 text-xs text-gray-500">
                        <li><a href="#" class="text-brand-purple font-semibold">Privacy</a></li>
                        <li><a href="/terms" class="hover:text-brand-purple transition-colors">Terms</a></li>
                        <li><a href="/refund" class="hover:text-brand-purple transition-colors">Refund</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="border-t border-purple-100 pt-4 flex flex-col sm:flex-row justify-between items-center gap-3">
                <p class="text-xs text-gray-400">© 2025 Instapadi. All rights reserved.</p>
                <div class="flex items-center gap-4 text-xs text-gray-400">
                    <span class="flex items-center gap-1"><i class="fas fa-lock text-green-500"></i> SSL Secured</span>
                    <span class="flex items-center gap-1"><i class="fas fa-shield-alt text-brand-purple"></i> GDPR Ready</span>
                </div>
            </div>
        </div>
    </footer>
    <script>
        // Mobile Menu Toggle
        function toggleMobileMenu() {
            const menu = document.getElementById('mobileMenu');
            menu.classList.toggle('active');
            document.body.style.overflow = menu.classList.contains('active') ? 'hidden' : '';
        }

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

        // Mobile TOC Active State
        const sections = document.querySelectorAll('.content-section');
        const mobileTocItems = document.querySelectorAll('.mobile-toc-item');

        function updateActiveToc() {
            let current = '';
            sections.forEach(section => {
                const sectionTop = section.offsetTop;
                if (window.pageYOffset >= sectionTop - 100) {
                    current = section.getAttribute('id');
                }
            });

            mobileTocItems.forEach(item => {
                item.classList.remove('active');
                if (item.getAttribute('onclick').includes(current)) {
                    item.classList.add('active');
                }
            });
        }

        window.addEventListener('scroll', updateActiveToc);

        // Scroll to section
        function scrollToSection(id) {
            const element = document.getElementById(id);
            if (element) {
                const offset = window.innerWidth < 768 ? 140 : 100;
                const elementPosition = element.getBoundingClientRect().top + window.pageYOffset;
                window.scrollTo({
                    top: elementPosition - offset,
                    behavior: 'smooth'
                });
            }
        }

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    const offset = window.innerWidth < 768 ? 140 : 100;
                    const elementPosition = target.getBoundingClientRect().top + window.pageYOffset;
                    window.scrollTo({
                        top: elementPosition - offset,
                        behavior: 'smooth'
                    });
                }
            });
        });

        // Navbar background on scroll
        window.addEventListener('scroll', () => {
            const nav = document.querySelector('nav');
            if (window.scrollY > 10) {
                nav.classList.add('shadow-sm');
            } else {
                nav.classList.remove('shadow-sm');
            }
        });

        // Prevent zoom on double tap for buttons
        let lastTouchEnd = 0;
        document.addEventListener('touchend', (event) => {
            const now = Date.now();
            if (now - lastTouchEnd <= 300) {
                event.preventDefault();
            }
            lastTouchEnd = now;
        }, false);
    </script>
</body>
</html><?php /**PATH /home/aujcshxx/instapadi.digitalonlineproducts.com/resources/views/privacy.blade.php ENDPATH**/ ?>