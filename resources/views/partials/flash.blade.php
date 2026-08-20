@if (session('success'))
    <div class="flash-alert flash-alert-success" role="alert">
        <div class="flash-content">
            <div class="flash-icon">
                <i class="fa-solid fa-circle-check"></i>
            </div>
            <div>
                <strong>Berhasil!</strong>
                <div>{{ session('success') }}</div>
            </div>
        </div>
        <button type="button" class="flash-close" onclick="this.closest('.flash-alert').remove()" aria-label="Tutup alert">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>
@endif

@if (session('error') || session('danger'))
    <div class="flash-alert flash-alert-error" role="alert">
        <div class="flash-content">
            <div class="flash-icon">
                <i class="fa-solid fa-circle-xmark"></i>
            </div>
            <div>
                <strong>Gagal!</strong>
                <div>{{ session('error') ?? session('danger') }}</div>
            </div>
        </div>
        <button type="button" class="flash-close" onclick="this.closest('.flash-alert').remove()" aria-label="Tutup alert">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>
@endif

@if (session('warning'))
    <div class="flash-alert flash-alert-warning" role="alert">
        <div class="flash-content">
            <div class="flash-icon">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
            <div>
                <strong>Peringatan!</strong>
                <div>{{ session('warning') }}</div>
            </div>
        </div>
        <button type="button" class="flash-close" onclick="this.closest('.flash-alert').remove()" aria-label="Tutup alert">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>
@endif

@if (session('info') || session('status'))
    <div class="flash-alert flash-alert-info" role="alert">
        <div class="flash-content">
            <div class="flash-icon">
                <i class="fa-solid fa-circle-info"></i>
            </div>
            <div>
                <strong>Informasi</strong>
                <div>{{ session('info') ?? session('status') }}</div>
            </div>
        </div>
        <button type="button" class="flash-close" onclick="this.closest('.flash-alert').remove()" aria-label="Tutup alert">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>
@endif

@if ($errors->any())
    <div class="flash-alert flash-alert-error" role="alert">
        <div class="flash-content has-list">
            <div class="flash-icon">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
            <div>
                <strong>Terdapat kesalahan input:</strong>
                <ul style="margin: 4px 0 0 0; padding-left: 18px; list-style-type: disc;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
        <button type="button" class="flash-close" onclick="this.closest('.flash-alert').remove()" aria-label="Tutup alert">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>
@endif

