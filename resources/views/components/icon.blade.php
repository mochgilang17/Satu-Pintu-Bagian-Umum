@props(['name', 'size' => 20, 'class' => ''])

<i data-lucide="{{ $name }}" width="{{ $size }}" height="{{ $size }}"
   @if ($class !== '') class="{{ $class }}" @endif
   aria-hidden="true"></i>
