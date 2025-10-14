{{-- resources/views/product/index.blade.php --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Internet y Negocio Electrónico - Tienda Virtual</title>
    <link rel="stylesheet" href="/css/ine.css">
</head>
<body>
    <header>
        <img src="/images/logo-ine.png" title="logotipo" alt="logotipo" class="logo" />
        <form name="search" class="form-search" action="{{ route('product.index') }}">
            <input id="text" name="text" type="text" placeholder="Buscar...">
            <button>Buscar</button>
        </form>
        <div class="button-links">
            <a href="#">Login</a>
            <a href="#">Registro</a>
            <a href="#"><img class="cart-ico" src="/images/cart.png" title="carrito" alt="carrito" /></a>
        </div>
    </header>

    <main>
        <section class="product-list">
            @if(isset($aProduct) && $aProduct->count() > 0)
                @foreach ($aProduct as $product)
                    <article class="product">
                        <h2>{{ $product->name }}</h2>

                        @if(isset($product->image))
                            <img src="/images/{{ $product->image }}" title="{{ $product->name }}" alt="{{ $product->name }}">
                        @endif

                        <p>Precio: ${{ number_format($product->price, 2) }}</p>
                        <p>{{ $product->description ?? 'Sin descripción' }}</p>

                        @if ($product->price > 30)
                            <span style="color:red;">Este producto es caro.</span>
                        @else
                            <span>Producto a buen precio.</span>
                        @endif

                        <button>Ver Detalle</button>
                    </article>
                @endforeach
            @else
                <p>No hay productos disponibles.</p>
            @endif
        </section>
    </main>

    <footer>
        <p>&copy; 2025 Tienda Virtual. Todos los derechos reservados.</p>
    </footer>
</body>
</html>
