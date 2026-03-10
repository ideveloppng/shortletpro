<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | ShortletPro</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased font-sans">
    <div class="flex min-h-screen">
        
        <!-- LEFT SIDE: Image & Branding (Hidden on Mobile) -->
        <div class="hidden lg:flex lg:w-1/2 relative bg-slate-900 items-center justify-center p-12 overflow-hidden">
            <!-- Background Image with Overlay -->
            <img src="https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=1200&q=80" 
                 class="absolute inset-0 w-full h-full object-cover opacity-60" alt="Luxury Interior">
            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>

            <!-- Content Overlay -->
            <div class="relative z-10 w-full max-w-lg">
                <div class="flex items-center gap-2 mb-32">
                    <div class="bg-[#2ECC71] p-2 rounded-lg">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-10V4m-5 4h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M15 14h.01M12 17h.01M15 17h.01"></path></svg>
                    </div>
                    <span class="text-2xl font-bold text-white">ShortletPro</span>
                </div>

                <h1 class="text-6xl font-extrabold text-white leading-tight mb-6">
                    Manage your <br>luxury assets with ease.
                </h1>
                <p class="text-xl text-slate-300 leading-relaxed max-w-sm">
                    The world's most advanced management system for high-end shortlet apartments and holiday homes.
                </p>

                <p class="absolute bottom-[-100px] text-sm text-slate-400">
                    © 2024 ShortletPro Management Systems. All rights reserved.
                </p>
            </div>
        </div>

        <!-- RIGHT SIDE: Login Form -->
        <div class="w-full lg:w-1/2 flex items-center justify-center p-8 bg-white">

            <!-- BACK TO HOME BUTTON -->
            <a href="{{ route('home') }}" class="absolute top-8 left-8 flex items-center gap-2 text-sm font-bold text-slate-500 hover:text-slate-900 transition group">
                <div class="p-2 bg-slate-50 rounded-lg group-hover:bg-slate-100 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"></path>
                    </svg>
                </div>
                Back to home
            </a>

            <div class="w-full max-w-md">
                <div class="mb-10">
                    <h2 class="text-3xl font-extrabold text-slate-900">Welcome Back</h2>
                    <p class="text-slate-500 mt-2">Please enter your details to access your account.</p>
                </div>

                <!-- Session Status -->
                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                    @csrf

                    <!-- Email Address -->
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Email Address</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            </span>
                            <input type="email" name="email" value="{{ old('email') }}" required autofocus
                                class="block w-full pl-10 pr-3 py-3 border border-slate-200 rounded-xl focus:ring-[#2ECC71] focus:border-[#2ECC71] transition" 
                                placeholder="name@company.com">
                        </div>
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <!-- Password -->
                    <div>
                        <div class="flex justify-between mb-2">
                            <label class="block text-sm font-bold text-slate-700">Password</label>
                            <a href="{{ route('password.request') }}" class="text-sm font-bold text-[#2ECC71] hover:underline">Forgot password?</a>
                        </div>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                            </span>
                            <input type="password" name="password" required
                                class="block w-full pl-10 pr-10 py-3 border border-slate-200 rounded-xl focus:ring-[#2ECC71] focus:border-[#2ECC71] transition" 
                                placeholder="••••••••">
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <button type="submit" class="w-full bg-[#1A2B3C] text-white py-4 rounded-xl font-bold text-lg hover:bg-slate-800 transition shadow-lg">
                        Sign In
                    </button>

                    <!-- Divider -->
                    <div class="relative py-4">
                        <div class="absolute inset-0 flex items-center"><div class="w-full border-t border-slate-200"></div></div>
                        <div class="relative flex justify-center text-sm"><span class="px-2 bg-white text-slate-400">Or continue with</span></div>
                    </div>

                    <!-- Google Login (Placeholder) -->
                    <button type="button" class="w-full border border-slate-200 text-slate-700 py-3 rounded-xl font-bold flex items-center justify-center gap-2 hover:bg-slate-50 transition">
                        <img src="https://www.svgrepo.com/show/355037/google.svg" class="w-5 h-5">
                        Sign up with Google
                    </button>

                    <p class="text-center text-sm text-slate-500 mt-8">
                        Don't have an account? <a href="{{ route('register') }}" class="text-[#2ECC71] font-bold hover:underline">Request Access</a>
                    </p>
                </form>
            </div>
        </div>
    </div>
</body>
</html>