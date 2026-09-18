@if (isset($setting) && $setting?->logo)
    @php
        $faviconPath = trim((string) $setting->logo);
        $faviconUrl = asset('storage/' . $faviconPath);
        $faviconVersion = $setting->updated_at?->timestamp ?? md5($faviconPath);
    @endphp
    <link rel="icon" href="{{ $faviconUrl }}?v={{ $faviconVersion }}">
    <link rel="shortcut icon" href="{{ $faviconUrl }}?v={{ $faviconVersion }}">
    <link rel="apple-touch-icon" href="{{ $faviconUrl }}?v={{ $faviconVersion }}">
@endif
