<?php

namespace App\Repositories;

use App\Models\Pages;
use InfyOm\Generator\Common\BaseRepository;
use App\Models\Menu;
/**
 * Class PagesRepository
 * @package App\Repositories
 * @version August 3, 2018, 3:00 am UTC
 *
 * @method Pages findWithoutFail($id, $columns = ['*'])
 * @method Pages find($id, $columns = ['*'])
 * @method Pages first($columns = ['*'])
*/
class PagesRepository extends BaseRepository
{
    /**
     * @var array
     */
    protected $fieldSearchable = [
        'page_title',
        'page_content'
    ];

    /**
     * Configure the Model
     **/
    public function model()
    {
        return Pages::class;
    }

    public function getCurrentPage($id){
        return Pages::find($id);
    }

    public function getBreadCrumbArr($id){
        
        $bread = [];
        $menures = Menu::select('id_parent','menu_name')->where('id_page',$id)->first();
        if($menures != null){
            array_push($bread,$menures->menu_name);
            while($menures->id_parent != null) {
                $menures = Menu::select('id_parent','menu_name')->where('id',$menures->id_parent)->first();
                array_push($bread,$menures->menu_name);
            }; 
        }
        return array_reverse($bread);
        
    }

    public function getSearchPage($q){
        return Pages::select('id','page_title')->where('page_title','like','%'.$q.'%')->orWhere('page_content','like','%'.$q.'%')->orderBy('created_at','desc')->get();
    }
}
