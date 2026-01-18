<x-layout title="Home">
    <!-- Header/Hero Section -->
    <x-header :profile="$profile" />
    
    <!-- About Section -->
    <section id="about" class="py-20 bg-slate-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Section Header -->
            <div class="text-center mb-16">
                <span class="px-4 py-2 rounded-full bg-cyan-500/10 text-cyan-400 text-sm font-medium">
                    About Me
                </span>
                <h2 class="mt-6 text-3xl md:text-4xl font-bold text-white">
                    Get To Know Me
                </h2>
                <div class="mt-4 w-20 h-1 bg-gradient-to-r from-cyan-500 to-blue-500 mx-auto rounded-full"></div>
            </div>
            
            <!-- About Content -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <!-- Left - Image/Stats -->
                <div class="relative">
                    <div class="relative z-10 rounded-2xl overflow-hidden">
                        <div class="aspect-square bg-gradient-to-br from-slate-800 to-slate-700 flex items-center justify-center">
                            @if($profile && $profile->photo)
                                <img src="{{ asset('storage/' . $profile->photo) }}" alt="{{ $profile->name }}" class="w-full h-full object-cover">
                            @else
                                <div class="text-center p-8">
                                    <i class="fas fa-code text-8xl text-cyan-500 mb-4"></i>
                                    <p class="text-slate-400">Passionate Developer</p>
                                </div>
                            @endif
                        </div>
                    </div>
                    <!-- Decorative Elements -->
                    <div class="absolute -bottom-4 -right-4 w-full h-full bg-gradient-to-br from-cyan-500 to-blue-500 rounded-2xl -z-10"></div>
                </div>
                
                <!-- Right - Text -->
                <div>
                    <h3 class="text-2xl font-bold text-white mb-4">
                        {{ $profile->title ?? 'Web Developer' }}
                    </h3>
                    <p class="text-slate-400 leading-relaxed mb-6">
                        {{ $profile->bio ?? 'I am a passionate web developer with experience in building modern web applications.' }}
                    </p>
                    
                    <!-- Info Grid -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-8">
                        @if($profile && $profile->email)
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-cyan-500/10 flex items-center justify-center">
                                <i class="fas fa-envelope text-cyan-400"></i>
                            </div>
                            <div>
                                <p class="text-slate-500 text-sm">Email</p>
                                <p class="text-white text-sm">{{ $profile->email }}</p>
                            </div>
                        </div>
                        @endif
                        @if($profile && $profile->phone)
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-blue-500/10 flex items-center justify-center">
                                <i class="fas fa-phone text-blue-400"></i>
                            </div>
                            <div>
                                <p class="text-slate-500 text-sm">Phone</p>
                                <p class="text-white text-sm">{{ $profile->phone }}</p>
                            </div>
                        </div>
                        @endif
                        @if($profile && $profile->address)
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-cyan-500/10 flex items-center justify-center">
                                <i class="fas fa-map-marker-alt text-cyan-400"></i>
                            </div>
                            <div>
                                <p class="text-slate-500 text-sm">Location</p>
                                <p class="text-white text-sm">{{ $profile->address }}</p>
                            </div>
                        </div>
                        @endif
                    </div>
                    
                    <a href="#contact" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-gradient-to-r from-cyan-500 to-blue-500 text-white font-medium hover:from-cyan-600 hover:to-fuchsia-600 transition-all duration-300 shadow-lg shadow-cyan-500/25">
                        <i class="fas fa-paper-plane"></i>
                        Let's Talk
                    </a>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Skills Section -->
    <section id="skills" class="py-20 bg-slate-800/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Section Header -->
            <div class="text-center mb-16">
                <span class="px-4 py-2 rounded-full bg-cyan-500/10 text-cyan-400 text-sm font-medium">
                    My Expertise
                </span>
                <h2 class="mt-6 text-3xl md:text-4xl font-bold text-white">
                    Skills & Technologies
                </h2>
                <div class="mt-4 w-20 h-1 bg-gradient-to-r from-cyan-500 to-blue-500 mx-auto rounded-full"></div>
            </div>
            
            <!-- Skills Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($skills as $skill)
                <div class="group bg-slate-800 rounded-2xl p-6 border border-slate-700 hover:border-cyan-500/50 transition-all duration-300 card-hover">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-cyan-500/20 to-blue-500/20 flex items-center justify-center group-hover:from-cyan-500/30 group-hover:to-blue-500/30 transition-all">
                                <i class="{{ $skill->icon ?? 'fas fa-code' }} text-xl text-cyan-400"></i>
                            </div>
                            <h3 class="font-semibold text-white">{{ $skill->name }}</h3>
                        </div>
                        <span class="text-cyan-400 font-bold">{{ $skill->percentage }}%</span>
                    </div>
                    <!-- Progress Bar -->
                    <div class="w-full h-2 bg-slate-700 rounded-full overflow-hidden">
                        <div class="h-full bg-gradient-to-r from-cyan-500 to-blue-500 rounded-full skill-bar" style="width: {{ $skill->percentage }}%"></div>
                    </div>
                    <p class="mt-3 text-slate-500 text-sm">{{ $skill->category }}</p>
                </div>
                @empty
                <div class="col-span-full text-center py-12">
                    <i class="fas fa-tools text-4xl text-slate-600 mb-4"></i>
                    <p class="text-slate-500">No skills added yet. Add some from the admin panel!</p>
                </div>
                @endforelse
            </div>
        </div>
    </section>
    
    <!-- Projects Section -->
    <section id="projects" class="py-20 bg-slate-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Section Header -->
            <div class="text-center mb-16">
                <span class="px-4 py-2 rounded-full bg-cyan-500/10 text-cyan-400 text-sm font-medium">
                    My Portfolio
                </span>
                <h2 class="mt-6 text-3xl md:text-4xl font-bold text-white">
                    Featured Projects
                </h2>
                <div class="mt-4 w-20 h-1 bg-gradient-to-r from-cyan-500 to-blue-500 mx-auto rounded-full"></div>
            </div>
            
            <!-- Projects Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($projects as $project)
                <div class="group bg-slate-800 rounded-2xl overflow-hidden border border-slate-700 hover:border-cyan-500/50 transition-all duration-300 card-hover">
                    <!-- Project Image -->
                    <div class="aspect-video bg-gradient-to-br from-slate-700 to-slate-600 relative overflow-hidden">
                        @if($project->image)
                            <img src="{{ asset('storage/' . $project->image) }}" alt="{{ $project->title }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        @else
                            <div class="w-full h-full flex items-center justify-center">
                                <i class="fas fa-project-diagram text-4xl text-slate-500"></i>
                            </div>
                        @endif
                        @if($project->is_featured)
                        <div class="absolute top-4 left-4">
                            <span class="px-3 py-1 rounded-full bg-cyan-500 text-white text-xs font-medium">
                                <i class="fas fa-star mr-1"></i> Featured
                            </span>
                        </div>
                        @endif
                        <!-- Overlay -->
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    </div>
                    
                    <!-- Project Info -->
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-white mb-2 group-hover:text-cyan-400 transition-colors">
                            {{ $project->title }}
                        </h3>
                        <p class="text-slate-400 text-sm mb-4 line-clamp-2">
                            {{ $project->description }}
                        </p>
                        
                        <!-- Technologies -->
                        <div class="flex flex-wrap gap-2 mb-4">
                            @foreach($project->technologies_array as $tech)
                            <span class="px-2 py-1 rounded-md bg-slate-700 text-slate-300 text-xs">
                                {{ trim($tech) }}
                            </span>
                            @endforeach
                        </div>
                        
                        <!-- Links -->
                        <div class="flex items-center gap-3">
                            @if($project->demo_url)
                            <a href="{{ $project->demo_url }}" target="_blank" class="flex-1 py-2 rounded-lg bg-gradient-to-r from-cyan-500 to-blue-500 text-white text-sm font-medium text-center hover:from-cyan-600 hover:to-fuchsia-600 transition-all">
                                <i class="fas fa-external-link-alt mr-1"></i> Demo
                            </a>
                            @endif
                            @if($project->github_url)
                            <a href="{{ $project->github_url }}" target="_blank" class="flex-1 py-2 rounded-lg border border-slate-600 text-slate-300 text-sm font-medium text-center hover:border-cyan-500 hover:text-white transition-all">
                                <i class="fab fa-github mr-1"></i> Code
                            </a>
                            @endif
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-span-full text-center py-12">
                    <i class="fas fa-folder-open text-4xl text-slate-600 mb-4"></i>
                    <p class="text-slate-500">No projects added yet. Add some from the admin panel!</p>
                </div>
                @endforelse
            </div>
        </div>
    </section>
    
    <!-- Contact Section -->
    <section id="contact" class="py-20 bg-slate-800/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Section Header -->
            <div class="text-center mb-16">
                <span class="px-4 py-2 rounded-full bg-cyan-500/10 text-cyan-400 text-sm font-medium">
                    Get In Touch
                </span>
                <h2 class="mt-6 text-3xl md:text-4xl font-bold text-white">
                    Contact Me
                </h2>
                <div class="mt-4 w-20 h-1 bg-gradient-to-r from-cyan-500 to-blue-500 mx-auto rounded-full"></div>
            </div>
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                <!-- Contact Info -->
                <div>
                    <h3 class="text-2xl font-bold text-white mb-6">Let's talk about your project</h3>
                    <p class="text-slate-400 mb-8">
                        Feel free to reach out if you have any questions or want to work together. I'm always open to discussing new projects and opportunities.
                    </p>
                    
                    <div class="space-y-6">
                        @if($profile && $profile->email)
                        <div class="flex items-center gap-4">
                            <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-cyan-500/20 to-blue-500/20 flex items-center justify-center">
                                <i class="fas fa-envelope text-xl text-cyan-400"></i>
                            </div>
                            <div>
                                <p class="text-slate-500 text-sm">Email</p>
                                <a href="mailto:{{ $profile->email }}" class="text-white hover:text-cyan-400 transition-colors">{{ $profile->email }}</a>
                            </div>
                        </div>
                        @endif
                        @if($profile && $profile->phone)
                        <div class="flex items-center gap-4">
                            <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-cyan-500/20 to-blue-500/20 flex items-center justify-center">
                                <i class="fas fa-phone text-xl text-cyan-400"></i>
                            </div>
                            <div>
                                <p class="text-slate-500 text-sm">Phone</p>
                                <a href="tel:{{ $profile->phone }}" class="text-white hover:text-cyan-400 transition-colors">{{ $profile->phone }}</a>
                            </div>
                        </div>
                        @endif
                        @if($profile && $profile->address)
                        <div class="flex items-center gap-4">
                            <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-cyan-500/20 to-blue-500/20 flex items-center justify-center">
                                <i class="fas fa-map-marker-alt text-xl text-cyan-400"></i>
                            </div>
                            <div>
                                <p class="text-slate-500 text-sm">Location</p>
                                <p class="text-white">{{ $profile->address }}</p>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
                
                <!-- Contact Form -->
                <div>
                    <form action="{{ route('contact.store') }}" method="POST" class="bg-slate-800 rounded-2xl p-8 border border-slate-700">
                        @csrf
                        
                        @if(session('success'))
                        <div class="mb-6 p-4 rounded-xl bg-green-500/10 border border-green-500/20 text-green-400">
                            <i class="fas fa-check-circle mr-2"></i>
                            {{ session('success') }}
                        </div>
                        @endif
                        
                        @if($errors->any())
                        <div class="mb-6 p-4 rounded-xl bg-red-500/10 border border-red-500/20 text-red-400">
                            <i class="fas fa-exclamation-circle mr-2"></i>
                            Please fix the errors below.
                        </div>
                        @endif
                        
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-6">
                            <div>
                                <label for="name" class="block text-sm font-medium text-slate-300 mb-2">Name</label>
                                <input type="text" id="name" name="name" value="{{ old('name') }}" required
                                    class="w-full px-4 py-3 rounded-xl bg-slate-700 border border-slate-600 text-white placeholder-slate-400 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 transition-all"
                                    placeholder="Your Name">
                                @error('name')
                                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="email" class="block text-sm font-medium text-slate-300 mb-2">Email</label>
                                <input type="email" id="email" name="email" value="{{ old('email') }}" required
                                    class="w-full px-4 py-3 rounded-xl bg-slate-700 border border-slate-600 text-white placeholder-slate-400 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 transition-all"
                                    placeholder="your@email.com">
                                @error('email')
                                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="mb-6">
                            <label for="subject" class="block text-sm font-medium text-slate-300 mb-2">Subject</label>
                            <input type="text" id="subject" name="subject" value="{{ old('subject') }}"
                                class="w-full px-4 py-3 rounded-xl bg-slate-700 border border-slate-600 text-white placeholder-slate-400 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 transition-all"
                                placeholder="Project Inquiry">
                            @error('subject')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div class="mb-6">
                            <label for="message" class="block text-sm font-medium text-slate-300 mb-2">Message</label>
                            <textarea id="message" name="message" rows="5" required
                                class="w-full px-4 py-3 rounded-xl bg-slate-700 border border-slate-600 text-white placeholder-slate-400 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 transition-all resize-none"
                                placeholder="Tell me about your project...">{{ old('message') }}</textarea>
                            @error('message')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <button type="submit" class="w-full py-4 rounded-xl bg-gradient-to-r from-cyan-500 to-blue-500 text-white font-semibold text-lg hover:from-cyan-600 hover:to-fuchsia-600 transition-all duration-300 shadow-lg shadow-cyan-500/25 hover:shadow-cyan-500/40">
                            <i class="fas fa-paper-plane mr-2"></i>
                            Send Message
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>
</x-layout>
