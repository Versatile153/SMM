<!-- resources/views/order.blade.php -->
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Order - Instapadi</title>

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
                        'content': 'min(100% - 2rem, 1150px)',
                        'mobile': '480px'
                    },
                    boxShadow: {
                        'card': '0 10px 25px -5px rgba(81, 0, 203, 0.1)',
                        'modal': '0 20px 40px -10px rgba(0, 0, 0, 0.25)',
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
        .input-focus { @apply border-purple-mid ring-2 ring-purple-soft/30 transition-all duration-200; }

        .mobile-frame {
            position: relative; /* ← Important for containing absolute-positioned modal */
        }

        /* Desktop → centered mobile frame */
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

        /* Modal inside frame on desktop, full fixed on small screens */
        .service-modal-backdrop {
            position: absolute;
            inset: 0;
            z-index: 50;
            background: rgba(0,0,0,0.6);
            display: flex;
            align-items: flex-end;
        }

        @media (max-width: 1023px) {
            .service-modal-backdrop {
                position: fixed !important;
            }
        }
    </style>
</head>

<body class="bg-light-bg min-h-screen pb-32 font-sans antialiased text-gray-800 no-scroll-x"
      x-data="{
        selectedPlatform: 'instagram',
        selectedService: null,
        showServiceModal: false,
        link: '',
        quantity: '',
        searchTerm: '',
        errors: {},
        isSubmitting: false,
        recentlyUsed: ['instagram', 'tiktok', 'youtube', 'twitter'],
        platforms: [
          { id: 'instagram', name: 'Instagram', gradient: 'from-pink-500 to-purple-600' },
          { id: 'tiktok', name: 'TikTok', gradient: 'from-black to-gray-900' },
          { id: 'youtube', name: 'YouTube', gradient: 'from-red-600 to-red-500' },
          { id: 'twitter', name: 'Twitter/X', gradient: 'from-blue-400 to-blue-600' },
          { id: 'facebook', name: 'Facebook', gradient: 'from-blue-700 to-blue-900' },
          { id: 'whatsapp', name: 'WhatsApp', gradient: 'from-green-500 to-green-600' },
          { id: 'telegram', name: 'Telegram', gradient: 'from-blue-500 to-cyan-500' },
          { id: 'spotify', name: 'Spotify', gradient: 'from-green-500 to-emerald-600' },
          { id: 'twitch', name: 'Twitch', gradient: 'from-purple-600 to-purple-800' },
          { id: 'reddit', name: 'Reddit', gradient: 'from-orange-500 to-red-600' },
          { id: 'linkedin', name: 'LinkedIn', gradient: 'from-blue-700 to-blue-900' },
          { id: 'discord', name: 'Discord', gradient: 'from-indigo-500 to-indigo-700' },
          { id: 'snapchat', name: 'Snapchat', gradient: 'from-yellow-400 to-yellow-500' },
          { id: 'google', name: 'Google', gradient: 'from-blue-500 to-red-500' },
          { id: 'website', name: 'Website', gradient: 'from-gray-500 to-gray-700' },
          { id: 'threads', name: 'Threads', gradient: 'from-gray-800 to-black' }
        ],
        services: [
          { id: '1', name: 'Instagram Followers - Premium', minQuantity: 100, maxQuantity: 10000, price: 0.85, speed: 'Instant' },
          { id: '2', name: 'Instagram Likes - High Quality', minQuantity: 50, maxQuantity: 5000, price: 0.45, speed: 'Gradual' },
          { id: '3', name: 'TikTok Followers - Real', minQuantity: 200, maxQuantity: 20000, price: 1.20, speed: '3-7 days' },
          { id: '4', name: 'YouTube Views - High Retention', minQuantity: 1000, maxQuantity: 100000, price: 0.008, speed: 'Instant' },
          { id: '5', name: 'Twitter/X Followers', minQuantity: 100, maxQuantity: 5000, price: 2.50, speed: 'Gradual' }
        ],
        get filteredServices() {
          return this.services.filter(s => s.name.toLowerCase().includes(this.searchTerm.toLowerCase()));
        },
        get calculatedPrice() {
          if (!this.selectedService || !this.quantity) return 0;
          return parseInt(this.quantity) * this.selectedService.price;
        },
        get isValid() {
          return this.selectedService && this.link.trim() && this.quantity &&
                 parseInt(this.quantity) >= this.selectedService.minQuantity &&
                 parseInt(this.quantity) <= this.selectedService.maxQuantity &&
                 this.calculatedPrice <= 50000;
        },
        handleSelectPlatform(id) {
          this.selectedPlatform = id;
          this.selectedService = null;
          this.recentlyUsed = [id, ...this.recentlyUsed.filter(p => p !== id)].slice(0, 4);
        },
        handleSelectService(service) {
          this.selectedService = service;
          this.showServiceModal = false;
          this.searchTerm = '';
        },
        validateForm() {
          this.errors = {};
          if (!this.selectedService) this.errors.service = 'Please select a service';
          if (!this.link.trim()) this.errors.link = 'Please enter a valid link';
          if (this.quantity) {
            const qty = parseInt(this.quantity);
            if (isNaN(qty) || qty < this.selectedService?.minQuantity) {
              this.errors.quantity = `Minimum quantity is ${this.selectedService?.minQuantity}`;
            } else if (qty > this.selectedService?.maxQuantity) {
              this.errors.quantity = `Maximum quantity is ${this.selectedService?.maxQuantity}`;
            }
          } else {
            this.errors.quantity = 'Please enter quantity';
          }
          if (this.calculatedPrice > 50000) {
            this.errors.balance = 'Insufficient balance. Please add funds.';
          }
          return Object.keys(this.errors).length === 0;
        },
        submitOrder() {
          if (!this.validateForm()) return;
          this.isSubmitting = true;
          setTimeout(() => {
            alert('Order placed successfully! (Dummy action)');
            this.isSubmitting = false;
            history.back();
          }, 1500);
        }
      }">

    <div class="mobile-frame w-full max-w-mobile">

        <!-- Fixed Header -->
        <header class="fixed top-0 left-0 right-0 z-50 bg-gradient-to-r from-brand-purple to-purple-dark text-white shadow-xl safe-area-top">
            <div class="px-4 sm:px-6 py-4 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <a href="javascript:history.back()" class="w-10 h-10 rounded-full bg-white/20 hover:bg-white/30 flex items-center justify-center transition">
                        <i data-lucide="chevron-left" class="w-6 h-6"></i>
                    </a>
                    <h1 class="text-xl sm:text-2xl font-bold">New Order</h1>
                </div>
                <div class="flex items-center gap-3">
                    <a href="/support" class="w-11 h-11 rounded-full bg-white/20 hover:bg-white/30 transition flex items-center justify-center">
                        <i data-lucide="headset" class="w-6 h-6"></i>
                    </a>
                    <a href="/notifications" class="w-11 h-11 rounded-full bg-white/20 hover:bg-white/30 transition flex items-center justify-center relative">
                        <i data-lucide="bell" class="w-6 h-6"></i>
                        <span class="absolute -top-0.5 -right-0.5 bg-brand-orange text-white text-xs font-bold min-w-[18px] h-[18px] rounded-full flex items-center justify-center">
                            3
                        </span>
                    </a>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="px-4 sm:px-6 pt-24 pb-32 space-y-8">
            <!-- Platform Selection -->
            <section class="animate-slide-up">
                <h3 class="text-xl font-bold text-gray-900 mb-4">Select Platform</h3>
                <div class="bg-white rounded-2xl p-5 shadow-card overflow-x-auto no-scrollbar">
                    <div class="flex gap-5 pb-3">
                        <template x-for="platform in platforms" :key="platform.id">
                            <button @click="handleSelectPlatform(platform.id)"
                                    :class="selectedPlatform === platform.id
                                        ? 'border-2 border-purple-mid bg-purple-soft/10 shadow-lg scale-105'
                                        : 'border border-gray-200 hover:border-purple-soft hover:shadow-md'"
                                    class="flex flex-col items-center gap-2 p-4 rounded-xl min-w-[90px] transition-all duration-300">
                                <div :class="`w-16 h-16 rounded-full flex items-center justify-center text-white shadow-md bg-gradient-to-br ${platform.gradient}`">
                                    <i :data-lucide="platform.id" class="w-8 h-8"></i>
                                </div>
                                <span class="text-xs font-medium text-center text-gray-800 line-clamp-1" x-text="platform.name"></span>
                            </button>
                        </template>
                    </div>
                </div>
            </section>

            <!-- Service Selection -->
            <section class="animate-slide-up">
                <div class="bg-white p-6 rounded-2xl shadow-card">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Select Service</h3>
                    <button @click="showServiceModal = true"
                            :class="selectedService
                                ? 'bg-purple-soft/10 border-purple-mid'
                                : 'border-gray-200 hover:border-purple-soft'"
                            class="w-full p-6 border-2 rounded-xl flex items-center justify-between transition-all duration-300 hover:shadow-md">
                        <div class="flex items-center gap-5">
                            <template x-if="selectedService">
                                <div :class="`w-14 h-14 rounded-xl flex items-center justify-center text-white bg-gradient-to-br ${platforms.find(p => p.id === selectedPlatform)?.gradient || 'from-gray-400 to-gray-600'}`">
                                    <i :data-lucide="selectedPlatform" class="w-7 h-7"></i>
                                </div>
                                <div class="text-left">
                                    <p class="font-semibold text-base text-gray-900" x-text="selectedService.name"></p>
                                    <p class="text-sm text-muted mt-1">
                                        Min: <span x-text="selectedService.minQuantity.toLocaleString()"></span> •
                                        ₦<span x-text="selectedService.price"></span>/unit
                                    </p>
                                </div>
                            </template>
                            <template x-if="!selectedService">
                                <span class="text-muted flex items-center gap-4">
                                    <i data-lucide="search" class="w-6 h-6"></i>
                                    Choose a service plan
                                </span>
                            </template>
                        </div>
                        <i data-lucide="chevron-down" class="w-6 h-6 text-muted"></i>
                    </button>
                    <template x-if="errors.service">
                        <p class="text-red-500 text-sm mt-3 flex items-center gap-2">
                            <i data-lucide="alert-circle" class="w-5 h-5"></i>
                            <span x-text="errors.service"></span>
                        </p>
                    </template>
                </div>
            </section>

            <!-- Order Form -->
            <template x-if="selectedService">
                <div class="bg-white p-6 rounded-2xl shadow-card space-y-8 animate-slide-up">
                    <!-- Link Input -->
                    <div>
                        <label class="block text-base font-medium text-gray-800 mb-3">Profile or Post Link</label>
                        <div class="relative">
                            <i data-lucide="link-2" class="absolute left-4 top-1/2 -translate-y-1/2 w-6 h-6 text-muted"></i>
                            <input type="url" x-model="link" placeholder="https://instagram.com/username"
                                   class="w-full pl-12 pr-5 py-4 border border-gray-200 rounded-xl text-base focus:input-focus">
                        </div>
                        <template x-if="errors.link">
                            <p class="text-red-500 text-sm mt-2 flex items-center gap-2">
                                <i data-lucide="alert-circle" class="w-5 h-5"></i>
                                <span x-text="errors.link"></span>
                            </p>
                        </template>
                    </div>

                    <!-- Quantity Input -->
                    <div>
                        <label class="block text-base font-medium text-gray-800 mb-3">
                            Quantity
                            <span class="text-muted text-sm">(min: <span x-text="selectedService.minQuantity.toLocaleString()"></span>)</span>
                        </label>
                        <div class="relative">
                            <i data-lucide="hash" class="absolute left-4 top-1/2 -translate-y-1/2 w-6 h-6 text-muted"></i>
                            <input type="number" x-model="quantity" placeholder="Enter quantity"
                                   min="selectedService.minQuantity" max="selectedService.maxQuantity"
                                   class="w-full pl-12 pr-5 py-4 border border-gray-200 rounded-xl text-base focus:input-focus">
                        </div>
                        <div class="flex flex-wrap gap-3 mt-4">
                            <button @click="quantity = selectedService.minQuantity.toString()"
                                    class="px-5 py-2.5 text-sm rounded-full bg-purple-soft/20 text-brand-purple hover:bg-purple-soft/30 transition-colors">
                                Min
                            </button>
                            <button @click="quantity = (selectedService.minQuantity * 10).toString()"
                                    class="px-5 py-2.5 text-sm rounded-full bg-purple-soft/20 text-brand-purple hover:bg-purple-soft/30 transition-colors">
                                ×10
                            </button>
                            <button @click="quantity = (selectedService.minQuantity * 100).toString()"
                                    class="px-5 py-2.5 text-sm rounded-full bg-purple-soft/20 text-brand-purple hover:bg-purple-soft/30 transition-colors">
                                ×100
                            </button>
                        </div>
                        <template x-if="errors.quantity">
                            <p class="text-red-500 text-sm mt-3 flex items-center gap-2">
                                <i data-lucide="alert-circle" class="w-5 h-5"></i>
                                <span x-text="errors.quantity"></span>
                            </p>
                        </template>
                    </div>

                    <!-- Price Summary -->
                    <div class="bg-purple-soft/5 p-6 rounded-2xl border border-purple-soft/20">
                        <div class="flex justify-between items-center">
                            <span class="text-lg font-medium text-gray-800">Total Price</span>
                            <span class="text-3xl font-bold text-brand-purple">
                                ₦<span x-text="calculatedPrice.toLocaleString()"></span>
                            </span>
                        </div>
                    </div>

                    <!-- Balance Error -->
                    <template x-if="errors.balance">
                        <div class="bg-red-50 p-5 rounded-2xl border border-red-200 flex items-center gap-4">
                            <i data-lucide="alert-circle" class="w-6 h-6 text-red-600"></i>
                            <p class="text-red-700 text-sm" x-text="errors.balance"></p>
                        </div>
                    </template>

                    <!-- Submit Button -->
                    <button @click="submitOrder()" :disabled="!isValid || isSubmitting"
                            :class="isValid && !isSubmitting
                                ? 'bg-brand-orange hover:bg-orange-600 shadow-lg'
                                : 'bg-gray-300 cursor-not-allowed'"
                            class="w-full py-5 rounded-xl text-white font-bold text-lg flex items-center justify-center gap-3 transition-all duration-300">
                        <template x-if="isSubmitting">
                            <i data-lucide="loader-2" class="w-7 h-7 animate-spin"></i>
                        </template>
                        <span x-text="isSubmitting ? 'Processing...' : 'Place Order'"></span>
                        <i data-lucide="arrow-right" class="w-6 h-6"></i>
                    </button>
                </div>
            </template>

            <!-- Service Selection Modal – now contained within .mobile-frame -->
            <template x-if="showServiceModal">
                <div class="service-modal-backdrop" @click="showServiceModal = false">
                    <div class="w-full bg-white rounded-t-3xl max-h-[85vh] overflow-hidden animate-slide-up shadow-modal" @click.stop>
                        <div class="p-6 border-b border-gray-200 bg-gradient-to-r from-brand-purple to-purple-dark text-white">
                            <div class="flex items-center justify-between">
                                <h3 class="text-2xl font-bold">Select Service</h3>
                                <button @click="showServiceModal = false"
                                        class="w-10 h-10 rounded-full bg-white/20 hover:bg-white/30 flex items-center justify-center transition-colors">
                                    <i data-lucide="x-circle" class="w-6 h-6 text-white"></i>
                                </button>
                            </div>
                            <div class="relative mt-5">
                                <i data-lucide="search" class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-white/70"></i>
                                <input type="text" x-model="searchTerm" placeholder="Search services..."
                                       class="w-full pl-12 pr-5 py-4 bg-white/20 border border-white/30 rounded-xl text-white placeholder-white/60 focus:outline-none focus:border-white">
                            </div>
                        </div>
                        <div class="overflow-y-auto max-h-[60vh] p-6 space-y-4 bg-gray-50">
                            <template x-for="service in filteredServices" :key="service.id">
                                <button @click="handleSelectService(service)"
                                        class="w-full p-6 rounded-2xl border-2 transition-all duration-300 hover:border-purple-mid hover:shadow-md"
                                        :class="selectedService?.id === service.id ? 'border-purple-mid bg-purple-soft/10' : 'border-gray-200 bg-white'">
                                    <div class="flex items-start gap-5">
                                        <div :class="`w-14 h-14 rounded-xl flex items-center justify-center text-white shadow-md bg-gradient-to-br ${platforms.find(p => p.id === selectedPlatform)?.gradient || 'from-gray-400 to-gray-600'}`">
                                            <i :data-lucide="selectedPlatform" class="w-7 h-7"></i>
                                        </div>
                                        <div class="flex-1 text-left">
                                            <p class="font-semibold text-lg text-gray-900" x-text="service.name"></p>
                                            <div class="mt-2 text-sm text-muted flex flex-wrap gap-4">
                                                <span>Min: <span x-text="service.minQuantity.toLocaleString()"></span></span>
                                                <span>Max: <span x-text="service.maxQuantity.toLocaleString()"></span></span>
                                            </div>
                                            <p class="mt-2 text-base font-medium text-brand-purple">
                                                ₦<span x-text="service.price"></span> / unit
                                            </p>
                                            <p class="mt-1 text-xs text-muted" x-text="service.speed"></p>
                                        </div>
                                    </div>
                                </button>
                            </template>
                            <template x-if="filteredServices.length === 0">
                                <div class="text-center py-16">
                                    <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                                        <i data-lucide="search" class="w-10 h-10 text-muted"></i>
                                    </div>
                                    <p class="text-xl font-medium text-gray-800">No services found</p>
                                    <p class="text-sm text-muted mt-3">Try a different search term</p>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </template>
        </main>

        <?php echo $__env->make('partials._bottom-nav', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    </div>

    <!-- Robust Lucide initialization -->
    <script>
        document.addEventListener('DOMContentLoaded', () => lucide.createIcons());
        document.addEventListener('alpine:init', () => lucide.createIcons());
        document.addEventListener('alpine:initialized', () => lucide.createIcons());
        setTimeout(() => lucide.createIcons(), 300);
        setTimeout(() => lucide.createIcons(), 800);
        setTimeout(() => lucide.createIcons(), 1500);
        setTimeout(() => lucide.createIcons(), 3000);
    </script>
</body>
</html><?php /**PATH /home/aujcshxx/instapadi.digitalonlineproducts.com/resources/views/orderpage.blade.php ENDPATH**/ ?>