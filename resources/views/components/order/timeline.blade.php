@props(['order'])

@php
    $status = $order->status->value;
    $step = match ($status) {
        'menunggu_konfirmasi' => 1,
        'dimasak' => 3,
        'siap_diambil', 'selesai' => 4,
        default => 0,
    };

    $items = [
        1 => 'Pesanan dibuat',
        2 => 'Dikonfirmasi kasir',
        3 => 'Sedang dimasak',
        4 => 'Siap diambil',
    ];
@endphp

<ol class="space-y-4">
    @foreach ($items as $num => $label)
        <li class="relative flex items-center gap-3">
            @if (! $loop->last)
                <span class="absolute left-[7px] top-5 h-6 w-px border-l border-dashed {{ $step > $num ? 'border-primary' : 'border-line' }}"></span>
            @endif

            @if ($step > $num)
                <span class="h-4 w-4 shrink-0 rounded-full bg-primary"></span>
            @elseif ($step === $num)
                <span class="h-4 w-4 shrink-0 rounded-full bg-primary ring-4 ring-primary-soft"></span>
            @else
                <span class="h-4 w-4 shrink-0 rounded-full bg-line"></span>
            @endif

            <span class="text-sm {{ $step === $num ? 'font-bold text-primary' : ($step > $num ? 'font-medium text-ink' : 'text-muted') }}">
                {{ $label }}
            </span>
        </li>
    @endforeach
</ol>