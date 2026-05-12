<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product['name'] }} | Music Store</title>
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>
<body>
    <section class="section" style="padding-top:120px;">
        <div class="container" style="display:grid;grid-template-columns:1fr 1fr;gap:30px;align-items:start;">
            <div>
                <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}" style="width:100%;border-radius:16px;">
            </div>
            <div>
                <a href="{{ route('home') }}" class="section-link">← Volver</a>
                <h1 class="section-title" style="margin-top:10px;">{{ $product['name'] }}</h1>
                <p style="color:#64748b;margin:10px 0;">Categoría: {{ $product['category'] }}</p>
                <div class="product-price" style="margin:18px 0;">
                    @if($product['old_price'])
                        <span class="price-old">${{ number_format($product['old_price'], 2) }}</span>
                    @endif
                    <span class="price-current">${{ number_format($product['price'], 2) }}</span>
                </div>
                <p style="margin-bottom:20px;">Producto destacado de alta calidad para músicos profesionales y entusiastas.</p>
                <a href="{{ route('home') }}#products" class="btn btn-primary">Agregar desde catálogo</a>
            </div>
        </div>
    </section>
</body>
</html>
