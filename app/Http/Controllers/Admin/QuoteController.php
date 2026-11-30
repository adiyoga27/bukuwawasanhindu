<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Quote;
use Illuminate\Http\Request;

class QuoteController extends Controller
{
    public function index()
    {
        $datas = Quote::ordered()->get();

        return view('contents.admin.quotes.index', compact('datas'));
    }

    public function store(Request $request)
    {
        Quote::create($this->validated($request));

        return redirect()->back()->with('success', 'Kutipan berhasil ditambahkan!');
    }

    public function update(Request $request, Quote $quote)
    {
        $quote->update($this->validated($request));

        return redirect()->back()->with('success', 'Kutipan berhasil diperbarui!');
    }

    public function destroy(Quote $quote)
    {
        $quote->delete();

        return redirect()->back()->with('success', 'Kutipan berhasil dihapus!');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'content'    => 'required|string|max:1000',
            'author'     => 'nullable|string|max:255',
            'source'     => 'nullable|string|max:255',
            'is_active'  => 'required|boolean',
            'sort_order' => 'nullable|integer|min:0|max:9999',
        ], [
            'content.required' => 'Isi kutipan wajib diisi.',
            'content.max'      => 'Isi kutipan maksimal 1000 karakter.',
        ]);
        $data['sort_order'] = $data['sort_order'] ?? 0;

        return $data;
    }
}
