<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $guarded = [];

    public function faqs()
    {
        return $this->hasMany(ServiceFaq::class);
    }

    public function multi_image()
    {
        return $this->hasMany(MultiImg::class);
    }
}
