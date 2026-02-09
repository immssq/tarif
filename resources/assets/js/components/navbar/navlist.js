import React from 'react';
import Navitem from './navitem.js';
import { BrowserRouter as Router, Route, Link } from "react-router-dom";

export default class navlist extends React.Component {
	render() {
		const navItems = this.props.data.map((item) =>
			<Navitem key={item.id} data={item} />
		);

		return (
			<ul className="navbar-nav mr-auto">
				<li className="nav-item">
	          		<Link className="nav-link" to="/" >Beranda<span className="sr-only">(current)</span></Link>
	        	</li>
				{navItems}
		    </ul> 
		);
	}
}
