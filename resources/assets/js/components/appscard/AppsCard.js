import React from 'react';
import PropTypes from 'prop-types';
import { Link } from 'react-router-dom';

export default class AppsCard extends React.Component {

	constructor(props) {
		super(props);
	}

	render() {
		const {id, name, desc, image, url} = this.props;
		return (
			<a href={url} style={{textDecoration:'none',color:'inherit'}} target="_blank" >
			  <div className="appcard-box" style={{marginTop:0}}>
			    <div className="appcard-img">
			      <img src={`img/${image}`} />
			    </div>
			    <div className="appcard-content">
			      <h6>{name}</h6>
			      <p>{desc}</p>
			    </div>
			  </div>
			</a>
		);
	}
}

AppsCard.propTypes = {
		name: PropTypes.string.isRequired,
		desc: PropTypes.string.isRequired,
		image: PropTypes.string.isRequired,
		url: PropTypes.string.isRequired
};
