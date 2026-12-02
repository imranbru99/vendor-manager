<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VendorCard extends Model
{
    protected $table = 'vendor_cards';

    protected $fillable = ['vendor', 'supplies', 'terms_days', 'active'];

    protected $casts = ['active' => 'boolean'];
}
