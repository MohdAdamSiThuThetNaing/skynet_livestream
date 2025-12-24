<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Support extends Model
{
    protected $fillable = ['type', 'value'];

    public function scopeSupport($query)
    {
        return $query->where('type', 'support');
    }

    public function scopePrivacyPolicy(){
        return $this->where('type', 'policy-privacy');
    }

    public function scopeTermsAndConditions($query)
    {
        return $query->where('type', 'terms-and-condition');
    }
}
