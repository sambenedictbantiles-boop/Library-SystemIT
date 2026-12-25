@props(['type' => 'success'])

<div role="alert" class="alert {{ $type === 'error' ? 'alert-error' : 'alert-success' }}">
    {{ $slot }}
</div>
