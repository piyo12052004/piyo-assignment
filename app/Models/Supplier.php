<?php

namespace App\Models;

use App\Models\Relations\SupplierRelation;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Traits\Blameable;


class Supplier extends Model
{
    use HasFactory,Blameable,SupplierRelation;

    protected $table = 'suppliers';

    protected $fillable = [
        'name',
    ];

}
