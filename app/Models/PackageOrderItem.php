<?php

namespace App\Models;

use App\Traits\RelationTrait;
use App\Traits\SearchGenerator;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * PackageOrderItem
 *
 * This is the Eloquent model for the PackageOrderItem entity.
 * You can override or extend this class to add custom logic, relationships, or scopes.
 */
class PackageOrderItem extends Model
{
    // Use Laravel traits for factory, soft deletes, and custom search functionality
    use HasFactory, SearchGenerator, RelationTrait;

    /**
     * The attributes that are mass assignable.
     * Add your fillable fields here.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'price',
        'package_id',
        'ref_package_item_id',
        'image',
        'quantity'
    ];

    /**
     * The relationships that should always be loaded.
     * Add related models to eager load by default.
     *
     * @var array
     */
    protected $with = [];

    /**
     * The attributes that should be hidden for arrays and JSON.
     * Add any fields you want to exclude from model's array or JSON output.
     *
     * @var array
     */
    protected $hidden = ['ref_package_item'];

    // You can override or add methods here to customize model
    public function food_items() : HasMany
    {
        return $this->hasMany(PackageOrderMenu::class, 'package_item_id', 'id');
    }

    public function services() : HasMany
    {
        return $this->hasMany(PackageOrderService::class, 'package_item_id', 'id');
    }

    public function ref_package_item() : BelongsTo
    {
        return $this->belongsTo(StoreItemPackageList::class, 'ref_package_item_id');
    }
}

