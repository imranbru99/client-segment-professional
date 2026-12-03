<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientSegmentProfessionalCrew extends Model
{
    protected $table = 'b0639_crew';

    protected $fillable = ['role_title', 'shift_name', 'phone_no', 'hired_on', 'hours_week', 'language_name'];

    protected $casts = ['hired_on' => 'date'];
}
