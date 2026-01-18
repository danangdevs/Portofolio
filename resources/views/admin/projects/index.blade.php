<x-admin-layout title="Projects">
    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
        <p class="text-slate-400">Manage your portfolio projects.</p>
        <a href="{{ route('admin.projects.create') }}" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-cyan-500 to-blue-500 text-white font-medium hover:from-violet-600 hover:to-fuchsia-600 transition-all duration-300 shadow-lg shadow-cyan-500/25">
            <i class="fas fa-plus mr-2"></i>
            Add Project
        </a>
    </div>
    
    <!-- Projects Grid -->
    @if($projects->count() > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($projects as $project)
        <div class="bg-slate-800 rounded-2xl border border-slate-700 overflow-hidden hover:border-slate-600 transition-all">
            <!-- Image -->
            <div class="aspect-video bg-slate-700 relative">
                @if($project->image)
                    <img src="{{ asset('storage/' . $project->image) }}" alt="{{ $project->title }}" class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full flex items-center justify-center">
                        <i class="fas fa-image text-4xl text-slate-600"></i>
                    </div>
                @endif
                @if($project->is_featured)
                <div class="absolute top-3 left-3">
                    <span class="px-2 py-1 rounded-md bg-cyan-500 text-white text-xs font-medium">
                        <i class="fas fa-star mr-1"></i>Featured
                    </span>
                </div>
                @endif
            </div>
            
            <!-- Content -->
            <div class="p-5">
                <h3 class="text-lg font-semibold text-white mb-2">{{ $project->title }}</h3>
                <p class="text-slate-400 text-sm mb-4 line-clamp-2">{{ $project->description }}</p>
                
                <!-- Technologies -->
                @if($project->technologies)
                <div class="flex flex-wrap gap-1 mb-4">
                    @foreach(array_slice($project->technologies_array, 0, 3) as $tech)
                    <span class="px-2 py-1 rounded-md bg-slate-700 text-slate-400 text-xs">{{ trim($tech) }}</span>
                    @endforeach
                    @if(count($project->technologies_array) > 3)
                    <span class="px-2 py-1 rounded-md bg-slate-700 text-slate-400 text-xs">+{{ count($project->technologies_array) - 3 }}</span>
                    @endif
                </div>
                @endif
                
                <!-- Actions -->
                <div class="flex items-center gap-2">
                    <a href="{{ route('admin.projects.edit', $project) }}" class="flex-1 py-2 rounded-lg bg-slate-700 text-slate-300 text-sm font-medium text-center hover:bg-slate-600 transition-all">
                        <i class="fas fa-edit mr-1"></i>Edit
                    </a>
                    <form action="{{ route('admin.projects.destroy', $project) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this project?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-4 py-2 rounded-lg bg-red-500/10 text-red-400 text-sm font-medium hover:bg-red-500/20 transition-all">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @else
    <div class="bg-slate-800 rounded-2xl border border-slate-700 text-center py-12">
        <i class="fas fa-folder-open text-4xl text-slate-600 mb-4"></i>
        <p class="text-slate-400 mb-4">No projects added yet.</p>
        <a href="{{ route('admin.projects.create') }}" class="text-cyan-400 hover:text-violet-300">Add your first project →</a>
    </div>
    @endif
</x-admin-layout>
