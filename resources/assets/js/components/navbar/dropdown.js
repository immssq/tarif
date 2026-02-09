import React from 'react';
import { BrowserRouter as Router, Route, Link } from "react-router-dom";
import Dropdown from './dropdown.js';
export default class dropdown extends React.Component {

	/*constructor(props) {
		super(props);
	} */

	render() {
		const dropdown = this.props.data;
		if(dropdown.menu_type === "page"){
			return (
				<li className="dropdown-item"><Link to={`/page/${dropdown.id}`} >{dropdown.menu_name}</Link></li>
			);	
		}else if(dropdown.menu_type === "drop"){
			return (
				<li className="dropdown-submenu">
					<a  className="dropdown-item" tabindex="-1" href="#">{dropdown.menu_name}</a>
					<ul className="dropdown-menu">
						{
			            	dropdown.dropdown.map((data)=>
			            		<Dropdown key={data.id} data={data} />
			            	)
			            }
					</ul>
				</li>
			);
		}
		
	}
}
