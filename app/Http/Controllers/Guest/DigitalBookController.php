<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\DigitalBook;
use App\Models\Product;
use App\Models\Website;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DigitalBookController extends Controller
{
    public function index(Request $request)
    {
        $books = DigitalBook::with('category')->active();

        $category = $request->filled('kategori')
            ? Category::where('slug', $request->query('kategori'))->first()
            : null;
        if ($category) {
            $books->where('category_id', $category->id);
        }

        $keyword = trim((string) $request->query('search', ''));
        if ($keyword !== '') {
            $books->where(fn ($q) => $q->where('title', 'like', "%{$keyword}%")
                ->orWhere('author', 'like', "%{$keyword}%")
                ->orWhere('description', 'like', "%{$keyword}%"));
        }

        $final = 'CASE WHEN promo_price > 0 AND promo_price < price THEN promo_price ELSE price END';
        match ($request->query('sort')) {
            'price_asc' => $books->orderByRaw("$final ASC"),
            'price_desc' => $books->orderByRaw("$final DESC"),
            'title' => $books->orderBy('title'),
            default => null,
        };
        $books = $books->orderByDesc('id')->paginate(24)->withQueryString();

        $categories = Category::whereHas('digitalBooks', fn ($q) => $q->active())
            ->withCount(['digitalBooks' => fn ($q) => $q->active()])
            ->orderBy('name')->get();

        $ownedIds = Auth::guard('customer')->check()
            ? Auth::guard('customer')->user()->books()->pluck('digital_books.id')->all()
            : [];

        // Saat toko digital masih kosong, tawarkan buku cetak terbaru
        $printBooks = $books->isEmpty() && $keyword === ''
            ? Product::where('is_active', true)->latest('id')->take(4)->get(['id', 'title', 'slug', 'author', 'thumbnail', 'price', 'discount'])
            : collect();

        return view('contents.guest.digital.index', [
            'books' => $books,
            'printBooks' => $printBooks,
            'heroCovers' => DigitalBook::active()->whereNotNull('cover')->latest('id')->take(3)->get(['id', 'cover', 'title']),
            'categories' => $categories,
            'category' => $category,
            'keyword' => $keyword,
            'ownedIds' => $ownedIds,
            'totalBooks' => DigitalBook::active()->count(),
            'configs' => Website::first(),
        ]);
    }

    public function show(DigitalBook $book)
    {
        abort_unless($book->is_active, 404);
        $book->load('category');

        $customer = Auth::guard('customer')->user();
        $related = DigitalBook::active()
            ->where('id', '!=', $book->id)
            ->when($book->category_id, fn ($q) => $q->where('category_id', $book->category_id))
            ->latest('id')->take(4)->get();

        return view('contents.guest.digital.show', [
            'book' => $book,
            'related' => $related,
            'owned' => $customer?->owns($book) ?? false,
            'configs' => Website::first(),
        ]);
    }
}
