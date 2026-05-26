<!-- resources/views/notifications.blade.php -->
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifications - Instapadi</title>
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
        }
    </style>
</head>
<body class="bg-light-bg min-h-screen pb-28 font-sans antialiased text-gray-800">
    <div class="mobile-frame w-full max-w-mobile mx-auto"
         x-data="{
            activeTab: 'all',
            notifications: [
              { id: '1', type: 'purchase', title: 'Order #1248 Completed', message: 'Your 1,000 Instagram Followers order has been fully delivered.', date: 'Today at 08:24 AM', read: false },
              { id: '2', type: 'payment', title: 'Deposit Successful', message: '₦20,000 added to your wallet + ₦4,000 bonus.', date: 'Yesterday at 3:15 PM', read: false },
              { id: '3', type: 'promo', title: '20% Bonus Activated', message: 'Your first deposit bonus is now active — happy growing!', date: 'Yesterday at 11:42 AM', read: false }
            ],
            markAsRead(id) {
              this.notifications = this.notifications.map(n => n.id === id ? { ...n, read: true } : n);
            },
            markAllRead() {
              this.notifications = this.notifications.map(n => ({ ...n, read: true }));
            },
            getTypeConfig(type) {
                const config = {
                    security: { icon: 'Shield', color: 'text-red-600', bgColor: 'bg-red-100' },
                    purchase: { icon: 'ShoppingBag', color: 'text-purple-600', bgColor: 'bg-purple-100' },
                    payment: { icon: 'CreditCard', color: 'text-green-600', bgColor: 'bg-green-100' },
                    system: { icon: 'Info', color: 'text-blue-600', bgColor: 'bg-blue-100' },
                    promo: { icon: 'Gift', color: 'text-orange-600', bgColor: 'bg-orange-100' }
                };
                return config[type] || config.system;
            }
         }">

        <!-- Fixed Header -->
        <header class="fixed top-0 left-0 right-0 z-50 bg-gradient-to-r from-brand-purple to-purple-dark text-white shadow-xl safe-area-top lg:left-1/2 lg:-translate-x-1/2 lg:max-w-mobile">
            <div class="px-5 py-4 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <a href="javascript:history.back()" class="w-10 h-10 rounded-full bg-white/20 hover:bg-white/30 flex items-center justify-center transition">
                        <i data-lucide="ChevronLeft" class="w-6 h-6"></i>
                    </a>
                    <h1 class="text-xl font-bold">Notifications</h1>
                </div>
                <div class="flex items-center gap-3">
                    <a href="/support" class="w-11 h-11 rounded-full bg-white/20 hover:bg-white/30 flex items-center justify-center">
                        <i data-lucide="Headset" class="w-6 h-6"></i>
                    </a>
                    <a href="/notifications" class="w-11 h-11 rounded-full bg-white/20 hover:bg-white/30 transition flex items-center justify-center relative">
                        <i data-lucide="Bell" class="w-6 h-6"></i>
                        <span x-text="notifications.filter(n => !n.read).length" x-show="notifications.filter(n => !n.read).length > 0"
                              class="absolute -top-0.5 -right-0.5 bg-brand-orange text-white text-xs font-bold min-w-[18px] h-[18px] rounded-full flex items-center justify-center">
                        </span>
                    </a>
                </div>
            </div>
        </header>

        <!-- Tabs + Mark All Read -->
        <div class="sticky top-0 z-40 bg-white border-b border-gray-200 mt-24 lg:mt-0" style="margin-top: 6.5rem;">
            <div class="px-5 flex items-center divide-x divide-gray-200">
                <button @click="activeTab = 'all'"
                        :class="activeTab === 'all' ? 'text-brand-purple font-semibold border-b-2 border-brand-purple' : 'text-muted hover:text-gray-700'"
                        class="flex-1 py-4 text-sm font-medium text-center transition-colors">
                    All
                </button>
                <button @click="activeTab = 'unread'"
                        :class="activeTab === 'unread' ? 'text-brand-purple font-semibold border-b-2 border-brand-purple' : 'text-muted hover:text-gray-700'"
                        class="flex-1 py-4 text-sm font-medium text-center transition-colors relative">
                    Unread
                    <span x-text="notifications.filter(n => !n.read).length" x-show="notifications.filter(n => !n.read).length > 0"
                          class="absolute -top-1 right-4 bg-brand-orange text-white text-xs font-bold px-1.5 rounded-full min-w-[18px] h-5 flex items-center justify-center">
                    </span>
                </button>
                <button @click="markAllRead()" x-show="notifications.filter(n => !n.read).length > 0"
                        class="px-5 py-4 text-sm font-medium text-brand-orange hover:text-orange-700 transition-colors whitespace-nowrap">
                    Mark all read
                </button>
            </div>
        </div>

        <!-- Notifications Content -->
        <main class="px-5 pt-6 pb-10 space-y-4">

            <template x-for="notification in notifications" :key="notification.id">
                <div class="bg-white p-5 rounded-2xl shadow border-l-4 transition-all hover:shadow-md group"
                     :class="{
                       'border-brand-purple': !notification.read,
                       'border-gray-300 opacity-85': notification.read
                     }">
                    <div class="flex items-start gap-4">
                        <div :class="`w-12 h-12 rounded-full flex items-center justify-center ${getTypeConfig(notification.type).bgColor}`">
                            <i :data-lucide="getTypeConfig(notification.type).icon" :class="`w-6 h-6 ${getTypeConfig(notification.type).color}`"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-start justify-between gap-2">
                                <h3 class="font-medium text-base text-gray-900 group-hover:text-brand-purple transition-colors" x-text="notification.title"></h3>
                                <template x-if="!notification.read">
                                    <button @click="markAsRead(notification.id)"
                                            class="text-xs text-brand-purple hover:underline flex-shrink-0">
                                        Mark read
                                    </button>
                                </template>
                            </div>
                            <p class="text-sm text-gray-700 mt-1.5 leading-relaxed" x-text="notification.message"></p>
                            <p class="text-xs text-muted mt-2" x-text="notification.date"></p>
                        </div>
                    </div>
                </div>
            </template>

            <!-- Empty State -->
            <div x-show="notifications.length === 0" class="bg-white p-10 rounded-2xl shadow-lg text-center animate-slide-up">
                <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-5">
                    <i data-lucide="BellOff" class="w-10 h-10 text-muted"></i>
                </div>
                <p class="text-lg font-medium text-gray-700">No notifications yet</p>
                <p class="text-sm text-muted mt-3">
                    We'll let you know when something important happens
                </p>
            </div>

        </main>

        <?php echo $__env->make('partials._bottom-nav', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            lucide.createIcons();
        });
        setTimeout(() => lucide.createIcons(), 500);
    </script>
</body>
</html><?php /**PATH /home/aujcshxx/instapadi.digitalonlineproducts.com/resources/views/notifications.blade.php ENDPATH**/ ?>