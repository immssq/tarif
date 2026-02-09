<?php
namespace App;
use App\Models\Menu;

class GenerateHTML {


    public function __construct (){

        $this->menus = Menu::orderby('id_parent','ASC')->get();
        $this->parent_menu = [];
        $this->sub_menu = [];

        foreach ($this->menus as $i => $menu) {
            if($menu->id_parent == 0){
                $this->parent_menu[$menu->id] = $menu;
            }else{
                $this->sub_menu[$menu->id_parent][$menu->id] =  $menu;
            }
        }

    }

   	public function navbar(){

       $nav = "<nav class='navbar navbar-expand-lg navbar-dark custom-navbar '><div class='container'><button class='navbar-toggler' type='button' data-toggle='collapse' data-target='#navbarSupportedContent' aria-controls='navbarSupportedContent' aria-expanded='false' aria-label='Toggle navigation'><span class='navbar-toggler-icon' ></span></button><div class='collapse navbar-collapse' id='navbarSupportedContent'><ul class='navbar-nav mr-auto'><li class='nav-item active'><a class='nav-link' href='".url('/')."'>BERANDA</a></li> ";
      foreach ($this->parent_menu as $i => $pm) {
        if($pm->menu_type == "page"){
            $nav .= "<li class='nav-item active'><a class='nav-link' href='".url('/page/'.$pm->id_page)."'>".$pm->menu_name."<span class='sr-only'>(current)</span></a></li>";
        }else if($pm->menu_type == "drop"){
            $nav .= "<div class='nav-item dropdown'><a class='nav-link dropdown-toggle' data-toggle='dropdown' aria-haspopup='true' aria-expanded='false'>".$pm->menu_name."</a>";
            if(isset($this->sub_menu[$pm->id])){
                $nav .=   $this->dropdown($this->sub_menu[$pm->id]);
            }
            $nav .= "</div>";
        }
      }
    $nav .= "</ul></div></div></nav>";

      return $nav;
    }


    public function dropdown($sub_param){
       $subs = "<ul class='dropdown-menu' role='menu' aria-labelledby='dropdownMenu'>";

        if(isset($sub_param)){
            foreach ($sub_param as $y => $sm){
                if($sm->menu_type == "page"){
                    $subs .= " <li class='dropdown-item'>
                            <a href='".url('/page/'.$sm->id_page)."'>".$sm->menu_name."</a>
                            </li>";
                }else if($sm->menu_type == "drop"){
                    $subs .= "<li class='dropdown-submenu'><a class='dropdown-item' tabindex='-1' href='#'>".$sm->menu_name."</a>";
                    if(isset($this->sub_menu[$sm->id])){
                        $subs .= self::dropdown($this->sub_menu[$sm->id]);
                    }
                    $subs .= "</li>";
                }
            }
        }

        $subs .= "</ul>";
        return $subs;
    }

}

