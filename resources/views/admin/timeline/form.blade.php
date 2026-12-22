@extends('admin.layout')

@section('title', $item->exists ? 'Yozuvni tahrirlash' : 'Yangi yozuv')

@section('actions')
    <a href="{{ route('admin.timeline.index') }}" class="admin-btn-ghost"><i data-lucide="arrow-left" class="w-4 h-4"></i> Orqaga</a>
@endsection

@section('content')
    <form method="POST" action="{{ $item->exists ? route('admin.timeline.update', $item) : route('admin.timeline.store') }}" class="grid lg:grid-cols-3 gap-6">
        @csrf
        @if ($item->exists) @method('PUT') @endif

        <div class="lg:col-span-2 space-y-6">
            <section class="admin-card p-6 grid sm:grid-cols-2 gap-5">
                <div class="sm:col-span-2">
                    <label class="admin-label" for="title">Lavozim / nomi *</label>
                    <input id="title" name="title" class="admin-input" required value="{{ old('title', $item->title) }}" placeholder="Masalan: Dasturlash ustozi">
                </div>
                <div>
                    <label class="admin-label" for="organization">Tashkilot / joy</label>
                    <input id="organization" name="organization" class="admin-input" value="{{ old('organization', $item->organization) }}">
                </div>
                <div>
                    <label class="admin-label" for="period">Davr</label>
                    <input id="period" name="period" class="admin-input" value="{{ old('period', $item->period) }}" placeholder="2024 - Hozirgacha">
                </div>
                <div class="sm:col-span-2">
                    <label class="admin-label" for="description">Tavsif</label>
                    <textarea id="description" name="description" rows="3" class="admin-input">{{ old('description', $item->description) }}</textarea>
                </div>
            </section>

            @include('admin.partials-translations', ['model' => $item, 'fields' => [
                'title' => ['Lavozim / nomi', 'input'], 'organization' => ['Tashkilot', 'input'],
                'period' => ['Davr', 'input'], 'description' => ['Tavsif', 'textarea'],
            ]])
        </div>

        <div class="space-y-6">
            <section class="admin-card p-6 space-y-5">
                <div>
                    <label class="admin-label" for="type">Turi</label>
                    <select id="type" name="type" class="admin-input">
                        @foreach (\App\Models\TimelineItem::TYPES as $key => $t)
                            <option value="{{ $key }}" @selected(old('type', $item->type) === $key)>{{ $t['label'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="admin-label" for="sort_order">Tartib raqami</label>
                    <input id="sort_order" name="sort_order" type="number" min="0" class="admin-input" placeholder="avtomatik" value="{{ old('sort_order', $item->sort_order) }}">
                    <p class="text-xs text-slate-500 mt-1">Kichik raqam yuqorida chiqadi.</p>
                </div>
                <label class="flex items-center gap-2 text-sm text-slate-300"><input type="checkbox" name="is_current" value="1" @checked(old('is_current', $item->is_current))> Hozir davom etmoqda</label>
                <label class="flex items-center gap-2 text-sm text-slate-300"><input type="checkbox" name="is_visible" value="1" @checked(old('is_visible', $item->is_visible))> Saytda ko'rsatish</label>
            </section>
            <button class="admin-btn w-full"><i data-lucide="save" class="w-4 h-4"></i> Saqlash</button>
        </div>
    </form>
@endsection
