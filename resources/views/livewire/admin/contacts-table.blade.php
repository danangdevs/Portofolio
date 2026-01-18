<div>
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <div class="bg-slate-800 rounded-xl p-4 border border-slate-700">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-slate-400 text-sm">Total Messages</p>
                    <p class="text-2xl font-bold text-white">{{ $stats['total'] }}</p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-cyan-500/20 flex items-center justify-center">
                    <i class="fas fa-envelope text-cyan-400 text-xl"></i>
                </div>
            </div>
        </div>
        <div class="bg-slate-800 rounded-xl p-4 border border-slate-700">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-slate-400 text-sm">Unread</p>
                    <p class="text-2xl font-bold text-white">{{ $stats['unread'] }}</p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-orange-500/20 flex items-center justify-center">
                    <i class="fas fa-bell text-orange-400 text-xl"></i>
                </div>
            </div>
        </div>
        <div class="bg-slate-800 rounded-xl p-4 border border-slate-700">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-slate-400 text-sm">Read</p>
                    <p class="text-2xl font-bold text-white">{{ $stats['total'] - $stats['unread'] }}</p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-green-500/20 flex items-center justify-center">
                    <i class="fas fa-check-circle text-green-400 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Header with Search and Filters -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
        <!-- Search -->
        <div class="relative w-full sm:w-80">
            <input type="text"
                wire:model.live.debounce.300ms="search"
                placeholder="Search messages..."
                class="w-full pl-10 pr-4 py-3 rounded-xl bg-slate-700/50 border border-slate-600 text-white placeholder-slate-400 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20 transition-all">
            <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
            @if($search)
            <button wire:click="$set('search', '')" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-white">
                <i class="fas fa-times"></i>
            </button>
            @endif
        </div>

        <!-- Filter Tabs -->
        <div class="flex items-center gap-2 bg-slate-800 p-1 rounded-xl">
            <button wire:click="$set('filterStatus', 'all')"
                class="px-4 py-2 rounded-lg text-sm font-medium transition-all {{ $filterStatus === 'all' ? 'bg-cyan-500 text-white' : 'text-slate-400 hover:text-white' }}">
                All
            </button>
            <button wire:click="$set('filterStatus', 'unread')"
                class="px-4 py-2 rounded-lg text-sm font-medium transition-all {{ $filterStatus === 'unread' ? 'bg-cyan-500 text-white' : 'text-slate-400 hover:text-white' }}">
                Unread
            </button>
            <button wire:click="$set('filterStatus', 'read')"
                class="px-4 py-2 rounded-lg text-sm font-medium transition-all {{ $filterStatus === 'read' ? 'bg-cyan-500 text-white' : 'text-slate-400 hover:text-white' }}">
                Read
            </button>
        </div>
    </div>

    <!-- Flash Messages -->
    @if (session()->has('success'))
    <div class="mb-6 p-4 rounded-xl bg-green-500/10 border border-green-500/20 text-green-400 flex items-center gap-3 animate-fade-in">
        <i class="fas fa-check-circle"></i>
        <span>{{ session('success') }}</span>
    </div>
    @endif

    <!-- Messages List -->
    <div class="bg-slate-800 rounded-2xl border border-slate-700 overflow-hidden">
        <div class="divide-y divide-slate-700">
            @forelse($contacts as $contact)
            <div wire:key="contact-{{ $contact->id }}"
                class="p-4 hover:bg-slate-700/30 transition-colors {{ !$contact->is_read ? 'bg-cyan-500/5' : '' }}">
                <div class="flex items-start gap-4">
                    <!-- Avatar -->
                    <div class="w-12 h-12 rounded-full bg-gradient-to-br from-cyan-500 to-blue-500 flex items-center justify-center text-white font-bold flex-shrink-0">
                        {{ strtoupper(substr($contact->name, 0, 1)) }}
                    </div>

                    <!-- Content -->
                    <div class="flex-1 min-w-0">
                        <div class="flex items-start justify-between gap-4">
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-2 mb-1">
                                    @if(!$contact->is_read)
                                    <span class="w-2 h-2 rounded-full bg-cyan-500"></span>
                                    @endif
                                    <h4 class="font-semibold text-white truncate">{{ $contact->name }}</h4>
                                    <span class="text-slate-500 text-xs">{{ $contact->created_at->diffForHumans() }}</span>
                                </div>
                                <p class="text-slate-400 text-sm mb-1">{{ $contact->email }}</p>
                                @if($contact->subject)
                                <p class="text-cyan-400 text-sm font-medium mb-1">{{ $contact->subject }}</p>
                                @endif
                                <p class="text-slate-400 text-sm line-clamp-2">{{ Str::limit($contact->message, 150) }}</p>
                            </div>

                            <!-- Actions -->
                            <div class="flex items-center gap-2 flex-shrink-0">
                                <button wire:click="viewMessage({{ $contact->id }})"
                                    class="p-2 rounded-lg text-slate-400 hover:text-cyan-400 hover:bg-cyan-500/10 transition-all"
                                    title="View">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button wire:click="toggleRead({{ $contact->id }})"
                                    class="p-2 rounded-lg text-slate-400 hover:text-yellow-400 hover:bg-yellow-500/10 transition-all"
                                    title="{{ $contact->is_read ? 'Mark as unread' : 'Mark as read' }}">
                                    <i class="fas fa-{{ $contact->is_read ? 'envelope' : 'envelope-open' }}"></i>
                                </button>

                                @if($confirmingDelete === $contact->id)
                                <div class="flex items-center gap-2">
                                    <button wire:click="delete({{ $contact->id }})"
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
                                <button wire:click="confirmDelete({{ $contact->id }})"
                                    class="p-2 rounded-lg text-slate-400 hover:text-red-400 hover:bg-red-500/10 transition-all"
                                    title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="p-12 text-center">
                <div class="text-slate-400">
                    <i class="fas fa-inbox text-4xl mb-4 opacity-50"></i>
                    <p>No messages found.</p>
                </div>
            </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($contacts->hasPages())
        <div class="px-6 py-4 border-t border-slate-700">
            {{ $contacts->links() }}
        </div>
        @endif
    </div>

    <!-- View Message Modal -->
    @if($viewingMessage)
    <div class="fixed inset-0 z-50 flex items-center justify-center p-4" wire:keydown.escape="closeMessage">
        <!-- Backdrop -->
        <div wire:click="closeMessage" class="absolute inset-0 bg-slate-900/80 backdrop-blur-sm"></div>

        <!-- Modal Content -->
        <div class="relative bg-slate-800 rounded-2xl w-full max-w-2xl border border-slate-700 shadow-2xl animate-scale-in max-h-[90vh] overflow-hidden flex flex-col">
            <!-- Header -->
            <div class="p-6 border-b border-slate-700">
                <div class="flex items-start justify-between">
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 rounded-full bg-gradient-to-br from-cyan-500 to-blue-500 flex items-center justify-center text-white font-bold text-xl">
                            {{ strtoupper(substr($viewingMessage->name, 0, 1)) }}
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-white">{{ $viewingMessage->name }}</h3>
                            <a href="mailto:{{ $viewingMessage->email }}" class="text-cyan-400 hover:underline text-sm">
                                {{ $viewingMessage->email }}
                            </a>
                            <p class="text-slate-500 text-xs mt-1">{{ $viewingMessage->created_at->format('F j, Y \a\t g:i A') }}</p>
                        </div>
                    </div>
                    <button wire:click="closeMessage" class="p-2 rounded-lg text-slate-400 hover:text-white hover:bg-slate-700 transition-all">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>

            <!-- Content -->
            <div class="p-6 overflow-y-auto flex-1">
                @if($viewingMessage->subject)
                <h4 class="text-lg font-semibold text-white mb-4">{{ $viewingMessage->subject }}</h4>
                @endif
                <p class="text-slate-300 leading-relaxed whitespace-pre-wrap">{{ $viewingMessage->message }}</p>
            </div>

            <!-- Footer -->
            <div class="p-6 border-t border-slate-700 flex gap-3">
                <a href="mailto:{{ $viewingMessage->email }}"
                    class="flex-1 py-3 rounded-xl bg-gradient-to-r from-cyan-500 to-blue-500 text-white font-medium hover:from-cyan-600 hover:to-blue-600 transition-all text-center shadow-lg shadow-cyan-500/25">
                    <i class="fas fa-reply mr-2"></i>
                    Reply via Email
                </a>
                <button wire:click="confirmDelete({{ $viewingMessage->id }})"
                    class="px-6 py-3 rounded-xl border border-red-500/30 text-red-400 font-medium hover:bg-red-500/10 transition-all">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        </div>
    </div>
    @endif
</div>