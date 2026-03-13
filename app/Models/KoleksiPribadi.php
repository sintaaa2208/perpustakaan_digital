<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KoleksiPribadi extends Model
{
    protected $table = 'koleksi_pribadi';
    protected $fillable = ['user_id', 'buku_id'];

    public function user() {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function buku() {
        return $this->belongsTo(Buku::class, 'buku_id');
    }
    public function tambahKoleksi($bukuID)
{
    // Mengambil ID user yang sedang login
    $userID = Auth::id();

    // Cek apakah buku sudah ada di koleksi agar tidak duplikat
    $cek = KoleksiPribadi::where('UserID', $userID)->where('BukuID', $bukuID)->exists();

    if (!$cek) {
        KoleksiPribadi::create([
            'UserID' => $userID,
            'BukuID' => $bukuID,
        ]);
        return redirect()->back()->with('success', 'Buku berhasil ditambahkan ke koleksi!');
    }

    return redirect()->back()->with('info', 'Buku sudah ada di koleksi Anda.');
}
}