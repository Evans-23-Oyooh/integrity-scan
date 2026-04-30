<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class FormResponse extends Model
{
    use HasUuids;

    protected $fillable = [
        'form_id',
        'responses',
        'ip_address',
        'user_agent',
        'respondent_email'
    ];

    protected $casts = [
        'responses' => 'array'
    ];

    public function form()
    {
        return $this->belongsTo(Form::class);
    }
}
