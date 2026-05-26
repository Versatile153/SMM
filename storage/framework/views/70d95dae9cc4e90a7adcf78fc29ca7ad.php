<!-- refund.html -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Refund Policy - Instapadi</title>
    <meta name="description" content="Instapadi refund policy. Learn about our eligibility criteria, refund process, and timeframes for social media marketing services.">
    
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
        
        .policy-card {
            background: white;
            border: 1px solid rgba(139, 45, 197, 0.08);
            border-radius: 0.75rem;
            padding: 1.25rem;
            transition: all 0.3s ease;
        }
        
        .policy-card:hover {
            border-color: rgba(139, 45, 197, 0.2);
            box-shadow: 0 8px 24px rgba(139, 45, 197, 0.08);
        }
        
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
            padding: 0.15rem 0.5rem;
            border-radius: 9999px;
            font-size: 0.65rem;
            font-weight: 600;
        }
        
        .status-eligible {
            background: #DEF7EC;
            color: #046C4E;
        }
        
        .status-partial {
            background: #FEF3C7;
            color: #92400E;
        }
        
        .status-not {
            background: #FEE2E2;
            color: #991B1B;
        }
        
        .timeline-item {
            position: relative;
            padding-left: 1.5rem;
            border-left: 2px solid #E5E7EB;
            padding-bottom: 1rem;
        }
        
        .timeline-item::before {
            content: '';
            position: absolute;
            left: -0.375rem;
            top: 0;
            width: 0.625rem;
            height: 0.625rem;
            border-radius: 50%;
            background: #8B2DC5;
            border: 2px solid white;
        }
        
        .timeline-item:last-child {
            border-left-color: transparent;
        }
        
        .stagger-1 { transition-delay: 0.1s; }
        .stagger-2 { transition-delay: 0.2s; }
        .stagger-3 { transition-delay: 0.3s; }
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
                    <a href="/contact" class="nav-link">Contact</a>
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
                    <i class="fas fa-shield-alt text-[10px]"></i>
                    Buyer Protection
                </div>
                <h1 class="text-3xl sm:text-4xl font-bold mb-3 leading-tight text-dark">
                    Refund <span class="gradient-text">Policy</span>
                </h1>
                <p class="text-sub mb-6">
                    Clear, fair refund guidelines for all Instapadi services. We stand behind our quality with a satisfaction guarantee.
                </p>
                <div class="flex flex-wrap gap-2 justify-center">
                    <a href="#eligibility" class="btn-secondary">Check Eligibility</a>
                    <a href="#process" class="btn-primary">Refund Process</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Quick Stats -->
    <section class="py-6 bg-white border-y border-purple-100">
        <div class="max-w-6xl mx-auto px-3 sm:px-4 lg:px-6">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3 scroll-reveal">
                <div class="glass-card rounded-lg p-3 text-center compact-card">
                    <div class="text-2xl font-bold text-brand-purple mb-1">24h</div>
                    <div class="text-[11px] text-gray-500">Refund Request Window</div>
                </div>
                <div class="glass-card rounded-lg p-3 text-center compact-card stagger-1">
                    <div class="text-2xl font-bold text-cta-orange mb-1">95%</div>
                    <div class="text-[11px] text-gray-500">Approval Rate</div>
                </div>
                <div class="glass-card rounded-lg p-3 text-center compact-card stagger-2">
                    <div class="text-2xl font-bold text-green-600 mb-1">3-5</div>
                    <div class="text-[11px] text-gray-500">Business Days</div>
                </div>
                <div class="glass-card rounded-lg p-3 text-center compact-card stagger-3">
                    <div class="text-2xl font-bold text-blue-600 mb-1">100%</div>
                    <div class="text-[11px] text-gray-500">Money Back</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Eligibility Matrix -->
    <section id="eligibility" class="py-10 bg-white">
        <div class="max-w-6xl mx-auto px-3 sm:px-4 lg:px-6">
            <div class="flex items-end justify-between mb-6 scroll-reveal">
                <div>
                    <div class="micro-label mb-1">Eligibility</div>
                    <h2 class="section-title">Refund Criteria</h2>
                </div>
            </div>

            <div class="grid md:grid-cols-3 gap-4">
                <!-- Eligible -->
                <div class="policy-card scroll-reveal">
                    <div class="flex items-center gap-2 mb-3">
                        <div class="icon-box bg-green-100 text-green-600">
                            <i class="fas fa-check text-xs"></i>
                        </div>
                        <h3 class="text-sm font-bold text-dark">Full Refund</h3>
                        <span class="status-badge status-eligible ml-auto">Eligible</span>
                    </div>
                    <ul class="space-y-2 text-[11px] text-gray-600">
                        <li class="flex items-start gap-2">
                            <i class="fas fa-check-circle text-green-500 mt-0.5 text-[10px]"></i>
                            <span>Order not started within 24 hours</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <i class="fas fa-check-circle text-green-500 mt-0.5 text-[10px]"></i>
                            <span>Service delivery failed completely</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <i class="fas fa-check-circle text-green-500 mt-0.5 text-[10px]"></i>
                            <span>Wrong service delivered</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <i class="fas fa-check-circle text-green-500 mt-0.5 text-[10px]"></i>
                            <span>Technical error on our end</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <i class="fas fa-check-circle text-green-500 mt-0.5 text-[10px]"></i>
                            <span>Double charging occurred</span>
                        </li>
                    </ul>
                </div>

                <!-- Partial -->
                <div class="policy-card scroll-reveal stagger-1">
                    <div class="flex items-center gap-2 mb-3">
                        <div class="icon-box bg-yellow-100 text-yellow-600">
                            <i class="fas fa-percent text-xs"></i>
                        </div>
                        <h3 class="text-sm font-bold text-dark">Partial Refund</h3>
                        <span class="status-badge status-partial ml-auto">Case by Case</span>
                    </div>
                    <ul class="space-y-2 text-[11px] text-gray-600">
                        <li class="flex items-start gap-2">
                            <i class="fas fa-adjust text-yellow-500 mt-0.5 text-[10px]"></i>
                            <span>Partial delivery (e.g., 500/1000 followers)</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <i class="fas fa-adjust text-yellow-500 mt-0.5 text-[10px]"></i>
                            <span>Significant drop within 30 days</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <i class="fas fa-adjust text-yellow-500 mt-0.5 text-[10px]"></i>
                            <span>Delayed delivery (>72 hours)</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <i class="fas fa-adjust text-yellow-500 mt-0.5 text-[10px]"></i>
                            <span>Quality below advertised standard</span>
                        </li>
                    </ul>
                    <div class="mt-3 p-2 bg-yellow-50 rounded text-[10px] text-yellow-700">
                        Refund amount calculated based on undelivered portion
                    </div>
                </div>

                <!-- Not Eligible -->
                <div class="policy-card scroll-reveal stagger-2">
                    <div class="flex items-center gap-2 mb-3">
                        <div class="icon-box bg-red-100 text-red-600">
                            <i class="fas fa-times text-xs"></i>
                        </div>
                        <h3 class="text-sm font-bold text-dark">Not Eligible</h3>
                        <span class="status-badge status-not ml-auto">Declined</span>
                    </div>
                    <ul class="space-y-2 text-[11px] text-gray-600">
                        <li class="flex items-start gap-2">
                            <i class="fas fa-times-circle text-red-500 mt-0.5 text-[10px]"></i>
                            <span>Change of mind after delivery</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <i class="fas fa-times-circle text-red-500 mt-0.5 text-[10px]"></i>
                            <span>Violation of platform terms</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <i class="fas fa-times-circle text-red-500 mt-0.5 text-[10px]"></i>
                            <span>Account set to private during delivery</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <i class="fas fa-times-circle text-red-500 mt-0.5 text-[10px]"></i>
                            <span>Incorrect username provided</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <i class="fas fa-times-circle text-red-500 mt-0.5 text-[10px]"></i>
                            <span>Request after 7 days of completion</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Process Timeline -->
    <section id="process" class="py-10 bg-purple-50/30 border-y border-purple-100">
        <div class="max-w-6xl mx-auto px-3 sm:px-4 lg:px-6">
            <div class="flex items-end justify-between mb-6 scroll-reveal">
                <div>
                    <div class="micro-label mb-1">Process</div>
                    <h2 class="section-title">How to Request Refund</h2>
                </div>
            </div>

            <div class="grid md:grid-cols-2 gap-6">
                <div class="scroll-reveal">
                    <div class="space-y-0">
                        <div class="timeline-item">
                            <h4 class="text-sm font-bold text-dark mb-1">1. Submit Request</h4>
                            <p class="text-[11px] text-gray-600 mb-2">Log into your dashboard, go to Orders, click "Request Refund" on eligible order. Or email support@instapadi.com with order ID.</p>
                            <span class="text-[10px] text-brand-purple bg-purple-50 px-2 py-0.5 rounded">Within 7 days</span>
                        </div>
                        
                        <div class="timeline-item">
                            <h4 class="text-sm font-bold text-dark mb-1">2. Review Process</h4>
                            <p class="text-[11px] text-gray-600 mb-2">Our team verifies delivery status, checks service logs, and determines eligibility based on policy criteria.</p>
                            <span class="text-[10px] text-brand-purple bg-purple-50 px-2 py-0.5 rounded">24-48 hours</span>
                        </div>
                        
                        <div class="timeline-item">
                            <h4 class="text-sm font-bold text-dark mb-1">3. Decision & Processing</h4>
                            <p class="text-[11px] text-gray-600 mb-2">Approved refunds processed to original payment method or wallet credit based on your preference.</p>
                            <span class="text-[10px] text-brand-purple bg-purple-50 px-2 py-0.5 rounded">3-5 business days</span>
                        </div>
                        
                        <div class="timeline-item" style="border-left-color: transparent;">
                            <h4 class="text-sm font-bold text-dark mb-1">4. Confirmation</h4>
                            <p class="text-[11px] text-gray-600">Email confirmation sent with refund details and transaction reference number.</p>
                        </div>
                    </div>
                </div>

                <div class="scroll-reveal stagger-1">
                    <div class="glass-card rounded-xl p-4 bg-white">
                        <h3 class="text-sm font-bold text-dark mb-3 flex items-center gap-2">
                            <i class="fas fa-wallet text-brand-purple"></i>
                            Refund Methods
                        </h3>
                        
                        <div class="space-y-3">
                            <div class="flex items-center justify-between p-3 bg-purple-50 rounded-lg">
                                <div class="flex items-center gap-2">
                                    <i class="fas fa-credit-card text-brand-purple"></i>
                                    <div>
                                        <div class="text-xs font-semibold text-dark">Original Payment</div>
                                        <div class="text-[10px] text-gray-500">Card, Bank, Crypto</div>
                                    </div>
                                </div>
                                <span class="text-[10px] text-gray-500">3-5 days</span>
                            </div>
                            
                            <div class="flex items-center justify-between p-3 bg-orange-50 rounded-lg border-2 border-orange-200">
                                <div class="flex items-center gap-2">
                                    <i class="fas fa-bolt text-cta-orange"></i>
                                    <div>
                                        <div class="text-xs font-semibold text-dark">Wallet Credit</div>
                                        <div class="text-[10px] text-gray-500">Instant for next order</div>
                                    </div>
                                </div>
                                <span class="status-badge status-eligible">Instant</span>
                            </div>
                        </div>

                        <div class="mt-4 p-3 bg-gray-50 rounded-lg text-[11px] text-gray-600">
                            <i class="fas fa-info-circle text-brand-purple mr-1"></i>
                            Wallet credit includes 5% bonus on refund amount. Recommended for fastest resolution.
                        </div>
                    </div>

                    <div class="mt-4 glass-card rounded-xl p-4 bg-white">
                        <h3 class="text-sm font-bold text-dark mb-2">Need Help?</h3>
                        <p class="text-[11px] text-gray-600 mb-3">Our support team is available 24/7 to assist with refund inquiries.</p>
                        <div class="flex gap-2">
                            <a href="/contact" class="btn-primary flex-1 text-center justify-center">Contact Support</a>
                            <a href="#" class="btn-secondary flex items-center justify-center w-10">
                                <i class="fab fa-whatsapp"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ -->
    <section class="py-10 bg-white">
        <div class="max-w-6xl mx-auto px-3 sm:px-4 lg:px-6">
            <div class="flex items-end justify-between mb-6 scroll-reveal">
                <div>
                    <div class="micro-label mb-1">FAQ</div>
                    <h2 class="section-title">Common Questions</h2>
                </div>
            </div>

            <div class="grid md:grid-cols-2 gap-3">
                <div class="policy-card scroll-reveal">
                    <h4 class="text-sm font-bold text-dark mb-2">What if my order is partially delivered?</h4>
                    <p class="text-[11px] text-gray-600">Partial refunds are issued proportionally. If 600/1000 followers delivered, you get 40% refund for the undelivered portion.</p>
                </div>
                
                <div class="policy-card scroll-reveal stagger-1">
                    <h4 class="text-sm font-bold text-dark mb-2">Can I cancel an order in progress?</h4>
                    <p class="text-[11px] text-gray-600">Orders can be cancelled within 1 hour of placement or before processing starts. Check order status in your dashboard.</p>
                </div>
                
                <div class="policy-card scroll-reveal stagger-2">
                    <h4 class="text-sm font-bold text-dark mb-2">What about drops after delivery?</h4>
                    <p class="text-[11px] text-gray-600">We offer 30-day refill guarantee. If followers drop within 30 days, we refill free. Refund available if refill fails.</p>
                </div>
                
                <div class="policy-card scroll-reveal stagger-3">
                    <h4 class="text-sm font-bold text-dark mb-2">How do I check refund status?</h4>
                    <p class="text-[11px] text-gray-600">Track in your dashboard under "Support Tickets" or email support@instapadi.com with your order ID for updates.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="py-10 relative bg-purple-50/30">
        <div class="max-w-6xl mx-auto px-3 sm:px-4 lg:px-6">
            <div class="bg-gradient-to-r from-brand-purple to-brand-light rounded-xl p-6 md:p-8 flex flex-col md:flex-row items-center justify-between gap-4 relative overflow-hidden scroll-reveal text-white">
                <div class="relative z-10">
                    <h3 class="text-lg font-bold mb-1">Still have questions?</h3>
                    <p class="text-xs text-purple-100">Our support team is ready to help with your refund inquiry.</p>
                </div>
                <div class="flex gap-2 shrink-0 relative z-10">
                    <a href="/contact" class="bg-white text-brand-purple px-4 py-2 rounded-lg font-bold text-xs hover:bg-purple-50 transition-all">Contact Us</a>
                    <a href="/register" class="bg-white/20 text-white border border-white/30 px-4 py-2 rounded-lg font-bold text-xs hover:bg-white/30 transition-all">Get Started</a>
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
                        <li><a href="/contact" class="hover:text-brand-purple transition-colors">Contact</a></li>
                        <li><a href="#" class="hover:text-brand-purple transition-colors">Help Center</a></li>
                        <li><a href="#" class="text-brand-purple font-medium">Refund Policy</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-xs font-bold mb-2 text-dark">Legal</h4>
                    <ul class="space-y-1.5 text-[11px] text-gray-500">
                        <li><a href="/privacy" class="hover:text-brand-purple transition-colors">Privacy</a></li>
                        <li><a href="/terms" class="hover:text-brand-purple transition-colors">Terms</a></li>
                        <li><a href="/refund" class="text-brand-purple font-medium">Refund</a></li>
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
    </script>
</body>
</html><?php /**PATH /home/aujcshxx/instapadi.digitalonlineproducts.com/resources/views/refund.blade.php ENDPATH**/ ?>