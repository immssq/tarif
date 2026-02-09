import React, { Component } from 'react';
import ReactDOM from 'react-dom';
import { BrowserRouter as Router, Route, Link } from "react-router-dom";
import Loadable from 'react-loadable';
import ReactLoading from 'react-loading';


import Header from './header.js';
import Navbar from './navbar/navbar.js';

const Home = Loadable.Map({
  loader: {
    Home: () => import('./home.js'),
  },
  render(loaded, props) {
    let Home = loaded.Home.default;
    return <Home />;
  },
  loading () {
    return <ReactLoading type="spin" color="#A5CD37" height={'50px'} width={'50px'} className="loader" /> ;
  }
});

const Page = Loadable.Map({
  loader: {
    Page: () => import('./body.js')
  },
  render(loaded, props) {
    let Page = loaded.Page.default;
    return <Page {...props} />;
  },
  loading () {
    return <ReactLoading type="spin" color="#A5CD37" height={'50px'} width={'50px'} className="loader" /> ;
  }
});


export default class Main extends Component {

    constructor() {
        super();
        this._apibaseUrl = window.location.origin+"api";
        this.state = {
            navbar:[]
        }
    }

    componentWillMount() {
        //fetch data navbar
        fetch('http://127.0.0.1:8000/api')
        .then(response => {
            return response.json();
        })
        .then(data => {
            //Fetched product is stored in the state
            console.log(data);
            this.setState({
                navbar : data
            });
        }).catch(error => {
            console.log(error);
        });
      
    }

    render() {

        const News = () => (
          <div>
            <h2>News</h2>
          </div>
        );
        const NewsList = () => (
          <div>
            <h2>NewsList Page</h2>
          </div>
        );

        return (
            <React.Fragment>
                <Header />
                <Router>
                    <div>
                        <Navbar data={this.state.navbar} />
                        <Route exact={true} path="/" component={Home} />
                        <Route path="/page/:id" component={Page} />
                        <Route path="/news/:id" component={NewsList} />
                    </div>
                </Router>
            </React.Fragment>
        );
    }
}

if (document.getElementById('root')) {
    ReactDOM.render(<Main />, document.getElementById('root'));
}
