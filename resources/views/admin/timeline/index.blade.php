@extends('admin.layout')

@section('title', 'Timeline')

@section('actions')
    <a href="{{ route('admin.timeline.create') }}" class="admin-btn"><i data-lucide="plus" class="w-4 h-4"></i> Yangi yozuv</a>
@endsection

@section('content')
    <p class="text-sm text-slate-400 mb-5">Ish tajribasi, ta'lim va yutuqlar. "Men haqimda" sahifasida va PDF rezyumeda shu tartibda chiqadi.</p>
    <div class="admin-card divide-y divide-slate-800">
        @forelse ($items as $item)
            <div class="flex items-center gap-4 px-5 py-4 {{ $item->is_visible ? '' : 'opacity-50' }}">
                <span class="w-10 h-10 rounded-xl bg-cyan-500/10 text-cyan-300 flex items-center justify-center shrink-0"><i data-lucide="{{ $item->icon }}" class="w-4.5 h-4.5"></i></span>
                <div class="min-w-0 flex-1">
                    <p class="font-semibold text-white truncate">{{ $item->title }}
                        @if ($item->is_current)<span class="ml-2 px-2 py-0.5 rounded-full text-xs font-medium bg-emerald-500/10 text-emerald-300">hozir</span>@endif
                        @unless ($item->is_visible)<span class="ml-2 px-2 py-0.5 rounded-full text-xs font-medium bg-slate-700/50 text-slate-400">yashirin</span>@endunless
                    </p>
                    <p class="text-xs text-slate-500 truncate">{{ \App\Models\TimelineItem::TYPES[$item->type]['label'] ?? $item->type }} · {{ $item->organization ?: '—' }} · {{ $item->period ?: '—' }}</p>
                </div>
                <span class="text-xs text-slate-600 tabular-nums">#{{ $item->sort_order }}</span>
                <a href="{{ route('admin.timeline.edit', $item) }}" class="p-2 rounded-lg text-slate-400 hover:text-white hover:bg-slate-800"><i data-lucide="pencil" class="w-4 h-4"></i></a>
                <form method="POST" action="{{ route('admin.timeline.destroy', $item) }}" data-confirm="O'chirilsinmi?">
                    @csrf @method('DELETE')
                    <button class="p-2 rounded-lg text-slate-400 hover:text-rose-300 hover:bg-rose-500/10 cursor-pointer"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
                </form>
            </div>
        @empty
            <p class="px-5 py-12 text-center text-slate-500">Yozuvlar yo'q</p>
        @endforelse
    </div>
@endsection
