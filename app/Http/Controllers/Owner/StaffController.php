<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\User;

class StaffController extends Controller
{
    public function index(): never
    {
        // TODO(fase-2): daftar akun staf warung.
        abort(501);
    }

    public function store(): never
    {
        // TODO(fase-2): buat akun staf.
        abort(501);
    }

    public function destroy(User $user): never
    {
        // TODO(fase-2): hapus akun staf.
        abort(501);
    }
}
