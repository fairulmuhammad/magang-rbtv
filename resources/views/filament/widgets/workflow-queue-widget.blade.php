<x-filament-widgets::widget>
    @php
        $toneClasses = [
            'gray' => [
                'bg' => '#111827',
                'accent' => '#6b7280',
                'soft' => '#f3f4f6',
            ],
            'info' => [
                'bg' => '#0369a1',
                'accent' => '#0ea5e9',
                'soft' => '#e0f2fe',
            ],
            'danger' => [
                'bg' => '#b91c1c',
                'accent' => '#f97316',
                'soft' => '#fee2e2',
            ],
            'primary' => [
                'bg' => '#1d4ed8',
                'accent' => '#6366f1',
                'soft' => '#dbeafe',
            ],
        ];

        $toneClass = $toneClasses[$tone] ?? $toneClasses['primary'];
    @endphp

    <div style="overflow:hidden;border:1px solid #e5e7eb;border-radius:24px;background:#fff;box-shadow:0 12px 30px rgba(15,23,42,.08);">
        <div style="padding:24px 28px;background:linear-gradient(135deg, {{ $toneClass['bg'] }} 0%, {{ $toneClass['accent'] }} 100%);color:#fff;">
            <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:16px;">
                <div style="max-width:760px;">
                    <div style="display:inline-flex;align-items:center;gap:8px;border-radius:999px;background:rgba(255,255,255,.12);padding:6px 12px;font-size:11px;font-weight:700;letter-spacing:.18em;text-transform:uppercase;">
                        <x-filament::icon :icon="$icon" class="h-4 w-4" />
                        <span>{{ $quickLabel }}</span>
                    </div>
                    <h2 style="margin-top:14px;font-size:28px;line-height:1.1;font-weight:700;letter-spacing:-.02em;">{{ $heading }}</h2>
                    <p style="margin-top:10px;max-width:760px;font-size:14px;line-height:1.7;opacity:.92;">{{ $description }}</p>
                </div>

                <div style="display:none;min-width:96px;flex-direction:column;align-items:flex-end;gap:4px;" class="sm:flex">
                    <span style="font-size:11px;font-weight:700;letter-spacing:.18em;text-transform:uppercase;opacity:.65;">Total</span>
                    <span style="font-size:42px;font-weight:700;line-height:1;">{{ $totalCount }}</span>
                </div>
            </div>
        </div>

        <div style="padding:20px;background:#f8fafc;" class="dark:bg-gray-950/80">
        <div style="display:grid;gap:12px;" class="sm:grid-cols-2 xl:grid-cols-3">
            @foreach ($items as $item)
                <a href="{{ $item['url'] }}" style="display:flex;height:100%;flex-direction:column;justify-content:space-between;border:1px solid #e5e7eb;border-radius:20px;background:#fff;padding:18px;transition:transform .18s ease,border-color .18s ease,box-shadow .18s ease;box-shadow:0 1px 2px rgba(15,23,42,.04);text-decoration:none;" onmouseover="this.style.transform='translateY(-2px)';this.style.borderColor='#d1d5db';this.style.boxShadow='0 10px 24px rgba(15,23,42,.08)'" onmouseout="this.style.transform='none';this.style.borderColor='#e5e7eb';this.style.boxShadow='0 1px 2px rgba(15,23,42,.04)'">
                    <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:16px;">
                        <div>
                            <p style="font-size:14px;font-weight:700;color:#0f172a;">{{ $item['label'] }}</p>
                            <p style="margin-top:4px;font-size:13px;line-height:1.6;color:#6b7280;">{{ $item['hint'] }}</p>
                        </div>

                        <span style="display:inline-flex;min-width:48px;align-items:center;justify-content:center;border-radius:999px;padding:6px 12px;font-size:14px;font-weight:700;border:1px solid {{ $toneClass['accent'] }}33;background:{{ $item['tone'] === 'gray' ? '#f3f4f6' : $toneClass['soft'] }};color:{{ $item['tone'] === 'gray' ? '#374151' : $toneClass['bg'] }};">
                            {{ $item['count'] }}
                        </span>
                    </div>

                    <div style="margin-top:18px;display:flex;align-items:center;gap:8px;font-size:13px;font-weight:700;color:{{ $toneClass['bg'] }};">
                        <span>{{ __('open_queue') }}</span>
                        <x-filament::icon icon="heroicon-m-arrow-right" class="h-4 w-4" />
                    </div>
                </a>
            @endforeach
        </div>
        </div>
    </div>
</x-filament-widgets::widget>