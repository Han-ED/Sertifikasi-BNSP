<?php

namespace App\Http\Controllers\Public;

use App\Models\Berita;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;

class BeritaController extends Controller
{
    public function view(){
        return view('public.news');
    }

    public function create(){
        return view('admin.news.create');
    }

    public function index(Request $request){
     try {
        $berita = Berita::paginate(10);
        return view('public.news', compact('berita'));
    } catch (Exception $e) {

        return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
    }

    }
    public function store(Request $request ){
          try {
                $request->validate([
                'judul' => 'required|string|max:255',
                'foto' => 'required|mimes:jpg,jpeg,png,webp|max:2048',
                'deskripsi' => 'required'
            ]);

            $fotoPath = $request->file('foto')->store('berita', 'public');

            Berita::create([
                'judul' => $request->judul,
                'foto' => $fotoPath,
                'deskripsi' => $request->deskripsi,
            ]);

            return redirect()->back()->with('success', 'Berita berhasil ditambahkan!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
    public function update(Request $request, Berita $berita){
        try {
            $request->validate([
                'judul' => 'nullable|string|max:255',
                'foto' => 'nullable|mimes:jpg,jpeg,png,webp|max:2048',
                'deskripsi' => 'nullable'
            ]);

           if ($request->file('foto')) {
                 Storage::delete('public/' . $berita->foto);
                $berita->foto = $request->file('foto')->store('berita', 'public');
            }

            $berita->judul = $request->judul;
            $berita->deskripsi = $request->deskripsi;
            $berita->save();

            return redirect()->back()->with('success', 'Berita berhasil diupdate!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
    public function delete(Berita $berita){
    try {
        if ($berita->foto && Storage::disk('public')->exists($berita->foto)) {
            Storage::disk('public')->delete($berita->foto);
        }
        $berita->delete();

        return redirect()->route('berita.get')->with('success', 'Berita berhasil dihapus!');

    } catch (\Exception $e) {
         return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
    }
}
}
