<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\AppBaseController;
use Response;
use App\Models\Menu;
use App\Models\Apps;
use App\Models\News;
use App\Models\Promotion;
use App\GenerateHTML;
use App\Repositories\AppsRepository;
use App\Repositories\NewsRepository;
use App\Repositories\PromotionRepository;
use App\Repositories\InfoRepository;
use App\Repositories\PagesRepository;
use App\Repositories\SeputarRepository;


/**
 * Class SliderController
 * @package App\Http\Controllers\API
 */

class PublicAPIController extends AppBaseController
{
        private $generateHTML;
        private $news;
        private $promotions;
        private $apps;
        private $info;
        private $page;
        private $seputar;

	public function __construct(GenerateHTML $genHTML,AppsRepository $appsRepos, NewsRepository $newsRepos,PromotionRepository $promoRepos,InfoRepository $infoRepos,PagesRepository $pageRepos, SeputarRepository $seputarRepos)
    {
        $this->generateHTML = $genHTML;
        $this->news = $newsRepos;
        $this->promotions = $promoRepos;
        $this->apps =  $appsRepos;
        $this->info =  $infoRepos;
        $this->page =  $pageRepos;
        $this->seputar =  $seputarRepos;
    }

   	public function index(){

	    $data['navbar'] =  $this->generateHTML->navbar();
        $data['apps'] = $this->apps->getHomeApps();
        $data['news'] = $this->news->getHomeNews();
        $data['latestnews'] = $this->news->getLatestNews();
        $data['topnews'] = $this->news->getTopNews();
        $data['promotions'] = $this->promotions->getHomePromotions();
        $data['footer_seputar'] = $this->seputar->getFooterSeputar();
        $data['footer_info'] = $this->info->getFooterInfo();
        return view('public.home')->with($data);
   	}

    public function page($id){
        $data['navbar'] =  $this->generateHTML->navbar();
        $data['breadcrumbArr'] = $this->page->getBreadCrumbArr($id);
        $data['page'] = $this->page->getCurrentPage($id);
        $data['latestnews'] = $this->news->getLatestNews();
        $data['topnews'] = $this->news->getTopNews();
        $data['footer_seputar'] = $this->seputar->getFooterSeputar();
        $data['footer_info'] = $this->info->getFooterInfo();
        return view('public.page')->with($data);
    }

    public function indexNews(){

        $data['navbar'] =  $this->generateHTML->navbar();
        $data['latestnews'] = $this->news->getLatestNews();
        $data['news'] = $this->news->getIndexNews();
        $data['topnews'] = $this->news->getTopNews();
        $data['footer_seputar'] = $this->seputar->getFooterSeputar();
        $data['footer_info'] = $this->info->getFooterInfo();

        return view('public.indexNews')->with($data);
    }

    public function news($id){
        $data['navbar'] =  $this->generateHTML->navbar();
        $data['news'] = $this->news->getCurrentNews($id);
        $data['news']->insight = $data['news']->insight + 1;
        $data['news']->save();
        $data['topnews'] = $this->news->getTopNews();
        $data['latestnews'] = $this->news->getLatestNews();
        $data['footer_seputar'] = $this->seputar->getFooterSeputar();
        $data['footer_info'] = $this->info->getFooterInfo();
        return view('public.news')->with($data);
    }

    public function promo($id){
        $data['navbar'] =  $this->generateHTML->navbar();
        $data['promo'] = $this->promotions->getPagePromotion($id);
        $data['latestnews'] = $this->news->getLatestNews();
        $data['topnews'] = $this->news->getTopNews();
        $data['footer_seputar'] = $this->seputar->getFooterSeputar();
        $data['footer_info'] = $this->info->getFooterInfo();
        return view('public.promo')->with($data);
    }

    public function search(Request $request){
      if(isset($request->q)){
        $q = $request->q;
        //search on news
        $data['news'] = $this->news->getSearchNews($q);
        //search on page
        $data['pages'] = $this->page->getSearchPage($q);
        //search on promotions
        $data['promotions'] = $this->promotions->getSearchPromotions($q);

        $data['navbar'] =  $this->generateHTML->navbar();
        $data['latestnews'] = $this->news->getLatestNews();
        $data['topnews'] = $this->news->getTopNews();
        $data['footer_seputar'] = $this->seputar->getFooterSeputar();
        $data['footer_info'] = $this->info->getFooterInfo();

        return view('public.search')->with($data);
      }else{
        return redirect(route('public.home'));
      }
    }

}

