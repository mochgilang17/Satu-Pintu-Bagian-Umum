@if (session('success'))
    <div class="flash" role="status" data-flash="5000">
        <x-icon name="check-circle-2" :size="17" />
        <span>{{ session('success') }}</span>
    </div>
@endif

@if (session('error'))
    <div class="flash flash-error" role="alert" data-flash="7000">
        <x-icon name="alert-circle" :size="17" />
        <span>{{ session('error') }}</span>
    </div>
@endif

@if (session('warning'))
    <div class="flash flash-warning" role="status" data-flash="6000">
        <x-icon name="alert-triangle" :size="17" />
        <span>{{ session('warning') }}</span>
    </div>
@endif

@if (session('status'))
    <div class="flash" role="status" data-flash="5000">
        <x-icon name="info" :size="17" />
        <span>{{ session('status') }}</span>
    </div>
@endif
