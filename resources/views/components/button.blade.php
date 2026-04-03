@props(['type' => 'button', 'variant' => 'primary', 'href' => null])

@php
    $styles = 'display: inline-block; padding: 0.5rem 1rem; text-decoration: none; border-radius: 4px; border: none; cursor: pointer; font-size: 1rem; transition: background-color 0.3s;';
    
    $variants = [
        'primary' => 'background-color: #3498db; color: white;',
        'secondary' => 'background-color: #95a5a6; color: white;',
        'success' => 'background-color: #27ae60; color: white;',
        'danger' => 'background-color: #e74c3c; color: white;',
    ];
    
    $variantStyle = $variants[$variant] ?? $variants['primary'];
@endphp

@if($href)
    <a href="{{ $href }}" class="btn btn-{{ $variant }}" style="{{ $styles }} {{ $variantStyle }}">
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" class="btn btn-{{ $variant }}" style="{{ $styles }} {{ $variantStyle }}">
        {{ $slot }}
    </button>
@endif