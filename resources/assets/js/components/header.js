import React, { Component } from 'react';

export default class header extends Component {
	componentWillMount(){
		this._baseUrl = window.location.origin+"/baristand/public";
	}
    render() {
        return (
			<header> 
			  <div className="container" >
			      <div className="header-top">
			        <div className="languages">
			          <img src="/img/indo.png" id="lang-ina"/>
			          <img src="/img/uk.png" id="lang-uk" />
			        </div>
			        <div className="search-head">
			          
			        </div>
			      </div>  

			      <div className="header-bottom">
			        <img src="/img/kemen.png" id="logo-kemenperin"/>
			        <img src="/img/bisby.png" id="logo-baristand" />
			      </div>
			  </div>
			</header>
        );
    }
}



