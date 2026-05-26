<!-- resources/views/support.blade.php -->
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Support - Instapadi</title>

    <!-- Poppins font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'brand-purple': '#5100CB',
                        'brand-orange': '#FF6200',
                        'light-bg': '#FAFAFF',
                        'muted': '#6B7280',
                        'card-bg': '#FFFFFF',
                    },
                    fontFamily: {
                        sans: ['Poppins', 'system-ui', 'sans-serif'],
                    },
                    maxWidth: {
                        'mobile': '480px'
                    }
                }
            }
        }
    </script>

    <!-- Lucide icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        @keyframes slide-up { from { opacity:0; transform:translateY(20px); } to { opacity:1; transform:translateY(0); } }
        .animate-slide-up { animation:slide-up 0.7s ease-out forwards; }
        .safe-area-bottom { padding-bottom: env(safe-area-inset-bottom); }
        .safe-area-top { padding-top: env(safe-area-inset-top); }
        body, html { overflow-x: hidden; }

        .mobile-frame {
            position: relative;
        }

        /* Desktop: centered phone frame – header spans full frame width */
        @media (min-width: 1024px) {
            body {
                background: #eef0f6;
                display: flex;
                justify-content: center;
                align-items: flex-start;
            }
            .mobile-frame {
                width: 480px;
                min-height: 100vh;
                margin: 40px 0;
                border-radius: 28px;
                overflow: hidden;
                background: #FAFAFF;
                box-shadow: 0 40px 100px rgba(0,0,0,0.25), 0 15px 40px rgba(0,0,0,0.15);
            }
            header.fixed,
            nav.fixed.bottom-0 {
                width: 480px !important;
                left: 50% !important;
                transform: translateX(-50%);
                max-width: 480px;
            }
            /* Force content inside frame */
            main, main > *, section, .grid, .space-y-10 > * {
                max-width: 100% !important;
                width: 100% !important;
                margin-left: 0 !important;
                margin-right: 0 !important;
            }
            /* Header internal padding – matches historypage */
            header > div {
                padding-left: 1rem !important;  /* px-4 */
                padding-right: 1.5rem !important; /* sm:px-6 */
            }
        }

        /* Modals inside frame on desktop */
        .support-modal-backdrop {
            position: absolute;
            inset: 0;
            z-index: 50;
            background: rgba(0,0,0,0.6);
            display: flex;
            align-items: flex-end;
            justify-content: center;
        }

        @media (max-width: 1023px) {
            .support-modal-backdrop {
                position: fixed !important;
            }
        }
    </style>
</head>

<body class="bg-light-bg min-h-screen pb-28 font-sans antialiased text-gray-800 no-scroll-x"
      x-data="{
        showChat: false,
        showTicket: false,
        ticketSubmitted: false,
        faqOpen: false,
        expandedFaq: null
      }">

    <div class="mobile-frame w-full max-w-mobile">

        <!-- Header – identical to historypage (fixed, full span) -->
        <header class="fixed top-0 left-0 right-0 z-50 bg-gradient-to-r from-brand-purple to-indigo-700 text-white shadow-xl safe-area-top">
            <div class="px-4 sm:px-6 py-4 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <a href="javascript:history.back()" class="w-10 h-10 rounded-full bg-white/20 hover:bg-white/30 flex items-center justify-center transition">
                        <i data-lucide="ChevronLeft" class="w-6 h-6"></i>
                    </a>
                    <h1 class="text-xl sm:text-2xl font-bold">Support</h1>
                </div>
                <div class="flex items-center gap-3">
                    <a href="/support" class="w-11 h-11 rounded-full bg-white/20 hover:bg-white/30 transition flex items-center justify-center">
                        <i data-lucide="Headset" class="w-6 h-6"></i>
                    </a>
                    <a href="/notifications" class="w-11 h-11 rounded-full bg-white/20 hover:bg-white/30 transition flex items-center justify-center relative">
                        <i data-lucide="Bell" class="w-6 h-6"></i>
                        <span class="absolute -top-0.5 -right-0.5 bg-brand-orange text-white text-xs font-bold min-w-[18px] h-[18px] rounded-full flex items-center justify-center">
                            3
                        </span>
                    </a>
                </div>
            </div>
        </header>

        <!-- Main Content – constrained inside frame -->
        <main class="px-5 py-8 space-y-10 pt-24">
            <!-- Support Options -->
            <section class="animate-slide-up">
                <div class="grid grid-cols-2 gap-4">
                    <button @click="showChat = true" class="bg-white p-5 rounded-2xl shadow hover:shadow-xl transition-all flex flex-col items-center gap-3 active:scale-95">
                        <div class="w-16 h-16 rounded-full bg-purple-100 flex items-center justify-center text-purple-600">
                            <i data-lucide="MessageCircle" class="w-8 h-8"></i>
                        </div>
                        <div class="text-center">
                            <h4 class="font-semibold text-gray-800">Live Chat</h4>
                            <p class="text-xs text-muted mt-1">Real-time support</p>
                        </div>
                    </button>

                    <a href="mailto:support@instapadi.com" class="bg-white p-5 rounded-2xl shadow hover:shadow-xl transition-all flex flex-col items-center gap-3 active:scale-95">
                        <div class="w-16 h-16 rounded-full bg-orange-100 flex items-center justify-center text-orange-600">
                            <i data-lucide="Mail" class="w-8 h-8"></i>
                        </div>
                        <div class="text-center">
                            <h4 class="font-semibold text-gray-800">Email Support</h4>
                            <p class="text-xs text-muted mt-1">Detailed inquiries</p>
                        </div>
                    </a>

                    <button @click="faqOpen = !faqOpen; expandedFaq = null" class="bg-white p-5 rounded-2xl shadow hover:shadow-xl transition-all flex flex-col items-center gap-3 active:scale-95">
                        <div class="w-16 h-16 rounded-full bg-blue-100 flex items-center justify-center text-blue-600">
                            <i data-lucide="HelpCircle" class="w-8 h-8"></i>
                        </div>
                        <div class="text-center">
                            <h4 class="font-semibold text-gray-800">FAQs</h4>
                            <p class="text-xs text-muted mt-1">Common questions</p>
                        </div>
                    </button>

                    <button @click="showTicket = true" class="bg-white p-5 rounded-2xl shadow hover:shadow-xl transition-all flex flex-col items-center gap-3 active:scale-95">
                        <div class="w-16 h-16 rounded-full bg-green-100 flex items-center justify-center text-green-600">
                            <i data-lucide="Ticket" class="w-8 h-8"></i>
                        </div>
                        <div class="text-center">
                            <h4 class="font-semibold text-gray-800">Submit Ticket</h4>
                            <p class="text-xs text-muted mt-1">Report issues</p>
                        </div>
                    </button>
                </div>
            </section>

            <!-- FAQs Section -->
            <section class="animate-slide-up" x-show="faqOpen" x-transition>
                <h3 class="text-xl font-bold text-gray-900 mb-5">Frequently Asked Questions</h3>
                <div class="space-y-3">
                    <!-- FAQ 1 -->
                    <div class="bg-white rounded-xl shadow overflow-hidden">
                        <button @click="expandedFaq = expandedFaq === 'q1' ? null : 'q1'" class="w-full p-4 flex items-center justify-between text-left">
                            <span class="font-medium text-gray-800">How long does delivery take?</span>
                            <i data-lucide="ChevronDown" class="w-5 h-5 text-gray-400 transition-transform" :class="{ 'rotate-180': expandedFaq === 'q1' }"></i>
                        </button>
                        <div x-show="expandedFaq === 'q1'" x-transition class="px-4 pb-4 text-sm text-gray-600">
                            Delivery times vary by service. Most orders start within minutes and complete within the specified timeframe (e.g., 1-5K per day for followers). Track progress in real-time from your order details.
                        </div>
                    </div>

                    <!-- FAQ 2 -->
                    <div class="bg-white rounded-xl shadow overflow-hidden">
                        <button @click="expandedFaq = expandedFaq === 'q2' ? null : 'q2'" class="w-full p-4 flex items-center justify-between text-left">
                            <span class="font-medium text-gray-800">Are the followers real?</span>
                            <i data-lucide="ChevronDown" class="w-5 h-5 text-gray-400 transition-transform" :class="{ 'rotate-180': expandedFaq === 'q2' }"></i>
                        </button>
                        <div x-show="expandedFaq === 'q2'" x-transition class="px-4 pb-4 text-sm text-gray-600">
                            We offer different quality tiers. Premium services provide high-quality, real-looking accounts with refill guarantee. Start with smaller packages to test quality.
                        </div>
                    </div>

                    <!-- FAQ 3 -->
                    <div class="bg-white rounded-xl shadow overflow-hidden">
                        <button @click="expandedFaq = expandedFaq === 'q3' ? null : 'q3'" class="w-full p-4 flex items-center justify-between text-left">
                            <span class="font-medium text-gray-800">What is your refund policy?</span>
                            <i data-lucide="ChevronDown" class="w-5 h-5 text-gray-400 transition-transform" :class="{ 'rotate-180': expandedFaq === 'q3' }"></i>
                        </button>
                        <div x-show="expandedFaq === 'q3'" x-transition class="px-4 pb-4 text-sm text-gray-600">
                            If we cannot deliver within the promised timeframe, you're eligible for a full refund. Refunds process to your wallet in 24-48 hours. Partial refunds available for undelivered portions.
                        </div>
                    </div>

                    <!-- FAQ 4 -->
                    <div class="bg-white rounded-xl shadow overflow-hidden">
                        <button @click="expandedFaq = expandedFaq === 'q4' ? null : 'q4'" class="w-full p-4 flex items-center justify-between text-left">
                            <span class="font-medium text-gray-800">Is my account safe?</span>
                            <i data-lucide="ChevronDown" class="w-5 h-5 text-gray-400 transition-transform" :class="{ 'rotate-180': expandedFaq === 'q4' }"></i>
                        </button>
                        <div x-show="expandedFaq === 'q4'" x-transition class="px-4 pb-4 text-sm text-gray-600">
                            We use safe, guideline-compliant delivery methods. Use drip-feed for large orders. Never share your password.
                        </div>
                    </div>

                    <!-- FAQ 5 -->
                    <div class="bg-white rounded-xl shadow overflow-hidden">
                        <button @click="expandedFaq = expandedFaq === 'q5' ? null : 'q5'" class="w-full p-4 flex items-center justify-between text-left">
                            <span class="font-medium text-gray-800">How do I add funds to my wallet?</span>
                            <i data-lucide="ChevronDown" class="w-5 h-5 text-gray-400 transition-transform" :class="{ 'rotate-180': expandedFaq === 'q5' }"></i>
                        </button>
                        <div x-show="expandedFaq === 'q5'" x-transition class="px-4 pb-4 text-sm text-gray-600">
                            Add funds via bank transfer, card, or crypto. Go to "Add Fund", select method. Card payments credit instantly.
                        </div>
                    </div>

                    <!-- FAQ 6 -->
                    <div class="bg-white rounded-xl shadow overflow-hidden">
                        <button @click="expandedFaq = expandedFaq === 'q6' ? null : 'q6'" class="w-full p-4 flex items-center justify-between text-left">
                            <span class="font-medium text-gray-800">Can I cancel an order?</span>
                            <i data-lucide="ChevronDown" class="w-5 h-5 text-gray-400 transition-transform" :class="{ 'rotate-180': expandedFaq === 'q6' }"></i>
                        </button>
                        <div x-show="expandedFaq === 'q6'" x-transition class="px-4 pb-4 text-sm text-gray-600">
                            Orders can be cancelled within 1 hour if processing hasn't started. Once delivery begins, cancellation is not possible — partial refund may apply.
                        </div>
                    </div>

                    <!-- FAQ 7 -->
                    <div class="bg-white rounded-xl shadow overflow-hidden">
                        <button @click="expandedFaq = expandedFaq === 'q7' ? null : 'q7'" class="w-full p-4 flex items-center justify-between text-left">
                            <span class="font-medium text-gray-800">How do I track my order?</span>
                            <i data-lucide="ChevronDown" class="w-5 h-5 text-gray-400 transition-transform" :class="{ 'rotate-180': expandedFaq === 'q7' }"></i>
                        </button>
                        <div x-show="expandedFaq === 'q7'" x-transition class="px-4 pb-4 text-sm text-gray-600">
                            Go to "History" in your dashboard. Each order shows real-time progress, delivery speed, and completion status.
                        </div>
                    </div>

                    <!-- FAQ 8 -->
                    <div class="bg-white rounded-xl shadow overflow-hidden">
                        <button @click="expandedFaq = expandedFaq === 'q8' ? null : 'q8'" class="w-full p-4 flex items-center justify-between text-left">
                            <span class="font-medium text-gray-800">What payment methods do you accept?</span>
                            <i data-lucide="ChevronDown" class="w-5 h-5 text-gray-400 transition-transform" :class="{ 'rotate-180': expandedFaq === 'q8' }"></i>
                        </button>
                        <div x-show="expandedFaq === 'q8'" x-transition class="px-4 pb-4 text-sm text-gray-600">
                            We accept bank transfers, debit/credit cards, PayPal, and cryptocurrency (Bitcoin, USDT, etc.). Select your method at checkout.
                        </div>
                    </div>

                    <!-- FAQ 9 -->
                    <div class="bg-white rounded-xl shadow overflow-hidden">
                        <button @click="expandedFaq = expandedFaq === 'q9' ? null : 'q9'" class="w-full p-4 flex items-center justify-between text-left">
                            <span class="font-medium text-gray-800">Why was my order cancelled?</span>
                            <i data-lucide="ChevronDown" class="w-5 h-5 text-gray-400 transition-transform" :class="{ 'rotate-180': expandedFaq === 'q9' }"></i>
                        </button>
                        <div x-show="expandedFaq === 'q9'" x-transition class="px-4 pb-4 text-sm text-gray-600">
                            Orders may be cancelled due to insufficient balance, invalid target link, platform restrictions, or suspicious activity. You'll receive a notification with the reason.
                        </div>
                    </div>

                    <!-- FAQ 10 -->
                    <div class="bg-white rounded-xl shadow overflow-hidden">
                        <button @click="expandedFaq = expandedFaq === 'q10' ? null : 'q10'" class="w-full p-4 flex items-center justify-between text-left">
                            <span class="font-medium text-gray-800">Do you offer refill guarantees?</span>
                            <i data-lucide="ChevronDown" class="w-5 h-5 text-gray-400 transition-transform" :class="{ 'rotate-180': expandedFaq === 'q10' }"></i>
                        </button>
                        <div x-show="expandedFaq === 'q10'" x-transition class="px-4 pb-4 text-sm text-gray-600">
                            Yes — most follower and like services include a 30-day refill guarantee. Check the service description for details. Refills are automatic if drop occurs.
                        </div>
                    </div>
                </div>
            </section>

            <!-- Contact Info -->
            <section class="animate-slide-up bg-white rounded-2xl shadow p-6">
                <h3 class="font-semibold text-gray-800 mb-4">Contact Information</h3>
                <div class="space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-lg bg-purple-100 flex items-center justify-center">
                            <i data-lucide="Mail" class="w-5 h-5 text-purple-600"></i>
                        </div>
                        <div>
                            <p class="text-xs text-muted">Email</p>
                            <p class="font-medium text-gray-800">support@instapadi.com</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-lg bg-green-100 flex items-center justify-center">
                            <i data-lucide="Clock" class="w-5 h-5 text-green-600"></i>
                        </div>
                        <div>
                            <p class="text-xs text-muted">Support Hours</p>
                            <p class="font-medium text-gray-800">24/7 Live Support</p>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <?php echo $__env->make('partials._bottom-nav', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

        <!-- Live Chat Modal -->
        <div x-show="showChat" class="support-modal-backdrop" @click.away="showChat = false">
            <div class="bg-white w-full max-w-lg rounded-t-3xl overflow-hidden h-[80vh] flex flex-col" @click.stop>
                <div class="p-4 border-b border-gray-100 flex items-center justify-between bg-brand-purple text-white">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-white/20 flex items-center justify-center">
                            <i data-lucide="MessageCircle" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <p class="font-semibold">Live Support</p>
                            <p class="text-xs text-purple-200">Online • Usually replies in 2 min</p>
                        </div>
                    </div>
                    <button @click="showChat = false" class="w-8 h-8 rounded-full bg-white/20 hover:bg-white/30 flex items-center justify-center">
                        <i data-lucide="X" class="w-5 h-5"></i>
                    </button>
                </div>
                <div class="flex-1 p-4 bg-gray-50 overflow-y-auto">
                    <div class="bg-white p-3 rounded-xl rounded-tl-none max-w-[80%] shadow-sm">
                        <p class="text-sm text-gray-700">Hello! Welcome to Instapadi support. How can I help you today?</p>
                        <p class="text-xs text-gray-400 mt-1">Just now</p>
                    </div>
                </div>
                <div class="p-4 bg-white border-t border-gray-100">
                    <div class="flex gap-2">
                        <input type="text" placeholder="Type your message..." class="flex-1 px-4 py-3 bg-gray-100 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-brand-purple">
                        <button class="w-12 h-12 bg-brand-purple text-white rounded-xl flex items-center justify-center hover:bg-indigo-700">
                            <i data-lucide="Send" class="w-5 h-5"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Ticket Modal -->
        <div x-show="showTicket" class="support-modal-backdrop" @click.away="showTicket = false">
            <div class="bg-white w-full max-w-lg rounded-t-3xl overflow-hidden" @click.stop>
                <div class="p-4 border-b border-gray-100 flex items-center justify-between">
                    <h3 class="text-lg font-bold text-gray-800">Submit Support Ticket</h3>
                    <button @click="showTicket = false" class="w-8 h-8 rounded-full bg-gray-100 hover:bg-gray-200 flex items-center justify-center">
                        <i data-lucide="X" class="w-5 h-5 text-gray-600"></i>
                    </button>
                </div>
                <div x-show="!ticketSubmitted" class="p-6 space-y-5">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Subject</label>
                        <input type="text" placeholder="What is your issue about?" class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-brand-purple focus:ring-2 focus:ring-purple-100">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Message</label>
                        <textarea rows="5" placeholder="Describe your issue in detail..." class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-brand-purple focus:ring-2 focus:ring-purple-100 resize-none"></textarea>
                    </div>
                    <button @click="ticketSubmitted = true" class="w-full py-4 bg-brand-purple text-white rounded-xl font-semibold hover:bg-indigo-700 transition">
                        Submit Ticket
                    </button>
                </div>
                <div x-show="ticketSubmitted" class="p-10 text-center">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i data-lucide="CheckCircle2" class="w-8 h-8 text-green-600"></i>
                    </div>
                    <h4 class="text-xl font-bold text-gray-800 mb-2">Ticket Submitted!</h4>
                    <p class="text-gray-500">We'll get back to you within 24 hours.</p>
                    <button @click="showTicket = false; ticketSubmitted = false" class="mt-6 px-8 py-3 bg-brand-purple text-white rounded-xl font-medium hover:bg-indigo-700">
                        Close
                    </button>
                </div>
            </div>
        </div>

    </div>

    <!-- Lucide Icons -->
    <script>
        document.addEventListener('DOMContentLoaded', () => lucide.createIcons());
        setTimeout(() => lucide.createIcons(), 300);
        setTimeout(() => lucide.createIcons(), 800);
    </script>
</body>
</html><?php /**PATH /home/aujcshxx/instapadi.digitalonlineproducts.com/resources/views/support.blade.php ENDPATH**/ ?>