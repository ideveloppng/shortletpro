<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create Account | ShortletPro</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased font-sans">
    <div class="flex min-h-screen">
        
        <!-- LEFT SIDE: Image & Branding (Hidden on Mobile) -->
        <div class="hidden lg:flex lg:w-1/2 relative bg-slate-900 items-center justify-center p-12 overflow-hidden">
            <!-- Background Image with Overlay -->
            <img src="https://images.unsplash.com/photo-1600607687920-4e2a09cf159d?auto=format&fit=crop&w=1200&q=80" 
                 class="absolute inset-0 w-full h-full object-cover opacity-60" alt="Luxury Interior">
            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>

            <!-- Content Overlay -->
            <div class="relative z-10 w-full max-w-lg">
                <div class="flex items-center gap-2 mb-32">
                    <div class="bg-[#2ECC71] p-2 rounded-lg">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2-0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-10V4m-5 4h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M15 14h.01M12 17h.01M15 17h.01"></path></svg>
                    </div>
                    <span class="text-2xl font-bold text-white">ShortletPro</span>
                </div>

                <h1 class="text-6xl font-extrabold text-white leading-tight mb-6">
                    Join the elite <br>property managers.
                </h1>
                <p class="text-xl text-slate-300 leading-relaxed max-w-sm">
                    Start managing your luxury shortlets with the world's most intuitive platform.
                </p>

                <p class="absolute bottom-[-100px] text-sm text-slate-400">
                    © 2024 ShortletPro Management Systems. All rights reserved.
                </p>
            </div>
        </div>

        <!-- RIGHT SIDE: Register Form -->
        <div class="w-full lg:w-1/2 flex items-center justify-center p-8 bg-white overflow-y-auto">
            <!-- BACK TO HOME BUTTON -->
            <a href="{{ route('home') }}" class="absolute top-8 left-8 flex items-center gap-2 text-sm font-bold text-slate-500 hover:text-slate-900 transition group">
                <div class="p-2 bg-slate-50 rounded-lg group-hover:bg-slate-100 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"></path>
                    </svg>
                </div>
                Back to home
            </a>

            <div class="w-full max-w-md my-12">
                <div class="mb-10">
                    <h2 class="text-3xl font-extrabold text-slate-900">Request Access</h2>
                    <p class="text-slate-500 mt-2">Create an account to start managing your portfolio.</p>
                </div>

                <form method="POST" action="{{ route('register') }}" class="space-y-5">
                    @csrf

                    <!-- Full Name -->
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Full Name</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            </span>
                            <input type="text" name="name" value="{{ old('name') }}" required autofocus
                                class="block w-full pl-10 pr-3 py-3 border border-slate-200 rounded-xl focus:ring-[#2ECC71] focus:border-[#2ECC71] transition" 
                                placeholder="John Doe">
                        </div>
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <!-- Email Address -->
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Email Address</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            </span>
                            <input type="email" name="email" value="{{ old('email') }}" required
                                class="block w-full pl-10 pr-3 py-3 border border-slate-200 rounded-xl focus:ring-[#2ECC71] focus:border-[#2ECC71] transition" 
                                placeholder="name@company.com">
                        </div>
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <!-- Password -->
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Password</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                            </span>
                            <input type="password" name="password" required autocomplete="new-password"
                                class="block w-full pl-10 pr-3 py-3 border border-slate-200 rounded-xl focus:ring-[#2ECC71] focus:border-[#2ECC71] transition" 
                                placeholder="••••••••">
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Confirm Password</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                            </span>
                            <input type="password" name="password_confirmation" required
                                class="block w-full pl-10 pr-3 py-3 border border-slate-200 rounded-xl focus:ring-[#2ECC71] focus:border-[#2ECC71] transition" 
                                placeholder="••••••••">
                        </div>
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                    </div>
                    
                    <!-- Register as Host Checkbox -->
                    <div class="mt-6 p-4 bg-slate-50 rounded-xl border border-slate-100">
                        <label class="flex items-center cursor-pointer">
                            <div class="relative">
                                <input type="checkbox" name="is_host" value="1" class="sr-only peer">
                                <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#2ECC71]"></div>
                            </div>
                            <span class="ml-3 text-sm font-bold text-slate-700">I want to list and manage my properties</span>
                        </label>
                        <p class="text-[11px] text-slate-400 mt-2 ml-14">By checking this, you will be registered as a Host with access to the property management dashboard.</p>
                    </div>

                    <button type="submit" class="w-full bg-[#1A2B3C] text-white py-4 rounded-xl font-bold text-lg hover:bg-slate-800 transition shadow-lg mt-4">
                        Create Account
                    </button>

                    <p class="text-center text-sm text-slate-500 mt-8">
                        Already have an account? <a href="{{ route('login') }}" class="text-[#2ECC71] font-bold hover:underline">Sign In</a>
                    </p>
                </form>
            </div>
        </div>
    </div>
</body>
</html>