<?php

namespace App\Models\Admin\Settings\Pos;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Possetting extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'created_at' => 'datetime:d-M-Y h:i:s',
        'updated_at' => 'datetime:d-M-Y h:i:s',
    ];

    protected function isHold(): Attribute
    {
        return Attribute::make(
            get: fn(string $value) => $value == 1 ? true : false,
        );
    }

    public function scopeIshold(): void
    {
        $this->where('is_hold', true);
    }

    protected function isHoldreference(): Attribute
    {
        return Attribute::make(
            get: fn(string $value) => $value == 1 ? true : false,
        );
    }

    public function scopeIsholdreference(): void
    {
        $this->where('is_holdreference', true);
    }

    protected function showPrintpreview(): Attribute
    {
        return Attribute::make(
            get: fn(string $value) => $value == 1 ? true : false,
        );
    }

    public function scopeShowprintpreview(): void
    {
        $this->where('show_printpreview', true);
    }

    protected function stockcheck(): Attribute
    {
        return Attribute::make(
            get: fn(string $value) => $value == 1 ? true : false,
        );
    }

    public function scopeStockcheck(): void
    {
        $this->where('stockcheck', true);
    }

    protected function showcarticon(): Attribute
    {
        return Attribute::make(
            get: fn(string $value) => $value == 1 ? true : false,
        );
    }

    public function scopeShowcarticon(): void
    {
        $this->where('showcarticon', true);
    }

    protected function showvegnonveg(): Attribute
    {
        return Attribute::make(
            get: fn(string $value) => $value == 1 ? true : false,
        );
    }

    public function scopeShowvegnonveg(): void
    {
        $this->where('showvegnonveg', true);
    }

    protected function isPointavailable(): Attribute
    {
        return Attribute::make(
            get: fn(string $value) => $value == 1 ? true : false,
        );
    }

    public function scopeIsPointavailable(): void
    {
        $this->where('is_pointavailable', true);
    }

    protected function isPartpaymentavailable(): Attribute
    {
        return Attribute::make(
            get: fn(string $value) => $value == 1 ? true : false,
        );
    }

    public function scopeIsPartpaymentavailable(): void
    {
        $this->where('is_partpaymentavailable', true);
    }
}
