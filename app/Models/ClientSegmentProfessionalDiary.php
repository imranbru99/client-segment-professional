<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientSegmentProfessionalDiary extends Model
{
    protected $table = 'b0639_diary';

    protected $fillable = ['attachment_ref', 'cost_impact', 'next_step', 'happened_on', 'happened_at', 'follow_up_on'];

    protected $casts = ['cost_impact' => 'decimal:2', 'happened_on' => 'date', 'happened_at' => 'datetime', 'follow_up_on' => 'date'];
}
