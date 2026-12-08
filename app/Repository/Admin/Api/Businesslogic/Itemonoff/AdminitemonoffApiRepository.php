<?php

namespace App\Repository\Admin\Api\Businesslogic\Itemonoff;

use App\Repository\Admin\Api\Interfacelayer\Itemonoff\IAdminitemonoffApiRepository;
use App\Http\Resources\Admin\Product\Productsearch\ProductsearchCollection;
use App\Models\Admin\Product\Product;
use Illuminate\Database\Eloquent\Builder;

class AdminitemonoffApiRepository implements IAdminitemonoffApiRepository
{
    public function admingetitemwiselist(): array
    {
        return [
            true,

            new ProductsearchCollection(
                Product::query()
                    ->where(
                        fn($q) => $q
                            ->where('uniqid', 'like', '%' . request('search') . '%')
                            ->orWhere('name', 'like', '%' . request('search') . '%')
                            ->orWhereHas('productcategory', fn($q) => $q->where('name', 'like', '%' . request('search') . '%')),
                    )
                    ->when(request('productcategory_uuid'), fn($q1) => $q1->whereHas('productcategory', fn(Builder $q) => $q->where('uuid', request('productcategory_uuid'))))
                    ->latest()
                    ->paginate(20),
            ),
            'Overall Item List',
        ];
    }

    public function adminitemonoff(): array
    {
        $product = Product::where('uuid', request('uuid'))->first();
        $product->active = ($product->active) ? false : true;
        $product->save();

        return [true, '', 'Success updated'];
    }
}
