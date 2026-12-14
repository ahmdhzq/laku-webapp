@props(['entries'])

<ol {{ $attributes->class('text-xs') }}>
    @foreach ($entries as $entry)
        <li class="flex items-center gap-2 py-1">
            <span class="size-2 shrink-0 rounded-full bg-primary" aria-hidden="true"></span>
            <span class="flex-1 font-semibold">{{ $entry['label'] }}</span>
            <time datetime="{{ $entry['at'] }}" class="text-muted">{{ \Illuminate\Support\Carbon::parse($entry['at'])->format('H.i') }}</time>
        </li>
    @endforeach
</ol>
