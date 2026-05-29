<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Experience extends Model {
    protected $guarded = [];

    public function photos() {
        return $this->hasMany(ExperiencePhoto::class);
    }
}