<!-- resources/views/historypage.blade.php -->
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order History - Instapadi</title>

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
                        'content': 'min(100% - 2rem, 1150px)',
                        'mobile': '480px'  // ← added for frame consistency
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
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

        .mobile-frame {
            position: relative; /* ← needed for modal positioning */
        }

        /* Desktop → centered mobile frame (same as order page & dashboard) */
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
                box-shadow:
                    0 40px 100px rgba(0,0,0,0.25),
                    0 15px 40px rgba(0,0,0,0.15);
            }
            header.fixed,
            nav.fixed.bottom-0 {
                width: 480px !important;
                left: 50% !important;
                right: auto !important;
                transform: translateX(-50%);
                max-width: 480px;
            }
            .max-w-\[content\],
            .max-w-6xl, .max-w-5xl, .max-w-4xl {
                max-width: 100% !important;
            }
        }

        /* Filter modal contained in frame on desktop, full fixed on mobile */
        .filter-modal-backdrop {
            position: absolute;
            inset: 0;
            z-index: 50;
            background: rgba(0,0,0,0.6);
            display: flex;
            align-items: flex-end;
        }

        @media (max-width: 1023px) {
            .filter-modal-backdrop {
                position: fixed !important;
            }
        }
    </style>
</head>

<body class="bg-light-bg min-h-screen pb-32 font-sans antialiased text-gray-800 no-scroll-x"
      x-data="{
        searchTerm: '',
        filterStatus: 'all',
        showFilterModal: false,
        orders: [
          { id: 'ORD-123456', service: { name: 'Instagram Followers - Premium', platform: { id: 'instagram' } }, status: 'completed', date: 'Feb 28, 2026', price: 8500 },
          { id: 'ORD-789012', service: { name: 'TikTok Views - High Speed', platform: { id: 'tiktok' } }, status: 'processing', date: 'Feb 27, 2026', price: 1200 },
          { id: 'ORD-345678', service: { name: 'YouTube Subscribers', platform: { id: 'youtube' } }, status: 'pending', date: 'Feb 26, 2026', price: 4500 },
          { id: 'ORD-901234', service: { name: 'Twitter Followers', platform: { id: 'twitter' } }, status: 'failed', date: 'Feb 25, 2026', price: 3200 },
          { id: 'ORD-567890', service: { name: 'Facebook Likes', platform: { id: 'facebook' } }, status: 'cancelled', date: 'Feb 24, 2026', price: 1800 }
        ],
        get filteredOrders() {
          return this.orders.filter(order => {
            const serviceName = order.service?.name || '';
            const platformId = order.service?.platform?.id || '';
            const matchesSearch =
              serviceName.toLowerCase().includes(this.searchTerm.toLowerCase()) ||
              order.id.toLowerCase().includes(this.searchTerm.toLowerCase()) ||
              platformId.toLowerCase().includes(this.searchTerm.toLowerCase());
            const matchesStatus = this.filterStatus === 'all' || order.status === this.filterStatus;
            return matchesSearch && matchesStatus;
          });
        },
        getPlatformIcon(id) {
          const icons = {
            instagram: 'Instagram',
            tiktok: 'Users',
            youtube: 'Youtube',
            twitter: 'Twitter',
            facebook: 'Facebook',
            whatsapp: 'MessageCircle',
            telegram: 'Send',
            spotify: 'Headphones',
            twitch: 'Gamepad2',
            reddit: 'MessageSquare',
            linkedin: 'Linkedin',
            discord: 'Users',
            snapchat: 'Ghost',
            google: 'Chrome',
            website: 'Globe',
            threads: 'AtSign'
          };
          return icons[id] || 'Globe';
        },
        getPlatformGradient(id) {
          const gradients = {
            instagram: 'from-pink-500 to-purple-600',
            tiktok: 'from-black to-gray-900',
            youtube: 'from-red-600 to-red-500',
            twitter: 'from-blue-400 to-blue-600',
            facebook: 'from-blue-700 to-blue-900',
            whatsapp: 'from-green-500 to-green-600',
            telegram: 'from-blue-500 to-cyan-500',
            spotify: 'from-green-500 to-emerald-600',
            twitch: 'from-purple-600 to-purple-800',
            reddit: 'from-orange-500 to-red-600',
            linkedin: 'from-blue-700 to-blue-900',
            discord: 'from-indigo-500 to-indigo-700',
            snapchat: 'from-yellow-400 to-yellow-500',
            google: 'from-blue-500 to-red-500',
            website: 'from-gray-500 to-gray-700',
            threads: 'from-gray-800 to-black'
          };
          return gradients[id] || 'from-gray-400 to-gray-600';
        },
        getStatusBadge(status) {
          const configs = {
            pending: { bg: 'bg-yellow-100', text: 'text-yellow-700', label: 'Pending', icon: 'Clock' },
            processing: { bg: 'bg-blue-100', text: 'text-blue-700', label: 'Processing', icon: 'RefreshCw' },
            completed: { bg: 'bg-green-100', text: 'text-green-700', label: 'Completed', icon: 'CheckCircle2' },
            successful: { bg: 'bg-green-100', text: 'text-green-700', label: 'Completed', icon: 'CheckCircle2' },
            failed: { bg: 'bg-red-100', text: 'text-red-700', label: 'Failed', icon: 'XCircle' },
            cancelled: { bg: 'bg-gray-100', text: 'text-gray-700', label: 'Cancelled', icon: 'XCircle' }
          };
          return configs[status] || configs.pending;
        },
        viewOrder(order) {
          alert(`Viewing order: ${order.id}\nService: ${order.service?.name || 'Unknown'}\nStatus: ${order.status}`);
        }
      }">

    <div class="mobile-frame w-full max-w-mobile">

        <!-- Fixed Header -->
        <header class="fixed top-0 left-0 right-0 z-50 bg-gradient-to-r from-brand-purple to-indigo-700 text-white shadow-xl safe-area-top">
            <div class="px-4 sm:px-6 py-4 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <a href="javascript:history.back()" class="w-10 h-10 rounded-full bg-white/20 hover:bg-white/30 flex items-center justify-center transition">
                        <i data-lucide="ChevronLeft" class="w-6 h-6"></i>
                    </a>
                    <h1 class="text-xl sm:text-2xl font-bold">Order History</h1>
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

        <!-- Main Content -->
        <main class="px-4 sm:px-6 pt-24 pb-32 space-y-6">
            <!-- Search + Filter -->
            <div class="flex gap-3 animate-slide-up">
                <div class="flex-1 relative">
                    <i data-lucide="Search" class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-muted"></i>
                    <input type="text" x-model="searchTerm" placeholder="Search orders..."
                           class="w-full pl-12 pr-4 py-4 bg-white border border-gray-200 rounded-xl text-base focus:outline-none focus:border-brand-purple focus:ring-2 focus:ring-purple-100">
                </div>
                <button @click="showFilterModal = true"
                        :class="filterStatus !== 'all' ? 'bg-brand-purple text-white' : 'bg-white border border-gray-200 text-muted'"
                        class="w-14 h-14 rounded-xl flex items-center justify-center transition-all hover:shadow-md">
                    <i data-lucide="Filter" class="w-6 h-6"></i>
                </button>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-4 gap-3 animate-slide-up">
                <div class="bg-white p-4 rounded-2xl shadow-md text-center">
                    <p class="text-xl font-bold text-gray-900" x-text="orders.length"></p>
                    <p class="text-xs text-muted">Total</p>
                </div>
                <div class="bg-white p-4 rounded-2xl shadow-md text-center">
                    <p class="text-xl font-bold text-green-600" x-text="orders.filter(o => o.status === 'completed' || o.status === 'successful').length"></p>
                    <p class="text-xs text-muted">Done</p>
                </div>
                <div class="bg-white p-4 rounded-2xl shadow-md text-center">
                    <p class="text-xl font-bold text-blue-600" x-text="orders.filter(o => o.status === 'processing').length"></p>
                    <p class="text-xs text-muted">Active</p>
                </div>
                <div class="bg-white p-4 rounded-2xl shadow-md text-center">
                    <p class="text-xl font-bold text-yellow-600" x-text="orders.filter(o => o.status === 'pending').length"></p>
                    <p class="text-xs text-muted">Pending</p>
                </div>
            </div>

            <!-- Orders List -->
            <div class="space-y-4 animate-slide-up">
                <template x-for="order in filteredOrders" :key="order.id">
                    <button @click="viewOrder(order)" class="w-full bg-white p-5 rounded-2xl shadow-md flex items-center gap-4 transition-all hover:shadow-lg hover:bg-gray-50">
                        <!-- Platform Icon -->
                        <div :class="`w-14 h-14 rounded-xl flex items-center justify-center text-white shadow-md bg-gradient-to-br ${getPlatformGradient(order.service?.platform?.id || 'instagram')}`">
                            <i :data-lucide="getPlatformIcon(order.service?.platform?.id || 'instagram')" class="w-7 h-7"></i>
                        </div>
                        <!-- Order Info -->
                        <div class="flex-1 min-w-0">
                            <p class="font-semibold text-base text-gray-900 truncate" x-text="order.service?.name || 'Order'"></p>
                            <div class="flex items-center gap-2 mt-1">
                                <span :class="`px-3 py-1 rounded-full text-xs font-medium flex items-center gap-1.5 ${getStatusBadge(order.status).bg} ${getStatusBadge(order.status).text}`">
                                    <i :data-lucide="getStatusBadge(order.status).icon" class="w-4 h-4"></i>
                                    <span x-text="getStatusBadge(order.status).label"></span>
                                </span>
                                <span class="text-xs text-muted" x-text="order.date"></span>
                            </div>
                        </div>
                        <!-- Price & Arrow -->
                        <div class="text-right">
                            <p class="font-bold text-lg text-gray-900">
                                ₦<span x-text="order.price.toLocaleString()"></span>
                            </p>
                            <i data-lucide="ChevronRight" class="w-5 h-5 text-muted mt-1"></i>
                        </div>
                    </button>
                </template>

                <!-- Empty State -->
                <template x-if="filteredOrders.length === 0">
                    <div class="bg-white p-10 rounded-2xl shadow-lg text-center animate-slide-up">
                        <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-5">
                            <i data-lucide="ShoppingBag" class="w-10 h-10 text-muted"></i>
                        </div>
                        <p class="text-xl font-medium text-gray-700">No orders found</p>
                        <p class="text-sm text-muted mt-3">
                            <template x-if="searchTerm || filterStatus !== 'all'">
                                Try adjusting your search or filters
                            </template>
                            <template x-if="!searchTerm && filterStatus === 'all'">
                                Your orders will appear here
                            </template>
                        </p>
                    </div>
                </template>
            </div>

            <!-- Filter Modal – now contained within .mobile-frame -->
            <template x-if="showFilterModal">
                <div class="filter-modal-backdrop" @click="showFilterModal = false">
                    <div class="w-full bg-white rounded-t-3xl overflow-hidden animate-slide-up" @click.stop>
                        <div class="p-5 border-b border-gray-100">
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-xl font-bold text-gray-900">Filter Orders</h3>
                                <button @click="showFilterModal = false" class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center hover:bg-gray-200 transition-colors">
                                    <i data-lucide="X" class="w-5 h-5 text-gray-700"></i>
                                </button>
                            </div>
                        </div>
                        <div class="p-5 space-y-3">
                            <button @click="filterStatus = 'all'; showFilterModal = false"
                                    :class="filterStatus === 'all' ? 'bg-brand-purple text-white' : 'bg-gray-100 text-gray-700'"
                                    class="w-full p-4 rounded-xl text-left font-medium transition-colors">
                                All Orders
                            </button>
                            <button @click="filterStatus = 'pending'; showFilterModal = false"
                                    :class="filterStatus === 'pending' ? 'bg-yellow-100 text-yellow-700' : 'bg-gray-100 text-gray-700'"
                                    class="w-full p-4 rounded-xl text-left font-medium transition-colors">
                                Pending
                            </button>
                            <button @click="filterStatus = 'processing'; showFilterModal = false"
                                    :class="filterStatus === 'processing' ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-700'"
                                    class="w-full p-4 rounded-xl text-left font-medium transition-colors">
                                Processing
                            </button>
                            <button @click="filterStatus = 'completed'; showFilterModal = false"
                                    :class="filterStatus === 'completed' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700'"
                                    class="w-full p-4 rounded-xl text-left font-medium transition-colors">
                                Completed
                            </button>
                            <button @click="filterStatus = 'failed'; showFilterModal = false"
                                    :class="filterStatus === 'failed' ? 'bg-red-100 text-red-700' : 'bg-gray-100 text-gray-700'"
                                    class="w-full p-4 rounded-xl text-left font-medium transition-colors">
                                Failed
                            </button>
                            <button @click="filterStatus = 'cancelled'; showFilterModal = false"
                                    :class="filterStatus === 'cancelled' ? 'bg-gray-100 text-gray-700' : 'bg-gray-100 text-gray-700'"
                                    class="w-full p-4 rounded-xl text-left font-medium transition-colors">
                                Cancelled
                            </button>
                        </div>
                        <div class="p-5 border-t border-gray-100">
                            <button @click="filterStatus = 'all'; showFilterModal = false"
                                    class="w-full py-3 text-gray-600 font-medium hover:bg-gray-100 rounded-xl transition-colors">
                                Clear Filters
                            </button>
                        </div>
                    </div>
                </div>
            </template>
        </main>

        <?php echo $__env->make('partials._bottom-nav', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    </div>

    <!-- Robust Lucide initialization -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            lucide.createIcons();
        });
        document.addEventListener('alpine:init', () => {
            lucide.createIcons();
        });
        document.addEventListener('alpine:initialized', () => {
            lucide.createIcons();
        });
        setTimeout(() => lucide.createIcons(), 300);
        setTimeout(() => lucide.createIcons(), 800);
        setTimeout(() => lucide.createIcons(), 1500);
        setTimeout(() => lucide.createIcons(), 3000);
    </script>
</body>
</html><?php /**PATH /home/aujcshxx/instapadi.digitalonlineproducts.com/resources/views/historypage.blade.php ENDPATH**/ ?>