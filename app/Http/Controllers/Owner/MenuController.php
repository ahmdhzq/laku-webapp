<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Menu;

class MenuController extends Controller
{
    public function index(): never
    {
        // TODO(fase-2): daftar menu warung.
        abort(501);
    }

    public function create(): never
    {
        // TODO(fase-2): form menu baru.
        abort(501);
    }

    public function store(): never
    {
        // TODO(fase-2): simpan menu (StoreMenuRequest).
        abort(501);
    }

    public function edit(Menu $menu): never
    {
        // TODO(fase-2): form ubah menu.
        abort(501);
    }

    public function update(Menu $menu): never
    {
        // TODO(fase-2): simpan perubahan menu.
        abort(501);
    }

    public function destroy(Menu $menu): never
    {
        // TODO(fase-2): hapus menu (soft delete).
        abort(501);
    }

    public function toggle(Menu $menu): never
    {
        // TODO(fase-2): tandai habis atau tersedia.
        abort(501);
    }
}
