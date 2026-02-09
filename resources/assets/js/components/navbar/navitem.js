import React from 'react';
import Dropdown from './dropdown.js';
import { BrowserRouter as Router, Route, Link } from "react-router-dom";

export default class navitem extends React.Component {

	render() {
		
		const navItemData = this.props.data;

		if(navItemData.menu_type === "page"){
			return (
				<li className="nav-item">
	          		<Link className="nav-link" to={`/page/${navItemData.id}`} >{navItemData.menu_name}<span className="sr-only">(current)</span></Link>
	        	</li>
	        );
		}else if(navItemData.menu_type === "drop" && navItemData.dropdown.length > 0){
			return (
				<li className="nav-item dropdown">
	          		<a className="nav-link dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
		           		{navItemData.menu_name}
		          	</a>
			        <ul className="dropdown-menu" role="menu" aria-labelledby="dropdownMenu">
			            {
			            	navItemData.dropdown.map((data)=>
			            		<Dropdown key={data.id} data={data} />
			            	)
			            }
			        </ul>
	        	</li>
			);
		}else{
			return null;
		}
	}
}
