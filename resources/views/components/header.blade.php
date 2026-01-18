<!-- Header/Hero Component (Cyan/Blue Theme) -->
@props(['profile'])

<section id="home" class="min-h-screen flex items-center justify-center relative overflow-hidden pt-16">
    <!-- Background Effects -->
    <div class="absolute inset-0 bg-gradient-to-br from-slate-900 via-slate-900 to-slate-800"></div>
    <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-cyan-500/20 rounded-full blur-3xl animate-pulse"></div>
    <div class="absolute bottom-1/4 right-1/4 w-96 h-96 bg-blue-500/20 rounded-full blur-3xl animate-pulse delay-1000"></div>

    <!-- Grid Pattern -->
    <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg%20width%3D%2260%22%20height%3D%2260%22%20viewBox%3D%220%200%2060%2060%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3Cg%20fill%3D%22none%22%20fill-rule%3D%22evenodd%22%3E%3Cg%20fill%3D%22%239C92AC%22%20fill-opacity%3D%220.03%22%3E%3Cpath%20d%3D%22M36%2034v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6%2034v-4H4v4H0v2h4v4h2V36h4v-2H6zM6%204V0H4v4H0v2h4v4h2V6h4V4H6z%22%2F%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fsvg%3E')] opacity-40"></div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <!-- Profile Photo -->
        <div class="mb-8 animate-fade-in">
            <div class="relative inline-block">
                <div class="w-40 h-40 md:w-48 md:h-48 rounded-full bg-gradient-to-br from-cyan-500 to-blue-500 p-1 mx-auto">
                    @if($profile && $profile->photo)
                    <img src="{{ asset('storage/' . $profile->photo) }}" alt="{{ $profile->name }}" class="w-full h-full rounded-full object-cover">
                    @else
                    <div class="w-full h-full rounded-full bg-slate-800 flex items-center justify-center">
                        <i class="fas fa-user text-5xl text-slate-500"></i>
                    </div>
                    @endif
                </div>
                <!-- Status Indicator -->
                <div class="absolute bottom-2 right-2 w-6 h-6 bg-green-500 rounded-full border-4 border-slate-900"></div>
            </div>
        </div>

        <!-- Name & Title -->
        <div class="animate-fade-in-up" style="animation-delay: 200ms;">
            <p class="text-cyan-400 font-medium text-lg mb-2">👋 Hello, I'm</p>
            <h1 class="text-4xl md:text-6xl lg:text-7xl font-bold mb-4">
                <span class="bg-gradient-to-r from-white via-slate-200 to-slate-400 bg-clip-text text-transparent">
                    {{ $profile->name ?? 'Your Name' }}
                </span>
            </h1>
            <h2 class="text-xl md:text-2xl lg:text-3xl font-semibold bg-gradient-to-r from-cyan-400 to-blue-400 bg-clip-text text-transparent mb-6">
                {{ $profile->title ?? 'Web Developer' }}
            </h2>
        </div>

        <!-- Bio -->
        <div class="animate-fade-in-up max-w-2xl mx-auto" style="animation-delay: 400ms;">
            <p class="text-slate-400 text-lg leading-relaxed mb-8">
                {{ Str::limit($profile->bio ?? 'Welcome to my portfolio website. I create beautiful and functional web applications.', 200) }}
            </p>
        </div>

        <!-- CTA Buttons -->
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4 animate-fade-in-up" style="animation-delay: 600ms;">
            <a href="#projects" class="group px-8 py-4 rounded-xl bg-gradient-to-r from-cyan-500 to-blue-500 text-white font-semibold text-lg hover:from-cyan-600 hover:to-blue-600 transition-all duration-300 shadow-lg shadow-cyan-500/25 hover:shadow-cyan-500/40 hover:scale-105">
                <span class="flex items-center gap-2">
                    View My Work
                    <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                </span>
            </a>
            <a href="#contact" class="px-8 py-4 rounded-xl border-2 border-slate-700 text-slate-300 font-semibold text-lg hover:border-cyan-500 hover:text-white transition-all duration-300 hover:scale-105">
                <span class="flex items-center gap-2">
                    <i class="fas fa-envelope"></i>
                    Contact Me
                </span>
            </a>
        </div>

        <!-- Social Links -->
        @if($profile)
        <div class="flex items-center justify-center gap-4 mt-12 animate-fade-in-up" style="animation-delay: 800ms;">
            @if($profile->github)
            <a href="{{ $profile->github }}" target="_blank" class="w-12 h-12 rounded-xl bg-slate-800 flex items-center justify-center text-slate-400 hover:text-white hover:bg-gradient-to-r hover:from-cyan-500 hover:to-blue-500 transition-all duration-300 hover:scale-110 hover:shadow-lg hover:shadow-cyan-500/25">
                <i class="fab fa-github text-xl"></i>
            </a>
            @endif
            @if($profile->instagram)
            <a href="{{ $profile->instagram }}" target="_blank" class="w-12 h-12 rounded-xl bg-slate-800 flex items-center justify-center text-slate-400 hover:text-white hover:bg-gradient-to-r hover:from-pink-500 hover:to-orange-500 transition-all duration-300 hover:scale-110 hover:shadow-lg hover:shadow-pink-500/25">
                <i class="fab fa-instagram text-xl"></i>
            </a>
            @endif
            @if($profile->facebook)
            <a href="{{ $profile->facebook }}" target="_blank" class="w-12 h-12 rounded-xl bg-slate-800 flex items-center justify-center text-slate-400 hover:text-white hover:bg-blue-600 transition-all duration-300 hover:scale-110 hover:shadow-lg hover:shadow-blue-500/25">
                <i class="fab fa-facebook text-xl"></i>
            </a>
            @endif
        </div>
        @endif

        <!-- Scroll Indicator -->
        <div class="absolute bottom-8 left-1/2 -translate-x-1/2 animate-bounce">
            <a href="#about" class="text-slate-500 hover:text-cyan-400 transition-colors">
                <i class="fas fa-chevron-down text-2xl"></i>
            </a>
        </div>
    </div>
</section>