<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientSegmentProfessionalRecord extends Model
{
    protected $table = 'b0639_record';

    protected $fillable = ['matter_code', 'opened_on', 'hours_logged', 'due_on', 'billable', 'window_end'];

    protected $casts = ['opened_on' => 'date', 'hours_logged' => 'decimal:2', 'due_on' => 'date', 'billable' => 'boolean', 'window_end' => 'datetime'];
}
