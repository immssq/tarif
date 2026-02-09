<?php

namespace App\Repositories;

use App\Models\News;
use InfyOm\Generator\Common\BaseRepository;

/**
 * Class NewsRepository
 * @package App\Repositories
 * @version August 3, 2018, 3:45 am UTC
 *
 * @method News findWithoutFail($id, $columns = ['*'])
 * @method News find($id, $columns = ['*'])
 * @method News first($columns = ['*'])
*/
class NewsRepository extends BaseRepository
{
    /**
     * @var array
     */
    protected $fieldSearchable = [
        'id_news',
        'news_title',
        'news_img',
        'news_img_alt',
        'news_content',
        'news_string_date',
        'news_tags'
    ];

    /**
     * Configure the Model
     **/
    public function model()
    {
        return News::class;
    }

    public function getHomeNews(){
        return News::limit(5)->orderBy('created_at','desc')->get();
    }

    public function getLatestNews(){
        return News::select('id','news_title')->limit(5)->orderBy('created_at','desc')->get();
    }

    public function getTopNews(){
        return News::select('id','news_title')->limit(5)->orderBy('insight','desc')->get();
    }

    public function getCurrentNews($id){
        return News::find($id);
    }

    public function getSearchNews($q){
        return News::select('id','news_title','news_img_alt','news_string_date')->where('news_title','like','%'.$q.'%')->orWhere('news_content','like','%'.$q.'%')->orderBy('created_at','desc')->get();
    }

    public function getIndexNews(){
        return News::orderBy('created_at','desc')->paginate(5);
    }
}
