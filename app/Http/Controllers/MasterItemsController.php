<?php

namespace App\Http\Controllers;

use App\Models\MasterItem;
use App\Models\CategoryItem;
use Illuminate\Http\Request;

class MasterItemsController extends Controller
{
    public function index()
    {
        return view('master_items.index.index');
    }

    public function search(Request $request)
    {
        $kode = $request->kode;
        $nama = $request->nama;
        $hargamin = $request->hargamin;
        $hargamax = $request->hargamax;

        $data_search = MasterItem::query();

        if (!empty($kode)) $data_search = $data_search->where('kode', $kode);
        if (!empty($nama)) $data_search = $data_search->where('nama', 'LIKE', '%' . $nama . '%');
        
        // FIX BUG NOMOR 2: Gabungkan filter harga agar range-nya tepat
        if (!empty($hargamin)) {
            $data_search->where('harga_beli', '>=', $hargamin);
        }
        if (!empty($hargamax)) {
            $data_search->where('harga_beli', '<=', $hargamax);
        }

        // Ambil kolom foto agar bisa tampil di tabel (Nomor 1)
        $data_search = $data_search->select('foto', 'kode', 'nama', 'jenis', 'harga_beli', 'laba', 'supplier')->orderBy('id')->get();

        return response()->json([
            'status' => 200,
            'data' => $data_search
        ]);
    }

    public function formView($method, $id = 0)
    {
        if ($method == 'new') {
            $item = new MasterItem();
        } else {
            // Eager loading kategori untuk form edit (Nomor 3)
            $item = MasterItem::with('categories')->find($id);
        }
        $data['item'] = $item;
        $data['method'] = $method;
        $data['categories'] = CategoryItem::all(); // Data untuk dropdown kategori
        return view('master_items.form.index', $data);
    }

    public function singleView($kode)
    {
        $data['data'] = MasterItem::with('categories')->where('kode', $kode)->first();
        return view('master_items.single.index', $data);
    }

    public function formSubmit(Request $request, $method, $id = 0)
    {
        if ($method == 'new') {
            $data_item = new MasterItem;
            $count = MasterItem::withTrashed()->count(); // Gunakan withTrashed agar kode tidak bentrok
            $kode = str_pad($count + 1, 5, '0', STR_PAD_LEFT);
        } else {
            $data_item = MasterItem::find($id);
            $kode = $data_item->kode;
        }

        // FITUR NOMOR 1: Handle Upload Foto
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $nama_file = time() . "_" . $file->getClientOriginalName();
            $file->move(public_path('uploads'), $nama_file);
            $data_item->foto = $nama_file;
        }

        $data_item->nama = $request->nama;
        $data_item->harga_beli = $request->harga_beli;
        $data_item->laba = $request->laba;
        $data_item->kode = $kode;
        $data_item->supplier = $request->supplier;
        $data_item->jenis = $request->jenis;
        $data_item->save();

        // FITUR NOMOR 3.4: Simpan Relasi Kategori (Many-to-Many)
        if ($request->has('category_ids')) {
            $data_item->categories()->sync($request->category_ids);
        }

        return redirect('master-items');
    }

    public function delete($id)
    {
        MasterItem::find($id)->delete();
        return redirect('master-items');
    }

    // FITUR NOMOR 5: EXPORT EXCEL
    public function exportExcel()
    {
        // Menggunakan Eager Loading sesuai instruksi (Nomor 5.2)
        $items = MasterItem::with('categories')->get();

        $html = "<table border='1'>
                    <tr>
                        <th>No</th>
                        <th>Nama kategori (terpisah koma)</th>
                        <th>Nama items</th>
                        <th>Nama supplier</th>
                        <th>Harga</th>
                        <th>Laba</th>
                        <th>Harga jual</th>
                    </tr>";
        
        $no = 1;
        foreach($items as $item) {
            // Gabungkan nama kategori dengan koma 
            $kategori_names = $item->categories->pluck('nama')->implode(', ');
            
            // Rumus Harga Jual sesuai instruksi nomor 5.7
            $harga_jual = $item->harga_beli + ($item->harga_beli * $item->laba / 100);

            $html .= "<tr>
                        <td>{$no}</td>
                        <td>{$kategori_names}</td>
                        <td>{$item->nama}</td>
                        <td>{$item->supplier}</td>
                        <td>" . number_format($item->harga_beli, 0, ',', '.') . "</td>
                        <td>{$item->laba}%</td>
                        <td>" . number_format($harga_jual, 0, ',', '.') . "</td>
                      </tr>";
            $no++;
        }
        $html .= "</table>";

        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=Master_Items_Export.xls");
        header("Pragma: no-cache");
        header("Expires: 0");

        echo $html;
        exit;
    }
}