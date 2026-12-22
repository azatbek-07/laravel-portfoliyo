@extends('admin.layout')

@section('title', 'Blog')

@section('actions')
    <a href="{{ route('admin.posts.create') }}" class="admin-btn"><i data-lucide="pen-line" class="w-4 h-4"></i> Yangi maqola</a>
@endsection

@section('content')
    <div class="admin-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="text-left text-xs uppercase tracking-wider text-slate-500 border-b border-slate-800">
                    <tr>
                        <th class="px-5 py-3">Sarlavha</th>
                        <th class="px-5 py-3">Holat</th>
                        <th class="px-5 py-3 hidden md:table-cell">Sana</th>
                        <th class="px-5 py-3 hidden sm:table-cell text-right">Ko'rish</th>
                        <th class="px-5 py-3 text-right">Amallar</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @forelse ($posts as $post)
                        <tr class="hover:bg-slate-800/30">
                            <td class="px-5 py-3">
                                <a href="{{ route('admin.posts.edit', $post) }}" class="font-semibold text-white hover:text-cyan-300">{{ $post->title }}</a>
                                <p class="text-xs text-slate-500">/blog/{{ $post->slug }}</p>
                            </td>
                            <td class="px-5 py-3">@include('admin.posts._status')</td>
                            <td class="px-5 py-3 hidden md:table-cell text-slate-400">{{ $post->published_at?->format('d.m.Y H:i') ?? '—' }}</td>
                            <td class="px-5 py-3 hidden sm:table-cell text-right tabular-nums text-slate-400">{{ $post->views }}</td>
                            <td class="px-5 py-3">
                                <div class="flex items-center justify-end gap-1">
                                    @if ($post->is_published && $post->published_at?->isPast())
                                        <a href="{{ route('blog.show', $post) }}" target="_blank" class="p-2 rounded-lg text-slate-400 hover:text-white hover:bg-slate-800" title="Ko'rish"><i data-lucide="external-link" class="w-4 h-4"></i></a>
                                    @endif
                                    <a href="{{ route('admin.posts.edit', $post) }}" class="p-2 rounded-lg text-slate-400 hover:text-white hover:bg-slate-800" title="Tahrirlash"><i data-lucide="pencil" class="w-4 h-4"></i></a>
                                    <form method="POST" action="{{ route('admin.posts.destroy', $post) }}" data-confirm="Maqola o'chirilsinmi?">
                                        @csrf @method('DELETE')
                                        <button class="p-2 rounded-lg text-slate-400 hover:text-rose-300 hover:bg-rose-500/10 cursor-pointer" title="O'chirish"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-14 text-center text-slate-500">
                            Hali maqola yo'q. <a href="{{ route('admin.posts.create') }}" class="text-cyan-400 hover:text-cyan-300">Birinchisini yozing →</a>
                        </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-6">{{ $posts->links() }}</div>
@endsection
