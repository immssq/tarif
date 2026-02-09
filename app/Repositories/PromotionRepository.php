<?php

namespace App\Repositories;

use App\Models\Promotion;
use InfyOm\Generator\Common\BaseRepository;

/**
 * Class PromotionRepository
 * @package App\Repositories
 * @version September 16, 2018, 1:24 am UTC
 *
 * @method Promotion findWithoutFail($id, $columns = ['*'])
 * @method Promotion find($id, $columns = ['*'])
 * @method Promotion first($columns = ['*'])
*/
class PromotionRepository extends BaseRepository
{
    /**
     * @var array
     */
    protected $fieldSearchable = [
        'promo_title',
        'promo_short_desc',
        'promo_img',
        'promo_img_alt',
        'promo_content',
        'promo_tags'
    ];

    /**
     * Configure the Model
     **/
    public function model()
    {
        return Promotion::class;
    }

    public function getHomePromotions(){
        return Promotion::select('id','promo_title','promo_short_desc','promo_img','promo_img_alt')->get();
    }

    public function getSearchPromotions($q){
        return Promotion::select('id','promo_title','promo_short_desc','promo_img_alt')
        ->where('promo_title','like','%'.$q.'%')
        ->orWhere('promo_short_desc','like','%'.$q.'%')
        ->orWhere('promo_content','like','%'.$q.'%')->orderBy('created_at','desc')->get();
    }

    public function getPagePromotion($id){
        return Promotion::find($id);
    }
}
