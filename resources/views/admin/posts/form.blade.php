@extends('admin.layout')

@php $editing = $post->exists; @endphp

@section('title', $editing ? 'Maqolani tahrirlash' : 'Yangi maqola')

@section('actions')
    @if ($editing && $post->is_published && $post->published_at?->isPast())
        <a href="{{ route('blog.show', $post) }}" target="_blank" class="admin-btn-ghost"><i data-lucide="external-link" class="w-4 h-4"></i> Saytda ko'rish</a>
    @endif
    <a href="{{ route('admin.posts.index') }}" class="admin-btn-ghost"><i data-lucide="arrow-left" class="w-4 h-4"></i> Orqaga</a>
@endsection

@section('content')
    <form method="POST" enctype="multipart/form-data"
        action="{{ $editing ? route('admin.posts.update', $post) : route('admin.posts.store') }}"
        class="grid xl:grid-cols-3 gap-6">
        @csrf
        @if ($editing) @method('PUT') @endif

        <div class="xl:col-span-2 space-y-6">
            <section class="admin-card p-6 space-y-5">
                <div>
                    <label class="admin-label" for="title">Sarlavha *</label>
                    <input id="title" name="title" class="admin-input text-base font-semibold" required value="{{ old('title', $post->title) }}">
                </div>
                <div>
                    <label class="admin-label" for="excerpt">Qisqa tavsif <span class="text-slate-500 font-normal">(ro'yxatda ko'rinadi)</span></label>
                    <textarea id="excerpt" name="excerpt" rows="2" maxlength="500" class="admin-input">{{ old('excerpt', $post->excerpt) }}</textarea>
                </div>
            </section>

            <section class="admin-card overflow-hidden">
                <div class="flex flex-wrap items-center gap-1 px-3 py-2 border-b border-slate-800 bg-slate-950/40">
                    <button type="button" data-tab="write" class="editor-tab px-3 py-1.5 rounded-lg text-sm font-medium bg-slate-800 text-white cursor-pointer">Yozish</button>
                    <button type="button" data-tab="preview" class="editor-tab px-3 py-1.5 rounded-lg text-sm font-medium text-slate-400 hover:text-white cursor-pointer">Ko'rinish</button>
                    <span class="w-px h-5 bg-slate-800 mx-2"></span>
                    @foreach ([['bold', '**', '**', 'Qalin'], ['italic', '_', '_', 'Kursiv'], ['heading-2', '## ', '', 'Sarlavha'], ['link', '[', '](https://)', 'Havola'], ['code', '`', '`', 'Kod'], ['square-code', "```php\n", "\n```", 'Kod bloki'], ['list', '- ', '', "Ro'yxat"], ['quote', '> ', '', 'Iqtibos']] as [$icon, $before, $after, $title])
                        <button type="button" class="md-btn p-1.5 rounded-lg text-slate-400 hover:text-white hover:bg-slate-800 cursor-pointer" title="{{ $title }}"
                            data-before="{{ $before }}" data-after="{{ $after }}"><i data-lucide="{{ $icon }}" class="w-4 h-4"></i></button>
                    @endforeach
                    <label class="p-1.5 rounded-lg text-slate-400 hover:text-white hover:bg-slate-800 cursor-pointer" title="Rasm yuklash">
                        <i data-lucide="image-plus" class="w-4 h-4"></i>
                        <input type="file" id="md-image" accept="image/*" class="hidden">
                    </label>
                    <span class="ml-auto text-xs text-slate-500">Markdown</span>
                </div>
                <textarea id="body" name="body" rows="24" required
                    class="w-full bg-transparent px-5 py-4 text-sm leading-relaxed text-slate-200 font-mono focus:outline-none resize-y"
                    placeholder="## Kirish&#10;&#10;Maqola matnini shu yerga yozing...">{{ old('body', $post->body) }}</textarea>
                <div id="preview" class="hidden px-6 py-5 min-h-[30rem] prose-blog prose-blog-dark"></div>
            </section>
        </div>

        <div class="space-y-6">
            <section class="admin-card p-6 space-y-5">
                <label class="flex items-center justify-between gap-3">
                    <span class="text-sm font-medium text-white">Chop etish</span>
                    <input type="checkbox" name="is_published" value="1" class="peer sr-only" @checked(old('is_published', $post->is_published))>
                    <span class="relative w-11 h-6 rounded-full bg-slate-700 peer-checked:bg-cyan-500 transition-colors after:absolute after:top-0.5 after:left-0.5 after:w-5 after:h-5 after:rounded-full after:bg-white after:transition-transform peer-checked:after:translate-x-5"></span>
                </label>
                <div>
                    <label class="admin-label" for="published_at">Chop etish sanasi</label>
                    <input id="published_at" name="published_at" type="datetime-local" class="admin-input"
                        value="{{ old('published_at', $post->published_at?->format('Y-m-d\TH:i')) }}">
                    <p class="text-xs text-slate-500 mt-1">Kelajakdagi sana tanlansa, maqola o'sha vaqtda chiqadi.</p>
                </div>
                <div>
                    <label class="admin-label" for="slug">Slug (URL)</label>
                    <input id="slug" name="slug" class="admin-input" placeholder="avtomatik" value="{{ old('slug', $post->slug) }}">
                </div>
                <div>
                    <label class="admin-label" for="tags">Teglar <span class="text-slate-500 font-normal">(vergul bilan)</span></label>
                    <input id="tags" name="tags" class="admin-input" placeholder="Laravel, PHP" value="{{ old('tags', implode(', ', $post->tags ?? [])) }}">
                </div>
            </section>

            <section class="admin-card p-6 space-y-4">
                <label class="admin-label">Muqova rasmi</label>
                @if ($post->cover_url)
                    <img src="{{ $post->cover_url }}" alt="" class="w-full aspect-video rounded-xl object-cover ring-1 ring-slate-700">
                    <label class="flex items-center gap-2 text-sm text-slate-400"><input type="checkbox" name="remove_cover" value="1"> Rasmni o'chirish</label>
                @endif
                <input type="file" name="cover" accept="image/png,image/jpeg,image/webp"
                    class="block w-full text-sm text-slate-400 file:mr-3 file:rounded-lg file:border-0 file:bg-slate-800 file:px-3 file:py-2 file:text-sm file:font-medium file:text-white hover:file:bg-slate-700">
                <p class="text-xs text-slate-500">Tavsiya: 1200×630. Ijtimoiy tarmoqlarda preview sifatida chiqadi.</p>
            </section>

            <section class="admin-card p-6">
                <label class="admin-label" for="meta_description">SEO tavsif</label>
                <textarea id="meta_description" name="meta_description" rows="3" maxlength="300" class="admin-input"
                    placeholder="Google natijalarida chiqadigan 150–160 belgilik matn">{{ old('meta_description', $post->meta_description) }}</textarea>
            </section>

            <div class="flex gap-3">
                <button class="admin-btn flex-1"><i data-lucide="save" class="w-4 h-4"></i> Saqlash</button>
            </div>
            @if ($editing)
                <p class="text-xs text-slate-500 text-center">{{ $post->views }} marta ko'rilgan · oxirgi o'zgarish {{ $post->updated_at->diffForHumans() }}</p>
            @endif
        </div>
    </form>
    @if ($editing)
        <form method="POST" action="{{ route('admin.posts.destroy', $post) }}" data-confirm="Maqola butunlay o'chirilsinmi?" class="mt-6">
            @csrf @method('DELETE')
            <button class="inline-flex items-center gap-2 text-sm text-rose-400 hover:text-rose-300 cursor-pointer"><i data-lucide="trash-2" class="w-4 h-4"></i> Maqolani o'chirish</button>
        </form>
    @endif
@endsection

@push('scripts')
<script>
(() => {
    const body = document.getElementById('body');
    const preview = document.getElementById('preview');
    const token = document.querySelector('meta[name=csrf-token]').content;

    const insert = (before, after = '') => {
        const { selectionStart: s, selectionEnd: e, value } = body;
        const selected = value.slice(s, e);
        body.setRangeText(before + selected + after, s, e, 'end');
        if (!selected) body.selectionStart = body.selectionEnd = s + before.length;
        body.focus();
    };

    document.querySelectorAll('.md-btn').forEach(btn =>
        btn.addEventListener('click', () => insert(btn.dataset.before, btn.dataset.after)));

    document.querySelectorAll('.editor-tab').forEach(tab => tab.addEventListener('click', async () => {
        const isPreview = tab.dataset.tab === 'preview';
        document.querySelectorAll('.editor-tab').forEach(t => {
            const on = t === tab;
            t.classList.toggle('bg-slate-800', on); t.classList.toggle('text-white', on); t.classList.toggle('text-slate-400', !on);
        });
        body.classList.toggle('hidden', isPreview);
        preview.classList.toggle('hidden', !isPreview);
        if (isPreview) {
            preview.innerHTML = '<p class="text-slate-500">Yuklanmoqda…</p>';
            const res = await fetch(@json(route('admin.posts.preview')), {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token, 'Accept': 'application/json' },
                body: JSON.stringify({ body: body.value }),
            });
            preview.innerHTML = res.ok ? (await res.json()).html : '<p class="text-rose-400">Xatolik</p>';
        }
    }));

    document.getElementById('md-image').addEventListener('change', async (e) => {
        const file = e.target.files[0];
        if (!file) return;
        const data = new FormData();
        data.append('file', file);
        insert('![Yuklanmoqda…]()');
        const res = await fetch(@json(route('admin.posts.upload')), {
            method: 'POST', headers: { 'X-CSRF-TOKEN': token, 'Accept': 'application/json' }, body: data,
        });
        const placeholder = '![Yuklanmoqda…]()';
        if (res.ok) {
            const { url } = await res.json();
            body.value = body.value.replace(placeholder, `![${file.name.replace(/\.[^.]+$/, '')}](${url})`);
        } else {
            body.value = body.value.replace(placeholder, '');
            alert("Rasm yuklanmadi (JPG/PNG/WebP/GIF, 4 MB gacha)");
        }
        e.target.value = '';
    });
})();
</script>
@endpush
