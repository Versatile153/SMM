<!-- resources/views/transaction-history.blade.php -->
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaction History - Instapadi</title>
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
                        'green-600': '#16a34a',
                        'red-600': '#dc2626',
                        'blue-600': '#2563eb',
                        'yellow-600': '#ca8a04',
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
            searchTerm: '',
            filterType: 'all',
            filterStatus: 'all',
            showFilters: false,
            transactions: [
              { id: 'TX123456', description: 'Instagram Followers Purchase', amount: 4800, type: 'debit', status: 'completed', date: 'Feb 28, 2026', read: false },
              { id: 'TX789012', description: 'Wallet Deposit', amount: 20000, type: 'credit', status: 'completed', date: 'Feb 27, 2026', read: false },
              { id: 'TX345678', description: 'Bonus Credit', amount: 4000, type: 'credit', status: 'completed', date: 'Feb 27, 2026', read: false },
              { id: 'TX901234', description: 'TikTok Likes Order', amount: 1900, type: 'debit', status: 'pending', date: 'Feb 26, 2026', read: false },
              { id: 'TX567890', description: 'Failed Payment Attempt', amount: 1500, type: 'debit', status: 'failed', date: 'Feb 25, 2026', read: false }
            ],
            getTypeConfig(type) {
                const config = {
                    credit: { icon: 'ArrowDown', color: 'text-green-600', bgColor: 'bg-green-100' },
                    debit: { icon: 'ArrowUp', color: 'text-red-600', bgColor: 'bg-red-100' },
                    refund: { icon: 'RefreshCw', color: 'text-blue-600', bgColor: 'bg-blue-100' }
                };
                return config[type] || config.debit;
            }
         }">

        <!-- Fixed Header -->
        <header class="fixed top-0 left-0 right-0 z-50 bg-gradient-to-r from-brand-purple to-purple-dark text-white shadow-xl safe-area-top lg:left-1/2 lg:-translate-x-1/2 lg:max-w-mobile">
            <div class="px-5 py-4 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <a href="javascript:history.back()" class="w-10 h-10 rounded-full bg-white/20 hover:bg-white/30 flex items-center justify-center transition">
                        <i data-lucide="ChevronLeft" class="w-6 h-6"></i>
                    </a>
                    <h1 class="text-xl font-bold">Transactions</h1>
                </div>
                <div class="flex items-center gap-3">
                    <a href="/support" class="w-11 h-11 rounded-full bg-white/20 hover:bg-white/30 flex items-center justify-center">
                        <i data-lucide="Headset" class="w-6 h-6"></i>
                    </a>
                    <a href="/notifications" class="w-11 h-11 rounded-full bg-white/20 hover:bg-white/30 flex items-center justify-center relative">
                        <i data-lucide="Bell" class="w-6 h-6"></i>
                        <span x-text="transactions.filter(n => !n.read).length" x-show="transactions.filter(n => !n.read).length > 0"
                              class="absolute -top-0.5 -right-0.5 bg-brand-orange text-white text-xs font-bold min-w-[18px] h-[18px] rounded-full flex items-center justify-center">
                        </span>
                    </a>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="px-5 pt-28 pb-10 space-y-8">

            <!-- Summary Cards -->
            <div class="grid grid-cols-2 gap-4 animate-slide-up">
                <div class="bg-white p-5 rounded-2xl shadow border border-gray-100">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-10 h-10 rounded-xl bg-green-100 flex items-center justify-center">
                            <i data-lucide="ArrowDown" class="w-5 h-5 text-green-600"></i>
                        </div>
                        <span class="text-sm text-muted">Total In</span>
                    </div>
                    <p class="text-2xl font-bold text-green-600">₦24,000</p>
                </div>
                <div class="bg-white p-5 rounded-2xl shadow border border-gray-100">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-10 h-10 rounded-xl bg-red-100 flex items-center justify-center">
                            <i data-lucide="ArrowUp" class="w-5 h-5 text-red-600"></i>
                        </div>
                        <span class="text-sm text-muted">Total Out</span>
                    </div>
                    <p class="text-2xl font-bold text-red-600">-₦6,700</p>
                </div>
            </div>

            <!-- Search + Filter -->
            <div class="flex gap-3 animate-slide-up">
                <div class="flex-1 relative">
                    <i data-lucide="Search" class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-muted"></i>
                    <input type="text" placeholder="Search transactions..." x-model="searchTerm"
                           class="w-full pl-12 pr-4 py-3.5 bg-white border border-gray-200 rounded-xl text-base focus:outline-none focus:border-brand-purple focus:ring-2 focus:ring-purple-100 transition">
                </div>
                <button @click="showFilters = !showFilters"
                        :class="{ 'bg-brand-purple text-white shadow-md': showFilters || filterType !== 'all' || filterStatus !== 'all', 'bg-white border border-gray-200 text-muted': !(showFilters || filterType !== 'all' || filterStatus !== 'all') }"
                        class="w-14 h-14 rounded-xl flex items-center justify-center transition-all hover:shadow-md">
                    <i data-lucide="Filter" class="w-6 h-6"></i>
                </button>
            </div>

            <!-- Filter Panel (hidden by default) -->
            <div x-show="showFilters" x-transition.origin.top class="bg-white p-6 rounded-2xl shadow-lg space-y-6 animate-slide-up">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-3">Type</label>
                    <div class="flex flex-wrap gap-2">
                        <button @click="filterType = 'all'" :class="filterType === 'all' ? 'bg-brand-purple text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'" class="px-4 py-2 rounded-lg text-sm font-medium transition-colors">All</button>
                        <button @click="filterType = 'credit'" :class="filterType === 'credit' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'" class="px-4 py-2 rounded-lg text-sm font-medium transition-colors">Credit</button>
                        <button @click="filterType = 'debit'" :class="filterType === 'debit' ? 'bg-red-100 text-red-700' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'" class="px-4 py-2 rounded-lg text-sm font-medium transition-colors">Debit</button>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-3">Status</label>
                    <div class="flex flex-wrap gap-2">
                        <button @click="filterStatus = 'all'" :class="filterStatus === 'all' ? 'bg-brand-purple text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'" class="px-4 py-2 rounded-lg text-sm font-medium transition-colors">All</button>
                        <button @click="filterStatus = 'completed'" :class="filterStatus === 'completed' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'" class="px-4 py-2 rounded-lg text-sm font-medium transition-colors">Completed</button>
                        <button @click="filterStatus = 'pending'" :class="filterStatus === 'pending' ? 'bg-yellow-100 text-yellow-700' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'" class="px-4 py-2 rounded-lg text-sm font-medium transition-colors">Pending</button>
                        <button @click="filterStatus = 'failed'" :class="filterStatus === 'failed' ? 'bg-red-100 text-red-700' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'" class="px-4 py-2 rounded-lg text-sm font-medium transition-colors">Failed</button>
                    </div>
                </div>
            </div>

            <!-- Transactions List -->
            <div class="space-y-4 animate-slide-up">
                <template x-for="tx in transactions.filter(tx => {
                    const matchesSearch = tx.description.toLowerCase().includes(searchTerm.toLowerCase()) ||
                                          tx.id.toLowerCase().includes(searchTerm.toLowerCase());
                    const matchesType = filterType === 'all' || tx.type === filterType;
                    const matchesStatus = filterStatus === 'all' || tx.status === filterStatus;
                    return matchesSearch && matchesType && matchesStatus;
                })" :key="tx.id">
                    <a href="/transactiondetails" class="block group">
                        <div class="p-5 bg-white rounded-2xl shadow border-l-4 transition-all group-hover:shadow-md group-hover:bg-purple-soft/5"
                             :class="{
                               'border-green-600': tx.type === 'credit',
                               'border-red-600': tx.type === 'debit',
                               'border-blue-600': tx.type === 'refund'
                             }">
                            <div class="flex items-start justify-between gap-4">
                                <div class="flex items-start gap-4 flex-1">
                                    <div :class="`w-12 h-12 rounded-full flex items-center justify-center ${getTypeConfig(tx.type).bgColor}`">
                                        <i :data-lucide="getTypeConfig(tx.type).icon" :class="`w-6 h-6 ${getTypeConfig(tx.type).color}`"></i>
                                    </div>
                                    <div>
                                        <p class="font-medium text-base group-hover:text-brand-purple transition-colors" x-text="tx.description"></p>
                                        <div class="flex items-center gap-3 mt-1.5 text-xs">
                                            <span :class="`flex items-center gap-1 ${tx.status === 'completed' ? 'text-green-600' : tx.status === 'pending' ? 'text-yellow-600' : 'text-red-600'}`">
                                                <i :data-lucide="tx.status === 'completed' ? 'CheckCircle2' : tx.status === 'pending' ? 'Clock' : 'XCircle'" class="w-4 h-4"></i>
                                                <span x-text="tx.status.charAt(0).toUpperCase() + tx.status.slice(1)"></span>
                                            </span>
                                            <span class="text-muted" x-text="tx.date"></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="text-right shrink-0">
                                    <p :class="`font-bold text-lg ${tx.type === 'credit' ? 'text-green-600' : 'text-red-600'}`"
                                       x-text="(tx.type === 'credit' ? '+' : '-') + '₦' + tx.amount.toLocaleString()"></p>
                                    <p class="text-xs text-muted mt-1" x-text="tx.id"></p>
                                </div>
                            </div>
                        </div>
                    </a>
                </template>

                <!-- Empty State -->
                <div x-show="transactions.filter(tx => {
                    const matchesSearch = tx.description.toLowerCase().includes(searchTerm.toLowerCase()) ||
                                          tx.id.toLowerCase().includes(searchTerm.toLowerCase());
                    const matchesType = filterType === 'all' || tx.type === filterType;
                    const matchesStatus = filterStatus === 'all' || tx.status === filterStatus;
                    return matchesSearch && matchesType && matchesStatus;
                }).length === 0" class="bg-white p-10 rounded-2xl shadow-lg text-center">
                    <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-5">
                        <i data-lucide="RefreshCw" class="w-8 h-8 text-muted"></i>
                    </div>
                    <p class="text-lg font-medium text-gray-700">No transactions found</p>
                    <p class="text-sm text-muted mt-2">
                        <template x-if="searchTerm || filterType !== 'all' || filterStatus !== 'all'">
                            Try adjusting your search or filters
                        </template>
                        <template x-if="!searchTerm && filterType === 'all' && filterStatus === 'all'">
                            Your transactions will appear here
                        </template>
                    </p>
                </div>
            </div>

            <!-- Export Button -->
            <button class="w-full py-4 bg-white border border-gray-200 rounded-xl font-medium text-gray-700 flex items-center justify-center gap-3 hover:bg-gray-50 transition-colors shadow mt-6">
                <i data-lucide="Download" class="w-5 h-5"></i>
                Export Transactions
            </button>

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
</html><?php /**PATH /home/aujcshxx/instapadi.digitalonlineproducts.com/resources/views/transactionhistory.blade.php ENDPATH**/ ?>