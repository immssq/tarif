import React from 'react';
import PropTypes from 'prop-types';

class SubtitleBar extends React.Component {

	constructor(props) {
		super(props);
	}

	render() {
		const title = this.props.title;
		return (
			<div className="title-line">
		      <div className="text">
		        <h4>{title}</h4>  
		      </div>
		      <div className="lines">
		        <hr className="line-1" />
		        <hr className="line-2" />
		      </div>
		    </div>
		);
	}
}

SubtitleBar.propTypes = {
	title: PropTypes.string.isRequired,
};

export default SubtitleBar;
