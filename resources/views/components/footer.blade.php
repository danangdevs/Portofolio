<!-- Footer Component - Modern Design (Cyan/Blue Theme) -->
@props(['profile' => null])

<footer class="relative bg-slate-900 border-t border-slate-800 overflow-hidden">
    <!-- Background Decoration -->
    <div class="absolute inset-0 pointer-events-none">
        <div class="absolute bottom-0 left-1/4 w-96 h-96 bg-cyan-500/5 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-blue-500/5 rounded-full blur-3xl"></div>
    </div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-12">
            <!-- Brand -->
            <div class="md:col-span-2">
                <a href="{{ route('home') }}" class="inline-flex items-center space-x-3 mb-6 group">
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-cyan-500 to-blue-500 flex items-center justify-center shadow-lg shadow-cyan-500/25 group-hover:shadow-cyan-500/50 transition-all duration-300">
                        <span class="text-white font-bold text-2xl">D</span>
                    </div>
                    <span class="text-2xl font-bold bg-gradient-to-r from-cyan-400 to-blue-400 bg-clip-text text-transparent">
                        DNGDEV
                    </span>
                </a>
                <p class="text-slate-400 text-sm leading-relaxed max-w-md mb-6">
                    Passionate web developer creating beautiful, functional, and user-centered digital experiences. Let's build something amazing together.
                </p>

                <!-- Social Links -->
                <div class="flex items-center gap-3">
                    @if($profile && $profile->github)
                    <a href="{{ $profile->github }}" target="_blank" class="w-10 h-10 rounded-xl bg-slate-800 flex items-center justify-center text-slate-400 hover:text-white hover:bg-gradient-to-r hover:from-cyan-500 hover:to-blue-500 transition-all duration-300 hover:scale-110 hover:shadow-lg hover:shadow-cyan-500/25">
                        <i class="fab fa-github text-lg"></i>
                    </a>
                    @else
                    <a href="#" class="w-10 h-10 rounded-xl bg-slate-800 flex items-center justify-center text-slate-400 hover:text-white hover:bg-gradient-to-r hover:from-cyan-500 hover:to-blue-500 transition-all duration-300 hover:scale-110 hover:shadow-lg hover:shadow-cyan-500/25">
                        <i class="fab fa-github text-lg"></i>
                    </a>
                    @endif

                    @if($profile && $profile->instagram)
                    <a href="{{ $profile->instagram }}" target="_blank" class="w-10 h-10 rounded-xl bg-slate-800 flex items-center justify-center text-slate-400 hover:text-white hover:bg-gradient-to-r hover:from-pink-500 hover:to-orange-500 transition-all duration-300 hover:scale-110 hover:shadow-lg hover:shadow-pink-500/25">
                        <i class="fab fa-instagram text-lg"></i>
                    </a>
                    @else
                    <a href="#" class="w-10 h-10 rounded-xl bg-slate-800 flex items-center justify-center text-slate-400 hover:text-white hover:bg-gradient-to-r hover:from-pink-500 hover:to-orange-500 transition-all duration-300 hover:scale-110 hover:shadow-lg hover:shadow-pink-500/25">
                        <i class="fab fa-instagram text-lg"></i>
                    </a>
                    @endif

                    @if($profile && $profile->facebook)
                    <a href="{{ $profile->facebook }}" target="_blank" class="w-10 h-10 rounded-xl bg-slate-800 flex items-center justify-center text-slate-400 hover:text-white hover:bg-blue-600 transition-all duration-300 hover:scale-110 hover:shadow-lg hover:shadow-blue-500/25">
                        <i class="fab fa-facebook text-lg"></i>
                    </a>
                    @else
                    <a href="#" class="w-10 h-10 rounded-xl bg-slate-800 flex items-center justify-center text-slate-400 hover:text-white hover:bg-blue-600 transition-all duration-300 hover:scale-110 hover:shadow-lg hover:shadow-blue-500/25">
                        <i class="fab fa-facebook text-lg"></i>
                    </a>
                    @endif
                </div>
            </div>

            <!-- Quick Links -->
            <div>
                <h3 class="text-white font-semibold mb-6 flex items-center gap-2">
                    <span class="w-8 h-0.5 bg-gradient-to-r from-cyan-500 to-blue-500"></span>
                    Quick Links
                </h3>
                <ul class="space-y-3">
                    <li>
                        <a href="#home" class="group flex items-center gap-2 text-slate-400 hover:text-cyan-400 transition-colors text-sm">
                            <i class="fas fa-chevron-right text-xs text-cyan-500 opacity-0 group-hover:opacity-100 transition-opacity"></i>
                            Home
                        </a>
                    </li>
                    <li>
                        <a href="#about" class="group flex items-center gap-2 text-slate-400 hover:text-cyan-400 transition-colors text-sm">
                            <i class="fas fa-chevron-right text-xs text-cyan-500 opacity-0 group-hover:opacity-100 transition-opacity"></i>
                            About Me
                        </a>
                    </li>
                    <li>
                        <a href="#skills" class="group flex items-center gap-2 text-slate-400 hover:text-cyan-400 transition-colors text-sm">
                            <i class="fas fa-chevron-right text-xs text-cyan-500 opacity-0 group-hover:opacity-100 transition-opacity"></i>
                            Skills
                        </a>
                    </li>
                    <li>
                        <a href="#projects" class="group flex items-center gap-2 text-slate-400 hover:text-cyan-400 transition-colors text-sm">
                            <i class="fas fa-chevron-right text-xs text-cyan-500 opacity-0 group-hover:opacity-100 transition-opacity"></i>
                            Projects
                        </a>
                    </li>
                    <li>
                        <a href="#contact" class="group flex items-center gap-2 text-slate-400 hover:text-cyan-400 transition-colors text-sm">
                            <i class="fas fa-chevron-right text-xs text-cyan-500 opacity-0 group-hover:opacity-100 transition-opacity"></i>
                            Contact
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Contact Info -->
            <div>
                <h3 class="text-white font-semibold mb-6 flex items-center gap-2">
                    <span class="w-8 h-0.5 bg-gradient-to-r from-cyan-500 to-blue-500"></span>
                    Get In Touch
                </h3>
                <ul class="space-y-4">
                    @if($profile && $profile->email)
                    <li class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-lg bg-cyan-500/10 flex items-center justify-center flex-shrink-0 mt-0.5">
                            <i class="fas fa-envelope text-cyan-400 text-xs"></i>
                        </div>
                        <div>
                            <p class="text-slate-500 text-xs mb-0.5">Email</p>
                            <a href="mailto:{{ $profile->email }}" class="text-slate-300 text-sm hover:text-cyan-400 transition-colors">
                                {{ $profile->email }}
                            </a>
                        </div>
                    </li>
                    @endif
                    @if($profile && $profile->phone)
                    <li class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-lg bg-blue-500/10 flex items-center justify-center flex-shrink-0 mt-0.5">
                            <i class="fas fa-phone text-blue-400 text-xs"></i>
                        </div>
                        <div>
                            <p class="text-slate-500 text-xs mb-0.5">Phone</p>
                            <a href="tel:{{ $profile->phone }}" class="text-slate-300 text-sm hover:text-cyan-400 transition-colors">
                                {{ $profile->phone }}
                            </a>
                        </div>
                    </li>
                    @endif
                    @if($profile && $profile->address)
                    <li class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-lg bg-emerald-500/10 flex items-center justify-center flex-shrink-0 mt-0.5">
                            <i class="fas fa-map-marker-alt text-emerald-400 text-xs"></i>
                        </div>
                        <div>
                            <p class="text-slate-500 text-xs mb-0.5">Location</p>
                            <p class="text-slate-300 text-sm">{{ $profile->address }}</p>
                        </div>
                    </li>
                    @endif
                </ul>
            </div>
        </div>

        <!-- Copyright -->
        <div class="mt-12 pt-8 border-t border-slate-800">
            <div class="flex flex-col md:flex-row items-center justify-between gap-4">
                <p class="text-slate-500 text-sm text-center md:text-left">
                    &copy; {{ date('Y') }} <span class="text-cyan-400">Danang Dwi Suta Anggoro</span>. All rights reserved.
                </p>
                <p class="text-slate-500 text-sm flex items-center gap-2">
                    Made with <i class="fas fa-heart text-red-500 animate-pulse"></i> using
                    <span class="text-orange-400 font-medium">Laravel</span> &
                    <span class="text-cyan-400 font-medium">TailwindCSS</span>
                </p>
            </div>
        </div>
    </div>
</footer>