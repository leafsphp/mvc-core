@php
    $type = $type ?? 'text';
    $error = $error ?? null;
@endphp

<div class="grid gap-2">
    <label for="{{ $name }}" class="text-sm font-medium">{{ $label }}</label>
    <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ $value ?? '' }}"
        @if ($placeholder ?? null) placeholder="{{ $placeholder }}" @endif
        @if ($autocomplete ?? null) autocomplete="{{ $autocomplete }}" @endif
        @if ($required ?? true) required @endif
        @if ($error) aria-invalid="true" aria-describedby="{{ $name }}-error" @endif
        class="h-10 w-full rounded-md border border-input bg-background px-3 text-sm transition-colors dark:bg-foreground/[0.04] placeholder:text-muted-foreground/70 hover:border-foreground/30 focus-visible:border-ring focus-visible:outline-2 focus-visible:outline-offset-0 focus-visible:outline-ring/30 aria-invalid:border-destructive disabled:cursor-not-allowed disabled:opacity-50">
    @if ($error)
        <p id="{{ $name }}-error" class="text-[13px] text-destructive">{{ $error }}</p>
    @endif
</div>
