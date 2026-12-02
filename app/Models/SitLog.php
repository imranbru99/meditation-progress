<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SitLog extends Model
{
    protected $table = 'sit_logs';

    protected $fillable = ['week_label', 'week_of', 'total_minutes', 'sits', 'hindrance', 'retreat_week', 'note'];

    protected $casts = ['week_of' => 'date', 'retreat_week' => 'boolean'];
}
