<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Instapadi'); ?></title>

    <!-- Favicon (add your actual favicon links here) -->
    <link rel="icon" href="https://i.imgur.com/MVO7rcg.png" type="image/x-icon">
    <!-- or better: -->
    <!-- <link rel="icon" type="image/png" sizes="32x32" href="<?php echo e(asset('favicon-32x32.png')); ?>"> -->

    <!-- Poppins font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind CDN + your config -->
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
                        'brand-orange': '#EA580C',  // or #FF6200 as you used in nav
                        'light-bg': '#FAFAFF',
                        'muted': '#6B7280',
                        'card-bg': '#FFFFFF',
                    },
                    fontFamily: {
                        sans: ['Poppins', 'system-ui', 'sans-serif'],
                    },
                    maxWidth: {
                        'content': 'min(100% - 2rem, 1150px)',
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

    <!-- Livewire Styles -->
    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::styles(); ?>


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
    </style>

    <?php echo $__env->yieldContent('head-extra'); ?>
</head>
<body class="bg-light-bg min-h-screen pb-32 font-sans antialiased text-gray-800 no-scroll-x">

    <?php echo $__env->yieldContent('content'); ?>

    <?php echo $__env->make('partials._bottom-nav', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <!-- Robust Lucide initialization -->
    <script>
        function initLucide() { lucide.createIcons(); }
        document.addEventListener('DOMContentLoaded', initLucide);
        document.addEventListener('alpine:init', initLucide);
        document.addEventListener('livewire:navigated', initLucide);  // re-init after navigation

        // Multiple fallbacks (keep your original ones)
        setTimeout(initLucide, 300);
        setTimeout(initLucide, 800);
        setTimeout(initLucide, 1500);
        setTimeout(initLucide, 3000);
    </script>

    <!-- Livewire Scripts (must be near the end) -->
    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::scripts(); ?>


    <?php echo $__env->yieldContent('scripts'); ?>
</body>
</html><?php /**PATH /home/aujcshxx/instapadi.digitalonlineproducts.com/resources/views/layouts/app.blade.php ENDPATH**/ ?>