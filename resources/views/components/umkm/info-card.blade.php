@props(['queue', 'wait', 'open'])

<dl {{ $attributes->class('grid grid-cols-2 divide-x divide-line rounded-xl border border-line bg-white py-3 text-center') }}>
    <div>
        <dt class="text-xs text-muted">Antrean</dt>
        <dd class="text-[15px] font-bold">{{ $open ? $queue : '–' }}</dd>
    </div>
    <div>
        <dt class="text-xs text-muted">Perkiraan tunggu</dt>
        <dd class="text-[15px] font-bold">{{ $open ? "±{$wait} menit" : 'Tutup' }}</dd>
    </div>
</dl>
