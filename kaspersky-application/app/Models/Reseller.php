<?php

namespace App\Models;

use App\Traits\HasSlug;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Reseller extends Model
{
    
    use HasFactory, SoftDeletes,HasSlug;

    public const TYPE_THIRD_PARTY = 'third_party';
    public const TYPE_2B_WEBSITE = '2b_website';
    public const TYPE_OFFLINE_STORE = 'offline_store';

    public const STATUS_ACTIVE = 'active';
    public const STATUS_INACTIVE = 'inactive';
    public const STATUS_SUSPENDED = 'suspended';

    public const ENV_TEST = 'test';
    public const ENV_LIVE = 'live';

    protected $fillable = [
        'name',
        'slug',
        'type',
        'contact_person',
        'email',
        'phone',
        'tax_id',
        'address',
        'country',
        'status',
        'korm_environment',
        'acumatica_customer_id',
        'notes',
        'activated_at',
        'went_live_at',
    ];

    protected $casts = [
        'activated_at' => 'datetime',
        'went_live_at' => 'datetime',
    ];


}
