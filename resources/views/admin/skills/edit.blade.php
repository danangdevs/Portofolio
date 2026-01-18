<x-admin-layout title="Edit Skill">
    <div class="max-w-2xl">
        <form action="{{ route('admin.skills.update', $skill) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')
            
            <div class="bg-slate-800 rounded-2xl p-6 border border-slate-700">
                <div class="space-y-6">
                    <div>
                        <label for="name" class="block text-sm font-medium text-slate-300 mb-2">Skill Name *</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $skill->name) }}" required
                            class="w-full px-4 py-3 rounded-xl bg-slate-700 border border-slate-600 text-white placeholder-slate-400 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20"
                            placeholder="e.g. JavaScript, Laravel, React">
                        @error('name')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="percentage" class="block text-sm font-medium text-slate-300 mb-2">Skill Level (0-100%) *</label>
                        <input type="number" id="percentage" name="percentage" value="{{ old('percentage', $skill->percentage) }}" required min="0" max="100"
                            class="w-full px-4 py-3 rounded-xl bg-slate-700 border border-slate-600 text-white placeholder-slate-400 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20"
                            placeholder="85">
                        @error('percentage')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="icon" class="block text-sm font-medium text-slate-300 mb-2">Icon (Font Awesome class)</label>
                        <input type="text" id="icon" name="icon" value="{{ old('icon', $skill->icon) }}"
                            class="w-full px-4 py-3 rounded-xl bg-slate-700 border border-slate-600 text-white placeholder-slate-400 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20"
                            placeholder="e.g. fab fa-js, fab fa-laravel, fas fa-database">
                        <p class="mt-1 text-xs text-slate-500">Find icons at <a href="https://fontawesome.com/icons" target="_blank" class="text-cyan-400 hover:underline">fontawesome.com/icons</a></p>
                        @error('icon')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="category" class="block text-sm font-medium text-slate-300 mb-2">Category</label>
                        <select id="category" name="category"
                            class="w-full px-4 py-3 rounded-xl bg-slate-700 border border-slate-600 text-white focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20">
                            <option value="Frontend" {{ old('category', $skill->category) == 'Frontend' ? 'selected' : '' }}>Frontend</option>
                            <option value="Backend" {{ old('category', $skill->category) == 'Backend' ? 'selected' : '' }}>Backend</option>
                            <option value="Database" {{ old('category', $skill->category) == 'Database' ? 'selected' : '' }}>Database</option>
                            <option value="Tools" {{ old('category', $skill->category) == 'Tools' ? 'selected' : '' }}>Tools</option>
                            <option value="Other" {{ old('category', $skill->category) == 'Other' ? 'selected' : '' }}>Other</option>
                        </select>
                        @error('category')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="sort_order" class="block text-sm font-medium text-slate-300 mb-2">Sort Order</label>
                        <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $skill->sort_order) }}"
                            class="w-full px-4 py-3 rounded-xl bg-slate-700 border border-slate-600 text-white placeholder-slate-400 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20"
                            placeholder="1">
                        <p class="mt-1 text-xs text-slate-500">Lower numbers appear first.</p>
                        @error('sort_order')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
            
            <!-- Buttons -->
            <div class="flex items-center gap-4">
                <button type="submit" class="px-8 py-3 rounded-xl bg-gradient-to-r from-cyan-500 to-blue-500 text-white font-semibold hover:from-violet-600 hover:to-fuchsia-600 transition-all duration-300 shadow-lg shadow-cyan-500/25">
                    <i class="fas fa-save mr-2"></i>
                    Update Skill
                </button>
                <a href="{{ route('admin.skills.index') }}" class="px-8 py-3 rounded-xl border border-slate-600 text-slate-300 font-medium hover:bg-slate-700 transition-all">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</x-admin-layout>
