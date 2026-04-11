<?php

namespace App\Models\Relations;

use App\Models\Layup;

trait SupplierRelation
{
    public function layups()
    {
        return $this->hasMany(Layup::class, 'supplier_id', 'id');
    }
}