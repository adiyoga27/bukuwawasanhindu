<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Support\SeoSlug;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductAdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {

        $categories = Category::orderBy('name', 'ASC')->get();
        $datas = Product::orderBy('id', 'DESC')->get();
        return view('contents.admin.products.index', compact('categories', 'datas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */

    public function store(ProductRequest $request)
    {
        try {

            // slug dari input SEO (jika diisi), kalau kosong dari judul
            $slug = SeoSlug::unique(Product::class, $request->slug ?: $request->title);

            Product::create([
                'title'       => $request->title,
                'author'      => $request->author,
                'page_count'  => $request->page_count ?: null,
                'description' => $request->description,
                'category_id' => $request->category_id,
                'price'       => $request->price,
                'discount'    => $request->discount,
                'rating'      => $request->rating,
                'lazada'      => $request->lazada,
                'tokopedia'   => $request->tokopedia,
                'shopee'      => $request->shopee,
                'tiktokshop'      => $request->tiktokshop,
                'keyword'     => $request->keyword,
                'meta_title'       => $request->meta_title,
                'meta_description' => $request->meta_description,
                'focus_keyword'    => $request->focus_keyword,
                'thumbnail'   => $request->file('thumbnail')
                    ? $request->file('thumbnail')->store('products', 'public')
                    : null,
                'is_active'   => $request->boolean('is_active'),
                'slug'        => $slug,
            ]);

            // Kalau requestnya via AJAX (expects JSON)
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Produk berhasil ditambahkan!',
                ]);
            }

            // Kalau request normal (via form biasa)
            return redirect('admin/products')->with('success', 'Produk berhasil ditambahkan.');
        } catch (\Throwable $th) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal menambahkan produk: ' . $th->getMessage(),
                ], 500);
            }

            return redirect()->back()->with('error', 'Gagal menambahkan produk: ' . $th->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $product = Product::find($id);
        if (!$product) {
            return response()->json(['success' => false], 404);
        }
        return response()->json(['success' => true, 'data' => $product]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'page_count' => 'nullable|integer|min:1|max:100000',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'rating' => 'required|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
            'is_active' => 'boolean',
            'tokopedia' => 'string',
            'lazada' => 'string',
            'shopee' => 'string',
            'tiktokshop' => 'string',
            
            'keyword' => 'string|nullable',
            'slug' => 'nullable|string|max:255',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'focus_keyword' => 'nullable|string|max:255',
        ]);
        try {
            $product = Product::where('id', $id)->firstOrFail();

            // Pertahankan slug lama bila tidak diubah, supaya URL yang sudah terindex Google tidak rusak
            $desiredSlug = Str::slug($request->slug ?: $request->title);
            $slug = $desiredSlug === $product->slug
                ? $product->slug
                : SeoSlug::unique(Product::class, $desiredSlug, $product->id);

            $product->update([
                'title' => $request->title,
                'author' => $request->author,
                'page_count' => $request->page_count ?: null,
                'description' => $request->description,
                'category_id' => $request->category_id,
                'price' => $request->price,
                'rating' => $request->rating,
                'tokopedia' => $request->tokopedia,
                'shopee' => $request->shopee,
                'lazada' => $request->lazada,
                'keyword' => $request->keyword,
                'tiktokshop'      => $request->tiktokshop,
                'meta_title' => $request->meta_title,
                'meta_description' => $request->meta_description,
                'focus_keyword' => $request->focus_keyword,

                'discount' => $request->discount,
                'thumbnail' => $request->file('thumbnail') ? $request->file('thumbnail')->store('products', 'public') : $product->thumbnail,
                'is_active' => $request->is_active ? true : false,
                'slug' => $slug,
            ]);
            // return redirect('admin/products')->with('success', 'Product updated successfully.');
            return response()->json([
                'status' => true,
                'message' => "Product updated successfully"
            ]);
        } catch (\Throwable $th) {
             return response()->json([
                'status' => false,
                'message' => 'Failed to update product: ' . $th->getMessage()
            ]);
            // return redirect()->back()->with('error', 'Failed to update product: ' . $th->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $product = Product::findOrFail($id);
            $product->delete();
            return redirect('admin/products')->with('success', 'Product deleted successfully.');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', 'Failed to delete product: ' . $th->getMessage());
        }
    }
}
