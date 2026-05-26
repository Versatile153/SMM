<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terms of Service - Instapadi</title>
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
            line-height: 1.6; 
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

        /* TOC Sidebar */
        .toc-sidebar {
            position: sticky;
            top: 6rem;
            max-height: calc(100vh - 8rem);
            overflow-y: auto;
        }
        
        .toc-link {
            display: block;
            padding: 0.5rem 0.75rem;
            font-size: 0.75rem;
            color: #64748B;
            border-left: 2px solid transparent;
            transition: all 0.3s ease;
        }
        
        .toc-link:hover, .toc-link.active {
            color: #8B2DC5;
            border-left-color: #8B2DC5;
            background: rgba(139, 45, 197, 0.05);
        }
        
        .toc-link.sub {
            padding-left: 1.5rem;
            font-size: 0.7rem;
        }
        
        /* Content Styles */
        .content-section {
            scroll-margin-top: 6rem;
        }
        
        .content-section h2 {
            font-size: 1.25rem;
            font-weight: 700;
            color: #1E1B4B;
            margin-bottom: 1rem;
            margin-top: 2rem;
        }
        
        .content-section h3 {
            font-size: 1rem;
            font-weight: 600;
            color: #1E1B4B;
            margin-bottom: 0.75rem;
            margin-top: 1.5rem;
        }
        
        .content-section p {
            font-size: 0.8rem;
            color: #64748B;
            margin-bottom: 1rem;
            line-height: 1.7;
        }
        
        .content-section ul {
            list-style: disc;
            padding-left: 1.5rem;
            margin-bottom: 1rem;
        }
        
        .content-section ul li {
            font-size: 0.8rem;
            color: #64748B;
            margin-bottom: 0.5rem;
            line-height: 1.6;
        }
        
        .highlight-box {
            background: linear-gradient(135deg, rgba(139, 45, 197, 0.05) 0%, rgba(168, 85, 247, 0.05) 100%);
            border: 1px solid rgba(139, 45, 197, 0.15);
            border-radius: 0.75rem;
            padding: 1rem;
            margin: 1.5rem 0;
        }
        
        .warning-box {
            background: linear-gradient(135deg, rgba(249, 115, 22, 0.05) 0%, rgba(251, 146, 60, 0.05) 100%);
            border: 1px solid rgba(249, 115, 22, 0.15);
            border-radius: 0.75rem;
            padding: 1rem;
            margin: 1.5rem 0;
        }
        
        .info-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.375rem;
            padding: 0.25rem 0.625rem;
            background: rgba(139, 45, 197, 0.1);
            border-radius: 0.375rem;
            font-size: 0.7rem;
            color: #8B2DC5;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        /* Custom Scrollbar */
        .toc-sidebar::-webkit-scrollbar {
            width: 4px;
        }
        
        .toc-sidebar::-webkit-scrollbar-track {
            background: transparent;
        }
        
        .toc-sidebar::-webkit-scrollbar-thumb {
            background: rgba(139, 45, 197, 0.2);
            border-radius: 2px;
        }
        
        .last-updated {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.375rem 0.875rem;
            background: white;
            border: 1px solid rgba(139, 45, 197, 0.15);
            border-radius: 9999px;
            font-size: 0.7rem;
            color: #64748B;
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
                    <a href="/register" class="btn-primary flex items-center gap-1.5 group">
                        Get Started 
                        <i class="fas fa-arrow-right text-xs group-hover:translate-x-1 transition-transform duration-300"></i>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-bg relative pt-24 pb-12">
        <div class="relative z-10 max-w-6xl mx-auto px-3 sm:px-4 lg:px-6">
            <div class="max-w-3xl scroll-reveal">
                <div class="flex items-center gap-3 mb-4 floating">
                    <span class="tag">
                        <i class="fas fa-gavel text-[10px]"></i>
                        Legal
                    </span>
                    <span class="last-updated">
                        <i class="fas fa-calendar-alt text-brand-purple"></i>
                        Last Updated: March 6, 2025
                    </span>
                </div>
                
                <h1 class="text-3xl sm:text-4xl font-bold mb-3 leading-tight text-dark">
                    Terms of <span class="gradient-text">Service</span>
                </h1>
                
                <p class="text-sub max-w-2xl">
                    Please read these terms carefully before using Instapadi's social media marketing services. By accessing or using our platform, you agree to be bound by these terms.
                </p>

                <div class="mt-6 flex flex-wrap gap-2">
                    <a href="#acceptance" class="btn-secondary text-xs">
                        <i class="fas fa-check-circle mr-1"></i>
                        Acceptance
                    </a>
                    <a href="#services" class="btn-secondary text-xs">
                        <i class="fas fa-briefcase mr-1"></i>
                        Our Services
                    </a>
                    <a href="#payment" class="btn-secondary text-xs">
                        <i class="fas fa-credit-card mr-1"></i>
                        Payment
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <section class="py-12 relative bg-white">
        <div class="max-w-6xl mx-auto px-3 sm:px-4 lg:px-6">
            <div class="grid lg:grid-cols-4 gap-8">
                
                <!-- Table of Contents Sidebar -->
                <div class="hidden lg:block">
                    <div class="toc-sidebar glass-card rounded-xl p-4">
                        <div class="text-xs font-bold text-dark mb-3 uppercase tracking-wider">On This Page</div>
                        <nav>
                            <a href="#acceptance" class="toc-link active">1. Acceptance of Terms</a>
                            <a href="#eligibility" class="toc-link sub">1.1 Eligibility</a>
                            <a href="#changes" class="toc-link sub">1.2 Changes to Terms</a>
                            
                            <a href="#services" class="toc-link">2. Description of Services</a>
                            <a href="#smm-services" class="toc-link sub">2.1 SMM Services</a>
                            <a href="#platform-rules" class="toc-link sub">2.2 Platform Rules</a>
                            
                            <a href="#accounts" class="toc-link">3. User Accounts</a>
                            <a href="#security" class="toc-link sub">3.1 Account Security</a>
                            
                            <a href="#payment" class="toc-link">4. Payment Terms</a>
                            <a href="#refunds" class="toc-link sub">4.1 Refund Policy</a>
                            
                            <a href="#conduct" class="toc-link">5. User Conduct</a>
                            <a href="#prohibited" class="toc-link sub">5.1 Prohibited Activities</a>
                            
                            <a href="#intellectual" class="toc-link">6. Intellectual Property</a>
                            
                            <a href="#liability" class="toc-link">7. Limitation of Liability</a>
                            
                            <a href="#termination" class="toc-link">8. Termination</a>
                            
                            <a href="#disputes" class="toc-link">9. Dispute Resolution</a>
                            
                            <a href="#contact" class="toc-link">10. Contact Information</a>
                        </nav>
                        
                        <div class="mt-4 pt-4 border-t border-purple-100">
                            <a href="/privacy" class="flex items-center gap-2 text-xs text-brand-purple hover:text-cta-orange transition-colors">
                                <i class="fas fa-arrow-right"></i>
                                View Privacy Policy
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Content -->
                <div class="lg:col-span-3 scroll-reveal stagger-1">
                    <div class="prose prose-sm max-w-none">
                        
                        <!-- Section 1 -->
                        <div id="acceptance" class="content-section">
                            <div class="info-badge">
                                <i class="fas fa-file-signature"></i>
                                Section 1
                            </div>
                            <h2>Acceptance of Terms</h2>
                            <p>
                                By accessing or using the Instapadi platform ("Service"), you agree to be bound by these Terms of Service ("Terms"). If you disagree with any part of the terms, you may not access the Service. These Terms constitute a legally binding agreement between you and Instapadi regarding your use of the Service.
                            </p>
                            
                            <div id="eligibility" class="mt-6">
                                <h3>1.1 Eligibility</h3>
                                <p>
                                    You must be at least 18 years old to use our Service. By using Instapadi, you represent and warrant that:
                                </p>
                                <ul>
                                    <li>You are at least 18 years of age</li>
                                    <li>You have the legal capacity to enter into binding contracts</li>
                                    <li>You are not prohibited from receiving services under applicable laws</li>
                                    <li>You have not previously been suspended or removed from the Service</li>
                                    <li>You are not using our services for any illegal or unauthorized purpose</li>
                                </ul>
                            </div>

                            <div id="changes" class="mt-6">
                                <h3>1.2 Changes to Terms</h3>
                                <p>
                                    We reserve the right to modify or replace these Terms at any time. If a revision is material, we will provide at least 30 days' notice prior to any new terms taking effect. What constitutes a material change will be determined at our sole discretion. Your continued use of the Service following the posting of any changes constitutes acceptance of those changes.
                                </p>
                            </div>
                        </div>

                        <!-- Section 2 -->
                        <div id="services" class="content-section">
                            <div class="info-badge">
                                <i class="fas fa-briefcase"></i>
                                Section 2
                            </div>
                            <h2>Description of Services</h2>
                            <p>
                                Instapadi provides social media marketing (SMM) services designed to help content creators, influencers, and businesses grow their online presence across various social media platforms.
                            </p>

                            <div id="smm-services" class="mt-6">
                                <h3>2.1 SMM Services</h3>
                                <p>Our services include, but are not limited to:</p>
                                <ul>
                                    <li>Instagram followers, likes, views, and comments</li>
                                    <li>TikTok followers, views, and engagement</li>
                                    <li>YouTube subscribers, views, and watch time</li>
                                    <li>Twitter/X followers, retweets, and impressions</li>
                                    <li>Facebook page likes and post engagement</li>
                                    <li>Spotify plays and followers</li>
                                    <li>LinkedIn connections and post engagement</li>
                                    <li>Twitch followers and viewers</li>
                                </ul>
                                <div class="highlight-box">
                                    <p class="text-xs text-brand-purple font-semibold mb-1">
                                        <i class="fas fa-info-circle mr-1"></i>
                                        Important Notice
                                    </p>
                                    <p class="text-xs text-gray-600 mb-0">
                                        All services are provided for marketing and promotional purposes only. We do not guarantee specific results, viral success, or monetization eligibility. Results may vary based on content quality, niche, and platform algorithms.
                                    </p>
                                </div>
                            </div>

                            <div id="platform-rules" class="mt-6">
                                <h3>2.2 Third-Party Platform Rules</h3>
                                <p>
                                    You acknowledge that all social media platforms (Instagram, TikTok, YouTube, etc.) have their own Terms of Service and Community Guidelines. While we employ safe delivery methods, you understand that:
                                </p>
                                <ul>
                                    <li>Use of SMM services may violate some platforms' terms</li>
                                    <li>We are not affiliated with or endorsed by any social media platform</li>
                                    <li>Platform algorithms and policies change frequently</li>
                                    <li>You use our services at your own risk regarding platform compliance</li>
                                </ul>
                                <div class="warning-box">
                                    <p class="text-xs text-cta-orange font-semibold mb-1">
                                        <i class="fas fa-exclamation-triangle mr-1"></i>
                                        Risk Acknowledgment
                                    </p>
                                    <p class="text-xs text-gray-600 mb-0">
                                        We recommend using our services gradually and maintaining natural growth patterns. Sudden spikes in metrics may trigger platform review systems. We are not responsible for account restrictions resulting from platform policy violations.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Section 3 -->
                        <div id="accounts" class="content-section">
                            <div class="info-badge">
                                <i class="fas fa-user-shield"></i>
                                Section 3
                            </div>
                            <h2>User Accounts</h2>
                            <p>
                                When you create an account with us, you must provide accurate, complete, and current information at all times. Failure to do so constitutes a breach of the Terms, which may result in immediate termination of your account.
                            </p>

                            <div id="security" class="mt-6">
                                <h3>3.1 Account Security</h3>
                                <p>You are responsible for:</p>
                                <ul>
                                    <li>Maintaining the confidentiality of your account password</li>
                                    <li>Restricting access to your account and device</li>
                                    <li>All activities that occur under your account</li>
                                    <li>Notifying us immediately of any unauthorized access</li>
                                    <li>Ensuring your account information is always up to date</li>
                                </ul>
                                <p>
                                    We implement industry-standard security measures including SSL encryption, secure payment processing, and optional two-factor authentication. However, you acknowledge that no method of electronic transmission or storage is 100% secure.
                                </p>
                            </div>
                        </div>

                        <!-- Section 4 -->
                        <div id="payment" class="content-section">
                            <div class="info-badge">
                                <i class="fas fa-credit-card"></i>
                                Section 4
                            </div>
                            <h2>Payment Terms</h2>
                            <p>
                                All payments are processed securely through our encrypted payment gateway. We accept various payment methods including credit/debit cards, PayPal, cryptocurrency, and local payment options where available.
                            </p>

                            <div id="refunds" class="mt-6">
                                <h3>4.1 Refund Policy</h3>
                                <p>Our refund policy is as follows:</p>
                                <ul>
                                    <li><strong>Full Refund:</strong> If we fail to deliver the ordered service within the specified timeframe</li>
                                    <li><strong>Partial Refund:</strong> If we deliver only a portion of the ordered quantity</li>
                                    <li><strong>No Refund:</strong> Once the service has been fully delivered and confirmed</li>
                                    <li><strong>Dispute Period:</strong> Refund requests must be made within 7 days of order completion</li>
                                </ul>
                                <div class="highlight-box">
                                    <p class="text-xs text-brand-purple font-semibold mb-1">
                                        <i class="fas fa-undo mr-1"></i>
                                        Refund Processing
                                    </p>
                                    <p class="text-xs text-gray-600 mb-0">
                                        Approved refunds are processed within 5-10 business days to the original payment method. Cryptocurrency refunds are issued at the current exchange rate at the time of processing.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Section 5 -->
                        <div id="conduct" class="content-section">
                            <div class="info-badge">
                                <i class="fas fa-exclamation-circle"></i>
                                Section 5
                            </div>
                            <h2>User Conduct</h2>
                            <p>
                                You agree to use our Service only for lawful purposes and in accordance with these Terms. You are solely responsible for any content you submit and the consequences of posting or publishing it.
                            </p>

                            <div id="prohibited" class="mt-6">
                                <h3>5.1 Prohibited Activities</h3>
                                <p>You agree not to use the Service to:</p>
                                <ul>
                                    <li>Violate any applicable local, state, national, or international law</li>
                                    <li>Impersonate any person or entity or falsely state your affiliation</li>
                                    <li>Interfere with or disrupt the Service or servers</li>
                                    <li>Attempt to gain unauthorized access to any portion of the Service</li>
                                    <li>Use automated systems or bots to access the Service</li>
                                    <li>Resell our services without written authorization</li>
                                    <li>Submit false or misleading information</li>
                                    <li>Harass, abuse, or harm another person</li>
                                    <li>Upload malicious code or viruses</li>
                                </ul>
                                <div class="warning-box">
                                    <p class="text-xs text-cta-orange font-semibold mb-1">
                                        <i class="fas fa-ban mr-1"></i>
                                        Enforcement
                                    </p>
                                    <p class="text-xs text-gray-600 mb-0">
                                        Violation of these provisions may result in immediate account termination, forfeiture of any remaining balance, and potential legal action depending on the severity of the violation.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Section 6 -->
                        <div id="intellectual" class="content-section">
                            <div class="info-badge">
                                <i class="fas fa-copyright"></i>
                                Section 6
                            </div>
                            <h2>Intellectual Property</h2>
                            <p>
                                The Service and its original content, features, and functionality are and will remain the exclusive property of Instapadi and its licensors. The Service is protected by copyright, trademark, and other laws of both Nigeria and foreign countries.
                            </p>
                            <p>
                                Our trademarks and trade dress may not be used in connection with any product or service without the prior written consent of Instapadi. You retain ownership of any content you submit through the Service, but grant us a license to use it solely for the purpose of providing our services.
                            </p>
                        </div>

                        <!-- Section 7 -->
                        <div id="liability" class="content-section">
                            <div class="info-badge">
                                <i class="fas fa-shield-alt"></i>
                                Section 7
                            </div>
                            <h2>Limitation of Liability</h2>
                            <p>
                                In no event shall Instapadi, nor its directors, employees, partners, agents, suppliers, or affiliates, be liable for any indirect, incidental, special, consequential or punitive damages, including without limitation, loss of profits, data, use, goodwill, or other intangible losses.
                            </p>
                            <p>
                                We shall not be liable for:
                            </p>
                            <ul>
                                <li>Any loss or damage arising from platform algorithm changes</li>
                                <li>Account restrictions or suspensions by third-party platforms</li>
                                <li>Loss of followers or engagement after service completion</li>
                                <li>Service interruptions due to technical issues beyond our control</li>
                                <li>Any unauthorized access to your account due to your negligence</li>
                            </ul>
                            <p>
                                Our total liability for any claim arising from or relating to these Terms or our Service shall not exceed the amount you paid us in the 12 months preceding the claim.
                            </p>
                        </div>

                        <!-- Section 8 -->
                        <div id="termination" class="content-section">
                            <div class="info-badge">
                                <i class="fas fa-times-circle"></i>
                                Section 8
                            </div>
                            <h2>Termination</h2>
                            <p>
                                We may terminate or suspend your account immediately, without prior notice or liability, for any reason whatsoever, including without limitation if you breach the Terms.
                            </p>
                            <p>
                                Upon termination:
                            </p>
                            <ul>
                                <li>Your right to use the Service will immediately cease</li>
                                <li>Any pending orders may be cancelled</li>
                                <li>Any remaining balance may be forfeited depending on the reason for termination</li>
                                <li>All provisions of the Terms which by their nature should survive termination shall survive</li>
                            </ul>
                            <p>
                                You may terminate your account at any time by contacting our support team. Upon your request, we will delete your personal data in accordance with our Privacy Policy, except where retention is required by law.
                            </p>
                        </div>

                        <!-- Section 9 -->
                        <div id="disputes" class="content-section">
                            <div class="info-badge">
                                <i class="fas fa-balance-scale"></i>
                                Section 9
                            </div>
                            <h2>Dispute Resolution</h2>
                            <p>
                                Any dispute arising from or relating to these Terms shall first be attempted to be resolved through good faith negotiation between the parties.
                            </p>
                            <p>
                                If negotiation fails, disputes shall be resolved through binding arbitration in accordance with the Arbitration and Conciliation Act of Nigeria. The arbitration shall be conducted in Lagos, Nigeria, in English, by a single arbitrator.
                            </p>
                            <p>
                                You agree that any arbitration shall be conducted on an individual basis and not as a class action. The decision of the arbitrator shall be final and binding.
                            </p>
                        </div>

                        <!-- Section 10 -->
                        <div id="contact" class="content-section">
                            <div class="info-badge">
                                <i class="fas fa-envelope"></i>
                                Section 10
                            </div>
                            <h2>Contact Information</h2>
                            <p>
                                If you have any questions about these Terms, please contact us:
                            </p>
                            
                            <div class="grid sm:grid-cols-2 gap-4 mt-4">
                                <div class="glass-card rounded-lg p-4">
                                    <div class="flex items-center gap-3 mb-2">
                                        <div class="w-8 h-8 rounded-lg bg-purple-100 flex items-center justify-center text-brand-purple">
                                            <i class="fas fa-envelope text-xs"></i>
                                        </div>
                                        <span class="text-xs font-bold text-dark">Email Support</span>
                                    </div>
                                    <a href="mailto:legal@instapadi.com" class="text-xs text-brand-purple hover:underline">legal@instapadi.com</a>
                                </div>
                                
                                <div class="glass-card rounded-lg p-4">
                                    <div class="flex items-center gap-3 mb-2">
                                        <div class="w-8 h-8 rounded-lg bg-green-100 flex items-center justify-center text-green-600">
                                            <i class="fab fa-whatsapp text-xs"></i>
                                        </div>
                                        <span class="text-xs font-bold text-dark">WhatsApp</span>
                                    </div>
                                    <a href="https://wa.me/1234567890" class="text-xs text-brand-purple hover:underline">+1 (234) 567-890</a>
                                </div>
                            </div>

                            <div class="highlight-box mt-6">
                                <p class="text-xs text-brand-purple font-semibold mb-2">
                                    <i class="fas fa-clock mr-1"></i>
                                    Response Times
                                </p>
                                <p class="text-xs text-gray-600 mb-0">
                                    We aim to respond to all legal inquiries within 24-48 hours during business days. For urgent matters, please use our WhatsApp support for faster response.
                                </p>
                            </div>
                        </div>

                        <!-- Acceptance Footer -->
                        <div class="mt-12 pt-8 border-t border-purple-100">
                            <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                                <p class="text-xs text-gray-500">
                                    By using Instapadi, you acknowledge that you have read, understood, and agree to be bound by these Terms of Service.
                                </p>
                                <div class="flex gap-2">
                                    <a href="/privacy" class="btn-secondary text-xs">
                                        Privacy Policy
                                    </a>
                                    <a href="/register" class="btn-primary text-xs">
                                        I Agree - Sign Up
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
                        <li><a href="/#services" class="hover:text-brand-purple transition-colors">Instagram</a></li>
                        <li><a href="/#services" class="hover:text-brand-purple transition-colors">TikTok</a></li>
                        <li><a href="/#services" class="hover:text-brand-purple transition-colors">YouTube</a></li>
                        <li><a href="/#services" class="hover:text-brand-purple transition-colors">Twitter/X</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-xs font-bold mb-2 text-dark">Company</h4>
                    <ul class="space-y-1.5 text-[11px] text-gray-500">
                        <li><a href="/" class="hover:text-brand-purple transition-colors">About</a></li>
                        <li><a href="/#services" class="hover:text-brand-purple transition-colors">Pricing</a></li>
                        <li><a href="/contact" class="hover:text-brand-purple transition-colors">Contact</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-xs font-bold mb-2 text-dark">Legal</h4>
                    <ul class="space-y-1.5 text-[11px] text-gray-500">
                        <li><a href="/privacy" class="hover:text-brand-purple transition-colors">Privacy</a></li>
                        <li><a href="#" class="text-brand-purple font-semibold">Terms</a></li>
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

        // Table of Contents Active State
        const sections = document.querySelectorAll('.content-section');
        const tocLinks = document.querySelectorAll('.toc-link');

        window.addEventListener('scroll', () => {
            let current = '';
            sections.forEach(section => {
                const sectionTop = section.offsetTop;
                const sectionHeight = section.clientHeight;
                if (pageYOffset >= (sectionTop - 200)) {
                    current = section.getAttribute('id');
                }
            });

            tocLinks.forEach(link => {
                link.classList.remove('active');
                if (link.getAttribute('href') === `#${current}`) {
                    link.classList.add('active');
                }
            });
        });

        // Smooth Scroll for TOC links
        document.querySelectorAll('.toc-link').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });

        // Add hover effects to buttons
        document.querySelectorAll('button, .btn-primary, .btn-secondary').forEach(button => {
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
</html><?php /**PATH /home/aujcshxx/instapadi.digitalonlineproducts.com/resources/views/terms.blade.php ENDPATH**/ ?>