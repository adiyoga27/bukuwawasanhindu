<?php

namespace App\Models;

use App\Models\Concerns\Auditable;

use Illuminate\Database\Eloquent\Model;

class Website extends Model
{
    use Auditable;

    protected $table='website';
     protected $fillable = ['app_name', 'address', 'phone','email','facebook','tiktok','youtube','instagram', 'shopee','tokopedia','how_to_purchase','about','lazada','tiktokshop',
        'seo_meta_title','seo_meta_description','seo_meta_keywords','seo_focus_keyword','seo_og_image','payment_info'];
}
