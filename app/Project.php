<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Project extends Model {
    protected $guarded = [];

    public function tags() {
        return $this->hasMany(ProjectTag::class);
    }
}