<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout | Music Store</title>
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>
<body>
    <section class="section" style="padding-top:120px;">
        <div class="container" style="max-width:700px;">
            <a href="{{ route('home') }}" class="section-link">← Seguir comprando</a>
            <h1 class="section-title" style="margin-top:10px;">Finalizar compra</h1>
            <p style="color:#64748b;margin-bottom:20px;">Esta sección está protegida. Solo usuarios autenticados pueden acceder.</p>

            <div style="background:#fff;border-radius:16px;padding:24px;box-shadow:0 8px 24px rgba(0,0,0,.08);">
                <h3 style="margin-bottom:15px;">Datos de envío</h3>
                <form>
                    <input type="text" placeholder="Nombre completo" style="width:100%;padding:12px;border:1px solid #e2e8f0;border-radius:10px;margin-bottom:12px;">
                    <input type="text" placeholder="Dirección" style="width:100%;padding:12px;border:1px solid #e2e8f0;border-radius:10px;margin-bottom:12px;">
                    <input type="text" placeholder="Ciudad" style="width:100%;padding:12px;border:1px solid #e2e8f0;border-radius:10px;margin-bottom:12px;">
                    <button type="button" class="btn btn-primary" style="width:100%;">Confirmar pedido</button>
                </form>
            </div>
        </div>
    </section>
</body>
</html>
