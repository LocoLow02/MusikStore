<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    private array $products = [
        [
            'id' => 1,
            'name' => 'Guitarra Acústica Professional',
            'category' => 'Guitarras',
            'price' => 299.99,
            'old_price' => null,
            'rating' => 5,
            'reviews' => 128,
            'image' => 'https://images.unsplash.com/photo-1525201548942-d8732f6617a0?w=800',
            'badge' => 'Más Vendido',
        ],
        [
            'id' => 2,
            'name' => 'Piano Digital 88 Teclas',
            'category' => 'Teclados',
            'price' => 999.99,
            'old_price' => 1249.99,
            'rating' => 4,
            'reviews' => 86,
            'image' => 'https://images.unsplash.com/photo-1598653222000-6b7b7a552625?w=800',
            'badge' => '-20%',
        ],
        [
            'id' => 3,
            'name' => 'Batería Acústica 5 Piezas',
            'category' => 'Baterías',
            'price' => 749.99,
            'old_price' => null,
            'rating' => 4.5,
            'reviews' => 64,
            'image' => 'https://images.unsplash.com/photo-1519892300165-cb5542fb47c7?w=800',
            'badge' => null,
        ],
        [
            'id' => 4,
            'name' => 'Micrófono Condenser USB',
            'category' => 'Audio',
            'price' => 149.99,
            'old_price' => null,
            'rating' => 5,
            'reviews' => 203,
            'image' => 'https://images.unsplash.com/photo-1598488035139-bdbb2231ce04?w=800',
            'badge' => 'Nuevo',
        ],
        [
            'id' => 5,
            'name' => 'Guitarra Eléctrica Strat Style',
            'category' => 'Guitarras',
            'price' => 449.99,
            'old_price' => null,
            'rating' => 4,
            'reviews' => 92,
            'image' => 'https://images.unsplash.com/photo-1550291652-6ea9114a47b1?w=800',
            'badge' => null,
        ],
        [
            'id' => 6,
            'name' => 'Audífonos Studio Pro',
            'category' => 'Audio',
            'price' => 169.99,
            'old_price' => 199.99,
            'rating' => 4.5,
            'reviews' => 156,
            'image' => 'https://images.unsplash.com/photo-1564186763535-ebb21ef5277f?w=800',
            'badge' => '-15%',
        ],
    ];

    public function index()
    {
        return view('welcome', ['products' => $this->products]);
    }

    public function show(int $id)
    {
        $product = collect($this->products)->firstWhere('id', $id);

        abort_if(!$product, 404);

        return view('products.show', ['product' => $product]);
    }

    public function search(Request $request)
    {
        $query = trim((string) $request->get('q', ''));

        $results = collect($this->products)
            ->filter(function ($product) use ($query) {
                if ($query === '') {
                    return false;
                }

                return str_contains(mb_strtolower($product['name']), mb_strtolower($query))
                    || str_contains(mb_strtolower($product['category']), mb_strtolower($query));
            })
            ->values()
            ->all();

        return view('search', [
            'query' => $query,
            'results' => $results,
        ]);
    }

    public function dashboard()
    {
        return view('dashboard');
    }

    public function checkout()
    {
        return view('checkout');
    }
}
