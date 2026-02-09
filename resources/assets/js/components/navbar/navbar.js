import React from 'react';
import Navlist from './navlist.js';

export default class Navbar extends React.Component {

	render() {
		return (
			<nav className="navbar navbar-expand-lg navbar-dark custom-navbar ">
			  <div className="container">
			    <button className="navbar-toggler custom-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
			      <span className="navbar-toggler-icon" ></span>
			    </button>
			    <div className="collapse navbar-collapse" id="navbarSupportedContent">
			      <Navlist data={this.props.data} />
			    </div>
			  </div>
			</nav>

		);
	}
}
