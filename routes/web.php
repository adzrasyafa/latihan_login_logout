<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/



Route::get('/', function () {
    return view('welcome');
});


// Halaman Beranda
Route::get('/', function () {
return view('beranda');
})->name('beranda');

// Halaman Login
Route::get('/login', function () {
return view('login');
})->name('login');

// Proses Login
Route::post('/login', function (Request $request) {
$username = $request->input('username');
$password = $request->input('password');
if ($username === 'admin' && $password === '12345') {
return redirect()->route('produk');
} else {
return back()->with('error', 'Username atau Password salah!');
}
})->name('login.process');

// Halaman Produk Penjualan
Route::get('/produk', function () {
$produk = 
[['id' => 1, 'nama'=>'Monstera Deliciosa','harga'=>'Rp150.000', 'foto' =>'images/Monstera_Deliciosa.jpg', 'deskripsi' => 'Tanaman hias populer dengan daun besar bercelah. Cocok untuk interior modern dan mudah dirawat di ruangan terang tidak langsung.'],
['id' => 2, 'nama' => 'Calathea Orbifolia','harga'=>'Rp120.000', 'foto' =>'images/Calathea_Orbifolia.jpg', 'deskripsi' => 'Memiliki daun lebar bergaris hijau keperakan, memberikan nuansa tropis elegan untuk ruangan Anda. Ideal untuk tempat teduh dan lembap.'],
['id' => 3, 'nama' => 'Sirih Gading Marble','harga'=>'Rp90.000', 'foto' =>'images/Sirih_Gading_Marble.jpg', 'deskripsi' => 'Varietas sirih gading dengan corak daun putih-hijau yang indah. Tahan lama, mudah tumbuh baik di pot maupun gantung.'],
['id'=>4,'nama'=>'Pot Terracotta Unik','harga'=>'Rp70.000', 'foto'=>'images/Pot_Terracotta_Unik.jpg','deskripsi'=>'Pot berbahan terracotta alami yang menyerap air dengan baik.'],
['id'=>5,'nama'=>'Alat Semprot Mini','harga'=>'Rp45.000', 'foto'=>'images/Alat_Semprot_Mini.jpg','deskripsi'=>'Sprayer tangan kecil untuk menyiram atau menjaga kelembapan daun.'],
['id'=>6,'nama'=>'Pupuk Organik Cair','harga'=>'Rp35.000','foto'=>'images/Pupuk_Organik_Cair.jpg','deskripsi'=>'Pupuk alami mengandung nutrisi lengkap, aman dan ramah lingkungan.'],

];
return view('produk', compact('produk'));
})->name('produk');

// Halaman Detail Pembelian
Route::get('/produk/{id}', function ($id) {
$produk = [ 
    1 => ['nama'=>'Monstera Deliciosa','harga'=>'Rp150.000', 'foto' =>'images/Monstera_Deliciosa.jpg', 'deskripsi' => 'Tanaman hias populer dengan daun besar bercelah. Cocok untuk interior modern dan mudah dirawat di ruangan terang tidak langsung.'],
    2 => ['nama' => 'Calathea Orbifolia','harga'=>'Rp120.000', 'foto' =>'images/Calathea_Orbifolia.jpg', 'deskripsi' => 'Memiliki daun lebar bergaris hijau keperakan, memberikan nuansa tropis elegan untuk ruangan Anda. Ideal untuk tempat teduh dan lembap.'],
    3 => ['nama' => 'Sirih Gading Marble','harga'=>'Rp90.000', 'foto' =>'images/Sirih_Gading_Marble.jpg', 'deskripsi' => 'Varietas sirih gading dengan corak daun putih-hijau yang indah. Tahan lama, mudah tumbuh baik di pot maupun gantung.'],
    4 => ['nama'=>'Pot Terracotta Unik','harga'=>'Rp70.000', 'foto'=>'images/Pot_Terracotta_Unik.jpg','deskripsi'=>'Pot berbahan terracotta alami yang menyerap air dengan baik.'],
    5 => ['nama'=>'Alat Semprot Mini','harga'=>'Rp45.000', 'foto'=>'images/Alat_Semprot_Mini.jpg','deskripsi'=>'Sprayer tangan kecil untuk menyiram atau menjaga kelembapan daun.'],
    6 => ['nama'=>'Pupuk Organik Cair','harga'=>'Rp35.000','foto'=>'images/Pupuk_Organik_Cair.jpg','deskripsi'=>'Pupuk alami mengandung nutrisi lengkap, aman dan ramah lingkungan.'],
];

// Pastikan ID valid
if (!array_key_exists($id, $produk)) {
abort(404, 'Produk tidak ditemukan');
}
$detail = $produk[$id];
return view('detail', compact('detail'));
})->name('produk.detail');

// Logout
Route::get('/logout', function () {
return redirect()->route('beranda');
})->name('logout');