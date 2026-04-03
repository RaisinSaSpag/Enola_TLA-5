@props(['viewUrl' => '#', 'editUrl' => '#'])

<div class="action-buttons" style="display: flex; gap: 0.5rem;">
    <a href="{{ $viewUrl }}" 
       class="btn btn-primary" 
       style="padding: 0.25rem 0.75rem; font-size: 0.875rem; text-decoration: none;">
        View
    </a>
    <a href="{{ $editUrl }}" 
       class="btn btn-secondary" 
       style="padding: 0.25rem 0.75rem; font-size: 0.875rem; text-decoration: none;">
        Edit
    </a>
</div>