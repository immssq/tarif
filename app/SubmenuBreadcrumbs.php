<?php 
namespace App;
use App\Models\Menu;

 
class SubmenuBreadcrumbs {
 
   	public function getBreadCrumbs($id_parrent) {

   		$strbread = "";

        $menures = Menu::select('id_parent','menu_name')->where('id',$id_parrent)->first();
        $strbread = $menures->menu_name;
        while($menures->id_parent != null) {
            $menures = Menu::select('id_parent','menu_name')->where('id',$menures->id_parent)->first();
            $strbread = $menures->menu_name." > ".$strbread;
        };
        $strbread = "Main Menu > ".$strbread;

        return $strbread;
    }

    public function getParrentName($id_parrent){
    	$menurs = Menu::select('menu_name')->where('id',$id_parrent)->first();
    	$parrentname = $menurs->menu_name;
    	return $parrentname;
    }
 
}