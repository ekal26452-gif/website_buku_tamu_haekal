@props(['status'])

@if ($status === App\Models\Guest::STATUS_CHECKED_IN)
    <span {{ $attributes->merge(['class' => 'inline-flex items-center rounded-full bg-secondary px-2.5 py-1 text-xs font-medium text-secondary-foreground']) }}>
        Berkunjung
    </span>
@else
    <span {{ $attributes->merge(['class' => 'inline-flex items-center rounded-full bg-muted px-2.5 py-1 text-xs font-medium text-muted-foreground']) }}>
        Selesai
    </span>
@endif
