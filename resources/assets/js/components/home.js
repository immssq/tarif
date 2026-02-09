import React from 'react';
import { Link } from 'react-router-dom';

import AppsCard from './appscard/AppsCard.js';
import Carousel from './carousel/carousel.js';
import NewsCard from './newscard/NewsCard.js';
import SubtitleBar from './subtitleBar/SubtitleBar.js';

export default class home extends React.Component {

	constructor() {
		super();
	}

	render() {
		const newsTitle = "Baristand News";
		const appsTitle = "Baristand Apps";
		const youtubeTitle = "Youtube";
		const newsData = {
			id:1,
			title:"Making Indonesia 4.0: Strategi RI Masuki Revolusi Industri Ke-4",
			desc:"Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec ut justo consectetur, fermentum sem eu, posuere dui.",
			imageUrl:"news-pic.jpg"
		}
		return (
		<div className="container">
		  	<div className="row">
		    	<div className="col-md-12 col-sm-12 col-xs-12 col-lg-8"> 
			      	<div className="row"> 
			        	<div className="col-md-12">
			        		<Carousel />
			        	</div>
			      	</div>

				  	<div className="row pt-3">
				  		<SubtitleBar title={newsTitle} />
				  	</div>

			      	<div className="row"> 
			        	<div className="col-md-12"> 
			        		<NewsCard  {...newsData} />
			        	</div>

				        <div className="col-md-12 col-sm-12 col-xs-12 col-lg-12">
				          	<div className="news-others">
				            	<Link to="/news">Baca Berita Lainnya&nbsp;<i className="fas fa-angle-double-right"></i></Link>
				          	</div>
				        </div>
			  	  	</div> 
				</div>

				<div className="col-md-12 col-sm-12 col-xs-12 col-lg-4">
				  
				  <div className="row pt-2">
				    <SubtitleBar title={appsTitle} />
				  </div>

				  <div className="row">
				    <div className="col-md-12 col-sm-12 col-xs-12 col-lg-12">
				     	
				    </div>
				  </div>

				  <div className="row pt-3">
				    <div className="col-md-12 col-sm-12 col-xs-12 col-lg-12">
				      <SubtitleBar title={youtubeTitle} />
				    </div>
				  </div>
				  <div className="row">
				    <div className="col-md-12 col-sm-12 col-xs-12 col-lg-12">
				      <iframe width="100%" height="250" src="https://www.youtube.com/embed/yOS39k6nTgw" frameborder="0" allow="autoplay; encrypted-media" allowfullscreen></iframe>
				    </div>
				  </div>
				  <div className="row pt-1">
				    <div className="col-md-12 col-sm-12 col-xs-12 col-lg-12">
				      <SubtitleBar title="Facebook" />
				    </div>
				  </div>

				  <div className="row pt-1">
				    <div className="col-md-12 col-sm-12 col-xs-12 col-lg-12">
				      <iframe src="https://www.facebook.com/plugins/page.php?href=https%3A%2F%2Fwww.facebook.com%2Fbaristandindustrisby%2F&tabs=timeline&width=340&height=500&small_header=false&adapt_container_width=true&hide_cover=false&show_facepile=true&appId" 
				      width="340" height="500" style={{border:'none',overflow:'hidden'}} scrolling="no" frameborder="0" allowTransparency="true" allow="encrypted-media"></iframe>
				    </div>
				  </div>

				  <div className="row pt-1">
				    <div className="col-md-12 col-sm-12 col-xs-12 col-lg-12">
				      <SubtitleBar title="Lokasi" />
				    </div>
				  </div>

				  <div className="row pt-1">
				    <div className="col-md-12 col-sm-12 col-xs-12 col-lg-12">
				      <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2387.3237969013076!2d112.75911906618435!3d-7.306397284362777!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd7fba6bdd17477%3A0xe869fe9454ad6517!2sBalai+Riset+Dan+Standarisasi+Industri!5e0!3m2!1sid!2sid!4v1532921272508" 
				      width="100%" height="350" frameborder="0" style={{border:0}} allowfullscreen></iframe>
				    </div>
				  </div>

				  <div className="row pt-1">
				    <div className="col-md-12 col-sm-12 col-xs-12 col-lg-12">
				      <div className="tab-box">
				        <div className="menus">
				          <div className="menu-1" id="menu-1">
				            <div className="label label-active">Sering dikunjungi</div>
				          </div>
				          <div className="menu-2" id="menu-2">
				            <div className="label ">Terbaru</div>
				          </div>
				        </div>
				        <div className="contents">

				          <div className="content-1">

				           	<a href="#" style={{textDecoration:'none',color:'inherit'}}>
				             	<div className="content-li">
				              		<div className="number-cont">
				                		<div className="number-circle">1</div>
				              		</div>
				              		<div className="title-cont">
				                		<p>Keterangan mengenai aplikasi tersebut apa yang bisa kanlukan</p>
				              		</div>
				            	</div>
				            </a>
				           

				            <a href="#" style={{textDecoration:'none',color:'inherit'}}>
				            	<div className="content-li">
				              		<div className="number-cont">
				                		<div className="number-circle">2</div>
				              		</div>
				              		<div className="title-cont">
				                		<p>Keterangan mengenai aplikasi tersebut apa yang bisa dilakukan</p>
				              		</div>
				            	</div>
				            </a>

				            <a href="#" style={{textDecoration:'none',color:'inherit'}}>
					            <div className="content-li">
					              	<div className="number-cont">
					                	<div className="number-circle">3</div>
					              	</div>
					              	<div className="title-cont">
					                	<p>Keterangan mengenai aplikasi tersebut apa yang bisa dilakukan</p>
					              	</div>
					            </div>
				            </a>

				            <a href="#" style={{textDecoration:'none',color:'inherit'}}>
					            <div className="content-li">
					              	<div className="number-cont">
					                	<div className="number-circle">4</div>
					              	</div>
						            <div className="title-cont">
						               <p>Keterangan mengenai aplikasi tersebut apa yang bisa dilakukan</p>
						            </div>
					            </div>
				            </a>

				            <a href="#" style={{textDecoration:'none',color:'inherit'}}>
					            <div className="content-li">
					              	<div className="number-cont">
					                	<div className="number-circle">5</div>
					              	</div>
					              	<div className="title-cont">
					                	<p>Keterangan mengenai aplikasi tersebut apa yang bisa dilakukan</p>
					              	</div>
					            </div>
				            </a>

				          </div>

				          <div className="content-2" style={{display:'none'}}>
				            
				            <a href="#" style={{textDecoration:'none',color:'inherit'}}>
				             	<div className="content-li">
					              	<div className="number-cont">
					                	<div className="number-circle">1</div>
					              	</div>
						            <div className="title-cont">
						                <p>Keterangan mengenai aplikasi tersebut apa yang bisa dilwakukan</p>
						            </div>
				            	</div>
				            </a>
				           

				            <a href="#" style={{textDecoration:'none',color:'inherit'}}>
					            <div className="content-li">
						            <div className="number-cont">
						            	<div className="number-circle">2</div>
					              	</div>
					              	<div className="title-cont">
					                	<p>Keterangan mengenai aplikasi tersebut apa yang bisa dilakukan</p>
					              	</div>
					            </div>
				            </a>

				            <a href="#" style={{textDecoration:'none',color:'inherit'}}>
					            <div className="content-li">
						            <div className="number-cont">
					                	<div className="number-circle">3</div>
					              	</div>
					              	<div className="title-cont">
					                	<p>Keterangan mengenai aplikasi tersebut apa yang bisa dilakukan</p>
					              	</div>
					            </div>
				            </a>

				            <a href="#" style={{textDecoration:'none',color:'inherit'}}>
					            <div className="content-li">
					              	<div className="number-cont">
					                	<div className="number-circle">4</div>
					              	</div>
					              	<div className="title-cont">
					                	<p>Keterangan mengenai aplikasi tersebut apa yang bisa dilakukan</p>
					              	</div>
					            </div>
				            </a>

				            <a href="#" style={{textDecoration:'none',color:'inherit'}}>
				            	<div className="content-li">
				              		<div className="number-cont">
				                		<div className="number-circle">5</div>
				              		</div>
					              	<div className="title-cont">
					                	<p>Keterangan mengenai aplikasi tersebut apa yang bisa dilakukan</p>
					              	</div>
				            	</div>
				            </a>

				          </div>


				        			</div>
				        		</div>
				      		</div>
				    	</div>
				  	</div>
			</div> 
		</div>
		);
	}
}
