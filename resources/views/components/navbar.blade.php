<!-- Navbar Component - Modern Design (Cyan/Blue Theme) -->
<nav class="fixed top-0 left-0 right-0 z-50 bg-slate-900/80 backdrop-blur-xl border-b border-slate-800/50 transition-all duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            <!-- Logo -->
            <a href="{{ route('home') }}" class="flex items-center space-x-3 group">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-cyan-500 to-blue-500 flex items-center justify-center shadow-lg shadow-cyan-500/25 group-hover:shadow-cyan-500/50 transition-all duration-300 group-hover:scale-110">
                    <span class="text-white font-bold text-xl">D</span>
                </div>
                <div class="flex flex-col">
                    <span class="text-lg font-bold bg-gradient-to-r from-cyan-400 to-blue-400 bg-clip-text text-transparent">
                        DNGDEV
                    </span>
                    <span class="text-xs text-slate-500 -mt-1 hidden sm:block">Web Developer</span>
                </div>
            </a>

            <!-- Desktop Navigation -->
            <div class="hidden md:flex items-center space-x-1">
                <a href="#home" class="nav-link group relative px-4 py-2 text-slate-300 hover:text-white transition-all duration-300">
                    <span class="relative z-10">Home</span>
                    <span class="absolute inset-0 bg-slate-800 rounded-lg scale-0 group-hover:scale-100 transition-transform duration-300 origin-center"></span>
                </a>
                <a href="#about" class="nav-link group relative px-4 py-2 text-slate-300 hover:text-white transition-all duration-300">
                    <span class="relative z-10">About</span>
                    <span class="absolute inset-0 bg-slate-800 rounded-lg scale-0 group-hover:scale-100 transition-transform duration-300 origin-center"></span>
                </a>
                <a href="#skills" class="nav-link group relative px-4 py-2 text-slate-300 hover:text-white transition-all duration-300">
                    <span class="relative z-10">Skills</span>
                    <span class="absolute inset-0 bg-slate-800 rounded-lg scale-0 group-hover:scale-100 transition-transform duration-300 origin-center"></span>
                </a>
                <a href="#projects" class="nav-link group relative px-4 py-2 text-slate-300 hover:text-white transition-all duration-300">
                    <span class="relative z-10">Projects</span>
                    <span class="absolute inset-0 bg-slate-800 rounded-lg scale-0 group-hover:scale-100 transition-transform duration-300 origin-center"></span>
                </a>
                <a href="#contact" class="nav-link group relative px-4 py-2 text-slate-300 hover:text-white transition-all duration-300">
                    <span class="relative z-10">Contact</span>
                    <span class="absolute inset-0 bg-slate-800 rounded-lg scale-0 group-hover:scale-100 transition-transform duration-300 origin-center"></span>
                </a>

                <!-- Admin Button -->
                <div class="ml-4 pl-4 border-l border-slate-700">
                    <a href="{{ route('admin.dashboard') }}" class="group relative inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-gradient-to-r from-cyan-500 to-blue-500 text-white font-medium overflow-hidden transition-all duration-300 hover:shadow-lg hover:shadow-cyan-500/30 hover:scale-105">
                        <span class="relative z-10 flex items-center gap-2">
                            <i class="fas fa-user-shield text-sm"></i>
                            Admin
                        </span>
                        <span class="absolute inset-0 bg-gradient-to-r from-cyan-600 to-blue-600 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></span>
                    </a>
                </div>
            </div>

            <!-- Mobile Menu Button -->
            <button onclick="toggleMobileMenu()" class="md:hidden relative p-2 rounded-lg text-slate-400 hover:text-white hover:bg-slate-800 transition-all duration-300 group">
                <svg class="w-6 h-6 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>

        <!-- Mobile Navigation -->
        <div id="mobile-menu" class="hidden md:hidden overflow-hidden transition-all duration-300">
            <div class="py-4 space-y-2 border-t border-slate-800">
                <a href="#home" onclick="toggleMobileMenu()" class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:text-white hover:bg-slate-800/50 transition-all">
                    <i class="fas fa-home w-5 text-cyan-400"></i>
                    Home
                </a>
                <a href="#about" onclick="toggleMobileMenu()" class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:text-white hover:bg-slate-800/50 transition-all">
                    <i class="fas fa-user w-5 text-cyan-400"></i>
                    About
                </a>
                <a href="#skills" onclick="toggleMobileMenu()" class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:text-white hover:bg-slate-800/50 transition-all">
                    <i class="fas fa-code w-5 text-cyan-400"></i>
                    Skills
                </a>
                <a href="#projects" onclick="toggleMobileMenu()" class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:text-white hover:bg-slate-800/50 transition-all">
                    <i class="fas fa-folder-open w-5 text-cyan-400"></i>
                    Projects
                </a>
                <a href="#contact" onclick="toggleMobileMenu()" class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:text-white hover:bg-slate-800/50 transition-all">
                    <i class="fas fa-envelope w-5 text-cyan-400"></i>
                    Contact
                </a>
                <div class="pt-2 mt-2 border-t border-slate-800">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center justify-center gap-2 px-4 py-3 rounded-xl bg-gradient-to-r from-cyan-500 to-blue-500 text-white font-medium">
                        <i class="fas fa-user-shield"></i>
                        Admin Panel
                    </a>
                </div>
            </div>
        </div>
    </div>
</nav>