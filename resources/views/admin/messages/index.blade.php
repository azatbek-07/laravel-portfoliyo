@extends('admin.layout')

@section('title', 'Xabarlar')

@section('content')
    <div class="admin-card overflow-hidden">
        <ul class="divide-y divide-slate-800">
            @forelse ($messages as $m)
                <li>
                    <a href="{{ route('admin.messages.show', $m) }}" class="flex items-start gap-4 px-5 py-4 hover:bg-slate-800/40">
                        <span class="mt-2 w-2 h-2 rounded-full shrink-0 {{ $m->read_at ? 'bg-slate-700' : 'bg-cyan-400' }}"></span>
                        <div class="min-w-0 flex-1">
                            <div class="flex items-baseline gap-2">
                                <p class="text-sm {{ $m->read_at ? 'text-slate-300' : 'text-white font-semibold' }}">{{ $m->name }}</p>
                                <p class="text-xs text-slate-500 truncate">{{ $m->email }}</p>
                            </div>
                            <p class="text-sm {{ $m->read_at ? 'text-slate-400' : 'text-slate-200' }} truncate">{{ $m->subject }}</p>
                            <p class="text-xs text-slate-500 truncate">{{ $m->message }}</p>
                        </div>
                        <span class="text-xs text-slate-500 shrink-0 whitespace-nowrap">{{ $m->created_at->timezone('Asia/Tashkent')->format('d.m.Y H:i') }}</span>
                    </a>
                </li>
            @empty
                <li class="px-5 py-14 text-center text-slate-500">
                    Hozircha xabar yo'q. Saytdagi Aloqa formasidan kelgan xabarlar shu yerda saqlanadi.
                </li>
            @endforelse
        </ul>
    </div>
    <div class="mt-6">{{ $messages->links() }}</div>
@endsection
