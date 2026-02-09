import React from 'react';
import { Link } from 'react-router-dom';
import PropTypes from 'prop-types';
export default class NewsCard extends React.Component {

	constructor(props) {
		super(props);
	}

	render() {
		const {id,title,desc,imageUrl} = this.props;
		return (
			<div className="newscard-box"> 
              <div className="newscard-img"> 
                 <Link to={`news/${id}`}><img src={`img/${imageUrl}`} /></Link>   
              </div> 
              <div className="newscard-content"> 
                <Link to={`news/${id}`}><h5 className="newscard-title">
                	{title}
                </h5></Link>
                <p className="newscard-desc">
                	{desc}
                	<Link to={`news/${id}`}><i className="fas fa-angle-double-right"></i></Link>
                </p>
              </div>
            </div>
		);
	}
}

NewsCard.propTypes = {
	title: PropTypes.string.isRequired,
	desc: PropTypes.string.isRequired,
	imageUrl: PropTypes.string.isRequired
};
