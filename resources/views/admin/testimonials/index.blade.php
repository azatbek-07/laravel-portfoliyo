@extends('admin.layout')

@section('title', 'Mijozlar fikrlari')

@section('actions')
    <a href="{{ route('admin.testimonials.create') }}" class="admin-btn"><i data-lucide="plus" class="w-4 h-4"></i> Yangi fikr</a>
@endsection

@section('content')
    <p class="text-sm text-slate-400 mb-5">Chop etilgan fikrlar bosh sahifada chiqadi. Fikr bo'lmasa, bo'lim umuman ko'rinmaydi.</p>
    <div class="grid md:grid-cols-2 gap-4">
        @forelse ($testimonials as $t)
            <div class="admin-card p-5 {{ $t->is_published ? '' : 'opacity-50' }}">
                <div class="flex items-center gap-3 mb-3">
                    @if ($t->avatar_url)
                        <img src="{{ $t->avatar_url }}" class="w-10 h-10 rounded-full object-cover" alt="">
                    @else
                        <span class="w-10 h-10 rounded-full bg-cyan-500/10 text-cyan-300 flex items-center justify-center text-sm font-bold">{{ $t->initials }}</span>
                    @endif
                    <div class="min-w-0 flex-1">
                        <p class="font-semibold text-white truncate">{{ $t->name }}</p>
                        <p class="text-xs text-slate-500 truncate">{{ $t->role }}{{ $t->project ? ' · ' . $t->project->title : '' }}</p>
                    </div>
                    <span class="text-amber-400 text-sm">{{ str_repeat('★', $t->rating) }}</span>
                </div>
                <p class="text-sm text-slate-300 line-clamp-3">"{{ $t->text }}"</p>
                <div class="flex justify-end gap-1 mt-3">
                    <a href="{{ route('admin.testimonials.edit', $t) }}" class="p-2 rounded-lg text-slate-400 hover:text-white hover:bg-slate-800"><i data-lucide="pencil" class="w-4 h-4"></i></a>
                    <form method="POST" action="{{ route('admin.testimonials.destroy', $t) }}" data-confirm="O'chirilsinmi?">
                        @csrf @method('DELETE')
                        <button class="p-2 rounded-lg text-slate-400 hover:text-rose-300 hover:bg-rose-500/10 cursor-pointer"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
                    </form>
                </div>
            </div>
        @empty
            <div class="md:col-span-2 admin-card px-5 py-14 text-center text-slate-500">
                Hali fikr yo'q. Mijoz yoki o'quvchilaringizdan olgan haqiqiy fikrlarni qo'shing.
            </div>
        @endforelse
    </div>
@endsection
