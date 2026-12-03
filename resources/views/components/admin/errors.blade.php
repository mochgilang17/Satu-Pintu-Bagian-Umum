@if ($errors->any())
    <div class="flash flash-error" role="alert">
        <x-icon name="alert-circle" :size="17" />
        <span>
            Terdapat {{ $errors->count() }} isian yang perlu diperbaiki.
            <button type="button" class="btn btn-link btn-sm p-0 ms-1" data-bs-toggle="collapse" data-bs-target="#validationErrors">
                Tampilkan
            </button>
        </span>
    </div>

    <div class="collapse" id="validationErrors">
        <div class="alert alert-danger">
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif
