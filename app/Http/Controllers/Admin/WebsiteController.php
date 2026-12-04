<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Website;
use Illuminate\Http\Request;

class WebsiteController extends Controller
{
    public function index()
    {
        $config = Website::first();
        return view('contents.admin.configs.index', compact('config'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'seo_meta_title'       => 'nullable|string|max:255',
            'seo_meta_description' => 'nullable|string|max:500',
            'seo_meta_keywords'    => 'nullable|string|max:1000',
            'seo_focus_keyword'    => 'nullable|string|max:255',
            'seo_og_image'         => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        try {
            $data = [
                'app_name' => $request->name,
                'address' => $request->address,
                'phone' => $request->phone,
                'email' => $request->email,
                'facebook' => $request->facebook,
                'instagram' => $request->instagram,
                'tiktok' => $request->tiktok,
                'youtube' => $request->youtube,
                'shopee' => $request->shopee,
                'tokopedia' => $request->tokopedia,
                'lazada' => $request->lazada,
                'tiktokshop' => $request->tiktokshop,
                'seo_meta_title' => $request->seo_meta_title,
                'seo_meta_description' => $request->seo_meta_description,
                'seo_meta_keywords' => $request->seo_meta_keywords,
                'seo_focus_keyword' => $request->seo_focus_keyword,
            ];

            if ($request->hasFile('seo_og_image')) {
                $data['seo_og_image'] = $request->file('seo_og_image')->store('seo', 'public');
            }

            // Selalu update baris pertama (yang dipakai di seluruh website), buat baru hanya jika tabel kosong
            $website = Website::first();
            $website ? $website->update($data) : Website::create($data);

            return redirect()->back()->with('success', 'Berhasil merubah Website');
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function about()
    {
          $configs = Website::first();
        return view('contents.admin.configs.about',compact('configs'));
    }
    public function aboutStore(Request $request)
    {
        Website::first()->update([

            'about' => $request->about
        ]);
        return redirect()->back()->with('success', 'Berhasil merubah Website');
    }
     public function howToPurchase()
    {
          $configs = Website::first();
        return view('contents.admin.configs.how-to-purchase',compact('configs'));
    }
    public function howToPurchaseStore(Request $request)
    {
        Website::first()->update([

            'how_to_purchase' => $request->how_to_purchase
        ]);
        return redirect()->back()->with('success', 'Berhasil merubah Website');
    }

    public function uploadImage(Request $request)
    {
        $request->validate([
            'file' => 'required|file|image|mimes:jpg,jpeg,png,webp,gif|max:10240',
        ], [
            'file.image' => 'File harus berupa gambar.',
            'file.mimes' => 'Format gambar harus JPG, PNG, WEBP, atau GIF.',
            'file.max' => 'Ukuran gambar maksimal 10 MB.',
        ]);
        $file = $request->file('file');
        $path = $file->storeAs('uploads/images', \Illuminate\Support\Str::random(40) . '.' . strtolower($file->extension()), 'public');

        return response()->json(['location' => asset('storage/' . $path)]);
    }
}
