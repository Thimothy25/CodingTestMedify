<?php

namespace App\Http\Controllers;

use App\Models\CategoryItem;
use Illuminate\Http\Request;

class CategoryItemController extends Controller
{
    // Halaman Index & Fitur Filter (Soal 3.2)
    public function index(Request $request)
    {
        $query = CategoryItem::query();
        
        if ($request->filled('kode')) {
            $query->where('kode', $request->kode);
        }
        if ($request->filled('nama')) {
            $query->where('nama', 'like', '%' . $request->nama . '%');
        }

        $kategoris = $query->get();
        // PERHATIKAN BARIS INI: diubah menjadi category_items.index.index
        return view('category_items.index.index', compact('kategoris'));
    }

    // Menampilkan form tambah atau edit
    public function formView($method, $id = 0)
    {
        $item = ($method == 'new') ? new CategoryItem() : CategoryItem::findOrFail($id);
        // PERHATIKAN BARIS INI: diubah menjadi category_items.form.index
        return view('category_items.form.index', compact('item', 'method'));
    }

    // Menyimpan data dari form
    public function formSubmit(Request $request, $method, $id = 0)
    {
        $item = ($method == 'new') ? new CategoryItem() : CategoryItem::findOrFail($id);
        $item->kode = $request->kode;
        $item->nama = $request->nama;
        $item->save();

        return redirect('/category-items');
    }

    // Halaman View Single (Soal 3.3)
    public function singleView($kode)
    {
        // Menggunakan eager loading (with) sesuai permintaan soal
        $kategori = CategoryItem::with('items')->where('kode', $kode)->firstOrFail();
        // PERHATIKAN BARIS INI: diubah menjadi category_items.single.index
        return view('category_items.single.index', compact('kategori'));
    }

    // Fitur Hapus Kategori
    public function delete($id)
    {
        CategoryItem::findOrFail($id)->delete();
        return redirect('/category-items');
    }
    // --- FITUR NOMOR 4: EXPORT PDF
    public function downloadPdf($kode)
    {
        $kategori = CategoryItem::with('items')->where('kode', $kode)->firstOrFail();
        
        // Menggunakan DomPDF untuk generate PDF
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('category_items.pdf.print', compact('kategori'));
        
        return $pdf->download('Kategori_'.$kategori->kode.'.pdf');
    }
}