<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReportHistory extends Model
{
    protected $fillable = [
        'report_id', 'report_code', 'action', 'old_status',
        'new_status', 'admin_email', 'description',
    ];
}
