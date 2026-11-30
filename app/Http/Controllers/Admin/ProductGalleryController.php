<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductGallery;
use Illuminate\Http\Request;
use App\Support\AdminError;
use App\Support\UploadFailed;
use Illuminate\Support\Facades\Storage;

class ProductGalleryController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'images' => ['required', 'array', 'min:1', 'max:10'],
            'images.*' => ['bail', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'mimetypes:image/jpeg,image/png,image/webp', 'max:5120'],
        ], [
            'images.required' => 'Pilih minimal 1 foto untuk diunggah.',
            'images.max' => 'Maksimal 10 foto sekali unggah.',
            'images.*.uploaded' => 'Ada foto yang gagal diunggah (mungkin terlalu besar). Maksimal 5MB per foto.',
            'images.*.image' => 'File yang dipilih harus berupa gambar.',
            'images.*.mimes' => 'Foto galeri harus berformat JPG, PNG, atau WEBP.',
            'images.*.mimetypes' => 'Foto galeri harus berformat JPG, PNG, atau WEBP.',
            'images.*.max' => 'Ukuran setiap foto galeri maksimal 5MB.',
            'product_id.required' => 'Buku tidak ditemukan. Muat ulang halaman.',
            'product_id.exists' => 'Buku tidak ditemukan. Muat ulang halaman.',
        ]);

        $product = Product::findOrFail($request->integer('product_id'));
        $saved = [];
        try {
            foreach ($request->file('images') as $image) {
                $path = $image->store('products-gallery', 'public') ?: throw new UploadFailed();
                $saved[] = $path;
                ProductGallery::create(['product_id' => $product->id, 'image_path' => $path]);
            }
        } catch (\Throwable $e) {
            $msg = (count($saved) ? count($saved) . ' foto tersimpan, sisanya gagal. ' : '') . AdminError::message($e, 'mengunggah foto galeri', ['product' => $product->id]);

            return $request->expectsJson()
                ? response()->json(['success' => false, 'message' => $msg], 500)
                : redirect('admin/products/' . $product->id . '/edit#galeri')->with('error', $msg);
        }

        $msg = count($saved) . ' foto berhasil ditambahkan ke galeri.';

        return $request->expectsJson()
            ? response()->json(['success' => true, 'message' => $msg])
            : redirect('admin/products/' . $product->id . '/edit#galeri')->with('success', $msg);
    }

    public function destroy(Request $request)
    {
        $request->validate([
            'image_id' => ['required', 'integer'],
            'product_id' => ['required', 'integer'],
        ]);

        $gallery = ProductGallery::where('id', $request->integer('image_id'))
            ->where('product_id', $request->integer('product_id'))
            ->first();

        if (!$gallery) {
            $msg = 'Foto tidak ditemukan atau sudah dihapus.';

            return $request->expectsJson()
                ? response()->json(['success' => false, 'message' => $msg], 404)
                : back()->with('error', $msg);
        }

        Storage::disk('public')->delete($gallery->image_path);
        $gallery->delete();
        $msg = 'Foto galeri berhasil dihapus.';

        return $request->expectsJson()
            ? response()->json(['success' => true, 'message' => $msg])
            : redirect('admin/products/' . $request->integer('product_id') . '/edit#galeri')->with('success', $msg);
    }
}
