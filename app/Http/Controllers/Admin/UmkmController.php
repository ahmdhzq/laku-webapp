<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Umkm;

class UmkmController extends Controller
{
    public function index(): never
    {
        // TODO(fase-3): daftar warung.
        abort(501);
    }

    public function create(): never
    {
        // TODO(fase-3): form warung baru.
        abort(501);
    }

    public function store(): never
    {
        // TODO(fase-3): simpan warung dan akun pemilik.
        abort(501);
    }

    public function show(Umkm $umkm): never
    {
        // TODO(fase-3): rincian warung.
        abort(501);
    }

    public function edit(Umkm $umkm): never
    {
        // TODO(fase-3): form ubah warung.
        abort(501);
    }

    public function update(Umkm $umkm): never
    {
        // TODO(fase-3): simpan perubahan warung.
        abort(501);
    }

    public function destroy(Umkm $umkm): never
    {
        // TODO(fase-3): nonaktifkan warung.
        abort(501);
    }
}
