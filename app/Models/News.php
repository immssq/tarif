<?php

namespace App\Models;

// use Eloquent as Model;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class News
 * @package App\Models
 * @version August 3, 2018, 3:45 am UTC
 *
 * @property string news_title
 * @property string news_img
 * @property string news_img_alt
 * @property string news_content
 * @property string news_string_date
 * @property string news_tags
 */
class News extends Model{
    public $table = 'news';

    // TAMBAHKAN BARIS INI
    protected $primaryKey = 'id_news';

    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';

    // ... sisa kode lainnya


    public $fillable = [
        'news_title',
        'news_img',
        'news_img_alt',
        'news_content',
        'news_string_date',
        'news_tags'
    ];

    /**
     * The attributes that should be casted to native types.
     *
     * @var array
     */
    protected $casts = [
        'id_news' => 'integer',
        'news_title' => 'string',
        'news_img' => 'string',
        'news_img_alt' => 'string',
        'news_content' => 'string',
        'news_string_date' => 'string',
        'news_tags' => 'string'
    ];

    /**
     * Validation rules
     *
     * @var array
     */
    public static $rules = [

    ];


}
