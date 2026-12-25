<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Wishlist extends Model
{
    protected $table = 'wishlist';

    protected $primaryKey = 'kode_wishlist';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'kode_wishlist',
        'nama_wishlist',
        'link_olshop',
        'target_beli'
    ];
}
