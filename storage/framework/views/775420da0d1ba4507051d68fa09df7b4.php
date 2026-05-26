<!-- resources/views/add-fund.blade.php -->
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Funds - Instapadi</title>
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
            step: 'amount',
            amount: '',
            amountCurrency: 'NGN',
            currencyType: null,
            ngnMethod: 'bank',
            cryptoType: 'btc',
            copied: false,
            minAmountNGN: 1500,
            minAmountUSD: 1,
            exchangeRate: 1650,
            get ngnAmount() {
              if (this.amountCurrency === 'NGN') return parseFloat(this.amount) || 0;
              return (parseFloat(this.amount) || 0) * this.exchangeRate;
            },
            get usdAmount() {
              if (this.amountCurrency === 'USD') return parseFloat(this.amount) || 0;
              return (parseFloat(this.amount) || 0) / this.exchangeRate;
            },
            get isValidAmount() {
              return this.amountCurrency === 'NGN'
                ? this.ngnAmount >= this.minAmountNGN
                : this.usdAmount >= this.minAmountUSD;
            },
            handleCurrencySelect(type) {
              this.currencyType = type;
              if (type === 'crypto' && this.amountCurrency === 'NGN' && this.ngnAmount > 0) {
                const usd = this.ngnAmount / this.exchangeRate;
                this.amount = usd.toFixed(2);
                this.amountCurrency = 'USD';
              } else if (type === 'ngn' && this.amountCurrency === 'USD' && this.usdAmount > 0) {
                const ngn = this.usdAmount * this.exchangeRate;
                this.amount = Math.round(ngn).toString();
                this.amountCurrency = 'NGN';
              }
              this.step = 'method';
            },
            handleCopy(text) {
              navigator.clipboard.writeText(text);
              this.copied = true;
              setTimeout(() => this.copied = false, 2000);
            },
            handleAddFunds() {
              alert('Funds added successfully! (Dummy action)');
              history.back();
            },
            cryptoWallets: {
              btc: { address: 'bc1qxy2kgdygjrsqtzq2n0yrf2493p83kkfjhx0wlh', network: 'Bitcoin' },
              usdt: { address: 'TRX7Y8Z9A1B2C3D4E5F6G7H8I9J0K1L2M3N4O5P6Q7', network: 'TRC20' },
              doge: { address: 'D8fZ9aB1cD2eF3gH4iJ5kL6mN7oP8qR9sT0uV1wX2yZ', network: 'Dogecoin' }
            }
         }">

        <!-- Fixed Header -->
        <header class="fixed top-0 left-0 right-0 z-50 bg-gradient-to-r from-brand-purple to-purple-dark text-white shadow-xl safe-area-top lg:left-1/2 lg:-translate-x-1/2 lg:max-w-mobile">
            <div class="px-5 py-4 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <a href="javascript:history.back()" class="w-10 h-10 rounded-full bg-white/20 hover:bg-white/30 flex items-center justify-center transition">
                        <i data-lucide="ChevronLeft" class="w-6 h-6"></i>
                    </a>
                    <h1 class="text-xl font-bold">Add Funds</h1>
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
        <main class="px-5 pt-28 pb-10 space-y-8">

            <!-- Step Indicator -->
            <div class="flex justify-center gap-3 animate-slide-up">
                <template x-for="(s, i) in ['amount', 'currency', 'method', 'payment']" :key="s">
                    <div class="flex items-center gap-1.5">
                        <div :class="`w-7 h-7 rounded-full flex items-center justify-center text-xs font-bold ${
                            step === s ? 'bg-brand-purple text-white' :
                            ['amount','currency','method','payment'].indexOf(step) > i ? 'bg-green-600 text-white' : 'bg-gray-200 text-muted'
                        }`">
                            <template x-if="['amount','currency','method','payment'].indexOf(step) > i">
                                <i data-lucide="Check" class="w-4 h-4"></i>
                            </template>
                            <template x-if="!(['amount','currency','method','payment'].indexOf(step) > i)">
                                <span x-text="i + 1"></span>
                            </template>
                        </div>
                        <template x-if="i < 3">
                            <div :class="`w-6 h-0.5 ${
                                ['amount','currency','method','payment'].indexOf(step) > i ? 'bg-green-600' : 'bg-gray-200'
                            }`"></div>
                        </template>
                    </div>
                </template>
            </div>

            <!-- Step: Amount -->
            <template x-if="step === 'amount'">
                <div class="space-y-6 animate-slide-up">
                    <div class="bg-white p-6 rounded-2xl shadow border border-gray-100">
                        <label class="block text-base font-medium text-gray-700 mb-4">
                            Enter Amount (<span x-text="amountCurrency"></span>)
                        </label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-3xl font-bold text-gray-400">
                                <span x-text="amountCurrency === 'NGN' ? '₦' : '$'"></span>
                            </span>
                            <input type="number" x-model="amount" placeholder="0.00" step="any"
                                   class="w-full pl-16 pr-4 py-5 text-4xl font-bold border-2 border-gray-200 rounded-xl focus:outline-none focus:border-brand-purple focus:ring-2 focus:ring-purple-100">
                        </div>
                        <p class="text-sm text-muted mt-3">
                            Min: <span x-text="amountCurrency === 'NGN' ? '₦1,500' : '$1.00'"></span>
                        </p>
                    </div>

                    <!-- Quick Amounts -->
                    <div class="grid grid-cols-4 gap-3">
                        <template x-if="amountCurrency === 'NGN'">
                            <template x-for="amt in [5000, 10000, 20000, 50000]" :key="amt">
                                <button @click="amount = amt.toString()"
                                        class="py-3 rounded-xl text-sm font-medium bg-white border border-purple-100 text-brand-purple hover:bg-purple-50 transition">
                                    ₦<span x-text="amt.toLocaleString()"></span>
                                </button>
                            </template>
                        </template>
                        <template x-if="amountCurrency === 'USD'">
                            <template x-for="amt in [10, 25, 50, 100]" :key="amt">
                                <button @click="amount = amt.toString()"
                                        class="py-3 rounded-xl text-sm font-medium bg-white border border-purple-100 text-brand-purple hover:bg-purple-50 transition">
                                    $<span x-text="amt"></span>
                                </button>
                            </template>
                        </template>
                    </div>

                    <!-- Currency Toggle -->
                    <div class="flex justify-center gap-4">
                        <button @click="
                            if (amountCurrency === 'USD' && amount) {
                                amount = Math.round(parseFloat(amount) * exchangeRate).toString();
                            }
                            amountCurrency = 'NGN';
                        " :class="amountCurrency === 'NGN' ? 'bg-brand-purple text-white shadow' : 'bg-white border border-gray-200 text-muted'"
                                class="px-10 py-3 rounded-xl font-medium transition-all">
                            NGN
                        </button>
                        <button @click="
                            if (amountCurrency === 'NGN' && amount) {
                                amount = (parseFloat(amount) / exchangeRate).toFixed(2);
                            }
                            amountCurrency = 'USD';
                        " :class="amountCurrency === 'USD' ? 'bg-brand-purple text-white shadow' : 'bg-white border border-gray-200 text-muted'"
                                class="px-10 py-3 rounded-xl font-medium transition-all">
                            USD
                        </button>
                    </div>

                    <!-- Conversion Preview -->
                    <template x-if="amount && parseFloat(amount) > 0">
                        <div class="bg-purple-50/50 p-5 rounded-2xl border border-purple-100 space-y-3">
                            <div class="flex items-center justify-center gap-2 text-brand-purple">
                                <i data-lucide="ArrowLeftRight" class="w-5 h-5"></i>
                                <span class="text-sm font-medium">Preview</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-muted">You pay:</span>
                                <span class="font-semibold">
                                    <span x-text="amountCurrency === 'NGN' ? '₦' : '$'"></span><span x-text="parseFloat(amount).toLocaleString()"></span>
                                </span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-muted">Equivalent:</span>
                                <span class="font-semibold text-brand-purple">
                                    <span x-text="amountCurrency === 'NGN' ? '$' + usdAmount.toFixed(2) : '₦' + ngnAmount.toLocaleString()"></span>
                                </span>
                            </div>
                            <div class="flex justify-between text-sm pt-2 border-t border-purple-200">
                                <span class="text-muted">Wallet receives:</span>
                                <span class="font-bold text-green-600">₦<span x-text="ngnAmount.toLocaleString()"></span></span>
                            </div>
                            <div class="text-xs text-center text-muted pt-1">
                                Rate: 1 USD = ₦<span x-text="exchangeRate.toLocaleString()"></span>
                            </div>
                        </div>
                    </template>

                    <button @click="step = 'currency'" :disabled="!isValidAmount"
                            :class="isValidAmount ? 'bg-brand-orange text-white hover:bg-orange-600 shadow-md' : 'bg-gray-300 text-gray-500 cursor-not-allowed'"
                            class="w-full py-4 rounded-xl font-bold text-lg flex items-center justify-center gap-2 transition-all">
                        Continue
                        <i data-lucide="ArrowRight" class="w-5 h-5"></i>
                    </button>
                </div>
            </template>

            <!-- Step: Currency Type -->
            <template x-if="step === 'currency'">
                <div class="space-y-6 animate-slide-up">
                    <p class="text-center text-muted text-sm">Choose payment currency type</p>
                    <div class="space-y-4">
                        <button @click="handleCurrencySelect('ngn')"
                                :class="currencyType === 'ngn' ? 'border-brand-purple bg-purple-50/60 shadow-sm' : 'border-gray-200 bg-white'"
                                class="w-full p-5 rounded-2xl border-2 flex items-center gap-4 transition-all hover:border-brand-purple hover:shadow">
                            <div class="w-14 h-14 rounded-xl bg-purple-100 flex items-center justify-center">
                                <i data-lucide="Building2" class="w-7 h-7 text-brand-purple"></i>
                            </div>
                            <div class="text-left flex-1">
                                <p class="font-bold text-lg">Nigerian Naira (NGN)</p>
                                <p class="text-sm text-muted">Bank • Card • USSD</p>
                            </div>
                            <i data-lucide="ChevronRight" class="w-5 h-5 text-muted"></i>
                        </button>

                        <button @click="handleCurrencySelect('crypto')"
                                :class="currencyType === 'crypto' ? 'border-brand-orange bg-orange-50/60 shadow-sm' : 'border-gray-200 bg-white'"
                                class="w-full p-5 rounded-2xl border-2 flex items-center gap-4 transition-all hover:border-brand-orange hover:shadow">
                            <div class="w-14 h-14 rounded-xl bg-orange-100 flex items-center justify-center">
                                <i data-lucide="Bitcoin" class="w-7 h-7 text-brand-orange"></i>
                            </div>
                            <div class="text-left flex-1">
                                <p class="font-bold text-lg">Cryptocurrency</p>
                                <p class="text-sm text-muted">BTC • USDT • DOGE</p>
                            </div>
                            <i data-lucide="ChevronRight" class="w-5 h-5 text-muted"></i>
                        </button>
                    </div>

                    <button @click="step = 'amount'" class="w-full py-4 text-muted font-medium rounded-xl hover:bg-gray-50 transition">
                        <i data-lucide="ChevronLeft" class="inline w-5 h-5 mr-2"></i> Back
                    </button>
                </div>
            </template>

            <!-- Step: Payment Method -->
            <template x-if="step === 'method'">
                <div class="space-y-6 animate-slide-up">
                    <p class="text-center text-muted text-sm">Select payment method</p>

                    <template x-if="currencyType === 'ngn'">
                        <div class="space-y-4">
                            <button @click="ngnMethod = 'bank'; step = 'payment'"
                                    :class="ngnMethod === 'bank' ? 'border-brand-purple bg-purple-50/60' : 'border-gray-200 bg-white'"
                                    class="w-full p-5 rounded-2xl border-2 flex items-center gap-4 transition-all hover:border-brand-purple hover:shadow">
                                <div class="w-14 h-14 rounded-xl bg-blue-100 flex items-center justify-center">
                                    <i data-lucide="Building2" class="w-7 h-7 text-blue-600"></i>
                                </div>
                                <div class="flex-1 text-left">
                                    <p class="font-bold text-lg">Bank Transfer</p>
                                    <p class="text-sm text-muted">Direct bank deposit</p>
                                </div>
                                <i data-lucide="ChevronRight" class="w-5 h-5 text-muted"></i>
                            </button>

                            <button @click="ngnMethod = 'card'; step = 'payment'"
                                    :class="ngnMethod === 'card' ? 'border-brand-purple bg-purple-50/60' : 'border-gray-200 bg-white'"
                                    class="w-full p-5 rounded-2xl border-2 flex items-center gap-4 transition-all hover:border-brand-purple hover:shadow opacity-60">
                                <div class="w-14 h-14 rounded-xl bg-purple-100 flex items-center justify-center">
                                    <i data-lucide="CreditCard" class="w-7 h-7 text-brand-purple"></i>
                                </div>
                                <div class="flex-1 text-left">
                                    <p class="font-bold text-lg">Card Payment</p>
                                    <p class="text-sm text-muted">Debit / Credit Card</p>
                                </div>
                                <span class="text-xs bg-gray-200 px-2 py-1 rounded-full">Soon</span>
                            </button>

                            <button @click="ngnMethod = 'ussd'; step = 'payment'"
                                    :class="ngnMethod === 'ussd' ? 'border-brand-purple bg-purple-50/60' : 'border-gray-200 bg-white'"
                                    class="w-full p-5 rounded-2xl border-2 flex items-center gap-4 transition-all hover:border-brand-purple hover:shadow opacity-60">
                                <div class="w-14 h-14 rounded-xl bg-green-100 flex items-center justify-center">
                                    <i data-lucide="Smartphone" class="w-7 h-7 text-green-600"></i>
                                </div>
                                <div class="flex-1 text-left">
                                    <p class="font-bold text-lg">USSD Payment</p>
                                    <p class="text-sm text-muted">*737# etc.</p>
                                </div>
                                <span class="text-xs bg-gray-200 px-2 py-1 rounded-full">Soon</span>
                            </button>
                        </div>
                    </template>

                    <template x-if="currencyType === 'crypto'">
                        <div class="space-y-4">
                            <button @click="cryptoType = 'btc'; step = 'payment'"
                                    :class="cryptoType === 'btc' ? 'border-brand-orange bg-orange-50/60' : 'border-gray-200 bg-white'"
                                    class="w-full p-5 rounded-2xl border-2 flex items-center gap-4 transition-all hover:border-brand-orange hover:shadow">
                                <div class="w-14 h-14 rounded-xl bg-orange-100 flex items-center justify-center">
                                    <i data-lucide="Bitcoin" class="w-7 h-7 text-brand-orange"></i>
                                </div>
                                <div class="flex-1 text-left">
                                    <p class="font-bold text-lg">Bitcoin (BTC)</p>
                                    <p class="text-sm text-muted">Bitcoin Network</p>
                                </div>
                                <i data-lucide="ChevronRight" class="w-5 h-5 text-muted"></i>
                            </button>

                            <button @click="cryptoType = 'usdt'; step = 'payment'"
                                    :class="cryptoType === 'usdt' ? 'border-brand-orange bg-orange-50/60' : 'border-gray-200 bg-white'"
                                    class="w-full p-5 rounded-2xl border-2 flex items-center gap-4 transition-all hover:border-brand-orange hover:shadow">
                                <div class="w-14 h-14 rounded-xl bg-green-100 flex items-center justify-center">
                                    <i data-lucide="CircleDollarSign" class="w-7 h-7 text-green-600"></i>
                                </div>
                                <div class="flex-1 text-left">
                                    <p class="font-bold text-lg">USDT (TRC20)</p>
                                    <p class="text-sm text-muted">Tron Network</p>
                                </div>
                                <i data-lucide="ChevronRight" class="w-5 h-5 text-muted"></i>
                            </button>

                            <button @click="cryptoType = 'doge'; step = 'payment'"
                                    :class="cryptoType === 'doge' ? 'border-brand-orange bg-orange-50/60' : 'border-gray-200 bg-white'"
                                    class="w-full p-5 rounded-2xl border-2 flex items-center gap-4 transition-all hover:border-brand-orange hover:shadow">
                                <div class="w-14 h-14 rounded-xl bg-yellow-100 flex items-center justify-center">
                                    <i data-lucide="Dog" class="w-7 h-7 text-yellow-600"></i>
                                </div>
                                <div class="flex-1 text-left">
                                    <p class="font-bold text-lg">Dogecoin (DOGE)</p>
                                    <p class="text-sm text-muted">Dogecoin Network</p>
                                </div>
                                <i data-lucide="ChevronRight" class="w-5 h-5 text-muted"></i>
                            </button>
                        </div>
                    </template>

                    <button @click="step = 'currency'" class="w-full py-4 text-muted font-medium rounded-xl hover:bg-gray-50 transition">
                        <i data-lucide="ChevronLeft" class="inline w-5 h-5 mr-2"></i> Back
                    </button>
                </div>
            </template>

            <!-- Step: Payment / Confirmation -->
            <template x-if="step === 'payment'">
                <div class="space-y-6 animate-slide-up">
                    <template x-if="currencyType === 'ngn'">
                        <div class="bg-white p-6 rounded-2xl shadow border border-gray-100">
                            <h3 class="font-bold text-xl mb-5" x-text="
                                ngnMethod === 'bank' ? 'Bank Transfer Details' :
                                ngnMethod === 'card' ? 'Card Payment' : 'USSD Payment'
                            "></h3>

                            <template x-if="ngnMethod === 'bank'">
                                <div class="space-y-4">
                                    <div class="p-4 bg-purple-50 rounded-xl">
                                        <p class="text-sm text-muted mb-1">Bank Name</p>
                                        <p class="font-medium">First Bank of Nigeria</p>
                                    </div>
                                    <div class="p-4 bg-purple-50 rounded-xl">
                                        <p class="text-sm text-muted mb-1">Account Name</p>
                                        <p class="font-medium">InstaPadi Ltd</p>
                                    </div>
                                    <div class="p-4 bg-purple-50 rounded-xl flex justify-between items-center">
                                        <div>
                                            <p class="text-sm text-muted mb-1">Account Number</p>
                                            <p class="font-medium text-lg">1234567890</p>
                                        </div>
                                        <button @click="handleCopy('1234567890')"
                                                class="w-10 h-10 rounded-full bg-purple-100 flex items-center justify-center hover:bg-purple-200 transition">
                                            <i x-show="!copied" data-lucide="Copy" class="w-5 h-5 text-brand-purple"></i>
                                            <i x-show="copied" data-lucide="Check" class="w-5 h-5 text-green-600"></i>
                                        </button>
                                    </div>
                                </div>
                            </template>

                            <template x-if="ngnMethod === 'card' || ngnMethod === 'ussd'">
                                <div class="text-center py-10">
                                    <i data-lucide="Construction" class="w-12 h-12 text-muted mx-auto mb-4"></i>
                                    <p class="text-lg font-medium text-gray-700">Coming Soon</p>
                                    <p class="text-sm text-muted mt-2">This payment method will be available shortly.<br>Use Bank Transfer for now.</p>
                                </div>
                            </template>

                            <div class="mt-6 p-4 bg-yellow-50 rounded-xl border border-yellow-100 text-sm text-yellow-800">
                                <strong>Note:</strong> After payment, send proof (screenshot/receipt) to support. Wallet credited within 24 hours.
                            </div>

                            <button @click="handleAddFunds" class="mt-6 w-full py-4 bg-brand-orange text-white rounded-xl font-bold hover:bg-orange-600 transition shadow-md">
                                I've Made Payment
                            </button>
                        </div>
                    </template>

                    <template x-if="currencyType === 'crypto'">
                        <div class="bg-white p-6 rounded-2xl shadow border border-gray-100">
                            <h3 class="font-bold text-xl mb-5" x-text="
                                cryptoType === 'btc' ? 'Bitcoin (BTC)' :
                                cryptoType === 'usdt' ? 'USDT (TRC20)' : 'Dogecoin (DOGE)'
                            "></h3>

                            <div class="flex justify-center mb-6">
                                <div class="w-44 h-44 bg-purple-50 rounded-2xl flex items-center justify-center border border-purple-100">
                                    <i data-lucide="QrCode" class="w-28 h-28 text-brand-purple"></i>
                                </div>
                            </div>

                            <div class="p-4 bg-purple-50 rounded-xl mb-5">
                                <p class="text-sm text-muted mb-1">Wallet Address (<span x-text="cryptoWallets[cryptoType].network"></span>)</p>
                                <div class="flex items-center gap-3">
                                    <p class="font-medium break-all text-sm flex-1" x-text="cryptoWallets[cryptoType].address"></p>
                                    <button @click="handleCopy(cryptoWallets[cryptoType].address)"
                                            class="shrink-0 w-10 h-10 rounded-full bg-purple-100 flex items-center justify-center hover:bg-purple-200 transition">
                                        <i x-show="!copied" data-lucide="Copy" class="w-5 h-5 text-brand-purple"></i>
                                        <i x-show="copied" data-lucide="Check" class="w-5 h-5 text-green-600"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="p-4 bg-green-50 rounded-xl mb-5">
                                <p class="text-sm text-muted mb-1">Amount to Send</p>
                                <p class="text-2xl font-bold text-green-700">$<span x-text="usdAmount.toFixed(2)"></span></p>
                                <p class="text-sm text-green-600 mt-1">≈ ₦<span x-text="ngnAmount.toLocaleString()"></span></p>
                            </div>

                            <div class="p-4 bg-yellow-50 rounded-xl border border-yellow-100 text-sm text-yellow-800">
                                <strong>Important:</strong> Send <strong x-text="cryptoType.toUpperCase()"></strong> only. Wrong coin = permanent loss.
                            </div>

                            <button @click="handleAddFunds" class="mt-6 w-full py-4 bg-brand-orange text-white rounded-xl font-bold hover:bg-orange-600 transition shadow-md">
                                I've Sent the Payment
                            </button>
                        </div>
                    </template>

                    <button @click="step = 'method'" class="w-full py-4 text-muted font-medium rounded-xl hover:bg-gray-50 transition">
                        <i data-lucide="ChevronLeft" class="inline w-5 h-5 mr-2"></i> Back
                    </button>
                </div>
            </template>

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
</html><?php /**PATH /home/aujcshxx/instapadi.digitalonlineproducts.com/resources/views/addfund.blade.php ENDPATH**/ ?>