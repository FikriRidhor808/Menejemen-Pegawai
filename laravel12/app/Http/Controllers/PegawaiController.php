<?php

namespace App\Http\Controllers;

use App\Models\Bagian;
use App\Models\Pegawai;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RealRashid\SweetAlert\Facades\Alert;

class PegawaiController extends Controller
{
    public function index()
    {
        $pegawai = Pegawai::with('user')->get();
        return view('pegawai.index', compact('pegawai'));
    }

    public function create()
    {
        $bagians = Bagian::all();
        return view('pegawai.create', compact('bagians'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pegawai' => 'required',
            'bagian_id'    => 'required|exists:bagians,id',
            'email'        => 'required|email|unique:users,email',
            'foto'         => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'nik'          => 'required|numeric|unique:pegawais,nik',
            'alamat'       => 'required',
            'umur'         => 'required|numeric',
            'tanggal_lahir' => 'required|date',
            'tempat_lahir' => 'required',
            'jenis_kelamin' => 'required|in:laki-laki,perempuan'
        ], [
            'nama_pegawai.required' => 'Nama Pegawai Harus diisi',
            'nik.required' => 'NIK Harus diisi',
            'nik.numeric' => 'NIK berupa angka',
            'nik.unique' => 'NIK sudah Terdaftar',
            'alamat.required' => 'alamat harus diisi',
            'umur.numeric' => 'umur harus angka',
            'umur.required' => 'umur harus diisi',
            'tanggal_lahir.required' => 'tanggal lahir harus diisi',
            'tanggal_lahir.date' => 'tanggal harus berupa tanggal',
            'jenis_kelamin.required' => 'Jenis kelamin harus diisi',
            'jenis_kelamin.in'      => 'Jenis kelamin harus laki-laki atau perempuan gak boleh non bainry',
        ]);
        $foto = $request->file('foto');
        $filename = Str::uuid() . '.' . $foto->getClientOriginalExtension();

        Storage::disk('public')->putFileAs('Foto_Pegawai', $foto, $filename);

        $newRequest = $request->all();
        $newRequest['foto'] = $filename;

        $newData = Pegawai::create($newRequest);
        $user = User::create([
            'name' => $newData->nama_pegawai,
            'email' => $request->email,
            'password' => Hash::make('password'),
            'pegawai_id' => $newData->id,
        ]);
        $newData->user_id = $user->id;
        $newData->save();

        Alert::success('Berhasil', 'Data Berhasil Ditambahkan');
        return redirect()->route('pegawai.index');

        Pegawai::create([
            'nama_pegawai'  => $request->nama_pegawai,
            'nik'  => $request->nik,
            'alamat'  => $request->alamat,
            'umur'  => $request->umur,
            'tanggal_lahir'  => $request->tanggal_lahir,
            'tempat_lahir'  => $request->tempat_lahir,
            'jenis_kelamin'  => $request->jenis_kelamin,
        ]);
        return redirect()->route('pegawai.index');
    }
    public function edit(String $id)
    {
        $pegawai = Pegawai::find($id);
        $bagians = Bagian::all();
        return view('pegawai.edit', compact('pegawai', 'bagians'));
    }
    public function update(Request $request, Pegawai $pegawai)
    {
        $request->validate(
            [
                'nama_pegawai' => 'required',
                'foto'         => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
                'nik' => 'required|numeric|unique:pegawais,nik,' . $pegawai->id,
                'alamat'       => 'required',
                'umur'         => 'required|numeric',
                'tanggal_lahir' => 'required|date',
                'tempat_lahir' => 'required',
                'jenis_kelamin' => 'required|in:laki-laki,perempuan'
            ],
            [
                'nama_pegawai.required' => 'Nama Pegawai Harus diisi',
                'nik.required' => 'NIK Harus diisi',
                'nik.numeric' => 'NIK berupa angka',
                'nik.unique' => 'NIK sudah Terdaftar',
                'alamat.required' => 'alamat harus diisi',
                'umur.numeric' => 'umur harus angka',
                'umur.required' => 'umur harus diisi',
                'tanggal_lahir.required' => 'tanggal lahir harus diisi',
                'tanggal_lahir.date' => 'tanggal harus berupa tanggal',
                'jenis_kelamin.required' => 'Jenis kelamin harus diisi',
                'jenis_kelamin.in'      => 'Jenis kelamin harus laki-laki atau perempuan gak boleh non bainry',
            ]
        );

        $filename = $pegawai->foto;
        $foto = $request->file('foto');

        if ($foto) {
            $filename = Str::uuid() . '.' . $foto->getClientOriginalExtension();
            Storage::disk('public')->putFileAs('Foto_Pegawai', $foto, $filename);
        } else {
            $filename = $pegawai->foto;
        }

        $newRequest = $request->except('nik');
        $newRequest['foto'] = $filename;

        $pegawai->update($newRequest);
        toast('Data Berhasil Diupdate', 'success')->position('bottom-end');
        return redirect()->route('pegawai.index');

        // $pegawai->update($request->all());
        $pegawai->update([
            'nama_pegawai'  => $request->nama_pegawai,
            'alamat'  => $request->alamat,
            'umur'  => $request->umur,
            'tanggal_lahir'  => $request->tanggal_lahir,
            'tempat_lahir'  => $request->tempat_lahir,
            'jenis_kelamin'  => $request->jenis_kelamin,
        ]);

        // $pegawai->update($request->except('nik'));
        return redirect()->route('pegawai.index');
    }

    public function destroy(String $id)
    {
        $pegawai = Pegawai::find($id);
        // Pegawai::destroy($id);
        if ($pegawai->foto != null) {
            Storage::disk('public')->delete('Foto_Pegawai/' . $pegawai->foto);
        }
        $pegawai->delete();
        Alert::success('Berhasil', 'Data Berhasil Dihapus');
        return redirect()->route('pegawai.index');
    }
}
