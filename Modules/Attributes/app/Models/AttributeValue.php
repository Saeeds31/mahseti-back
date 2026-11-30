<?php

namespace Modules\Attributes\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Products\Models\ProductVariant;
// use Modules\Products\Database\Factories\AttributeValueFactory;
use App\Support\CacheService;

class AttributeValue extends Model
{
    use HasFactory;
    protected $fillable = ['attribute_id', 'value', 'extra_value', 'show_in_filter'];
    protected static function booted()
    {
        $clearCache = function () {
            CacheService::forget("products_filter_attributes");
        };

        static::saved($clearCache);
        static::deleted($clearCache);
    }

    public function attribute()
    {
        return $this->belongsTo(Attribute::class);
    }
    public function variants()
    {
        return $this->belongsToMany(ProductVariant::class, 'product_variant_values');
    }
}
