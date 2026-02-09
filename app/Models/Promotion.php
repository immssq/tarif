<?php

namespace App\Models;

// use Eloquent as Model;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class Promotion
 * @package App\Models
 * @version September 16, 2018, 1:24 am UTC
 *
 * @property string promo_title
 * @property string promo_short_desc
 * @property string promo_img
 * @property string promo_img_alt
 * @property string promo_content
 * @property string promo_tags
 */
class Promotion extends Model
{
    //use SoftDeletes;

    public $table = 'promotions';

    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';


    //protected $dates = ['deleted_at'];


    public $fillable = [
        'promo_title',
        'promo_short_desc',
        'promo_img',
        'promo_img_alt',
        'promo_content',
        'promo_tags'
    ];

    /**
     * The attributes that should be casted to native types.
     *
     * @var array
     */
    protected $casts = [
        'id' => 'integer',
        'promo_title' => 'string',
        'promo_short_desc' => 'string',
        'promo_img' => 'string',
        'promo_img_alt' => 'string',
        'promo_content' => 'string',
        'promo_tags' => 'string'
    ];

    /**
     * Validation rules
     *
     * @var array
     */
    public static $rules = [

    ];



}
