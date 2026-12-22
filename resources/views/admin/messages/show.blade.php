@extends('admin.layout')

@section('title', $message->subject)

@section('actions')
    <a href="{{ route('admin.messages.index') }}" class="admin-btn-ghost"><i data-lucide="arrow-left" class="w-4 h-4"></i> Orqaga</a>
@endsection

@section('content')
    <article class="admin-card max-w-3xl">
        <header class="px-6 py-5 border-b border-slate-800 flex flex-wrap items-start gap-4">
            <div class="w-11 h-11 rounded-full bg-cyan-500/10 text-cyan-300 flex items-center justify-center font-bold text-lg">
                {{ mb_strtoupper(mb_substr($message->name, 0, 1)) }}
            </div>
            <div class="flex-1 min-w-0">
                <p class="font-semibold text-white">{{ $message->name }}</p>
                <a href="mailto:{{ $message->email }}" class="text-sm text-cyan-400 hover:text-cyan-300">{{ $message->email }}</a>
            </div>
            <div class="text-right text-xs text-slate-500 space-y-0.5">
                <p>{{ $message->created_at->timezone('Asia/Tashkent')->format('d.m.Y H:i') }}</p>
                <p>Til: {{ strtoupper($message->locale ?? '—') }} · IP: {{ $message->ip ?? '—' }}</p>
            </div>
        </header>
        <div class="px-6 py-6 text-sm leading-relaxed text-slate-200 whitespace-pre-line">{{ $message->message }}</div>
        <footer class="px-6 py-4 border-t border-slate-800 flex flex-wrap gap-3">
            <a href="mailto:{{ $message->email }}?subject={{ rawurlencode('Re: ' . $message->subject) }}" class="admin-btn"><i data-lucide="reply" class="w-4 h-4"></i> Javob yozish</a>
            <form method="POST" action="{{ route('admin.messages.destroy', $message) }}" data-confirm="Xabar o'chirilsinmi?">
                @csrf @method('DELETE')
                <button class="admin-btn-ghost hover:!bg-rose-500/20 hover:!text-rose-300"><i data-lucide="trash-2" class="w-4 h-4"></i> O'chirish</button>
            </form>
        </footer>
    </article>
@endsection
