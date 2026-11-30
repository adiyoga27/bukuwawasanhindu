<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Models\CustomerBook;
use App\Models\DigitalBook;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Baca online & unduh buku digital. Hanya untuk pemilik buku.
 */
class ReaderController extends Controller
{
    public function read(DigitalBook $book)
    {
        $entry = $this->entry($book);

        return view('contents.account.reader', [
            'book' => $book,
            'lastPage' => max(1, (int) $entry->last_page),
        ]);
    }

    /**
     * Stream PDF untuk penampil (mendukung Range agar halaman dimuat bertahap).
     * Buku yang tidak boleh diunduh hanya dilayani untuk penampil internal.
     */
    public function file(Request $request, DigitalBook $book)
    {
        $this->entry($book);
        $disk = Storage::disk('local');
        abort_unless($book->file_path && $disk->exists($book->file_path), 404);

        if (!$book->is_downloadable && $request->header('X-Reader') !== '1') {
            abort(403, 'Buku ini hanya bisa dibaca melalui halaman baca.');
        }

        return response()->file($disk->path($book->file_path), [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="buku.pdf"',
            'Cache-Control' => 'private, no-store, max-age=0',
            'X-Content-Type-Options' => 'nosniff',
            'X-Robots-Tag' => 'noindex, nofollow',
        ]);
    }

    public function progress(Request $request, DigitalBook $book)
    {
        $entry = $this->entry($book);
        $page = max(1, min(100000, (int) $request->input('page', 1)));
        $entry->update(['last_page' => $page, 'last_read_at' => now()]);

        return response()->noContent();
    }

    public function download(DigitalBook $book)
    {
        $this->entry($book);
        if (!$book->is_downloadable) {
            return redirect()->route('account.read', $book)->with('info', 'Buku ini hanya bisa dibaca online di website.');
        }
        $disk = Storage::disk('local');
        abort_unless($book->file_path && $disk->exists($book->file_path), 404);

        return response()->download($disk->path($book->file_path), Str::slug($book->title) . '.pdf', [
            'Content-Type' => 'application/pdf',
            'Cache-Control' => 'private, no-store, max-age=0',
        ]);
    }

    private function entry(DigitalBook $book): CustomerBook
    {
        return CustomerBook::where('customer_id', Auth::guard('customer')->id())
            ->where('digital_book_id', $book->id)
            ->firstOr(fn () => abort(404));
    }
}
