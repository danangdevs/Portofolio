<x-admin-layout title="View Message">
    <div class="max-w-3xl">
        <!-- Back Button -->
        <div class="mb-6">
            <a href="{{ route('admin.contacts.index') }}" class="text-slate-400 hover:text-white transition-colors">
                <i class="fas fa-arrow-left mr-2"></i>
                Back to Messages
            </a>
        </div>
        
        <!-- Message Card -->
        <div class="bg-slate-800 rounded-2xl border border-slate-700 overflow-hidden">
            <!-- Header -->
            <div class="p-6 border-b border-slate-700">
                <div class="flex items-start justify-between">
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 rounded-full bg-gradient-to-br from-cyan-500 to-blue-500 flex items-center justify-center text-white text-xl font-medium">
                            {{ strtoupper(substr($contact->name, 0, 1)) }}
                        </div>
                        <div>
                            <h3 class="text-xl font-semibold text-white">{{ $contact->name }}</h3>
                            <a href="mailto:{{ $contact->email }}" class="text-cyan-400 hover:text-violet-300">{{ $contact->email }}</a>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-slate-400">{{ $contact->created_at->format('d M Y, H:i') }}</p>
                        <p class="text-slate-500 text-sm">{{ $contact->created_at->diffForHumans() }}</p>
                    </div>
                </div>
            </div>
            
            <!-- Subject -->
            @if($contact->subject)
            <div class="px-6 py-4 border-b border-slate-700 bg-slate-800/50">
                <p class="text-slate-400 text-sm">Subject</p>
                <p class="text-white font-medium">{{ $contact->subject }}</p>
            </div>
            @endif
            
            <!-- Message Body -->
            <div class="p-6">
                <p class="text-slate-400 text-sm mb-2">Message</p>
                <div class="prose prose-invert max-w-none">
                    <p class="text-slate-200 leading-relaxed whitespace-pre-wrap">{{ $contact->message }}</p>
                </div>
            </div>
            
            <!-- Actions -->
            <div class="px-6 py-4 bg-slate-800/50 border-t border-slate-700 flex items-center justify-between">
                <a href="mailto:{{ $contact->email }}?subject=Re: {{ $contact->subject }}" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-cyan-500 to-blue-500 text-white font-medium hover:from-violet-600 hover:to-fuchsia-600 transition-all duration-300">
                    <i class="fas fa-reply mr-2"></i>
                    Reply via Email
                </a>
                <form action="{{ route('admin.contacts.destroy', $contact) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this message?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-5 py-2.5 rounded-xl border border-red-500/50 text-red-400 font-medium hover:bg-red-500/10 transition-all">
                        <i class="fas fa-trash mr-2"></i>
                        Delete Message
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-admin-layout>
