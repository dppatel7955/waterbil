<x-app-layout>
    <x-slot name="header">
        <h2 class="font-extrabold text-4xl text-slate-900 tracking-tight">
            {{ __('Refine Member') }}
        </h2>
        <p class="text-slate-500 mt-2 font-medium">Update account information and security settings.</p>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="card-premium animate-fade-in relative overflow-hidden">
                <!-- Decorative element -->
                <div class="absolute top-0 right-0 w-32 h-32 bg-purple-500/5 rounded-full -mr-16 -mt-16 tracking-widest"></div>

                <form method="POST" action="{{ route('users.update', $user) }}" class="relative">
                    @csrf
                    @method('PATCH')

                    <div class="space-y-6">
                        <!-- Name -->
                        <div>
                            <x-input-label for="name" :value="__('Full Name')" class="text-xs font-bold uppercase text-slate-400 tracking-widest mb-2" />
                            <x-text-input id="name" class="input-premium block mt-1 w-full py-4 px-6 border-0 font-bold" type="text" name="name" :value="old('name', $user->name)" required autofocus />
                            <x-input-error :messages="$errors->get('name')" class="mt-2 text-xs font-semibold" />
                        </div>

                        <!-- Email Address -->
                        <div>
                            <x-input-label for="email" :value="__('Email Address')" class="text-xs font-bold uppercase text-slate-400 tracking-widest mb-2" />
                            <x-text-input id="email" class="input-premium block mt-1 w-full py-4 px-6 border-0 font-bold" type="email" name="email" :value="old('email', $user->email)" required />
                            <x-input-error :messages="$errors->get('email')" class="mt-2 text-xs font-semibold" />
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- House No -->
                            <div>
                                <x-input-label for="house_no" :value="__('House No')" class="text-xs font-bold uppercase text-slate-400 tracking-widest mb-2" />
                                <x-text-input id="house_no" class="input-premium block mt-1 w-full py-4 px-6 border-0" type="text" name="house_no" :value="old('house_no', $user->house_no)" placeholder="B-123" />
                                <x-input-error :messages="$errors->get('house_no')" class="mt-2 text-xs font-semibold" />
                            </div>

                            <!-- Mobile No -->
                            <div>
                                <x-input-label for="mobile_no" :value="__('Mobile No')" class="text-xs font-bold uppercase text-slate-400 tracking-widest mb-2" />
                                <x-text-input id="mobile_no" class="input-premium block mt-1 w-full py-4 px-6 border-0" type="text" name="mobile_no" :value="old('mobile_no', $user->mobile_no)" placeholder="9876543210" />
                                <x-input-error :messages="$errors->get('mobile_no')" class="mt-2 text-xs font-semibold" />
                            </div>
                        </div>

                        <!-- Admin Status -->
                        <div class="flex items-center">
                            <label for="is_admin" class="flex items-center cursor-pointer">
                                <div class="relative">
                                    <input type="checkbox" id="is_admin" name="is_admin" value="1" class="sr-only" {{ old('is_admin', $user->is_admin) ? 'checked' : '' }}>
                                    <div class="block bg-slate-200 w-14 h-8 rounded-full transition-colors duration-300"></div>
                                    <div class="dot absolute left-1 top-1 bg-white w-6 h-6 rounded-full transition-transform duration-300"></div>
                                </div>
                                <div class="ml-3 text-slate-700 font-bold text-sm tracking-wide uppercase">{{ __('Administrative Access') }}</div>
                            </label>
                            <style>
                                #is_admin:checked ~ .block { background-color: #6366f1; }
                                #is_admin:checked ~ .dot { transform: translateX(100%); }
                            </style>
                        </div>

                        <div class="mt-12 pt-8 border-t border-slate-100/50">
                            <div class="mb-6 flex items-center">
                                <span class="bg-indigo-100 p-2 rounded-xl text-indigo-600 mr-3">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                                    </svg>
                                </span>
                                <h3 class="text-sm font-bold text-slate-800 uppercase tracking-widest">{{ __('Security Update') }}</h3>
                            </div>
                            <p class="text-xs text-slate-400 mb-6 font-medium">Keep fields empty if you don't wish to modify the existing password.</p>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Password -->
                                <div>
                                    <x-input-label for="password" :value="__('New Password')" class="text-xs font-bold uppercase text-slate-400 tracking-widest mb-2" />
                                    <x-text-input id="password" class="input-premium block mt-1 w-full py-4 px-6 border-0"
                                                    type="password"
                                                    name="password"
                                                    autocomplete="new-password" placeholder="••••••••" />
                                    <x-input-error :messages="$errors->get('password')" class="mt-2 text-xs font-semibold" />
                                </div>

                                <!-- Confirm Password -->
                                <div>
                                    <x-input-label for="password_confirmation" :value="__('Confirm New Password')" class="text-xs font-bold uppercase text-slate-400 tracking-widest mb-2" />
                                    <x-text-input id="password_confirmation" class="input-premium block mt-1 w-full py-4 px-6 border-0"
                                                    type="password"
                                                    name="password_confirmation" placeholder="••••••••" />
                                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-xs font-semibold" />
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-end mt-12 gap-6">
                        <a href="{{ route('users.index') }}" class="text-sm font-bold text-slate-400 hover:text-slate-600 transition-colors">
                            {{ __('Cancel') }}
                        </a>
                        <button type="submit" class="btn-premium">
                            {{ __('Save Changes') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

