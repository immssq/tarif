import React, { Component } from 'react';
import Carousel from './carousel/carousel.js';
export default class body extends Component {
	constructor(){
		super();
		this.state ={
			id:null
		};
		this.makeRequest = this.makeRequest.bind(this);
	}
	componentDidMount() {
	    this.makeRequest();
  	}

  	makeRequest(){
  		const { id } = this.props.match.params;
	    console.log("console",id);
	    console.log("current state",id);
	    fetch(`http://127.0.0.1:8000/api/page/${id}`)
	    .then(response => {
            return response.json();
        })
      	.then((data) => {
        	this.setState(() => ({ id:data.id }));
      	})
  	}
	componentDidUpdate(prevProps) {
		if(this.props.match.params.id != prevProps.match.params.id) // Check if it's a new user, you can also use some unique property, like the ID  (this.props.user.id !== prevProps.user.id)
	    {
	           this.makeRequest();
	    }
  	}

    render() {

    	const { id } = this.state;
        return (
        	<div style={{fontSize:30}}>
        		{id}
        		<Carousel />
        		
        	</div>
        );
    }
}



