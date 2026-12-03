<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientSegmentProfessionalParty extends Model
{
    protected $table = 'b0639_party';

    protected $fillable = ['account_name', 'contact_name', 'reference_code', 'window_start', 'approved_flag', 'renewal_on'];

    protected $casts = ['window_start' => 'datetime', 'approved_flag' => 'boolean', 'renewal_on' => 'date'];
}
