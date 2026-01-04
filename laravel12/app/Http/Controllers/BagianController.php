<?php

namespace App\Http\Controllers;

use App\Models\Bagian;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class BagianController extends Controller
{
    public function index(){
        $bagians = Bagian::all();
        $title = 'Konfirmasi Hapus';
        $text = "Data akan dihapus permanen";
        confirmDelete($title, $text);
        return view('bagian.index', compact('bagians'));
    }
    public function show(String $id)
    {
        $bagian = Bagian::find($id);
        return view('bagian.show',compact('bagian'));
    }
    public function destroy(String $id)
    {
        $bagian = Bagian::find($id);
        $bagian->delete();
        toast('Data berhasil dihapus','success');
        return redirect()->route('bagian.index');
    }
}
