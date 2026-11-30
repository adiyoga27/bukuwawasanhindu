<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\DigitalBook;
use App\Support\AdminError;
use App\Support\HtmlSanitizer;
use App\Support\SeoSlug;
use App\Support\UploadFailed;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DigitalBookAdminController extends Controller
{
    public function index()
    {
        $datas = DigitalBook::with('category')->withCount('owners')->latest('id')->get();

        return view('contents.admin.digital-books.index', compact('datas'));
    }

    public function create()
    {
        return view('contents.admin.digital-books.form', [
            'book' => new DigitalBook(['is_active' => true, 'is_downloadable' => false]),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request, null);
        $cover = $file = null;
        try {
            $cover = $request->file('cover')->store('digital-covers', 'public') ?: throw new UploadFailed();
            $pdf = $request->file('file');
            $file = $pdf->store('digital-books', 'local') ?: throw new UploadFailed();

            $book = DigitalBook::create($data + [
                'slug' => SeoSlug::unique(DigitalBook::class, $request->input('slug') ?: $data['title']),
                'cover' => $cover,
                'file_path' => $file,
                'file_name' => Str::limit($pdf->getClientOriginalName(), 250, ''),
                'file_size' => $pdf->getSize(),
            ]);
        } catch (\Throwable $e) {
            Storage::disk('public')->delete(array_filter([$cover]));
            Storage::disk('local')->delete(array_filter([$file]));

            return back()->withInput()->with('error', AdminError::message($e, 'menyimpan buku digital') . ' Sampul dan file PDF perlu dipilih ulang.');
        }

        return redirect('admin/digital-books')->with('success', 'Buku digital "' . $book->title . '" berhasil ditambahkan.');
    }

    public function edit(string $id)
    {
        return view('contents.admin.digital-books.form', [
            'book' => DigitalBook::withCount('owners')->findOrFail($id),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, string $id)
    {
        $book = DigitalBook::findOrFail($id);
        $data = $this->validated($request, $book);
        $oldCover = $book->cover;
        $oldFile = $book->file_path;
        $newCover = $newFile = null;

        try {
            $desired = Str::slug($request->input('slug') ?: $data['title']);
            $data['slug'] = $desired === $book->slug ? $book->slug : SeoSlug::unique(DigitalBook::class, $desired, $book->id);

            if ($request->hasFile('cover')) {
                $newCover = $request->file('cover')->store('digital-covers', 'public') ?: throw new UploadFailed();
                $data['cover'] = $newCover;
            }
            if ($request->hasFile('file')) {
                $pdf = $request->file('file');
                $newFile = $pdf->store('digital-books', 'local') ?: throw new UploadFailed();
                $data += ['file_path' => $newFile, 'file_name' => Str::limit($pdf->getClientOriginalName(), 250, ''), 'file_size' => $pdf->getSize()];
            }
            $book->update($data);
        } catch (\Throwable $e) {
            Storage::disk('public')->delete(array_filter([$newCover]));
            Storage::disk('local')->delete(array_filter([$newFile]));

            return back()->withInput()->with('error', AdminError::message($e, 'menyimpan perubahan buku digital', ['id' => $id]));
        }

        if ($newCover && $oldCover) {
            Storage::disk('public')->delete($oldCover);
        }
        if ($newFile && $oldFile) {
            Storage::disk('local')->delete($oldFile);
        }

        return redirect('admin/digital-books')->with('success', 'Perubahan buku digital "' . $book->title . '" berhasil disimpan.');
    }

    public function destroy(string $id)
    {
        $book = DigitalBook::findOrFail($id);
        // soft delete: pembeli yang sudah membeli tetap bisa membaca
        $book->delete();

        return redirect('admin/digital-books')->with('success', 'Buku digital "' . $book->title . '" dihapus dari toko. Pembeli yang sudah memiliki buku ini tetap bisa membacanya.');
    }

    private function validated(Request $request, ?DigitalBook $book): array
    {
        $v = $request->validate([
            'title' => 'required|string|min:3|max:255',
            'author' => 'nullable|string|max:255',
            'category_id' => 'nullable|integer|exists:categories,id',
            'page_count' => 'nullable|integer|min:1|max:20000',
            'price' => 'required|integer|min:0|max:99999999',
            'promo_price' => 'nullable|integer|min:0|lt:price',
            'description' => 'nullable|string',
            'is_active' => 'required|boolean',
            'is_downloadable' => 'required|boolean',
            'slug' => 'nullable|string|max:255',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'cover' => ($book ? 'nullable' : 'required') . '|image|mimes:jpg,jpeg,png,webp|max:2048',
            'file' => ($book ? 'nullable' : 'required') . '|file|mimes:pdf|mimetypes:application/pdf|max:102400',
        ], [
            'title.required' => 'Judul wajib diisi.',
            'price.required' => 'Harga wajib diisi (isi 0 untuk buku gratis).',
            'promo_price.lt' => 'Harga promo harus lebih kecil dari harga normal.',
            'cover.required' => 'Foto sampul wajib dipilih.',
            'cover.max' => 'Ukuran foto sampul maksimal 2MB.',
            'file.required' => 'File PDF buku wajib dipilih.',
            'file.mimes' => 'File buku harus berformat PDF.',
            'file.mimetypes' => 'File buku harus berformat PDF.',
            'file.max' => 'Ukuran file PDF maksimal 100MB.',
        ]);

        return [
            'title' => strip_tags($v['title']),
            'author' => isset($v['author']) ? strip_tags($v['author']) : null,
            'category_id' => $v['category_id'] ?? null,
            'page_count' => $v['page_count'] ?? null,
            'price' => (int) $v['price'],
            'promo_price' => (int) ($v['promo_price'] ?? 0),
            'description' => HtmlSanitizer::clean($v['description'] ?? ''),
            'is_active' => (bool) $v['is_active'],
            'is_downloadable' => (bool) $v['is_downloadable'],
            'meta_title' => isset($v['meta_title']) ? strip_tags($v['meta_title']) : null,
            'meta_description' => isset($v['meta_description']) ? strip_tags($v['meta_description']) : null,
        ];
    }
}
