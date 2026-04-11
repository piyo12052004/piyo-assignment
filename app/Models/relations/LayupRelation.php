<?php

namespace App\Models\Relations;

use App\Models\Layer;
use App\Models\Supplier;
// use App\Models\Layer;

trait LayupRelation
{
    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id', 'id');
    }

    public function layers()
    {
        return $this->hasMany(Layer::class, 'layup_id','id');
    }
}