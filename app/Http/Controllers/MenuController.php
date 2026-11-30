<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class MenuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $daftarMenu = Menu::all();
        return view('menu.index', compact('daftarMenu'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('menu.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 1. Validasi isian
        $request->validate([
            'nama'   => 'required',
            'harga'  => 'required|integer|min:0',
            'gambar' => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
        ], [
            'nama.required'  => 'Nama wajib diisi',
            'harga.required' => 'Harga wajib diisi',
            'harga.integer'  => 'Harga harus angka',
            'harga.min'      => 'Harga minimal 0',
            'gambar.image'   => 'Gambar harus berupa gambar',
            'gambar.mimes'   => 'Format gambar harus PNG atau JPG',
            'gambar.max'     => 'Ukuran gambar maksimal 2MB',
        ]);

        // 2. Default gambar null jika tidak di-upload
        $pathGambar = null;

        // 3. Jika ada gambar, pindahkan ke public/gambar_menu
        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $namaFile = $file->hashName();
            $file->move(public_path('images/menu'), $namaFile);
            $pathGambar = 'images/menu/' . $namaFile;
        }

        // 4. Simpan ke database
        Menu::create([
            'nama'      => $request->nama,
            'harga'     => $request->harga,
            'deskripsi' => $request->deskripsi,
            'gambar'    => $pathGambar,
        ]);

        // 5. Kembali ke daftar menu
        return redirect()->route('menu.index')->with('sukses', 'Data sudah masuk');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Menu $menu)
    {
        return view('menu.edit', ['dataMenu' => $menu]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Menu $menu)
    {
        $request->validate([
            'nama'   => 'required',
            'harga'  => 'required|integer|min:0',
            'gambar' => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
        ], [
            'nama.required'  => 'Nama wajib diisi',
            'harga.required' => 'Harga wajib diisi',
            'harga.integer'  => 'Harga harus angka',
            'harga.min'      => 'Harga minimal 0',
            'gambar.image'   => 'Gambar harus berupa gambar',
            'gambar.mimes'   => 'Format gambar harus PNG atau JPG',
            'gambar.max'     => 'Ukuran gambar maksimal 2MB',
        ]);

        // Jika upload gambar baru, hapus gambar lama & simpan yang baru
        if ($request->hasFile('gambar')) {
            if ($menu->gambar) {
                File::delete(public_path($menu->gambar));
            }

            $file = $request->file('gambar');
            $namaFile = $file->hashName();
            $file->move(public_path('images/menu'), $namaFile);
            $menu->gambar = 'images/menu/' . $namaFile;
        }

        $menu->nama = $request->nama;
        $menu->harga = $request->harga;
        $menu->deskripsi = $request->deskripsi;
        $menu->save();

        return redirect()->route('menu.index')->with('sukses', 'Data berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Menu $menu)
    {
        // Hapus file gambar dari folder public jika ada
        if ($menu->gambar) {
            File::delete(public_path($menu->gambar));
        }

        $menu->delete();

        return redirect()->route('menu.index')->with('sukses', 'Data sudah dihapus');
    }
}
