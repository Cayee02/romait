<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Comprobante — Roma IT')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { background: #fff; }
        .print-actions { display: block; }
        @media print {
            .print-actions { display: none !important; }
            body { background: #fff; }
        }
    </style>
</head>
<body>
    <div class="container py-4">
        <div class="print-actions mb-3 text-end">
            <button type="button" class="btn btn-primary btn-sm" onclick="window.print()">Imprimir</button>
        </div>

        @yield('content')
    </div>
</body>
</html>
