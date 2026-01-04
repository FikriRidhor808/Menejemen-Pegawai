<?php

use App\Http\Controllers\BagianController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\UserController;
use App\Models\Pegawai;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.login');
});

Auth::routes();
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// Route::get('/pegawai', function () {
//     return view('pegawai');
// });

// Route::get('/pegawai/detail/{nama}', function (string $nama) {
//     return "nama pegawai adalah : $nama";
// });

// Route::get('/pegawai/detail/{nama?}', function (?string $nama = "budi") {
//     return "nama pegawai adalah : $nama";
// });

// Route::get('pegawai/cek_absensi/maret', function () {
//     return "absensi pegawai pada bulan maret";
// })->name('cek_absensi');

// Route::get('/test', function () {
//   return redirect()->route('cek_absensi');
    //return redirect()->to('pegawai/cek_absensi/juni');
    //return redirect()->away('https://www.youtube.com/shorts/n0UjotUO0KE');
// });

//Route::get('/coba_entry', function () {
    // $pegawai = Pegawai::all();
    // dd($pegawai->toArray());

    // $pegawai = Pegawai::find(5);
    // $pegawai = Pegawai::where('nama_pegawai',"Alfonzo Swift")->first();
    //  $pegawai = Pegawai::where('umur','>', 59)->get();
//   Pegawai::where('nama_pegawai',"Alfonzo Swift")->delete();
// Pegawai::destroy(1);
// Pegawai::where('id', 2)->update([
//     'nama_pegawai' => 'budi siregar',
//     'umur' => 100,
// ]);
    //dd($pegawai->toArray());
//});

Route::fallback(function () {
    return view('404');
});

Route::resource('pegawai', PegawaiController::class);
Route::resource('users',UserController::class)->middleware('isSupervisor');
Route::post('user-update-role', [UserController::class, 'updateRole'])->name('users.update-role');
Route::get('/donwload-foto/{id}', [PegawaiController::class, 'donwloadFoto'])->name('donwload-foto');
Route::resource('bagian',BagianController::class);
// Route::get('/truncate', function(){
//     Pegawai::truncate();
// });