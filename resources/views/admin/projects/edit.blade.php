<x-admin-layout title="Edit Project">
    <div class="max-w-3xl">
        <form action="{{ route('admin.projects.update', $project) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')
            
            <div class="bg-slate-800 rounded-2xl p-6 border border-slate-700">
                <h3 class="text-lg font-semibold text-white mb-6">Project Details</h3>
                
                <div class="space-y-6">
                    <div>
                        <label for="title" class="block text-sm font-medium text-slate-300 mb-2">Project Title *</label>
                        <input type="text" id="title" name="title" value="{{ old('title', $project->title) }}" required
                            class="w-full px-4 py-3 rounded-xl bg-slate-700 border border-slate-600 text-white placeholder-slate-400 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20"
                            placeholder="e.g. E-Commerce Platform">
                        @error('title')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="description" class="block text-sm font-medium text-slate-300 mb-2">Description</label>
                        <textarea id="description" name="description" rows="4"
                            class="w-full px-4 py-3 rounded-xl bg-slate-700 border border-slate-600 text-white placeholder-slate-400 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 resize-none"
                            placeholder="Describe your project...">{{ old('description', $project->description) }}</textarea>
                        @error('description')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="image" class="block text-sm font-medium text-slate-300 mb-2">Project Image</label>
                        <div class="flex items-start gap-4">
                            @if($project->image)
                            <div class="w-32 h-20 rounded-lg overflow-hidden flex-shrink-0">
                                <img src="{{ asset('storage/' . $project->image) }}" alt="{{ $project->title }}" class="w-full h-full object-cover">
                            </div>
                            @endif
                            <div class="flex-1">
                                <input type="file" id="image" name="image" accept="image/*"
                                    class="w-full px-4 py-3 rounded-xl bg-slate-700 border border-slate-600 text-white file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-cyan-500 file:text-white file:cursor-pointer">
                                <p class="mt-1 text-xs text-slate-500">Leave empty to keep current image. Max 2MB.</p>
                            </div>
                        </div>
                        @error('image')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="technologies" class="block text-sm font-medium text-slate-300 mb-2">Technologies Used</label>
                        <input type="text" id="technologies" name="technologies" value="{{ old('technologies', $project->technologies) }}"
                            class="w-full px-4 py-3 rounded-xl bg-slate-700 border border-slate-600 text-white placeholder-slate-400 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20"
                            placeholder="e.g. Laravel, MySQL, TailwindCSS (comma separated)">
                        @error('technologies')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="demo_url" class="block text-sm font-medium text-slate-300 mb-2">Demo URL</label>
                            <input type="url" id="demo_url" name="demo_url" value="{{ old('demo_url', $project->demo_url) }}"
                                class="w-full px-4 py-3 rounded-xl bg-slate-700 border border-slate-600 text-white placeholder-slate-400 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20"
                                placeholder="https://demo.example.com">
                            @error('demo_url')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <label for="github_url" class="block text-sm font-medium text-slate-300 mb-2">GitHub URL</label>
                            <input type="url" id="github_url" name="github_url" value="{{ old('github_url', $project->github_url) }}"
                                class="w-full px-4 py-3 rounded-xl bg-slate-700 border border-slate-600 text-white placeholder-slate-400 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20"
                                placeholder="https://github.com/username/repo">
                            @error('github_url')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="sort_order" class="block text-sm font-medium text-slate-300 mb-2">Sort Order</label>
                            <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $project->sort_order) }}"
                                class="w-full px-4 py-3 rounded-xl bg-slate-700 border border-slate-600 text-white placeholder-slate-400 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20"
                                placeholder="1">
                            @error('sort_order')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div class="flex items-center">
                            <label class="flex items-center gap-3 cursor-pointer">
                                <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $project->is_featured) ? 'checked' : '' }}
                                    class="w-5 h-5 rounded bg-slate-700 border-slate-600 text-cyan-500 focus:ring-cyan-500 focus:ring-offset-slate-800">
                                <span class="text-slate-300">Mark as Featured</span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Buttons -->
            <div class="flex items-center gap-4">
                <button type="submit" class="px-8 py-3 rounded-xl bg-gradient-to-r from-cyan-500 to-blue-500 text-white font-semibold hover:from-violet-600 hover:to-fuchsia-600 transition-all duration-300 shadow-lg shadow-cyan-500/25">
                    <i class="fas fa-save mr-2"></i>
                    Update Project
                </button>
                <a href="{{ route('admin.projects.index') }}" class="px-8 py-3 rounded-xl border border-slate-600 text-slate-300 font-medium hover:bg-slate-700 transition-all">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</x-admin-layout>
