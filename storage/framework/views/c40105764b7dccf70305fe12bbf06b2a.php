<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Sign In - Instapadi</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] },
                    colors: {
                        brand: {
                            purple: '#8B2DC5',
                            light: '#A855F7',
                            lighter: '#C084FC',
                            bg: '#FAF5FF',
                            surface: '#FFFFFF',
                        },
                        cta: {
                            orange: '#F97316',
                            hover: '#EA580C',
                        },
                        dark: '#1E1B4B',
                    }
                }
            }
        }
    </script>

    <style>
        body {
            background-color: #FAF5FF;
            color: #1E1B4B;
            font-size: 0.875rem;
            line-height: 1.5;
        }
       
        .glass {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(139, 45, 197, 0.1);
        }
       
        .glass-card {
            background: rgba(255, 255, 255, 0.9);
            border: 1px solid rgba(139, 45, 197, 0.08);
            box-shadow: 0 2px 8px rgba(139, 45, 197, 0.05);
        }
       
        .compact-card {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
       
        .compact-card:hover {
            transform: translateY(-4px) scale(1.02);
            box-shadow: 0 12px 24px rgba(139, 45, 197, 0.15);
            border-color: rgba(139, 45, 197, 0.2);
        }
       
        .gradient-text {
            background: linear-gradient(135deg, #8B2DC5 0%, #A855F7 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
       
        .micro-label {
            font-size: 0.65rem;
            text-transform: uppercase;
            letter-spacing: 0.15em;
            color: #8B2DC5;
            font-weight: 700;
        }
       
        .btn-primary {
            background: linear-gradient(135deg, #F97316 0%, #EA580C 100%);
            padding: 0.5rem 1.25rem;
            font-size: 0.8rem;
            font-weight: 600;
            border-radius: 0.5rem;
            color: white;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(249, 115, 22, 0.3);
        }
       
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(249, 115, 22, 0.4);
        }
       
        .btn-secondary {
            background: rgba(139, 45, 197, 0.1);
            color: #8B2DC5;
            padding: 0.5rem 1.25rem;
            font-size: 0.8rem;
            font-weight: 600;
            border-radius: 0.5rem;
            border: 1px solid rgba(139, 45, 197, 0.2);
            transition: all 0.3s ease;
        }
       
        .btn-secondary:hover {
            background: rgba(139, 45, 197, 0.2);
            transform: translateY(-1px);
        }
       
        .icon-box {
            width: 2.25rem;
            height: 2.25rem;
            border-radius: 0.625rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.875rem;
            transition: all 0.3s ease;
        }
       
        .scroll-reveal {
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }
       
        .scroll-reveal.active {
            opacity: 1;
            transform: translateY(0);
        }
       
        .text-sub {
            color: #64748B;
            font-size: 0.8rem;
            line-height: 1.5;
        }
       
        .nav-link {
            font-size: 0.8rem;
            color: #64748B;
            transition: all 0.3s ease;
            padding: 0.25rem 0.75rem;
            border-radius: 0.375rem;
        }
       
        .nav-link:hover {
            color: #8B2DC5;
            background: rgba(139, 45, 197, 0.05);
        }
       
        .tag {
            display: inline-flex;
            align-items: center;
            gap: 0.375rem;
            padding: 0.2rem 0.625rem;
            background: rgba(139, 45, 197, 0.1);
            border: 1px solid rgba(139, 45, 197, 0.15);
            border-radius: 9999px;
            font-size: 0.7rem;
            color: #8B2DC5;
            font-weight: 600;
        }
       
        .hero-bg {
            background: linear-gradient(135deg, #FAF5FF 0%, #F3E8FF 50%, #FAF5FF 100%);
            position: relative;
            overflow: hidden;
        }
       
        .hero-bg::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(139, 45, 197, 0.08) 0%, transparent 70%);
            animation: float 20s infinite ease-in-out;
        }
       
        .hero-bg::after {
            content: '';
            position: absolute;
            bottom: -30%;
            left: -10%;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(249, 115, 22, 0.06) 0%, transparent 70%);
            animation: float 15s infinite ease-in-out reverse;
        }
       
        @keyframes float {
            0%, 100% { transform: translate(0, 0) scale(1); }
            33% { transform: translate(30px, -30px) scale(1.05); }
            66% { transform: translate(-20px, 20px) scale(0.95); }
        }
       
        .floating {
            animation: floating 6s ease-in-out infinite;
        }
       
        @keyframes floating {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
       
        .stagger-1 { transition-delay: 0.1s; }
        .stagger-2 { transition-delay: 0.2s; }
        .stagger-3 { transition-delay: 0.3s; }
       
        .form-input {
            width: 100%;
            padding: 0.625rem 0.875rem;
            font-size: 0.8rem;
            border: 1px solid rgba(139, 45, 197, 0.15);
            border-radius: 0.5rem;
            background: white;
            transition: all 0.3s ease;
            color: #1E1B4B;
        }
       
        .form-input:focus {
            outline: none;
            border-color: #8B2DC5;
            box-shadow: 0 0 0 3px rgba(139, 45, 197, 0.1);
        }
       
        .form-input::placeholder {
            color: #94a3b8;
        }
       
        .form-label {
            display: block;
            font-size: 0.7rem;
            font-weight: 600;
            color: #1E1B4B;
            margin-bottom: 0.25rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
       
        .social-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            border: 1px solid rgba(139, 45, 197, 0.15);
            border-radius: 0.5rem;
            font-size: 0.75rem;
            font-weight: 600;
            color: #1E1B4B;
            background: white;
            transition: all 0.3s ease;
            cursor: pointer;
        }
       
        .social-btn:hover {
            border-color: #8B2DC5;
            background: rgba(139, 45, 197, 0.02);
            transform: translateY(-1px);
        }
       
        .divider {
            display: flex;
            align-items: center;
            text-align: center;
            color: #94a3b8;
            font-size: 0.7rem;
        }
       
        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid rgba(139, 45, 197, 0.1);
        }
       
        .divider::before {
            margin-right: 0.5rem;
        }
       
        .divider::after {
            margin-left: 0.5rem;
        }
       
        .checkbox-wrapper {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
       
        .checkbox-wrapper input[type="checkbox"] {
            width: 1rem;
            height: 1rem;
            border: 1px solid rgba(139, 45, 197, 0.3);
            border-radius: 0.25rem;
            accent-color: #8B2DC5;
            cursor: pointer;
        }
       
        .checkbox-wrapper label {
            font-size: 0.75rem;
            color: #64748B;
        }
       
        .forgot-link {
            font-size: 0.75rem;
            color: #8B2DC5;
            font-weight: 600;
        }
       
        .forgot-link:hover {
            text-decoration: underline;
        }
       
        .stat-card {
            background: white;
            border: 1px solid rgba(139, 45, 197, 0.08);
            border-radius: 0.75rem;
            padding: 1rem;
            transition: all 0.3s ease;
        }
       
        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px rgba(139, 45, 197, 0.1);
            border-color: rgba(139, 45, 197, 0.2);
        }
       
        .counter {
            background: linear-gradient(135deg, #8B2DC5 0%, #A855F7 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 800;
        }
    </style>
</head>
<body class="antialiased">

    <!-- Navigation -->
    <nav class="fixed w-full z-50 glass border-b border-purple-100 top-0 transition-all duration-300" id="navbar">
        <div class="max-w-6xl mx-auto px-3 sm:px-4 lg:px-6">
            <div class="flex justify-between items-center h-14">
                <a href="<?php echo e(url('/')); ?>" class="flex items-center gap-2 cursor-pointer group">
                    <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-brand-purple to-brand-light flex items-center justify-center transform group-hover:rotate-12 transition-transform duration-300 shadow-lg shadow-purple-200">
                        <i class="fas fa-rocket text-white text-sm"></i>
                    </div>
                    <span class="font-bold text-lg tracking-tight text-dark">INSTAPAD<span class="text-brand-purple">I</span></span>
                    <span class="tag ml-2 hidden sm:flex">PRO</span>
                </a>
               
                <div class="hidden md:flex items-center gap-1">
                    <a href="<?php echo e(url('/#services')); ?>" class="nav-link">Services</a>
                    <a href="<?php echo e(url('/#why-us')); ?>" class="nav-link">Why Us</a>
                    <a href="<?php echo e(url('/#how-it-works')); ?>" class="nav-link">Process</a>
                    <a href="<?php echo e(url('/#testimonials')); ?>" class="nav-link">Reviews</a>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-xs text-gray-500 hidden sm:block">Don't have an account?</span>
                    <a href="<?php echo e(route('register')); ?>" class="btn-primary flex items-center gap-1.5 group">
                        Sign Up Free
                        <i class="fas fa-arrow-right text-xs group-hover:translate-x-1 transition-transform duration-300"></i>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Sign In Section -->
    <section class="hero-bg relative min-h-screen flex items-center pt-20 pb-12">
        <div class="relative z-10 max-w-6xl mx-auto px-3 sm:px-4 lg:px-6 w-full">
            <div class="grid lg:grid-cols-2 gap-8 items-center">
               
                <!-- Left Side - Stats & Info -->
                <div class="hidden lg:block scroll-reveal">
                    <div class="flex items-center gap-2 mb-4 floating">
                        <span class="tag">
                            <i class="fas fa-shield-check text-[10px]"></i>
                            Secure Login
                        </span>
                    </div>
                   
                    <h1 class="text-3xl sm:text-4xl font-bold mb-3 leading-tight text-dark">
                        Welcome Back to<br>
                        <span class="gradient-text">Your Growth</span> Dashboard
                    </h1>
                   
                    <p class="text-sub mb-6 max-w-md">
                        Sign in to manage your orders, track your social media growth, and access exclusive creator tools.
                    </p>

                    <!-- Live Stats -->
                    <div class="grid grid-cols-2 gap-3 mb-6">
                        <div class="stat-card">
                            <div class="flex items-center justify-between mb-2">
                                <i class="fas fa-users text-brand-purple text-lg"></i>
                                <span class="text-[10px] text-green-600 bg-green-100 px-1.5 py-0.5 rounded-full animate-pulse">Live</span>
                            </div>
                            <div class="counter text-2xl mb-0.5" data-target="10000">0</div>
                            <div class="text-xs text-gray-500">Active Users Now</div>
                        </div>
                       
                        <div class="stat-card">
                            <div class="flex items-center justify-between mb-2">
                                <i class="fas fa-bolt text-cta-orange text-lg"></i>
                            </div>
                            <div class="text-2xl font-bold text-dark mb-0.5">0.2s</div>
                            <div class="text-xs text-gray-500">Avg. Delivery</div>
                        </div>
                    </div>

                    <div class="space-y-3">
                        <div class="flex items-center gap-3 text-xs text-gray-600">
                            <div class="w-6 h-6 rounded-full bg-green-100 flex items-center justify-center text-green-600">
                                <i class="fas fa-check text-[10px]"></i>
                            </div>
                            <span>Access your order history and analytics</span>
                        </div>
                        <div class="flex items-center gap-3 text-xs text-gray-600">
                            <div class="w-6 h-6 rounded-full bg-green-100 flex items-center justify-center text-green-600">
                                <i class="fas fa-check text-[10px]"></i>
                            </div>
                            <span>Manage multiple social accounts</span>
                        </div>
                        <div class="flex items-center gap-3 text-xs text-gray-600">
                            <div class="w-6 h-6 rounded-full bg-green-100 flex items-center justify-center text-green-600">
                                <i class="fas fa-check text-[10px]"></i>
                            </div>
                            <span>24/7 priority customer support</span>
                        </div>
                    </div>

                    <div class="mt-6 p-4 bg-white/80 rounded-xl border border-purple-100">
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-pink-500 to-purple-600 flex items-center justify-center text-white text-xs font-bold shrink-0">
                                SK
                            </div>
                            <div>
                                <p class="text-xs text-gray-600 leading-relaxed mb-1">"Instapadi helped me reach 100k followers in just 3 months. The dashboard makes tracking growth so easy!"</p>
                                <div class="flex items-center gap-2">
                                    <span class="text-xs font-bold text-dark">Sarah K.</span>
                                    <span class="text-[10px] text-gray-500">Verified Creator</span>
                                    <div class="flex text-yellow-400 text-[8px]">
                                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Side - Form -->
                <div class="scroll-reveal stagger-1">
                    <div class="glass-card rounded-2xl p-6 md:p-8 max-w-md mx-auto lg:mx-0 lg:ml-auto">
                        <div class="text-center mb-6">
                            <div class="micro-label mb-1">Welcome Back</div>
                            <h2 class="text-xl font-bold text-dark">Sign In to Instapadi</h2>
                            <p class="text-xs text-gray-500 mt-1">Enter your credentials to continue</p>
                        </div>

                        <!-- Session status -->
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('status')): ?>
                            <div class="mb-4 p-3 bg-green-100 text-green-800 rounded-lg text-sm text-center">
                                <?php echo e(session('status')); ?>

                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                        <!-- Errors -->
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->any()): ?>
                            <div class="mb-4 p-3 bg-red-50 text-red-700 rounded-lg text-sm">
                                <ul class="list-disc pl-5 space-y-1">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                        <li><?php echo e($error); ?></li>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                </ul>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                        <!-- Social Sign In -->
                        <div class="grid grid-cols-2 gap-2 mb-4">
                            <button type="button" class="social-btn" onclick="alert('Google login coming soon! Please use email for now.')">
                                <i class="fab fa-google text-red-500"></i>
                                Google
                            </button>
                            <button type="button" class="social-btn" onclick="alert('Apple login coming soon! Please use email for now.')">
                                <i class="fab fa-apple text-gray-800"></i>
                                Apple
                            </button>
                        </div>

                        <div class="divider mb-4">or sign in with email</div>

                        <!-- Login Form -->
                        <form id="loginForm" method="POST" action="<?php echo e(route('login')); ?>" class="space-y-4">
                            <?php echo csrf_field(); ?>

                            <div>
                                <label class="form-label">Email or Username</label>
                                <div class="relative">
                                    <i class="fas fa-envelope absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 text-xs"></i>
                                    <input 
                                        type="text" 
                                        name="email" 
                                        id="email" 
                                        class="form-input pl-9 <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 focus:border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                        placeholder="you@example.com" 
                                        value="<?php echo e(old('email')); ?>" 
                                        required 
                                        autofocus
                                    >
                                </div>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <p class="mt-1 text-xs text-red-600"><?php echo e($message); ?></p>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>

                            <div>
                                <label class="form-label">Password</label>
                                <div class="relative">
                                    <i class="fas fa-lock absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 text-xs"></i>
                                    <input 
                                        type="password" 
                                        name="password" 
                                        id="password" 
                                        class="form-input pl-9 <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 focus:border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                        placeholder="••••••••" 
                                        required
                                    >
                                    <button type="button" class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-brand-purple transition-colors" onclick="togglePassword()">
                                        <i class="fas fa-eye text-xs" id="toggleIcon"></i>
                                    </button>
                                </div>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <p class="mt-1 text-xs text-red-600"><?php echo e($message); ?></p>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>

                            <div class="flex items-center justify-between">
                                <div class="checkbox-wrapper">
                                    <input type="checkbox" name="remember" id="remember" <?php echo e(old('remember') ? 'checked' : ''); ?>>
                                    <label for="remember">Remember me</label>
                                </div>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(Route::has('password.request')): ?>
                                    <a href="<?php echo e(route('password.request')); ?>" class="forgot-link">Forgot password?</a>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>

                            <!-- Submit Button with loading state -->
                            <button 
                                type="submit" 
                                id="submitBtn" 
                                class="btn-primary w-full py-3 text-sm group flex items-center justify-center gap-2 transition-all duration-300"
                            >
                                <span id="btnIcon" class="inline-block w-4"></span>
                                <span id="btnText">Sign In to Dashboard</span>
                                <i id="btnArrow" class="fas fa-arrow-right text-xs group-hover:translate-x-1 transition-transform duration-300"></i>
                            </button>
                        </form>

                        <div class="mt-4 text-center">
                            <p class="text-xs text-gray-500">
                                New to Instapadi?
                                <a href="<?php echo e(route('register')); ?>" class="text-brand-purple font-semibold hover:underline">Create free account</a>
                            </p>
                        </div>

                        <div class="mt-4 pt-4 border-t border-purple-100">
                            <div class="flex items-center justify-center gap-4 text-[10px] text-gray-400">
                                <span class="flex items-center gap-1"><i class="fas fa-lock text-green-500"></i> SSL Secured</span>
                                <span class="flex items-center gap-1"><i class="fas fa-shield-alt text-brand-purple"></i> 2FA Available</span>
                            </div>
                        </div>

                        <!-- Quick Help -->
                        <div class="mt-4 p-3 bg-purple-50 rounded-lg border border-purple-100">
                            <div class="flex items-start gap-2">
                                <i class="fas fa-question-circle text-brand-purple text-xs mt-0.5"></i>
                                <div>
                                    <p class="text-xs text-gray-600">Need help signing in?</p>
                                    <a href="https://wa.me/1234567890" class="text-xs text-brand-purple font-semibold hover:underline flex items-center gap-1 mt-0.5">
                                        <i class="fab fa-whatsapp text-green-600"></i>
                                        Chat on WhatsApp
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="border-t border-purple-100 pt-6 pb-4 bg-white">
        <div class="max-w-6xl mx-auto px-3 sm:px-4 lg:px-6">
            <div class="flex flex-col md:flex-row justify-between items-center gap-3">
                <div class="flex items-center gap-1.5">
                    <div class="w-6 h-6 rounded bg-gradient-to-br from-brand-purple to-brand-light flex items-center justify-center">
                        <i class="fas fa-rocket text-white text-[10px]"></i>
                    </div>
                    <span class="font-bold text-sm text-dark">INSTAPAD<span class="text-brand-purple">I</span></span>
                </div>
               
                <div class="flex items-center gap-4 text-[11px] text-gray-500">
                    <a href="<?php echo e(url('/privacy')); ?>" class="hover:text-brand-purple transition-colors">Privacy</a>
                    <a href="<?php echo e(url('/terms')); ?>" class="hover:text-brand-purple transition-colors">Terms</a>
                    <a href="<?php echo e(url('/contact')); ?>" class="hover:text-brand-purple transition-colors">Support</a>
                </div>
                <p class="text-[10px] text-gray-400">© 2025 Instapadi. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // Navbar scroll effect
        window.addEventListener('scroll', () => {
            const nav = document.getElementById('navbar');
            if (window.scrollY > 10) {
                nav.classList.add('bg-white/95', 'shadow-sm');
            } else {
                nav.classList.remove('bg-white/95', 'shadow-sm');
            }
        });

        // Scroll reveal + counter animation
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('active');
                   
                    const counters = entry.target.querySelectorAll('.counter');
                    counters.forEach(counter => {
                        const target = parseInt(counter.getAttribute('data-target'));
                        const duration = 2000;
                        const step = target / (duration / 16);
                        let current = 0;
                       
                        const updateCounter = () => {
                            current += step;
                            if (current < target) {
                                counter.textContent = Math.floor(current).toLocaleString();
                                requestAnimationFrame(updateCounter);
                            } else {
                                counter.textContent = target >= 1000 ? (target/1000) + 'k+' : target.toLocaleString() + '+';
                            }
                        };
                        updateCounter();
                    });
                }
            });
        }, observerOptions);
        document.querySelectorAll('.scroll-reveal').forEach(el => observer.observe(el));

        // Password toggle
        function togglePassword() {
            const password = document.getElementById('password');
            const toggleIcon = document.getElementById('toggleIcon');
           
            if (password.type === 'password') {
                password.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                password.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }

        // Button loading state on form submit
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const btn = document.getElementById('submitBtn');
            const icon = document.getElementById('btnIcon');
            const text = document.getElementById('btnText');
            const arrow = document.getElementById('btnArrow');

            // Disable button
            btn.disabled = true;
            
            // Change to loading state
            btn.classList.remove('btn-primary');
            btn.classList.add('bg-gray-500', 'cursor-wait');
            
            icon.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
            text.textContent = 'Signing In...';
            arrow.classList.add('hidden');
        });

        // Optional: Hover effects (kept from original)
        document.querySelectorAll('.btn-primary, .btn-secondary, .social-btn').forEach(btn => {
            btn.addEventListener('mouseenter', function() {
                if (!this.disabled) this.style.transform = 'translateY(-2px)';
            });
            btn.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });
    </script>
</body>
</html><?php /**PATH /home/aujcshxx/instapadi.digitalonlineproducts.com/resources/views/auth/login.blade.php ENDPATH**/ ?>