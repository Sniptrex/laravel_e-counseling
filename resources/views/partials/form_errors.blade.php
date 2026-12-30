@if(session('error'))
    <div class="alert alert-danger">
        <i class="bi bi-x-circle me-2"></i>{{ session('error') }}
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger">
        <div class="fw-bold mb-1">
            <i class="bi bi-x-circle me-2"></i>Data gagal {{ $action ?? 'diproses' }}.
        </div>
        <ul class="mb-0 ps-4">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
