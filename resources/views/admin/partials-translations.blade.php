{{-- Collapsible per-language inputs. Expects $model and $fields = ['title' => ['Nomi', 'input'], ...] --}}
@php $langNames = ['ru' => 'Ruscha', 'en' => 'Inglizcha', 'kaa' => 'Qoraqalpoqcha']; @endphp
<section class="admin-card p-6">
    <h2 class="font-semibold text-white mb-1">Tarjimalar</h2>
    <p class="text-xs text-slate-500 mb-5">Bo'sh qoldirilsa, o'zbekcha matn ko'rsatiladi.</p>
    <div class="space-y-4">
        @foreach (['ru', 'en', 'kaa'] as $loc)
            @php $hasAny = collect(array_keys($fields))->contains(fn ($f) => filled(old("translations.$loc.$f", $model->translations[$loc][$f] ?? null))); @endphp
            <details class="group rounded-xl border border-slate-800 bg-slate-950/40" @if ($hasAny) open @endif>
                <summary class="cursor-pointer list-none flex items-center justify-between px-4 py-3 text-sm font-medium text-slate-300">
                    <span>{{ $langNames[$loc] }} <span class="text-slate-600 uppercase text-xs ml-1">{{ $loc }}</span></span>
                    <i data-lucide="chevron-down" class="w-4 h-4 text-slate-500 group-open:rotate-180 transition-transform"></i>
                </summary>
                <div class="px-4 pb-4 space-y-3">
                    @foreach ($fields as $f => [$label, $kind])
                        @php $val = old("translations.$loc.$f", $model->translations[$loc][$f] ?? ''); @endphp
                        @if ($kind === 'textarea' || $kind === 'markdown')
                            <textarea name="translations[{{ $loc }}][{{ $f }}]" rows="{{ $kind === 'markdown' ? 8 : 3 }}" class="admin-input {{ $kind === 'markdown' ? 'font-mono' : '' }}" placeholder="{{ $label }}">{{ $val }}</textarea>
                        @else
                            <input name="translations[{{ $loc }}][{{ $f }}]" class="admin-input" placeholder="{{ $label }}" value="{{ $val }}">
                        @endif
                    @endforeach
                </div>
            </details>
        @endforeach
    </div>
</section>
