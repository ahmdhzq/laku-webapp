@props(['entries'])

@php
    $steps = [
        'menunggu_konfirmasi' => 'Pesanan dibuat',
        'dimasak' => 'Dikonfirmasi, sedang dimasak',
        'siap_diambil' => 'Siap diambil',
    ];
    $times = collect($entries)->pluck('at', 'status');
    $current = collect(array_keys($steps))->filter(fn ($status) => $times->has($status))->last();
@endphp

<ol {{ $attributes->class('space-y-4') }}>
    @foreach ($steps as $status => $label)
        @php
            $reached = $times->has($status);
            $isCurrent = $status === $current;
        @endphp
        <li class="relative flex items-center gap-3">
            @if (! $loop->last)
                <span class="absolute left-[7px] top-5 h-6 w-px border-l border-dashed {{ $reached && ! $isCurrent ? 'border-primary' : 'border-line' }}" aria-hidden="true"></span>
            @endif

            <span @class([
                'h-4 w-4 shrink-0 rounded-full',
                'bg-primary ring-4 ring-primary-soft' => $isCurrent,
                'bg-primary' => $reached && ! $isCurrent,
                'bg-line' => ! $reached,
            ]) aria-hidden="true"></span>

            <span @class([
                'flex-1 text-sm',
                'font-bold text-primary' => $isCurrent,
                'font-medium text-ink' => $reached && ! $isCurrent,
                'text-muted' => ! $reached,
            ])>{{ $label }}</span>

            @if ($reached)
                <time datetime="{{ $times[$status] }}" class="text-xs text-muted">{{ \Illuminate\Support\Carbon::parse($times[$status])->format('H.i') }}</time>
            @endif
        </li>
    @endforeach
</ol>
