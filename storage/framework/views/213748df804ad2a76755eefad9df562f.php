<!-- resources/views/dashboard.blade.php -->
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instapadi Dashboard</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'brand-purple': '#5100CB',
                        'purple-dark': '#5506CC',
                        'purple-mid': '#6965C4',
                        'purple-soft': '#605CB9',
                        'brand-orange': '#EA580C',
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
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        @keyframes slide-up { from { opacity:0; transform:translateY(20px); } to { opacity:1; transform:translateY(0); } }
        .animate-slide-up { animation:slide-up 0.7s ease-out forwards; }
        .safe-area-bottom { padding-bottom: env(safe-area-inset-bottom); }
        .safe-area-top { padding-top: env(safe-area-inset-top); }
        body, html { overflow-x: hidden; }

        .mobile-frame {
            position: relative;
        }

        /* Desktop: centered phone frame */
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
            main, main > *, section, .grid, .space-y-8 > * {
                max-width: 100% !important;
                width: 100% !important;
                margin-left: 0 !important;
                margin-right: 0 !important;
            }
            header > div {
                padding-left: 20px !important;
                padding-right: 20px !important;
            }
        }
    </style>
</head>

<body class="bg-light-bg min-h-screen pb-28 font-sans antialiased text-gray-800">

    <div class="mobile-frame w-full max-w-mobile">

        <!-- Fixed Header -->
        <header class="fixed top-0 left-0 right-0 z-50 bg-gradient-to-r from-brand-purple to-indigo-700 text-white shadow-xl safe-area-top">
            <div class="px-5 py-4 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center font-bold text-brand-purple">
                        DU
                    </div>
                    <div>
                        <h1 class="text-lg font-bold">Hello, Demo</h1>
                        <p class="text-xs opacity-80">Your social media growth hub</p>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <a href="/support" class="w-11 h-11 rounded-full bg-white/20 hover:bg-white/30 flex items-center justify-center transition">
                        <i data-lucide="Headset" class="w-6 h-6"></i>
                    </a>
                    <a href="/notifications" class="w-11 h-11 rounded-full bg-white/20 hover:bg-white/30 flex items-center justify-center relative">
                        <i data-lucide="Bell" class="w-6 h-6"></i>
                        <span class="absolute -top-0.5 -right-0.5 bg-brand-orange text-white text-xs font-bold min-w-[18px] h-[18px] rounded-full flex items-center justify-center">
                            3
                        </span>
                    </a>
                </div>
            </div>
        </header>

        <!-- Wallet Card – reduced space on desktop (mt-20), increased on mobile (mt-28) -->
        <div class="px-5 mt-28 lg:mt-20">
            <div class="rounded-2xl p-6 shadow-2xl bg-gradient-to-br from-brand-purple to-purple-dark text-white relative overflow-hidden">
                <div class="flex justify-between items-center mb-5">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-full bg-white/20 flex items-center justify-center">
                            <i data-lucide="Wallet" class="w-6 h-6"></i>
                        </div>
                        <span class="text-base font-medium">Wallet Balance</span>
                    </div>
                    <a href="/transactionhistory" class="text-sm opacity-90 hover:opacity-100 flex items-center gap-1.5">
                        <i data-lucide="History" class="w-4 h-4"></i>
                        Transaction History
                    </a>
                </div>

                <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-6">
                    <div>
                        <div class="text-3xl font-extrabold">₦50,000.00</div>
                        <div class="text-xs opacity-80 mt-1">NGN • 1 USD ≈ ₦1,500</div>
                    </div>
                    <a href="/addfund"
                       class="px-6 py-3 bg-brand-orange text-white font-semibold rounded-xl shadow-lg hover:bg-orange-600 transition active:scale-95 text-sm">
                        + Add Fund
                    </a>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <main class="px-5 py-8 space-y-8">
            <!-- Select Platform -->
            <section class="animate-slide-up">
                <div class="flex justify-between mb-5">
                    <h3 class="text-xl font-bold">Select Platform</h3>
                    <span class="text-brand-purple font-medium text-sm">12+ Platforms</span>
                </div>
                <div class="grid grid-cols-3 gap-4">
                    <a href="#" class="flex flex-col items-center gap-2 p-4 bg-white rounded-2xl shadow hover:shadow-md transition">
                        <div class="w-14 h-14 rounded-full bg-gradient-to-br from-pink-500 to-purple-600 flex items-center justify-center text-white">
                            <i data-lucide="Instagram" class="w-6 h-6"></i>
                        </div>
                        <span class="text-sm font-medium">Instagram</span>
                    </a>
                    <a href="#" class="flex flex-col items-center gap-2 p-4 bg-white rounded-2xl shadow hover:shadow-md transition">
                        <div class="w-14 h-14 rounded-full bg-black flex items-center justify-center text-white">
                            <i data-lucide="Music" class="w-6 h-6"></i>
                        </div>
                        <span class="text-sm font-medium">TikTok</span>
                    </a>
                    <a href="#" class="flex flex-col items-center gap-2 p-4 bg-white rounded-2xl shadow hover:shadow-md transition">
                        <div class="w-14 h-14 rounded-full bg-red-600 flex items-center justify-center text-white">
                            <i data-lucide="Youtube" class="w-6 h-6"></i>
                        </div>
                        <span class="text-sm font-medium">YouTube</span>
                    </a>
                    <a href="/moreplatforms" class="flex flex-col items-center gap-2 p-4 bg-white rounded-2xl shadow hover:shadow-md transition">
                        <div class="w-14 h-14 rounded-full gradient-brand flex items-center justify-center text-white text-2xl font-bold">+</div>
                        <span class="text-sm font-medium">More</span>
                    </a>
                </div>
            </section>

            <!-- Special Offer -->
            <section class="animate-slide-up">
                <div class="rounded-2xl p-6 bg-gradient-to-br from-brand-purple to-purple-dark text-white shadow-2xl">
                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-6">
                        <div>
                            <span class="uppercase text-xs opacity-90">Special Offer</span>
                            <h3 class="text-lg font-bold mt-1">Get 20% Bonus on Your First Deposit!</h3>
                            <p class="text-sm opacity-90 mt-2">Boost your social media growth today</p>
                        </div>
                        <a href="/addfund"
                           class="px-6 py-3 bg-brand-orange text-white font-semibold rounded-xl shadow-lg hover:bg-orange-600 transition active:scale-95 text-sm whitespace-nowrap">
                            Deposit Now →
                        </a>
                    </div>
                </div>
            </section>

            <!-- Recent Activity -->
            <section class="animate-slide-up">
                <div class="flex justify-between mb-5">
                    <h3 class="text-xl font-bold">Recent Activity</h3>
                    <a href="/historypage" class="text-brand-purple font-medium text-sm hover:underline">View All</a>
                </div>
                <div class="space-y-4">
                    <!-- Instagram Followers -->
                    <div class="p-5 bg-white rounded-2xl shadow flex items-center justify-between hover:bg-purple-soft/5 transition">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-full bg-gradient-to-br from-pink-500 to-purple-600 flex items-center justify-center text-white">
                                <i data-lucide="Instagram" class="w-6 h-6"></i>
                            </div>
                            <div>
                                <p class="font-medium">1,000 Instagram Followers</p>
                                <p class="text-xs text-muted">Feb 27, 2026 • Completed</p>
                            </div>
                        </div>
                        <span class="text-red-600 font-semibold text-sm">-₦4,800</span>
                    </div>

                    <!-- TikTok Views -->
                    <div class="p-5 bg-white rounded-2xl shadow flex items-center justify-between hover:bg-purple-soft/5 transition">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-full bg-black flex items-center justify-center text-white">
                                <i data-lucide="Music" class="w-6 h-6"></i>
                            </div>
                            <div>
                                <p class="font-medium">5,000 TikTok Views</p>
                                <p class="text-xs text-muted">Feb 25, 2026 • Completed</p>
                            </div>
                        </div>
                        <span class="text-red-600 font-semibold text-sm">-₦2,500</span>
                    </div>

                    <!-- YouTube Subscribers -->
                    <div class="p-5 bg-white rounded-2xl shadow flex items-center justify-between hover:bg-purple-soft/5 transition">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-full bg-red-600 flex items-center justify-center text-white">
                                <i data-lucide="Youtube" class="w-6 h-6"></i>
                            </div>
                            <div>
                                <p class="font-medium">2,000 YouTube Subscribers</p>
                                <p class="text-xs text-muted">Feb 22, 2026 • Processing</p>
                            </div>
                        </div>
                        <span class="text-yellow-500 font-semibold text-sm">-₦8,000</span>
                    </div>

                    <!-- Wallet Funding -->
                    <div class="p-5 bg-white rounded-2xl shadow flex items-center justify-between hover:bg-purple-soft/5 transition">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-full bg-gradient-to-r from-brand-purple to-indigo-700 flex items-center justify-center text-white">
                                <i data-lucide="Wallet" class="w-6 h-6"></i>
                            </div>
                            <div>
                                <p class="font-medium">Wallet Funding</p>
                                <p class="text-xs text-muted">Feb 20, 2026 • Successful</p>
                            </div>
                        </div>
                        <span class="text-green-600 font-semibold text-sm">+₦20,000</span>
                    </div>

                    <!-- Twitter/X Likes -->
                    <div class="p-5 bg-white rounded-2xl shadow flex items-center justify-between hover:bg-purple-soft/5 transition">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-full bg-gray-900 flex items-center justify-center text-white">
                                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="font-medium">3,000 Twitter Likes</p>
                                <p class="text-xs text-muted">Feb 18, 2026 • Completed</p>
                            </div>
                        </div>
                        <span class="text-red-600 font-semibold text-sm">-₦1,900</span>
                    </div>
                </div>
            </section>
        </main>

        <!-- Bottom Nav -->
        <?php echo $__env->make('partials._bottom-nav', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    </div>

    <!-- Lucide Icons -->
    <script>
        document.addEventListener('DOMContentLoaded', () => lucide.createIcons());
        setTimeout(() => lucide.createIcons(), 300);
        setTimeout(() => lucide.createIcons(), 800);
    </script>
</body>
</html><?php /**PATH /home/aujcshxx/instapadi.digitalonlineproducts.com/resources/views/home.blade.php ENDPATH**/ ?>