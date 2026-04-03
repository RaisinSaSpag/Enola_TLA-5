@props(['title' => ''])

<div class="card" style="background-color: #f8f9fa; border-radius: 8px; padding: 1.5rem; margin-bottom: 1rem; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
    @if($title)
        <div style="margin-bottom: 1rem; padding-bottom: 0.5rem; border-bottom: 2px solid #3498db;">
            <h3 style="color: #2c3e50; margin: 0;">{{ $title }}</h3>
        </div>
    @endif
    <div>
        {{ $slot }}
    </div>
</div>