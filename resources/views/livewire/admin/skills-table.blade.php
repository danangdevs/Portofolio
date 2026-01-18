<div>
    <!-- Header with Search and Add Button -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
        <!-- Search -->
        <div class="relative w-full sm:w-80">
            <input type="text"
                wire:model.live.debounce.300ms="search"
                placeholder="Search skills..."
                class="w-full pl-10 pr-4 py-3 rounded-xl bg-slate-700/50 border border-slate-600 text-white placeholder-slate-400 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 transition-all">
            <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
            @if($search)
            <button wire:click="$set('search', '')" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-white">
                <i class="fas fa-times"></i>
            </button>
            @endif
        </div>

        <!-- Add Button -->
        <button wire:click="openModal()"
            class="px-5 py-3 rounded-xl bg-gradient-to-r from-cyan-500 to-blue-500 text-white font-medium hover:from-cyan-600 hover:to-blue-600 transition-all shadow-lg shadow-cyan-500/25 hover:shadow-cyan-500/40 flex items-center gap-2">
            <i class="fas fa-plus"></i>
            Add New Skill
        </button>
    </div>

    <!-- Flash Messages -->
    @if (session()->has('success'))
    <div class="mb-6 p-4 rounded-xl bg-green-500/10 border border-green-500/20 text-green-400 flex items-center gap-3 animate-fade-in">
        <i class="fas fa-check-circle"></i>
        <span>{{ session('success') }}</span>
    </div>
    @endif

    <!-- Skills Table -->
    <div class="bg-slate-800 rounded-2xl border border-slate-700 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-slate-700/50">
                    <tr>
                        <th class="px-6 py-4 text-left">
                            <button wire:click="sortBy('name')" class="flex items-center gap-2 text-slate-300 hover:text-white transition-colors font-medium">
                                Skill Name
                                @if($sortField === 'name')
                                <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }} text-cyan-400"></i>
                                @else
                                <i class="fas fa-sort text-slate-500"></i>
                                @endif
                            </button>
                        </th>
                        <th class="px-6 py-4 text-left">
                            <button wire:click="sortBy('category')" class="flex items-center gap-2 text-slate-300 hover:text-white transition-colors font-medium">
                                Category
                                @if($sortField === 'category')
                                <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }} text-cyan-400"></i>
                                @else
                                <i class="fas fa-sort text-slate-500"></i>
                                @endif
                            </button>
                        </th>
                        <th class="px-6 py-4 text-left">
                            <button wire:click="sortBy('percentage')" class="flex items-center gap-2 text-slate-300 hover:text-white transition-colors font-medium">
                                Proficiency
                                @if($sortField === 'percentage')
                                <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }} text-cyan-400"></i>
                                @else
                                <i class="fas fa-sort text-slate-500"></i>
                                @endif
                            </button>
                        </th>
                        <th class="px-6 py-4 text-center text-slate-300 font-medium">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-700">
                    @forelse($skills as $skill)
                    <tr class="hover:bg-slate-700/30 transition-colors" wire:key="skill-{{ $skill->id }}">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                @if($skill->icon)
                                <div class="w-10 h-10 rounded-xl bg-cyan-500/10 flex items-center justify-center">
                                    <i class="{{ $skill->icon }} text-cyan-400"></i>
                                </div>
                                @else
                                <div class="w-10 h-10 rounded-xl bg-slate-700 flex items-center justify-center">
                                    <i class="fas fa-code text-slate-500"></i>
                                </div>
                                @endif
                                <span class="text-white font-medium">{{ $skill->name }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            @if($skill->category)
                            <span class="px-3 py-1 rounded-full text-xs font-medium bg-slate-700 text-slate-300">
                                {{ $skill->category }}
                            </span>
                            @else
                            <span class="text-slate-500">-</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="flex-1 h-2 bg-slate-700 rounded-full overflow-hidden max-w-[150px]">
                                    <div class="h-full bg-gradient-to-r from-cyan-500 to-blue-500 rounded-full transition-all duration-500"
                                        style="width: {{ $skill->percentage }}%"></div>
                                </div>
                                <span class="text-cyan-400 font-medium text-sm w-12">{{ $skill->percentage }}%</span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-center gap-2">
                                <button wire:click="openModal({{ $skill->id }})"
                                    class="p-2 rounded-lg text-slate-400 hover:text-cyan-400 hover:bg-cyan-500/10 transition-all"
                                    title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>

                                @if($confirmingDelete === $skill->id)
                                <div class="flex items-center gap-2">
                                    <button wire:click="delete({{ $skill->id }})"
                                        class="p-2 rounded-lg bg-red-500 text-white hover:bg-red-600 transition-all"
                                        title="Confirm Delete">
                                        <i class="fas fa-check"></i>
                                    </button>
                                    <button wire:click="cancelDelete"
                                        class="p-2 rounded-lg bg-slate-600 text-white hover:bg-slate-500 transition-all"
                                        title="Cancel">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                                @else
                                <button wire:click="confirmDelete({{ $skill->id }})"
                                    class="p-2 rounded-lg text-slate-400 hover:text-red-400 hover:bg-red-500/10 transition-all"
                                    title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-12 text-center">
                            <div class="text-slate-400">
                                <i class="fas fa-code text-4xl mb-4 opacity-50"></i>
                                <p>No skills found.</p>
                                <button wire:click="openModal()" class="mt-4 text-cyan-400 hover:underline">
                                    Add your first skill
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($skills->hasPages())
        <div class="px-6 py-4 border-t border-slate-700">
            {{ $skills->links() }}
        </div>
        @endif
    </div>

    <!-- Modal -->
    @if($showModal)
    <div class="fixed inset-0 z-50 flex items-center justify-center p-4" wire:keydown.escape="closeModal">
        <!-- Backdrop -->
        <div wire:click="closeModal" class="absolute inset-0 bg-slate-900/80 backdrop-blur-sm"></div>

        <!-- Modal Content -->
        <div class="relative bg-slate-800 rounded-2xl p-6 w-full max-w-md border border-slate-700 shadow-2xl animate-scale-in">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-bold text-white">
                    {{ $editingSkill ? 'Edit Skill' : 'Add New Skill' }}
                </h3>
                <button wire:click="closeModal" class="p-2 rounded-lg text-slate-400 hover:text-white hover:bg-slate-700 transition-all">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <form wire:submit="save" class="space-y-4">
                <!-- Name -->
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">
                        Skill Name <span class="text-red-400">*</span>
                    </label>
                    <input type="text" wire:model="name"
                        class="w-full px-4 py-3 rounded-xl bg-slate-700/50 border border-slate-600 text-white placeholder-slate-400 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 transition-all"
                        placeholder="e.g. Laravel, React, Python">
                    @error('name') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
                </div>

                <!-- Percentage -->
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">
                        Proficiency: <span class="text-cyan-400 font-bold">{{ $percentage }}%</span>
                    </label>
                    <input type="range" wire:model.live="percentage" min="0" max="100"
                        class="w-full h-2 bg-slate-700 rounded-lg appearance-none cursor-pointer accent-cyan-500">
                    <div class="flex justify-between text-xs text-slate-500 mt-1">
                        <span>Beginner</span>
                        <span>Intermediate</span>
                        <span>Expert</span>
                    </div>
                    @error('percentage') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
                </div>

                <!-- Category -->
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Category</label>
                    <input type="text" wire:model="category"
                        class="w-full px-4 py-3 rounded-xl bg-slate-700/50 border border-slate-600 text-white placeholder-slate-400 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 transition-all"
                        placeholder="e.g. Frontend, Backend, DevOps">
                    @error('category') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
                </div>

                <!-- Icon -->
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">
                        Icon Class <span class="text-slate-500">(Font Awesome)</span>
                    </label>
                    <div class="flex gap-3">
                        <input type="text" wire:model.live="icon"
                            class="flex-1 px-4 py-3 rounded-xl bg-slate-700/50 border border-slate-600 text-white placeholder-slate-400 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 transition-all"
                            placeholder="e.g. fab fa-laravel">
                        @if($icon)
                        <div class="w-12 h-12 rounded-xl bg-cyan-500/10 flex items-center justify-center">
                            <i class="{{ $icon }} text-cyan-400 text-xl"></i>
                        </div>
                        @endif
                    </div>
                    @error('icon') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
                </div>

                <!-- Actions -->
                <div class="flex gap-3 pt-4">
                    <button type="button" wire:click="closeModal"
                        class="flex-1 py-3 rounded-xl border border-slate-600 text-slate-300 font-medium hover:bg-slate-700 transition-all">
                        Cancel
                    </button>
                    <button type="submit"
                        class="flex-1 py-3 rounded-xl bg-gradient-to-r from-cyan-500 to-blue-500 text-white font-medium hover:from-cyan-600 hover:to-blue-600 transition-all shadow-lg shadow-cyan-500/25">
                        <span wire:loading.remove wire:target="save">
                            {{ $editingSkill ? 'Update Skill' : 'Add Skill' }}
                        </span>
                        <span wire:loading wire:target="save">
                            <i class="fas fa-spinner animate-spin mr-2"></i>Saving...
                        </span>
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif
</div>