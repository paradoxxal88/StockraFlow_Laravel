<div {{ $attributes->merge(['class' => 'form-card']) }}>
    @isset($title)
        <h3 class="form-card-title">{{ $title }}</h3>
    @endisset
    
    {{ $slot }}
</div>
