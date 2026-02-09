import React from 'react';
import CarouselItem from './carouselItem.js';

export default class carousel extends React.Component {

	constructor(props) {

		super(props);

		this.state = {
			carouselItems: [
				{
					id:1,
					title:"Making Indonesia asdasdas: Strategi RI ss Revolusi Industri Ke-4",
					subTitle:"Langkah langkah baik dari prisedien demi bblablaba",
					imageUrl:"blog1.jpg",
					imageAlt:"Indonesia 4.0"
				},
				{
					id:2,
					title: "Making Indonesia 4.0: Strategi RI ss Revolusi Industri Ke-4",
					subTitle: "Langkah langkah asdasdas dari prisedien demi bblablaba",
					imageUrl: "blog1.jpg",
					imageAlt: "Indonesia 4.0"
				},
				{
					id:3,
					title: "Making Indonesia 4.0: Strategi RI ss Revolusi Industri Ke-4",
					subTitle: "Langkah langkah baik dari prisedien demi bblablaba",
					imageUrl: "blog1.jpg",
					imageAlt: "Indonesia 4.0"
				}
			]
		};

	}

	componentWillMount(){
	}

	render() {
		const carItems = this.state.carouselItems.map((item,i) =>
  			<CarouselItem key={i} item={item} index={i} />
		 );
		return (
			<div id="carouselExampleControls" className="carousel slide custom-carousel" data-ride="carousel">
			    <div className="carousel-inner">
			    	{carItems}
			    </div>

			    <a className="carousel-control-prev" href="#carouselExampleControls" role="button" data-slide="prev">
			        <span className="carousel-control-prev-icon" aria-hidden="true"></span>
			        <span className="sr-only">Previous</span>
			    </a>
			    <a className="carousel-control-next" href="#carouselExampleControls" role="button" data-slide="next">
			        <span className="carousel-control-next-icon" aria-hidden="true"></span>
			        <span className="sr-only">Next</span>
			    </a>
			</div>
		);
	}
}
