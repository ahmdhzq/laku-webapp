<?php

return [

    'array' => ':Attribute harus berupa daftar.',
    'boolean' => ':Attribute harus bernilai ya atau tidak.',
    'email' => ':Attribute harus berupa alamat email yang benar.',
    'exists' => ':Attribute yang dipilih tidak tersedia.',
    'in' => ':Attribute yang dipilih tidak valid.',
    'integer' => ':Attribute harus berupa angka bulat.',
    'max' => [
        'array' => ':Attribute maksimal berisi :max item.',
        'numeric' => ':Attribute maksimal :max.',
        'string' => ':Attribute maksimal :max karakter.',
    ],
    'min' => [
        'array' => ':Attribute minimal berisi :min item.',
        'numeric' => ':Attribute minimal :min.',
        'string' => ':Attribute minimal :min karakter.',
    ],
    'required' => ':Attribute wajib diisi.',
    'string' => ':Attribute harus berupa teks.',

    'attributes' => [
        'email' => 'email',
        'password' => 'kata sandi',
        'customer_name' => 'nama',
        'note' => 'catatan',
        'items' => 'pesanan',
        'items.*.menu_id' => 'menu',
        'items.*.qty' => 'jumlah',
        'items.*.note' => 'catatan menu',
        'cancel_reason' => 'alasan pembatalan',
    ],

];
