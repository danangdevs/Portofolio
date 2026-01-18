<x-admin-layout title="Dashboard">
    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Skills Stat -->
        <div class="bg-slate-800 rounded-2xl p-6 border border-slate-700">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-slate-400 text-sm">Total Skills</p>
                    <p class="text-3xl font-bold text-white mt-1">{{ $stats['skills'] }}</p>
                </div>
                <div class="w-14 h-14 rounded-xl bg-cyan-500/20 flex items-center justify-center">
                    <i class="fas fa-code text-2xl text-cyan-400"></i>
                </div>
            </div>
        </div>
        
        <!-- Projects Stat -->
        <div class="bg-slate-800 rounded-2xl p-6 border border-slate-700">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-slate-400 text-sm">Total Projects</p>
                    <p class="text-3xl font-bold text-white mt-1">{{ $stats['projects'] }}</p>
                </div>
                <div class="w-14 h-14 rounded-xl bg-blue-500/20 flex items-center justify-center">
                    <i class="fas fa-folder-open text-2xl text-blue-400"></i>
                </div>
            </div>
        </div>
        
        <!-- Messages Stat -->
        <div class="bg-slate-800 rounded-2xl p-6 border border-slate-700">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-slate-400 text-sm">Total Messages</p>
                    <p class="text-3xl font-bold text-white mt-1">{{ $stats['messages'] }}</p>
                </div>
                <div class="w-14 h-14 rounded-xl bg-cyan-500/20 flex items-center justify-center">
                    <i class="fas fa-envelope text-2xl text-cyan-400"></i>
                </div>
            </div>
        </div>
        
        <!-- Unread Messages Stat -->
        <div class="bg-slate-800 rounded-2xl p-6 border border-slate-700">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-slate-400 text-sm">Unread Messages</p>
                    <p class="text-3xl font-bold text-white mt-1">{{ $stats['unread_messages'] }}</p>
                </div>
                <div class="w-14 h-14 rounded-xl bg-orange-500/20 flex items-center justify-center">
                    <i class="fas fa-bell text-2xl text-orange-400"></i>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Quick Actions -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <!-- Profile Card -->
        <div class="bg-slate-800 rounded-2xl p-6 border border-slate-700">
            <h3 class="text-lg font-semibold text-white mb-4">Profile Overview</h3>
            @if($profile)
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 rounded-full bg-gradient-to-br from-cyan-500 to-blue-500 p-0.5">
                    @if($profile->photo)
                        <img src="{{ asset('storage/' . $profile->photo) }}" alt="{{ $profile->name }}" class="w-full h-full rounded-full object-cover">
                    @else
                        <div class="w-full h-full rounded-full bg-slate-700 flex items-center justify-center">
                            <i class="fas fa-user text-slate-500"></i>
                        </div>
                    @endif
                </div>
                <div>
                    <p class="text-white font-semibold">{{ $profile->name }}</p>
                    <p class="text-slate-400 text-sm">{{ $profile->title ?? 'No title set' }}</p>
                    <p class="text-slate-500 text-xs">{{ $profile->email ?? 'No email set' }}</p>
                </div>
            </div>
            <a href="{{ route('admin.profile.edit') }}" class="mt-4 inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-cyan-500/20 text-cyan-400 hover:bg-cyan-500/30 transition-all text-sm">
                <i class="fas fa-edit"></i>
                Edit Profile
            </a>
            @else
            <p class="text-slate-400">No profile found. <a href="{{ route('admin.profile.edit') }}" class="text-cyan-400 hover:underline">Create one</a></p>
            @endif
        </div>
        
        <!-- Quick Links -->
        <div class="bg-slate-800 rounded-2xl p-6 border border-slate-700">
            <h3 class="text-lg font-semibold text-white mb-4">Quick Actions</h3>
            <div class="grid grid-cols-2 gap-4">
                <a href="{{ route('admin.skills.create') }}" class="flex items-center gap-3 p-4 rounded-xl bg-slate-700 hover:bg-slate-600 transition-all">
                    <div class="w-10 h-10 rounded-lg bg-cyan-500/20 flex items-center justify-center">
                        <i class="fas fa-plus text-cyan-400"></i>
                    </div>
                    <span class="text-white text-sm">Add Skill</span>
                </a>
                <a href="{{ route('admin.projects.create') }}" class="flex items-center gap-3 p-4 rounded-xl bg-slate-700 hover:bg-slate-600 transition-all">
                    <div class="w-10 h-10 rounded-lg bg-blue-500/20 flex items-center justify-center">
                        <i class="fas fa-plus text-blue-400"></i>
                    </div>
                    <span class="text-white text-sm">Add Project</span>
                </a>
                <a href="{{ route('admin.contacts.index') }}" class="flex items-center gap-3 p-4 rounded-xl bg-slate-700 hover:bg-slate-600 transition-all">
                    <div class="w-10 h-10 rounded-lg bg-cyan-500/20 flex items-center justify-center">
                        <i class="fas fa-envelope text-cyan-400"></i>
                    </div>
                    <span class="text-white text-sm">View Messages</span>
                </a>
                <a href="{{ route('home') }}" target="_blank" class="flex items-center gap-3 p-4 rounded-xl bg-slate-700 hover:bg-slate-600 transition-all">
                    <div class="w-10 h-10 rounded-lg bg-green-500/20 flex items-center justify-center">
                        <i class="fas fa-globe text-green-400"></i>
                    </div>
                    <span class="text-white text-sm">View Site</span>
                </a>
            </div>
        </div>
    </div>
    
    <!-- Recent Messages -->
    <div class="bg-slate-800 rounded-2xl p-6 border border-slate-700">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-white">Recent Messages</h3>
            <a href="{{ route('admin.contacts.index') }}" class="text-cyan-400 hover:text-violet-300 text-sm">View All →</a>
        </div>
        
        @if($recent_messages->count() > 0)
        <div class="space-y-4">
            @foreach($recent_messages as $message)
            <a href="{{ route('admin.contacts.show', $message) }}" class="block p-4 rounded-xl bg-slate-700 hover:bg-slate-600 transition-all">
                <div class="flex items-start justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-cyan-500 to-blue-500 flex items-center justify-center text-white font-medium">
                            {{ strtoupper(substr($message->name, 0, 1)) }}
                        </div>
                        <div>
                            <p class="text-white font-medium">{{ $message->name }}</p>
                            <p class="text-slate-400 text-sm">{{ Str::limit($message->subject ?? $message->message, 50) }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        @if(!$message->is_read)
                        <span class="w-2 h-2 rounded-full bg-cyan-500"></span>
                        @endif
                        <span class="text-slate-500 text-xs">{{ $message->created_at->diffForHumans() }}</span>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
        @else
        <p class="text-slate-400 text-center py-8">No messages yet.</p>
        @endif
    </div>
</x-admin-layout>
