<!-- resources/views/account.blade.php -->
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account - Instapadi</title>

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
        .no-scroll-x { overflow-x: hidden; }

        .mobile-frame {
            position: relative;
        }

        /* Desktop: centered mobile frame */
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
                right: auto !important;
                transform: translateX(-50%);
                max-width: 480px;
            }
            .max-w-4xl, .max-w-\[content\] {
                max-width: 100% !important;
            }
        }
    </style>
</head>

<body class="bg-light-bg min-h-screen pb-28 font-sans antialiased text-gray-800"
      x-data="{
        notifications: { inApp: true, email: false },
        balanceHidden: false,
        expanded: null
      }">

    <div class="mobile-frame w-full max-w-mobile">

        <!-- Fixed Header -->
        <header class="fixed top-0 left-0 right-0 z-50 bg-gradient-to-r from-brand-purple to-purple-dark text-white shadow-xl safe-area-top">
            <div class="px-4 sm:px-6 py-4 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <a href="javascript:history.back()" class="w-10 h-10 rounded-full bg-white/20 hover:bg-white/30 flex items-center justify-center transition">
                        <i data-lucide="ChevronLeft" class="w-6 h-6"></i>
                    </a>
                    <h1 class="text-xl sm:text-2xl font-bold">Account</h1>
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

        <!-- Main Content – reduced top space (pt-20 instead of pt-28) -->
        <main class="px-4 sm:px-6 py-8 space-y-6 pt-20">
            <!-- Profile Card -->
            <div class="bg-gradient-to-br from-brand-purple to-purple-dark p-6 rounded-2xl text-white shadow-lg">
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 bg-white rounded-full flex items-center justify-center text-brand-purple font-bold text-xl shadow-md">
                        U
                    </div>
                    <div class="flex-1 min-w-0">
                        <h3 class="text-lg font-bold truncate">Demo User</h3>
                        <p class="text-purple-200 text-sm truncate">demo@instapadi.com</p>
                    </div>
                </div>
                <div class="flex gap-6 mt-6 pt-4 border-t border-white/20">
                    <div class="flex-1">
                        <p class="text-purple-200 text-xs mb-1">Balance</p>
                        <div class="flex items-center gap-2">
                            <p class="text-xl font-bold" x-text="balanceHidden ? '****' : '₦50,000.00'"></p>
                            <button @click="balanceHidden = !balanceHidden" class="w-6 h-6 rounded-full bg-white/20 hover:bg-white/30 flex items-center justify-center">
                                <i x-show="!balanceHidden" data-lucide="Eye" class="w-4 h-4"></i>
                                <i x-show="balanceHidden" data-lucide="EyeOff" class="w-4 h-4"></i>
                            </button>
                        </div>
                    </div>
                    <div class="flex-1">
                        <p class="text-purple-200 text-xs mb-1">Orders</p>
                        <p class="text-xl font-bold">12</p>
                    </div>
                </div>
            </div>

            <!-- Account Sections (Accordion Style) -->
            <div class="space-y-3">
                <!-- Profile Information -->
                <div class="bg-white rounded-xl shadow overflow-hidden">
                    <button @click="expanded = expanded === 'profile' ? null : 'profile'"
                            class="w-full p-4 flex items-center justify-between text-left hover:bg-purple-soft/10 transition-colors">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-purple-100 flex items-center justify-center text-brand-purple">
                                <i data-lucide="User" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <p class="font-medium text-gray-800">Profile Information</p>
                                <p class="text-xs text-muted">Demo User • demo@instapadi.com</p>
                            </div>
                        </div>
                        <i data-lucide="ChevronDown" class="w-5 h-5 text-gray-400 transition-transform" :class="{ 'rotate-180': expanded === 'profile' }"></i>
                    </button>
                    <div x-show="expanded === 'profile'" x-transition class="px-4 pb-5">
                        <div class="space-y-4 pt-4 border-t">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                                <input type="text" value="Demo User" class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-brand-purple focus:ring-2 focus:ring-purple-soft/30">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                                <input type="email" value="demo@instapadi.com" class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-brand-purple focus:ring-2 focus:ring-purple-soft/30">
                            </div>
                            <button class="w-full py-3 bg-brand-purple text-white rounded-xl font-medium hover:bg-purple-dark transition">
                                Save Changes
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Security Section -->
                <div class="bg-white rounded-xl shadow overflow-hidden">
                    <button @click="expanded = expanded === 'security' ? null : 'security'"
                            class="w-full p-4 flex items-center justify-between text-left hover:bg-purple-soft/10 transition-colors">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-purple-100 flex items-center justify-center text-brand-purple">
                                <i data-lucide="Shield" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <p class="font-medium text-gray-800">Security</p>
                                <p class="text-xs text-muted">Change password and PIN</p>
                            </div>
                        </div>
                        <i data-lucide="ChevronDown" class="w-5 h-5 text-gray-400 transition-transform" :class="{ 'rotate-180': expanded === 'security' }"></i>
                    </button>
                    <div x-show="expanded === 'security'" x-transition class="px-4 pb-5">
                        <div class="space-y-5 pt-4 border-t">
                            <div class="space-y-3">
                                <h4 class="font-medium text-gray-800">Change Password</h4>
                                <input type="password" placeholder="Current Password" class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-brand-purple focus:ring-2 focus:ring-purple-soft/30">
                                <input type="password" placeholder="New Password" class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-brand-purple focus:ring-2 focus:ring-purple-soft/30">
                                <input type="password" placeholder="Confirm New Password" class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-brand-purple focus:ring-2 focus:ring-purple-soft/30">
                                <button class="w-full py-3 bg-brand-purple text-white rounded-xl font-medium hover:bg-purple-dark transition">
                                    Update Password
                                </button>
                            </div>
                            <div class="space-y-3 pt-4 border-t">
                                <h4 class="font-medium text-gray-800">Change PIN</h4>
                                <input type="password" placeholder="Current PIN" class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-brand-purple focus:ring-2 focus:ring-purple-soft/30">
                                <input type="password" placeholder="New 4-digit PIN" maxlength="4" class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-brand-purple focus:ring-2 focus:ring-purple-soft/30">
                                <button class="w-full py-3 bg-brand-purple text-white rounded-xl font-medium hover:bg-purple-dark transition">
                                    Update PIN
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Privacy Section -->
                <div class="bg-white rounded-xl shadow overflow-hidden">
                    <button @click="expanded = expanded === 'privacy' ? null : 'privacy'"
                            class="w-full p-4 flex items-center justify-between text-left hover:bg-purple-soft/10 transition-colors">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-purple-100 flex items-center justify-center text-brand-purple">
                                <i data-lucide="Lock" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <p class="font-medium text-gray-800">Privacy</p>
                                <p class="text-xs text-muted">Privacy policy & delete account</p>
                            </div>
                        </div>
                        <i data-lucide="ChevronDown" class="w-5 h-5 text-gray-400 transition-transform" :class="{ 'rotate-180': expanded === 'privacy' }"></i>
                    </button>
                    <div x-show="expanded === 'privacy'" x-transition class="px-4 pb-5">
                        <div class="space-y-5 pt-4 border-t">
                            <div>
                                <h4 class="font-medium text-gray-800 mb-2">Privacy Policy</h4>
                                <p class="text-sm text-gray-600">We value your privacy. Your data is encrypted and never shared without consent.</p>
                                <a href="#" class="text-brand-purple text-sm font-medium hover:underline mt-2 inline-block">
                                    View Full Policy
                                </a>
                            </div>
                            <div class="pt-4 border-t">
                                <h4 class="font-medium text-red-600 mb-2">Delete Account</h4>
                                <p class="text-sm text-gray-600 mb-3">
                                    This action is permanent and cannot be undone.
                                </p>
                                <button class="w-full py-3 bg-red-50 text-red-600 rounded-xl font-medium hover:bg-red-100 transition">
                                    Delete My Account
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Notifications Settings -->
            <div class="bg-white rounded-xl shadow p-5">
                <div class="flex items-center gap-3 mb-4">
                    <i data-lucide="Bell" class="w-5 h-5 text-brand-purple"></i>
                    <h3 class="font-medium text-gray-800">Notifications</h3>
                </div>
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <i data-lucide="Smartphone" class="w-5 h-5 text-muted"></i>
                            <span class="text-gray-700">In-app</span>
                        </div>
                        <button @click="notifications.inApp = !notifications.inApp"
                                :class="notifications.inApp ? 'bg-brand-purple' : 'bg-gray-300'"
                                class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors focus:outline-none">
                            <span :class="notifications.inApp ? 'translate-x-6' : 'translate-x-1'"
                                  class="inline-block h-4 w-4 transform rounded-full bg-white transition-transform"></span>
                        </button>
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <i data-lucide="Mail" class="w-5 h-5 text-muted"></i>
                            <span class="text-gray-700">Email</span>
                        </div>
                        <button @click="notifications.email = !notifications.email"
                                :class="notifications.email ? 'bg-brand-purple' : 'bg-gray-300'"
                                class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors focus:outline-none">
                            <span :class="notifications.email ? 'translate-x-6' : 'translate-x-1'"
                                  class="inline-block h-4 w-4 transform rounded-full bg-white transition-transform"></span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Sign Out -->
          <form method="POST" action="<?php echo e(route('logout')); ?>">
    <?php echo csrf_field(); ?>
    <button type="submit" class="w-full flex items-center justify-center gap-3 p-4 bg-red-50 text-red-600 rounded-xl font-medium hover:bg-red-100 transition-colors">
        <i data-lucide="LogOut" class="w-5 h-5"></i>
        Sign Out
    </button>
</form>

            <!-- App Version -->
            <p class="text-center text-xs text-muted pt-6">Instapadi v1.0.0</p>
        </main>

        <?php echo $__env->make('partials._bottom-nav', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>

    <!-- Initialize Lucide Icons -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            lucide.createIcons();
        });
        setTimeout(() => lucide.createIcons(), 300);
        setTimeout(() => lucide.createIcons(), 800);
    </script>
</body>
</html><?php /**PATH /home/aujcshxx/instapadi.digitalonlineproducts.com/resources/views/account.blade.php ENDPATH**/ ?>