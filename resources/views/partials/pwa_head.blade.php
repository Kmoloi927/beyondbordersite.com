{{-- Beyond Borders PWA Manifest, Brand Tokens & Service Worker Registration --}}
<link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
<meta name="theme-color" content="#2D2677">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="default">
<meta name="apple-mobile-web-app-title" content="Beyond Borders">
<link rel="apple-touch-icon" href="{{ asset('uploads/brand/pwa-icon-192.png') }}">
<link rel="stylesheet" href="{{ asset('assets/css/beyond-borders-brand.css') }}">
<script>
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', function () {
            navigator.serviceWorker.register('{{ asset('sw.js') }}').catch(function () {});
        });
    }
</script>
