@props(['icon' => 'inbox', 'title' => 'Belum ada data', 'message' => null])

<div class="empty-state">
    <x-icon :name="$icon" :size="40" />
    <h3>{{ $title }}</h3>
    @if ($message)
        <p>{{ $message }}</p>
    @endif
    {{ $slot }}
</div>
