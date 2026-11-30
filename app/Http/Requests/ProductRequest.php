<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    public const MARKETPLACES = ['shopee', 'tokopedia', 'lazada', 'tiktokshop'];

    public function authorize(): bool
    {
        // route admin sudah dilindungi middleware auth
        return $this->user() !== null;
    }

    private function isUpdate(): bool
    {
        return in_array($this->method(), ['PUT', 'PATCH'], true);
    }

    /**
     * Rapikan input sebelum divalidasi, agar user tidak gagal hanya karena format.
     */
    protected function prepareForValidation(): void
    {
        $money = function ($v) {
            if ($v === null || $v === '') {
                return null;
            }
            $v = (string) $v;
            // "Rp 95.000" / "95,000" -> "95000"
            return preg_match('/^\s*(rp)?[\s\d.,]+$/i', $v) ? preg_replace('/\D/', '', $v) : $v;
        };

        $data = [
            'price' => $money($this->input('price')),
            'discount' => $money($this->input('discount')),
        ];

        if ($this->filled('rating')) {
            $data['rating'] = str_replace(',', '.', (string) $this->input('rating'));
        }
        if ($this->filled('slug')) {
            $data['slug'] = Str::slug((string) $this->input('slug'));
        }
        if ($this->filled('keyword')) {
            $data['keyword'] = collect(explode(',', (string) $this->input('keyword')))
                ->map(fn ($t) => trim(strip_tags($t)))->filter()->unique()->implode(', ');
        }
        foreach (self::MARKETPLACES as $m) {
            $v = trim((string) $this->input($m));
            // "shopee.co.id/xxx" -> "https://shopee.co.id/xxx"
            if ($v !== '' && !preg_match('#^[a-z][a-z0-9+.\-]*://#i', $v) && str_contains($v, '.')) {
                $v = 'https://' . $v;
            }
            $data[$m] = $v === '' ? null : $v;
        }

        $this->merge($data);
    }

    public function rules(): array
    {
        $thumbRule = $this->isUpdate() ? 'nullable' : 'required';

        return [
            'title' => ['bail', 'required', 'string', 'min:3', 'max:255'],
            'author' => ['bail', 'required', 'string', 'min:2', 'max:255'],
            'category_id' => ['bail', 'required', 'integer', Rule::exists('categories', 'id')],
            'page_count' => ['bail', 'nullable', 'integer', 'min:1', 'max:20000'],
            'rating' => ['bail', 'required', 'numeric', 'between:0,5'],
            'price' => ['bail', 'required', 'integer', 'min:0', 'max:99999999'],
            'discount' => ['bail', 'nullable', 'integer', 'min:0', 'lt:price'],
            'description' => ['nullable', 'string', 'max:60000'],
            'is_active' => ['required', 'boolean'],
            'thumbnail' => [
                'bail', $thumbRule, 'file', 'image', 'mimes:jpg,jpeg,png,webp',
                'mimetypes:image/jpeg,image/png,image/webp', 'max:2048',
                'dimensions:min_width=150,min_height=150,max_width=8000,max_height=8000',
            ],
            'shopee' => ['nullable', 'string', 'max:2048', 'url:http,https'],
            'tokopedia' => ['nullable', 'string', 'max:2048', 'url:http,https'],
            'lazada' => ['nullable', 'string', 'max:2048', 'url:http,https'],
            'tiktokshop' => ['nullable', 'string', 'max:2048', 'url:http,https'],
            'keyword' => ['nullable', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'focus_keyword' => ['nullable', 'string', 'max:255'],
            'gallery' => ['nullable', 'array', 'max:10'],
            'gallery.*' => ['bail', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'mimetypes:image/jpeg,image/png,image/webp', 'max:5120'],
            'after' => ['nullable', 'in:new'],
        ];
    }

    public function attributes(): array
    {
        return [
            'title' => 'Judul buku',
            'author' => 'Pengarang',
            'category_id' => 'Kategori',
            'page_count' => 'Tebal halaman',
            'rating' => 'Rating',
            'price' => 'Harga normal',
            'discount' => 'Harga promo',
            'description' => 'Deskripsi',
            'is_active' => 'Status',
            'thumbnail' => 'Foto sampul',
            'shopee' => 'Link Shopee',
            'tokopedia' => 'Link Tokopedia',
            'lazada' => 'Link Lazada',
            'tiktokshop' => 'Link TikTok Shop',
            'keyword' => 'Tags',
            'slug' => 'Slug / URL',
            'meta_title' => 'SEO title',
            'meta_description' => 'Meta description',
            'focus_keyword' => 'Focus keyword',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'category_id.required' => 'Kategori wajib dipilih.',
            'thumbnail.required' => 'Foto sampul wajib diunggah.',
            'string' => ':attribute harus berupa teks.',
            'integer' => ':attribute harus berupa angka bulat (tanpa titik/koma).',
            'numeric' => ':attribute harus berupa angka.',
            'min' => ':attribute minimal :min karakter.',
            'max' => ':attribute maksimal :max karakter.',
            'page_count.min' => 'Tebal halaman minimal 1 halaman.',
            'page_count.max' => 'Tebal halaman maksimal 20.000 halaman.',
            'price.min' => 'Harga normal tidak boleh minus.',
            'price.max' => 'Harga normal terlalu besar (maksimal Rp99.999.999).',
            'discount.min' => 'Harga promo tidak boleh minus.',
            'between' => ':attribute harus di antara :min sampai :max.',
            'discount.lt' => 'Harga promo harus lebih kecil dari harga normal. Kosongkan bila tidak ada diskon.',
            'exists' => ':attribute yang dipilih tidak ditemukan. Muat ulang halaman lalu pilih lagi.',
            'boolean' => ':attribute tidak valid.',
            'url' => ':attribute tidak valid. Tempel link lengkap yang diawali https://',
            'file' => ':attribute gagal diunggah. Coba pilih file lagi.',
            'uploaded' => ':attribute gagal diunggah (mungkin terlalu besar). Maksimal 2MB.',
            'image' => ':attribute harus berupa gambar.',
            'mimes' => ':attribute harus berformat JPG, PNG, atau WEBP.',
            'mimetypes' => ':attribute harus berformat JPG, PNG, atau WEBP.',
            'thumbnail.max' => 'Ukuran foto sampul maksimal 2MB. Kecilkan dulu ukurannya.',
            'dimensions' => ':attribute terlalu kecil atau terlalu besar (minimal 150×150 px).',
            'gallery.max' => 'Maksimal 10 foto galeri sekali simpan.',
            'gallery.*.uploaded' => 'Ada foto galeri yang gagal diunggah (mungkin terlalu besar). Maksimal 5MB per foto.',
            'gallery.*.max' => 'Ukuran setiap foto galeri maksimal 5MB.',
            'gallery.*.image' => 'File galeri harus berupa gambar.',
            'gallery.*.mimes' => 'Foto galeri harus berformat JPG, PNG, atau WEBP.',
            'gallery.*.mimetypes' => 'Foto galeri harus berformat JPG, PNG, atau WEBP.',
            'slug.regex' => 'Slug hanya boleh huruf kecil, angka, dan tanda strip (-).',
            'in' => ':attribute tidak valid.',
        ];
    }
}
