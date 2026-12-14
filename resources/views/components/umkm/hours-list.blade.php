@props(['hours'])

@php($days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'])

<ul {{ $attributes->class('text-xs') }}>
    @foreach ($hours as $hour)
        <li @class(['flex justify-between py-1', 'font-bold' => $hour->day_of_week === now()->dayOfWeek, 'text-muted' => $hour->day_of_week !== now()->dayOfWeek])>
            <span>{{ $days[$hour->day_of_week] }}</span>
            <span>{{ $hour->is_closed ? 'Libur' : substr($hour->opens_at, 0, 5).'–'.substr($hour->closes_at, 0, 5) }}</span>
        </li>
    @endforeach
</ul>
