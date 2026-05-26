<!-- resources/views/more-platforms.blade.php -->
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Platforms - Instapadi</title>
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
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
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
            popularServices: [
              { platform: 'instagram', service: 'Instagram Followers', price: '₦0.85/unit' },
              { platform: 'tiktok', service: 'TikTok Views', price: '₦0.008/unit' },
              { platform: 'youtube', service: 'YouTube Subscribers', price: '₦15/unit' },
              { platform: 'twitter', service: 'Twitter Followers', price: '₦2.5/unit' }
            ],
            handleSelect(id) {
              this.recentlyUsed = [id, ...this.recentlyUsed.filter(p => p !== id)].slice(0, 4);
              window.location.href = '/orderpage';
            }
         }">

        <!-- Fixed Header -->
        <header class="fixed top-0 left-0 right-0 z-50 bg-gradient-to-r from-brand-purple to-purple-dark text-white shadow-xl safe-area-top lg:left-1/2 lg:-translate-x-1/2 lg:max-w-mobile">
            <div class="px-5 py-4 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <a href="javascript:history.back()" class="w-10 h-10 rounded-full bg-white/20 hover:bg-white/30 flex items-center justify-center transition">
                        <i data-lucide="ChevronLeft" class="w-6 h-6"></i>
                    </a>
                    <h1 class="text-xl font-bold">All Platforms</h1>
                </div>
                <div class="flex items-center gap-3">
                    <a href="/support" class="w-11 h-11 rounded-full bg-white/20 hover:bg-white/30 flex items-center justify-center">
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

        <!-- Main Content -->
        <main class="px-5 pt-28 pb-10 space-y-8">

            <!-- Search Bar -->
            <div class="relative animate-slide-up">
                <i data-lucide="Search" class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-muted"></i>
                <input type="text" x-model="searchTerm" placeholder="Search platforms..."
                       class="w-full pl-12 pr-4 py-4 bg-white border border-gray-200 rounded-xl text-base focus:outline-none focus:border-brand-purple focus:ring-2 focus:ring-purple-100 transition">
            </div>

            <!-- Recently Used -->
            <template x-if="!searchTerm && recentlyUsed.length > 0">
                <div class="animate-slide-up">
                    <h3 class="text-lg font-bold text-gray-900 mb-3">Recently Used</h3>
                    <div class="bg-white rounded-2xl p-4 shadow border border-gray-100 overflow-x-auto no-scrollbar">
                        <div class="flex gap-6 pb-2">
                            <template x-for="id in recentlyUsed" :key="id">
                                <button @click="handleSelect(id)" class="flex flex-col items-center gap-2 min-w-[70px] flex-shrink-0">
                                    <div :class="`w-14 h-14 rounded-full flex items-center justify-center text-white shadow-md bg-gradient-to-br ${platforms.find(p => p.id === id)?.gradient || 'from-gray-400 to-gray-600'}`">
                                        <i :data-lucide="id" class="w-7 h-7"></i>
                                    </div>
                                    <span class="text-xs font-medium text-center text-gray-700 line-clamp-1" x-text="platforms.find(p => p.id === id)?.name || id"></span>
                                </button>
                            </template>
                        </div>
                    </div>
                </div>
            </template>

            <!-- All Platforms / Search Results -->
            <div class="animate-slide-up">
                <h3 class="text-lg font-bold text-gray-900 mb-2" x-text="searchTerm ? 'Search Results' : 'All Platforms'"></h3>
                <p class="text-sm text-muted mb-4" x-text="searchTerm ? filteredPlatforms.length + ' platforms found' : 'Choose a platform to get started'"></p>
                <div class="bg-white rounded-2xl p-5 shadow border border-gray-100">
                    <div class="grid grid-cols-4 sm:grid-cols-5 gap-5">
                        <template x-for="platform in platforms.filter(p => p.name.toLowerCase().includes(searchTerm.toLowerCase()))" :key="platform.id">
                            <button @click="handleSelect(platform.id)" class="flex flex-col items-center gap-2 transition-transform hover:scale-105 active:scale-95">
                                <div :class="`w-14 h-14 rounded-full flex items-center justify-center text-white shadow-md bg-gradient-to-br ${platform.gradient}`">
                                    <i :data-lucide="platform.id" class="w-7 h-7"></i>
                                </div>
                                <span class="text-xs font-medium text-center text-gray-700 line-clamp-1" x-text="platform.name"></span>
                            </button>
                        </template>
                    </div>

                    <template x-if="platforms.filter(p => p.name.toLowerCase().includes(searchTerm.toLowerCase())).length === 0">
                        <div class="text-center py-12">
                            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i data-lucide="SearchX" class="w-8 h-8 text-muted"></i>
                            </div>
                            <p class="text-lg font-medium text-gray-700">No platforms found</p>
                            <p class="text-sm text-muted mt-2">Try a different search term</p>
                        </div>
                    </template>
                </div>
            </div>

            <!-- Popular Services -->
            <template x-if="!searchTerm">
                <div class="animate-slide-up">
                    <h3 class="text-lg font-bold text-gray-900 mb-3">Popular Services</h3>
                    <div class="space-y-3">
                        <template x-for="item in popularServices" :key="item.service">
                            <button @click="handleSelect(item.platform)" class="w-full bg-white p-4 rounded-2xl shadow border border-gray-100 flex items-center justify-between hover:bg-purple-soft/5 transition-colors">
                                <div class="flex items-center gap-4">
                                    <div :class="`w-12 h-12 rounded-xl flex items-center justify-center text-white bg-gradient-to-br ${platforms.find(p => p.id === item.platform)?.gradient || 'from-gray-400 to-gray-600'}`">
                                        <i :data-lucide="item.platform" class="w-6 h-6"></i>
                                    </div>
                                    <div class="text-left">
                                        <p class="font-semibold text-gray-900" x-text="item.service"></p>
                                        <p class="text-sm text-brand-purple font-medium" x-text="item.price"></p>
                                    </div>
                                </div>
                                <i data-lucide="ArrowRight" class="w-5 h-5 text-muted"></i>
                            </button>
                        </template>
                    </div>
                </div>
            </template>

            <!-- Quick Tip -->
            <div class="bg-purple-50 rounded-2xl p-5 animate-slide-up border border-purple-100">
                <div class="flex items-start gap-4">
                    <div class="w-10 h-10 rounded-full bg-purple-100 flex items-center justify-center flex-shrink-0">
                        <i data-lucide="Clock" class="w-5 h-5 text-brand-purple"></i>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-900 mb-1">Pro Tip</p>
                        <p class="text-sm text-gray-700">
                            Use drip-feed for large orders to maintain natural growth patterns and avoid detection.
                        </p>
                    </div>
                </div>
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
</html><?php /**PATH /home/aujcshxx/instapadi.digitalonlineproducts.com/resources/views/moreplatforms.blade.php ENDPATH**/ ?>