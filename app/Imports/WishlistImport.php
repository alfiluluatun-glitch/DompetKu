<?php

namespace App\Imports;

use App\Models\Wishlist;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class WishlistImport implements ToModel, WithHeadingRow
{
    public function model(array $row): ?Wishlist
    {
        $kode = 'KD-' . str_pad(
            Wishlist::count() + 1,
            3,
            '0',
            STR_PAD_LEFT
        );

        return new Wishlist([
            'kode_wishlist' => $kode,
            'nama_wishlist' => $row['nama_wishlist'],
            'link_olshop' => $row['link_olshop'],
            'target_beli' => $row['target_beli'],
        ]);
    }
}