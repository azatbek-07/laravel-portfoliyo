@extends('admin.layout')

@section('title', 'Loyihalar')

@section('actions')
    <a href="{{ route('admin.projects.create') }}" class="admin-btn"><i data-lucide="plus" class="w-4 h-4"></i> Yangi loyiha</a>
@endsection

@section('content')
    <div class="admin-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="text-left text-xs uppercase tracking-wider text-slate-500 border-b border-slate-800">
                    <tr>
                        <th class="px-5 py-3 w-12">#</th>
                        <th class="px-5 py-3">Loyiha</th>
                        <th class="px-5 py-3 hidden md:table-cell">Texnologiyalar</th>
                        <th class="px-5 py-3">Holat</th>
                        <th class="px-5 py-3 text-right">Amallar</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @forelse ($projects as $project)
                        <tr class="hover:bg-slate-800/30">
                            <td class="px-5 py-3 text-slate-500 tabular-nums">{{ $project->sort_order }}</td>
                            <td class="px-5 py-3">
                                <div class="flex items-center gap-3">
                                    @if ($project->image_url)
                                        <img src="{{ $project->image_url }}" alt="" class="w-14 h-10 rounded-lg object-cover object-top ring-1 ring-slate-700">
                                    @else
                                        <div class="w-14 h-10 rounded-lg bg-gradient-to-br {{ $project->gradient ?? 'from-cyan-500 to-blue-600' }}"></div>
                                    @endif
                                    <div class="min-w-0">
                                        <p class="font-semibold text-white truncate max-w-xs">{{ $project->title }}</p>
                                        <p class="text-xs text-slate-500 flex gap-3">
                                            @if ($project->github)<span class="inline-flex items-center gap-1"><i data-lucide="github" class="w-3 h-3"></i> GitHub</span>@endif
                                            @if ($project->demo_active)<span class="inline-flex items-center gap-1 text-emerald-400"><i data-lucide="globe" class="w-3 h-3"></i> Demo</span>@endif
                                        </p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-3 hidden md:table-cell">
                                <div class="flex flex-wrap gap-1">
                                    @foreach (array_slice($project->techs ?? [], 0, 4) as $tech)
                                        <span class="px-2 py-0.5 rounded-md bg-slate-800 text-xs text-slate-300">{{ $tech }}</span>
                                    @endforeach
                                </div>
                            </td>
                            <td class="px-5 py-3">
                                <span class="px-2.5 py-1 rounded-full text-xs font-medium {{ $project->status === 'Yakunlangan' ? 'bg-emerald-500/10 text-emerald-300' : 'bg-amber-500/10 text-amber-300' }}">{{ $project->status }}</span>
                            </td>
                            <td class="px-5 py-3">
                                <div class="flex items-center justify-end gap-1">
                                    <a href="{{ route('admin.projects.edit', $project) }}" class="p-2 rounded-lg text-slate-400 hover:text-white hover:bg-slate-800" title="Tahrirlash"><i data-lucide="pencil" class="w-4 h-4"></i></a>
                                    <form method="POST" action="{{ route('admin.projects.destroy', $project) }}" data-confirm="&quot;{{ $project->title }}&quot; o'chirilsinmi?">
                                        @csrf @method('DELETE')
                                        <button class="p-2 rounded-lg text-slate-400 hover:text-rose-300 hover:bg-rose-500/10 cursor-pointer" title="O'chirish"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-12 text-center text-slate-500">Loyihalar yo'q</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
