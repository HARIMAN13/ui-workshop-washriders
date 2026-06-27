<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service;
use Illuminate\Support\Str;

class ServiceController extends Controller
{
    /* ==============================
       PUBLIC — Detail Layanan
       ============================== */
    public function show(string $slug)
    {
        $service = Service::where('slug', $slug)->firstOrFail();
        return view('services.show', compact('service'));
    }

    /* ==============================
       ADMIN — CRUD Layanan
       ============================== */
    public function adminIndex()
    {
        $services = Service::orderBy('id', 'asc')->get();
        return view('dashboard.admin-layanan', compact('services'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'harga' => 'nullable|numeric|min:0',
            'satuan' => 'required|string',
            'image' => 'nullable|string',
            'poin_didapat' => 'nullable|integer|min:0',
            'has_ukuran' => 'nullable|boolean',
            'harga_kecil' => 'nullable|numeric|min:0',
            'harga_sedang' => 'nullable|numeric|min:0',
            'harga_besar' => 'nullable|numeric|min:0',
        ]);

        $slug = Str::slug($request->nama);
        // Ensure slug is unique
        $originalSlug = $slug;
        $counter = 1;
        while (Service::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        $has_ukuran = $request->boolean('has_ukuran');
        $harga_dasar = $has_ukuran ? 0 : ($request->harga ?? 0);
        $hargaLabel = 'Rp ' . number_format($has_ukuran ? $request->harga_kecil : $harga_dasar, 0, ',', '.');
        $minOrder = '1 ' . $request->satuan;

        Service::create([
            'slug' => $slug,
            'nama' => $request->nama,
            'harga' => $harga_dasar,
            'harga_label' => $hargaLabel,
            'satuan' => $request->satuan,
            'min_order' => $minOrder,
            'image' => $request->image ?: 'pakaian.png',
            'deskripsi' => 'Layanan premium WashRiders untuk ' . strtolower($request->nama) . '. Kami menggunakan deterjen premium yang aman untuk semua jenis bahan.',
            'poin_didapat' => $request->poin_didapat ?? 0,
            'has_ukuran' => $has_ukuran,
            'harga_kecil' => $has_ukuran ? $request->harga_kecil : null,
            'harga_sedang' => $has_ukuran ? $request->harga_sedang : null,
            'harga_besar' => $has_ukuran ? $request->harga_besar : null,
        ]);

        return back()->with('success', 'Layanan ' . $request->nama . ' berhasil ditambahkan.');
    }

    public function update(Request $request, Service $service)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'harga' => 'nullable|numeric|min:0',
            'satuan' => 'required|string',
            'image' => 'nullable|string',
            'poin_didapat' => 'nullable|integer|min:0',
            'has_ukuran' => 'nullable|boolean',
            'harga_kecil' => 'nullable|numeric|min:0',
            'harga_sedang' => 'nullable|numeric|min:0',
            'harga_besar' => 'nullable|numeric|min:0',
        ]);

        $slug = Str::slug($request->nama);
        if ($slug !== $service->slug) {
            $originalSlug = $slug;
            $counter = 1;
            while (Service::where('slug', $slug)->where('id', '!=', $service->id)->exists()) {
                $slug = $originalSlug . '-' . $counter;
                $counter++;
            }
        }

        $has_ukuran = $request->boolean('has_ukuran');
        $harga_dasar = $has_ukuran ? 0 : ($request->harga ?? 0);
        $hargaLabel = 'Rp ' . number_format($has_ukuran ? $request->harga_kecil : $harga_dasar, 0, ',', '.');
        $minOrder = '1 ' . $request->satuan;

        $service->update([
            'slug' => $slug,
            'nama' => $request->nama,
            'harga' => $harga_dasar,
            'harga_label' => $hargaLabel,
            'satuan' => $request->satuan,
            'min_order' => $minOrder,
            'image' => $request->image ?: $service->image,
            'poin_didapat' => $request->poin_didapat ?? 0,
            'has_ukuran' => $has_ukuran,
            'harga_kecil' => $has_ukuran ? $request->harga_kecil : null,
            'harga_sedang' => $has_ukuran ? $request->harga_sedang : null,
            'harga_besar' => $has_ukuran ? $request->harga_besar : null,
        ]);

        return back()->with('success', 'Layanan ' . $request->nama . ' berhasil diperbarui.');
    }

    public function destroy(Service $service)
    {
        $nama = $service->nama;
        $service->delete();
        return back()->with('success', 'Layanan ' . $nama . ' berhasil dihapus.');
    }
}

