<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductGallery;
use App\Support\AdminError;
use App\Support\HtmlSanitizer;
use App\Support\UploadFailed;
use App\Support\SeoSlug;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductAdminController extends Controller
{
    public function index()
    {
        $datas = Product::with('category')
            ->withCount('galleries')
            ->withSum('stocks as total_in', 'in')
            ->withSum('stocks as total_out', 'out')
            ->orderBy('id', 'DESC')
            ->get();

        return view('contents.admin.products.index', compact('datas'));
    }

    public function create()
    {
        return view('contents.admin.products.form', [
            'product' => new Product(['is_active' => true, 'rating' => 5]),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(ProductRequest $request)
    {
        $path = null;
        $galleryPaths = [];
        try {
            $data = $this->payload($request);
            $path = $request->file('thumbnail')->store('products', 'public') ?: throw new UploadFailed();
            $data['thumbnail'] = $path;
            $data['slug'] = SeoSlug::unique(Product::class, $request->input('slug') ?: $request->input('title'));

            foreach ((array) $request->file('gallery', []) as $image) {
                $galleryPaths[] = $image->store('products-gallery', 'public') ?: throw new UploadFailed();
            }

            $product = DB::transaction(function () use ($data, $galleryPaths) {
                $product = Product::create($data);
                foreach ($galleryPaths as $gp) {
                    ProductGallery::create(['product_id' => $product->id, 'image_path' => $gp]);
                }

                return $product;
            });
        } catch (\Throwable $e) {
            Storage::disk('public')->delete(array_filter([$path, ...$galleryPaths]));
            $msg = AdminError::message($e, 'menyimpan buku', ['title' => $request->input('title')]) . ' Isian Anda masih ada, foto sampul' . ($galleryPaths || $request->hasFile('gallery') ? ' dan galeri' : '') . ' perlu dipilih ulang.';

            return $request->expectsJson()
                ? response()->json(['success' => false, 'status' => false, 'message' => $msg], 500)
                : back()->withInput()->with('error', $msg);
        }

        $msg = 'Buku "' . $product->title . '" berhasil ditambahkan'
            . ($galleryPaths ? ' beserta ' . count($galleryPaths) . ' foto galeri' : '')
            . ($product->is_active ? ' dan sudah tampil di website.' : ' (disembunyikan dari website).');

        // kompatibel dengan tab lama (form modal/AJAX) yang masih terbuka
        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'status' => true, 'message' => $msg]);
        }

        if ($request->input('after') === 'new') {
            return redirect('admin/products/create')->with('success', $msg . ' Silakan isi buku berikutnya.');
        }

        return redirect('admin/products')->with('success', $msg);
    }

    public function show(string $id)
    {
        return redirect('admin/products/' . $id . '/edit');
    }

    public function edit(string $id)
    {
        if (request()->expectsJson()) {
            $product = Product::find($id);

            return $product
                ? response()->json(['success' => true, 'data' => $product])
                : response()->json(['success' => false, 'message' => 'Buku tidak ditemukan.'], 404);
        }

        return view('contents.admin.products.form', [
            'product' => Product::with('galleries')->findOrFail($id),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(ProductRequest $request, string $id)
    {
        $product = Product::findOrFail($id);
        $newPath = null;
        $oldPath = $product->thumbnail;

        try {
            $data = $this->payload($request);

            // Slug lama dipertahankan bila tidak diubah, agar URL yang sudah terindex Google tidak rusak
            $desired = Str::slug($request->input('slug') ?: $request->input('title'));
            $data['slug'] = $desired === $product->slug
                ? $product->slug
                : SeoSlug::unique(Product::class, $desired, $product->id);

            if ($request->hasFile('thumbnail')) {
                $newPath = $request->file('thumbnail')->store('products', 'public') ?: throw new UploadFailed();
                $data['thumbnail'] = $newPath;
            }

            $product->update($data);
        } catch (\Throwable $e) {
            if ($newPath) {
                Storage::disk('public')->delete($newPath);
            }
            $msg = AdminError::message($e, 'menyimpan perubahan buku', ['id' => $id]) . ' Isian Anda masih ada.';

            return $request->expectsJson()
                ? response()->json(['success' => false, 'status' => false, 'message' => $msg], 500)
                : back()->withInput()->with('error', $msg);
        }

        // hapus sampul lama setelah sampul baru tersimpan
        if ($newPath && $oldPath && $oldPath !== $newPath && str_starts_with($oldPath, 'products/')) {
            Storage::disk('public')->delete($oldPath);
        }

        $msg = 'Perubahan buku "' . $product->title . '" berhasil disimpan.';
        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'status' => true, 'message' => $msg]);
        }

        return redirect('admin/products')->with('success', $msg);
    }

    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);
        try {
            $product->delete(); // soft delete, data masih bisa dipulihkan dari database
        } catch (\Throwable $e) {
            return back()->with('error', AdminError::message($e, 'menghapus buku "' . $product->title . '"', ['id' => $id]));
        }

        return redirect('admin/products')->with('success', 'Buku "' . $product->title . '" berhasil dihapus.');
    }

    /**
     * Data yang boleh disimpan (hanya dari input yang sudah tervalidasi).
     */
    private function payload(ProductRequest $request): array
    {
        $v = $request->validated();

        return [
            'title' => strip_tags($v['title']),
            'author' => strip_tags($v['author']),
            'page_count' => $v['page_count'] ?? null,
            'category_id' => (int) $v['category_id'],
            'price' => (int) $v['price'],
            'discount' => (int) ($v['discount'] ?? 0),
            'rating' => round((float) $v['rating'], 1),
            'description' => HtmlSanitizer::clean($v['description'] ?? ''),
            'is_active' => (bool) $v['is_active'],
            'shopee' => $v['shopee'] ?? null,
            'tokopedia' => $v['tokopedia'] ?? null,
            'lazada' => $v['lazada'] ?? null,
            'tiktokshop' => $v['tiktokshop'] ?? null,
            'keyword' => $v['keyword'] ?? null,
            'meta_title' => isset($v['meta_title']) ? strip_tags($v['meta_title']) : null,
            'meta_description' => isset($v['meta_description']) ? strip_tags($v['meta_description']) : null,
            'focus_keyword' => isset($v['focus_keyword']) ? strip_tags($v['focus_keyword']) : null,
        ];
    }
}
