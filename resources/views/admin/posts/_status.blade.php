@if ($post->is_published && $post->published_at?->isPast())
    <span class="shrink-0 px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-500/10 text-emerald-300 ring-1 ring-emerald-500/20">Chop etilgan</span>
@elseif ($post->is_published)
    <span class="shrink-0 px-2.5 py-1 rounded-full text-xs font-medium bg-indigo-500/10 text-indigo-300 ring-1 ring-indigo-500/20">Rejalashtirilgan</span>
@else
    <span class="shrink-0 px-2.5 py-1 rounded-full text-xs font-medium bg-slate-700/40 text-slate-400 ring-1 ring-slate-600/40">Qoralama</span>
@endif
