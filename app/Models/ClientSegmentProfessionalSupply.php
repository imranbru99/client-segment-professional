<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientSegmentProfessionalSupply extends Model
{
    protected $table = 'b0639_supply';

    protected $fillable = ['item_name', 'sku_code', 'last_cost', 'min_order', 'warehouse_name', 'supply_note'];

    protected $casts = ['last_cost' => 'decimal:2'];
}
