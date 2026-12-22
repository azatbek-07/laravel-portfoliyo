@extends('admin.layout')

@section('title', $testimonial->exists ? 'Fikrni tahrirlash' : 'Yangi fikr')

@section('actions')
    <a href="{{ route('admin.testimonials.index') }}" class="admin-btn-ghost"><i data-lucide="arrow-left" class="w-4 h-4"></i> Orqaga</a>
@endsection

@section('content')
    <form method="POST" enctype="multipart/form-data"
        action="{{ $testimonial->exists ? route('admin.testimonials.update', $testimonial) : route('admin.testimonials.store') }}"
        class="grid lg:grid-cols-3 gap-6">
        @csrf
        @if ($testimonial->exists) @method('PUT') @endif

        <section class="lg:col-span-2 admin-card p-6 grid sm:grid-cols-2 gap-5 content-start">
            <div>
                <label class="admin-label" for="name">Ism *</label>
                <input id="name" name="name" class="admin-input" required value="{{ old('name', $testimonial->name) }}">
            </div>
            <div>
                <label class="admin-label" for="role">Lavozim / kompaniya</label>
                <input id="role" name="role" class="admin-input" value="{{ old('role', $testimonial->role) }}" placeholder="Masalan: Do'kon egasi yoki O'quvchi">
            </div>
            <div class="sm:col-span-2">
                <label class="admin-label" for="text">Fikr matni *</label>
                <textarea id="text" name="text" rows="5" class="admin-input" required>{{ old('text', $testimonial->text) }}</textarea>
            </div>
            <div>
                <label class="admin-label" for="project_id">Qaysi loyiha bo'yicha</label>
                <select id="project_id" name="project_id" class="admin-input">
                    <option value="">—</option>
                    @foreach ($projects as $p)
                        <option value="{{ $p->id }}" @selected((int) old('project_id', $testimonial->project_id) === $p->id)>{{ $p->title }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="admin-label" for="rating">Baho</label>
                <select id="rating" name="rating" class="admin-input">
                    @for ($i = 5; $i >= 1; $i--)
                        <option value="{{ $i }}" @selected((int) old('rating', $testimonial->rating) === $i)>{{ str_repeat('★', $i) }} ({{ $i }})</option>
                    @endfor
                </select>
            </div>
        </section>

        <div class="space-y-6">
            <section class="admin-card p-6 space-y-4">
                <label class="admin-label">Rasm (ixtiyoriy)</label>
                @if ($testimonial->avatar_url)
                    <img src="{{ $testimonial->avatar_url }}" class="w-20 h-20 rounded-full object-cover" alt="">
                    <label class="flex items-center gap-2 text-sm text-slate-400"><input type="checkbox" name="remove_avatar" value="1"> Rasmni o'chirish</label>
                @endif
                <input type="file" name="avatar" accept="image/png,image/jpeg,image/webp"
                    class="block w-full text-sm text-slate-400 file:mr-3 file:rounded-lg file:border-0 file:bg-slate-800 file:px-3 file:py-2 file:text-sm file:font-medium file:text-white hover:file:bg-slate-700">
                <div>
                    <label class="admin-label" for="sort_order">Tartib raqami</label>
                    <input id="sort_order" name="sort_order" type="number" min="0" class="admin-input" value="{{ old('sort_order', $testimonial->sort_order) }}">
                </div>
                <label class="flex items-center gap-2 text-sm text-slate-300"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $testimonial->is_published))> Saytda ko'rsatish</label>
            </section>
            <button class="admin-btn w-full"><i data-lucide="save" class="w-4 h-4"></i> Saqlash</button>
        </div>
    </form>
@endsection
