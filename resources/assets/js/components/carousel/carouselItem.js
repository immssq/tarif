import React from 'react';

export default class carouselItem extends React.Component {
	constructor(props){
		super(props);
	}
	render() {
		const {index,item} = this.props;
		const classes = (index == 1) ? "carousel-item active" : "carousel-item";
		return (
			<div className={classes}>
				<img className="d-block w-100" src={`${window.location.origin}/img/${item.imageUrl}`} alt={item.imageAlt} />
	            <div className="carousel-caption">
	                <h5>{item.title}</h5>
	                <p>{item.subTitle}</p>
	            </div>
            </div>
			
		);
	}
}
