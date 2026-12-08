<?php

namespace App\Models\Admin\Settings\Mastersettings;

use App\Models\Admin\Product\Product;
use App\Models\Commontraits\CommonTraits\BootTraits;
use App\Models\Commontraits\CommonTraits\GeneralTraits;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Productcategory extends Model
{
    use BootTraits, GeneralTraits;

    public static $prefix = [4, 'PC'];

    protected $dates = ['deleted_at'];
    protected $guarded = ['id'];

    protected $casts = [
        'created_at' => 'datetime:d-m-Y h:i:s',
        'updated_at' => 'datetime:d-m-Y h:i:s',
    ];

    public function product(): HasMany
    {
        return $this->hasMany(Product::class);
    }

}
