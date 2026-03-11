<?php



use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
//navbar
Route::get('navbar', function () {
    return view('inc.navbar');
});
//tampilan perhitungan
Route::get('perhitungan', function () {
    return view('perhitungan.index');
})->name('perhitungan.index');

//aksi perhitungan
Route::post('penghitungan', [App\Http\Controllers\PerhitunganController::class, 'store'])->name('perhitungan.store');

//tampilan permukaan kubus
Route::get('luaspermukaankubus', [App\Http\Controllers\PerhitunganController::class, 'index'])->name(('luaspermukaankubus.index'));

//aksi perhitungan kubus
Route::post('luaspermukaankubus', [App\Http\Controllers\PerhitunganController::class, 'storeLpkubus'])->name('luaspermukaankubus.store');


//tampilan volume kubus
Route::get('volumekubus', [App\Http\Controllers\PerhitunganController::class, 'indexVk'])->name(('volumekubus.index'));

//aksi volume kubus
Route::post('volumekubus', [App\Http\Controllers\PerhitunganController::class, 'storeVkubus'])->name('volumekubus.store');


//tampilan luas permukaan tabung
Route::get('luaspermukaantabung', [App\Http\Controllers\PerhitunganController::class, 'indexLt'])->name(('luaspermukaantabung.index'));

//aksi luas permukaan tabung
Route::post('luaspermukaantabung', [App\Http\Controllers\PerhitunganController::class, 'storeltabung'])->name('luaspermukaantabung.store');


//tampilan volume tabung
Route::get('volumetabung', [App\Http\Controllers\PerhitunganController::class, 'indexvt'])->name(('volumetabung.index'));

//aksi volume tabung
Route::post('volumetabung', [App\Http\Controllers\PerhitunganController::class, 'storevtabung'])->name('volumetabung.store');

//tampilan volume limas
// Route::get('volumelimas', [App\Http\Controllers\VolumelimasController::class,'index'])->name(('volumelimas.index'));
// Route::get('volumelimas/create', [App\Http\Controllers\VolumelimasController::class,'create'])->name(('volumelimas.create'));
// Route::post('volumelimas/store', [App\Http\Controllers\VolumelimasController::class,'store'])->name(('volumelimas.store'));
// Route::get('volumelimas/edit/{id}', [App\Http\Controllers\VolumelimasController::class,'edit'])->name(('volumelimas.edit'));
// Route::put('volumelimas/{id}', [App\Http\Controllers\VolumelimasController::class,'update'])->name('volumelimas.update');
// Route::delete('volumelimas/{id}', [App\Http\Controllers\VolumelimasController::class,'destroy'])->name('volumelimas.destroy');

Route::resource('volumelimas', App\Http\Controllers\VolumelimasController::class);
Route::resource('user', App\Http\Controllers\UserController::class);
Route::resource('role', App\Http\Controllers\RoleController::class);
Route::resource('student', App\Http\Controllers\StudentController::class);
Route::resource('attendance', App\Http\Controllers\AttendanceController::class);

//tampilan peserta
Route::get('pesertapelatihan', [App\Http\Controllers\PesertaController::class, 'index'])->name(('pesertapelatihan.index'));
// tampilan create peserta
Route::get('peserta/create', [App\Http\Controllers\PesertaController::class, 'create'])->name(('peserta.create'));
//aksi
Route::post('peserta/store', [App\Http\Controllers\PesertaController::class, 'store'])->name(('peserta.store'));

Route::get('peserta/edit/{id}', [App\Http\Controllers\PesertaController::class, 'edit'])->name(('peserta.edit'));
Route::put('peserta/update/{id}', [App\Http\Controllers\PesertaController::class, 'update'])->name('peserta.update');
Route::delete('peserta/{id}', [App\Http\Controllers\PesertaController::class, 'destroy'])->name('peserta.destroy');

Route::get('belajar', [App\Http\Controllers\BelajarController::class, 'index'])->name(('belajar.index'));

Route::get('/siswa', [App\Http\Controllers\BelajarController::class, 'getSiswa'])->name('siswa');



Route::get('/create', [App\Http\Controllers\BelajarController::class, 'create'])->name('siswa.create');
Route::post('/store', [App\Http\Controllers\BelajarController::class, 'store'])->name('siswa.store');


Route::get('/', [\App\Http\Controllers\LoginController::class, 'index']);

Route::post('action-login',[\App\Http\Controllers\LoginController::class,'actionlogin'])->name('action-login');
Route::post('logout',[\App\Http\Controllers\LoginController::class,'logout'])->name('logout');
Route::get('dashboard',[\App\Http\Controllers\DashboardController::class, 'index']);




// Route::resource('pesertapelatihan', App\Http\Controllers\PesertaController::class);

//get = melihat data atau menampilkannya
//post = mengirim data
//put/patch = merubah atau mengedit data
//delete = menghapus data