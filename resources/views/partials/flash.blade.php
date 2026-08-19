@if (session('success'))
    <div class="card card-body mb-5 border border-emerald-400/40 text-emerald-100">{{ session('success') }}</div>
@endif

@if ($errors->any())
    <div class="card card-body mb-5 border border-red-400/40 text-red-100">{{ $errors->first() }}</div>
@endif
