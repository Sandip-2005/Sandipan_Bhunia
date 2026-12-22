@extends('admin.layout')

@section('title', 'Messages')
@section('page-title', 'Contact Messages')
@section('page-description', 'All submissions sent through your portfolio contact form are stored here safely')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div class="flex items-center gap-3">
            <span class="px-3.5 py-1.5 rounded-full text-xs font-semibold bg-indigo-500/20 text-indigo-300 border border-indigo-500/30">
                Total: {{ $messages->total() }}
            </span>
            <span class="px-3.5 py-1.5 rounded-full text-xs font-semibold {{ $unreadCount > 0 ? 'bg-pink-500/20 text-pink-300 border border-pink-500/30' : 'bg-gray-800 text-gray-400 border border-white/10' }}">
                Unread: {{ $unreadCount }}
            </span>
        </div>

        @if($unreadCount > 0)
            <form method="POST" action="{{ route('admin.messages.mark-all-read') }}">
                @csrf
                <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold transition">
                    <i class="fas fa-check-double mr-2"></i>Mark All Read
                </button>
            </form>
        @endif
    </div>

    <div class="space-y-4">
        @forelse($messages as $msg)
            <div class="glass-effect rounded-2xl p-5 border {{ $msg->is_read ? 'border-white/10 opacity-85' : 'border-pink-500/40 ring-1 ring-pink-500/20' }}">
                <div class="flex flex-wrap items-start justify-between gap-3 mb-3 pb-3 border-b border-white/10">
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            @if(! $msg->is_read)
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-pink-500 text-white uppercase">New</span>
                            @endif
                            <h4 class="text-base font-bold text-white">{{ $msg->subject }}</h4>
                        </div>
                        <p class="text-xs text-gray-400">
                            From <strong class="text-gray-200">{{ $msg->name }}</strong>
                            &lt;<a href="mailto:{{ $msg->email }}" class="text-indigo-300 hover:underline">{{ $msg->email }}</a>&gt;
                            • {{ $msg->created_at->diffForHumans() }} ({{ $msg->created_at->format('d M Y, h:i A') }})
                            @if($msg->ip_address)
                                • <span class="font-mono text-gray-500">{{ $msg->ip_address }}</span>
                            @endif
                        </p>
                    </div>

                    <div class="flex items-center gap-2">
                        <a href="mailto:{{ $msg->email }}?subject={{ urlencode('Re: ' . $msg->subject) }}"
                            class="px-3 py-1.5 rounded-lg bg-indigo-500/20 hover:bg-indigo-500/30 text-indigo-300 text-xs font-medium transition">
                            <i class="fas fa-reply mr-1"></i>Reply
                        </a>
                        <form method="POST" action="{{ route('admin.messages.toggle-read', $msg) }}">
                            @csrf
                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-gray-800 hover:bg-gray-700 text-gray-200 text-xs font-medium border border-white/10 transition">
                                <i class="fas {{ $msg->is_read ? 'fa-envelope' : 'fa-envelope-open' }} mr-1"></i>{{ $msg->is_read ? 'Mark Unread' : 'Mark Read' }}
                            </button>
                        </form>
                        <form method="POST" action="{{ route('admin.messages.destroy', $msg) }}" onsubmit="return confirm('Delete this message permanently?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-red-500/20 hover:bg-red-500/30 text-red-300 text-xs font-medium transition">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>

                <p class="text-sm text-gray-200 whitespace-pre-line leading-relaxed">{{ $msg->message }}</p>
            </div>
        @empty
            <div class="glass-effect rounded-2xl p-12 text-center border border-white/10">
                <i class="fas fa-inbox text-4xl text-gray-600 mb-3"></i>
                <p class="text-gray-400">No contact messages yet. Any message submitted at <code class="text-indigo-300">/contact</code> will appear here immediately.</p>
            </div>
        @endforelse
    </div>

    @if($messages->hasPages())
        <div class="mt-6">
            {{ $messages->links() }}
        </div>
    @endif
@endsection
