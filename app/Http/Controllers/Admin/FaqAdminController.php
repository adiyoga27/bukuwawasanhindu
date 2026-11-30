<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FaqAdminController extends Controller
{
    public function index()
    {
        $datas = Faq::ordered()->get()->sortBy(fn ($f) => array_search($f->category, array_keys(Faq::CATEGORIES)))->values();

        return view('contents.admin.faqs.index', compact('datas'));
    }

    public function store(Request $request)
    {
        Faq::create($this->validated($request));

        return redirect()->back()->with('success', 'FAQ berhasil ditambahkan!');
    }

    public function update(Request $request, Faq $faq)
    {
        $faq->update($this->validated($request));

        return redirect()->back()->with('success', 'FAQ berhasil diperbarui!');
    }

    public function destroy(Faq $faq)
    {
        $faq->delete();

        return redirect()->back()->with('success', 'FAQ berhasil dihapus!');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'category' => ['required', Rule::in(array_keys(Faq::CATEGORIES))],
            'question' => 'required|string|max:255',
            'answer' => 'required|string|max:3000',
            'is_active' => 'required|boolean',
            'sort_order' => 'nullable|integer|min:0|max:9999',
        ], [
            'question.required' => 'Pertanyaan wajib diisi.',
            'question.max' => 'Pertanyaan maksimal 255 karakter.',
            'answer.required' => 'Jawaban wajib diisi.',
            'answer.max' => 'Jawaban maksimal 3000 karakter.',
        ]);
        $data['question'] = trim(strip_tags($data['question']));
        $data['answer'] = trim(strip_tags($data['answer']));
        $data['sort_order'] = $data['sort_order'] ?? 0;

        return $data;
    }
}
