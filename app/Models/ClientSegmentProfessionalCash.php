<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientSegmentProfessionalCash extends Model
{
    protected $table = 'b0639_cash';

    protected $fillable = ['payer_name', 'issued_on', 'due_on', 'tax_amount', 'late_fee', 'approved_flag'];

    protected $casts = ['issued_on' => 'date', 'due_on' => 'date', 'tax_amount' => 'decimal:2', 'late_fee' => 'decimal:2', 'approved_flag' => 'boolean'];
}
