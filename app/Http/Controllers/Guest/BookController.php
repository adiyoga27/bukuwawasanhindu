<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Website;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $category = $request->filled('category')
            ? Category::where('slug', $request->query('category'))->first()
            : null;

        return $this->listing($request, $category);
    }

    public function showByCategory(Request $request, $slug)
    {
        return $this->listing($request, Category::where('slug', $slug)->firstOrFail());
    }

    /**
     * Daftar buku (semua / per kategori) dengan pencarian, urutan & halaman.
     */
    private function listing(Request $request, ?Category $category)
    {
        $books = Product::with('category')->where('is_active', true);

        if ($category) {
            $books->where('category_id', $category->id);
        }

        $keyword = trim((string) $request->query('search', ''));
        if ($keyword !== '') {
            $books->where(function ($q) use ($keyword) {
                $q->where('title', 'like', "%{$keyword}%")
                    ->orWhere('author', 'like', "%{$keyword}%")
                    ->orWhere('keyword', 'like', "%{$keyword}%")
                    ->orWhere('description', 'like', "%{$keyword}%");
            });
        }

        // Harga akhir = harga promo (discount) bila ada, selain itu harga normal
        $finalPrice = 'CASE WHEN discount > 0 THEN discount ELSE price END';
        switch ($request->query('sort')) {
            case 'price_asc':
                $books->orderByRaw("$finalPrice ASC");
                break;
            case 'price_desc':
                $books->orderByRaw("$finalPrice DESC");
                break;
            case 'promo':
                $books->orderByRaw('CASE WHEN discount > 0 AND discount < price THEN 0 ELSE 1 END')
                    ->orderByRaw('CASE WHEN discount > 0 AND price > 0 THEN (price - discount) / price ELSE 0 END DESC');
                break;
            case 'rating':
                $books->orderByDesc('rating');
                break;
            case 'title':
                $books->orderBy('title');
                break;
        }
        $books->orderByDesc('id');

        $books = $books->paginate(24)->withQueryString();

        $configs = Website::first();
        $categories = Category::withCount(['products' => fn ($q) => $q->where('is_active', true)])
            ->orderBy('name', 'ASC')
            ->get();
        $totalBooks = Product::where('is_active', true)->count();

        return view('contents.guest.book', compact('categories', 'category', 'books', 'configs', 'keyword', 'totalBooks'));
    }

    public function show($slug)
    {
        $book = Product::where('slug', $slug)->firstOrFail();

        $configs = Website::first();
        $relatedBooks = Product::where('category_id', $book->category_id)
            ->where('id', '!=', $book->id)
            ->take(3)
            ->get();



        return view('contents.guest.book-detail', compact('book', 'relatedBooks', 'configs'));
    }

}
