@props(['user', 'showText' => true, 'size' => 'default'])

@php
    $isOnline = $user->isOnline();
    $statusClass = $isOnline ? 'status-online' : 'status-offline';
    $statusText = $user->last_seen_text;
    $dotSize = $size === 'small' ? 'w-2 h-2' : 'w-2.5 h-2.5';
@endphp

<div class="status-indicator">
    <span class="status-dot {{ $statusClass }} {{ $dotSize }}"
        data-tooltip="{{ $user->last_seen_at ? $user->last_seen_at->format('M d, Y h:i A') : 'Never active' }}"
        title="{{ $user->last_seen_at ? $user->last_seen_at->format('M d, Y h:i A') : 'Never active' }}"></span>

    @if($showText)
        <span class="status-text {{ $isOnline ? 'online' : '' }}">
            {{ $statusText }}
        </span>
    @endif
</div>