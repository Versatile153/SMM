<!-- resources/views/transaction-detail.blade.php -->
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaction Details - Instapadi</title>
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
            copied: false,
            transaction: {
              id: 'TX987654321',
              amount: 4800,
              type: 'debit',
              status: 'completed',
              date: 'Feb 28, 2026 at 08:24 AM',
              description: 'Instagram Followers Purchase (1,000 followers)',
              currency: 'NGN',
              reference: 'BANK-TRANSFER-REF-987654'
            },
            relatedOrder: {
              id: 'ORD-456789',
              service: { name: 'Instagram Followers - Premium Quality' },
              quantity: 1000,
              status: 'completed'
            }
         }">

        <!-- Fixed Header -->
        <header class="fixed top-0 left-0 right-0 z-50 bg-gradient-to-r from-brand-purple to-purple-dark text-white shadow-xl safe-area-top lg:left-1/2 lg:-translate-x-1/2 lg:max-w-mobile">
            <div class="px-5 py-4 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <a href="javascript:history.back()" class="w-10 h-10 rounded-full bg-white/20 hover:bg-white/30 flex items-center justify-center transition">
                        <i data-lucide="ChevronLeft" class="w-6 h-6"></i>
                    </a>
                    <h1 class="text-xl font-bold">Transaction Details</h1>
                </div>
                <div class="flex items-center gap-3">
                    <a href="/support" class="w-11 h-11 rounded-full bg-white/20 hover:bg-white/30 flex items-center justify-center">
                        <i data-lucide="Headset" class="w-6 h-6"></i>
                    </a>
                    <a href="/notifications" class="w-11 h-11 rounded-full bg-white/20 hover:bg-white/30 flex items-center justify-center relative">
                        <i data-lucide="Bell" class="w-6 h-6"></i>
                        <span x-text="3" class="absolute -top-0.5 -right-0.5 bg-brand-orange text-white text-xs font-bold min-w-[18px] h-[18px] rounded-full flex items-center justify-center">
                        </span>
                    </a>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="px-5 pt-28 pb-10 space-y-6">

            <!-- Status Card -->
            <div class="bg-white rounded-2xl shadow border border-gray-100 p-6 text-center animate-slide-up">
                <div :class="`w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 ${transaction.type === 'credit' ? 'bg-green-100' : 'bg-red-100'}`">
                    <i :data-lucide="transaction.type === 'credit' ? 'ArrowDownLeft' : 'ArrowUpRight'"
                       :class="`w-8 h-8 ${transaction.type === 'credit' ? 'text-green-600' : 'text-red-600'}`"></i>
                </div>
                <p :class="`text-sm font-medium mb-2 ${transaction.type === 'credit' ? 'text-green-600' : 'text-red-600'}`">
                    <span x-text="transaction.type === 'credit' ? 'Received' : 'Paid'"></span>
                </p>
                <h2 class="text-4xl font-extrabold text-gray-900 mb-1">
                    <span x-text="transaction.type === 'credit' ? '+' : '-'"></span>
                    <span x-text="transaction.amount.toLocaleString()"></span>
                </h2>
                <p class="text-sm text-muted" x-text="transaction.date"></p>
            </div>

            <!-- Transaction Details -->
            <div class="bg-white rounded-2xl shadow border border-gray-100 p-6 animate-slide-up">
                <h3 class="font-bold text-lg text-gray-900 mb-5">Transaction Details</h3>
                <div class="space-y-5 divide-y divide-gray-100">
                    <div class="flex justify-between items-center pt-1">
                        <span class="text-sm text-muted">Type</span>
                        <span class="text-sm font-medium text-gray-900 uppercase" x-text="transaction.type === 'credit' ? 'Deposit' : 'Order Payment'"></span>
                    </div>
                    <div class="flex justify-between items-center pt-4">
                        <span class="text-sm text-muted">Transaction ID</span>
                        <div class="flex items-center gap-2">
                            <span class="text-sm font-medium text-gray-900" x-text="transaction.id"></span>
                            <button @click="
                                navigator.clipboard.writeText(transaction.id);
                                copied = true;
                                setTimeout(() => copied = false, 2000);
                            " class="w-8 h-8 rounded-full bg-gray-100 hover:bg-gray-200 flex items-center justify-center transition-colors">
                                <i x-show="!copied" data-lucide="Copy" class="w-4 h-4 text-muted"></i>
                                <i x-show="copied" data-lucide="Check" class="w-4 h-4 text-green-600"></i>
                            </button>
                        </div>
                    </div>
                    <div class="flex justify-between items-center pt-4">
                        <span class="text-sm text-muted">Date & Time</span>
                        <span class="text-sm font-medium text-gray-900" x-text="transaction.date"></span>
                    </div>
                    <div class="flex justify-between items-start pt-4">
                        <span class="text-sm text-muted">Description</span>
                        <span class="text-sm font-medium text-gray-900 text-right max-w-[65%]" x-text="transaction.description"></span>
                    </div>
                    <div class="flex justify-between items-center pt-4">
                        <span class="text-sm text-muted">Status</span>
                        <span :class="`px-3.5 py-1 rounded-full text-xs font-medium ${
                            transaction.status === 'completed' ? 'bg-green-100 text-green-700' :
                            transaction.status === 'pending' ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700'
                        }`">
                            <span x-text="transaction.status.charAt(0).toUpperCase() + transaction.status.slice(1)"></span>
                        </span>
                    </div>
                </div>
            </div>

            <!-- Related Order (shown only for debit transactions) -->
            <template x-if="transaction.type === 'debit' && relatedOrder">
                <div class="bg-white rounded-2xl shadow border border-gray-100 p-6 animate-slide-up">
                    <h3 class="font-bold text-lg text-gray-900 mb-5">Related Order</h3>
                    <div class="space-y-5 divide-y divide-gray-100">
                        <div class="flex justify-between items-center pt-1">
                            <span class="text-sm text-muted">Order ID</span>
                            <span class="text-sm font-medium text-gray-900" x-text="relatedOrder.id"></span>
                        </div>
                        <div class="flex justify-between items-center pt-4">
                            <span class="text-sm text-muted">Service</span>
                            <span class="text-sm font-medium text-gray-900 text-right max-w-[65%]" x-text="relatedOrder.service.name"></span>
                        </div>
                        <div class="flex justify-between items-center pt-4">
                            <span class="text-sm text-muted">Quantity</span>
                            <span class="text-sm font-medium text-gray-900" x-text="relatedOrder.quantity.toLocaleString()"></span>
                        </div>
                        <div class="flex justify-between items-center pt-4">
                            <span class="text-sm text-muted">Order Status</span>
                            <span :class="`px-3.5 py-1 rounded-full text-xs font-medium capitalize ${
                                relatedOrder.status === 'completed' ? 'bg-green-100 text-green-700' :
                                relatedOrder.status === 'processing' ? 'bg-blue-100 text-blue-700' :
                                relatedOrder.status === 'pending' ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700'
                            }`">
                                <span x-text="relatedOrder.status"></span>
                            </span>
                        </div>
                    </div>
                    <a href="#" class="mt-6 block w-full py-4 bg-purple-50 text-brand-purple rounded-xl font-medium text-center hover:bg-purple-100 transition-colors">
                        View Order Details
                        <i data-lucide="ExternalLink" class="inline-block w-4 h-4 ml-2"></i>
                    </a>
                </div>
            </template>

            <!-- Deposit Information (shown only for credit transactions) -->
            <template x-if="transaction.type === 'credit'">
                <div class="bg-white rounded-2xl shadow border border-gray-100 p-6 animate-slide-up">
                    <h3 class="font-bold text-lg text-gray-900 mb-5">Deposit Information</h3>
                    <div class="space-y-5">
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-muted">Payment Method</span>
                            <span class="text-sm font-medium text-gray-900">Bank Transfer</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-muted">Reference</span>
                            <span class="text-sm font-medium text-gray-900" x-text="transaction.reference"></span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-muted">Currency</span>
                            <span class="text-sm font-medium text-gray-900" x-text="transaction.currency"></span>
                        </div>
                    </div>
                </div>
            </template>

            <!-- Amount Summary -->
            <div class="bg-white rounded-2xl shadow border border-gray-100 p-6 animate-slide-up">
                <h3 class="font-bold text-lg text-gray-900 mb-5">Amount Summary</h3>
                <div class="space-y-5">
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-muted">Amount</span>
                        <span class="text-base font-medium text-gray-900" x-text="transaction.amount.toLocaleString()"></span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-muted">Type</span>
                        <span :class="`text-base font-medium ${transaction.type === 'credit' ? 'text-green-600' : 'text-red-600'}`">
                            <span x-text="transaction.type.charAt(0).toUpperCase() + transaction.type.slice(1)"></span>
                        </span>
                    </div>
                </div>
            </div>

        </main>

        <?php echo $__env->make('partials._bottom-nav', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    </div>

    <!-- Lucide initialization -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            lucide.createIcons();
        });
        setTimeout(() => lucide.createIcons(), 500);
    </script>
</body>
</html><?php /**PATH /home/aujcshxx/instapadi.digitalonlineproducts.com/resources/views/transactiondetails.blade.php ENDPATH**/ ?>