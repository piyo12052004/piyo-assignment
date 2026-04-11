<?php

namespace App\Models;

use App\Models\Relations\LayupRelation;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Traits\Blameable;


class Layer extends Model
{
    use HasFactory,Blameable,LayupRelation;

    protected $table = 'clt_layers';
    
    protected $guarded = [
        'id',
    ];

}
