webpackJsonp([0],{

/***/ 109:
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
Object.defineProperty(__webpack_exports__, "__esModule", { value: true });
/* harmony import */ var __WEBPACK_IMPORTED_MODULE_0_react__ = __webpack_require__(0);
/* harmony import */ var __WEBPACK_IMPORTED_MODULE_0_react___default = __webpack_require__.n(__WEBPACK_IMPORTED_MODULE_0_react__);
/* harmony import */ var __WEBPACK_IMPORTED_MODULE_1_react_router_dom__ = __webpack_require__(7);
/* harmony import */ var __WEBPACK_IMPORTED_MODULE_2__appscard_AppsCard_js__ = __webpack_require__(113);
/* harmony import */ var __WEBPACK_IMPORTED_MODULE_3__carousel_carousel_js__ = __webpack_require__(111);
/* harmony import */ var __WEBPACK_IMPORTED_MODULE_4__newscard_NewsCard_js__ = __webpack_require__(114);
/* harmony import */ var __WEBPACK_IMPORTED_MODULE_5__subtitleBar_SubtitleBar_js__ = __webpack_require__(115);
var _createClass = function () { function defineProperties(target, props) { for (var i = 0; i < props.length; i++) { var descriptor = props[i]; descriptor.enumerable = descriptor.enumerable || false; descriptor.configurable = true; if ("value" in descriptor) descriptor.writable = true; Object.defineProperty(target, descriptor.key, descriptor); } } return function (Constructor, protoProps, staticProps) { if (protoProps) defineProperties(Constructor.prototype, protoProps); if (staticProps) defineProperties(Constructor, staticProps); return Constructor; }; }();

function _classCallCheck(instance, Constructor) { if (!(instance instanceof Constructor)) { throw new TypeError("Cannot call a class as a function"); } }

function _possibleConstructorReturn(self, call) { if (!self) { throw new ReferenceError("this hasn't been initialised - super() hasn't been called"); } return call && (typeof call === "object" || typeof call === "function") ? call : self; }

function _inherits(subClass, superClass) { if (typeof superClass !== "function" && superClass !== null) { throw new TypeError("Super expression must either be null or a function, not " + typeof superClass); } subClass.prototype = Object.create(superClass && superClass.prototype, { constructor: { value: subClass, enumerable: false, writable: true, configurable: true } }); if (superClass) Object.setPrototypeOf ? Object.setPrototypeOf(subClass, superClass) : subClass.__proto__ = superClass; }









var home = function (_React$Component) {
				_inherits(home, _React$Component);

				function home() {
								_classCallCheck(this, home);

								return _possibleConstructorReturn(this, (home.__proto__ || Object.getPrototypeOf(home)).call(this));
				}

				_createClass(home, [{
								key: 'render',
								value: function render() {
												var newsTitle = "Baristand News";
												var appsTitle = "Baristand Apps";
												var youtubeTitle = "Youtube";
												var newsData = {
																id: 1,
																title: "Making Indonesia 4.0: Strategi RI Masuki Revolusi Industri Ke-4",
																desc: "Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec ut justo consectetur, fermentum sem eu, posuere dui.",
																imageUrl: "news-pic.jpg"
												};
												return __WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																'div',
																{ className: 'container' },
																__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																				'div',
																				{ className: 'row' },
																				__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																								'div',
																								{ className: 'col-md-12 col-sm-12 col-xs-12 col-lg-8' },
																								__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																												'div',
																												{ className: 'row' },
																												__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																																'div',
																																{ className: 'col-md-12' },
																																__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(__WEBPACK_IMPORTED_MODULE_3__carousel_carousel_js__["a" /* default */], null)
																												)
																								),
																								__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																												'div',
																												{ className: 'row pt-3' },
																												__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(__WEBPACK_IMPORTED_MODULE_5__subtitleBar_SubtitleBar_js__["a" /* default */], { title: newsTitle })
																								),
																								__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																												'div',
																												{ className: 'row' },
																												__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																																'div',
																																{ className: 'col-md-12' },
																																__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(__WEBPACK_IMPORTED_MODULE_4__newscard_NewsCard_js__["a" /* default */], newsData)
																												),
																												__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																																'div',
																																{ className: 'col-md-12 col-sm-12 col-xs-12 col-lg-12' },
																																__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																																				'div',
																																				{ className: 'news-others' },
																																				__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																																								__WEBPACK_IMPORTED_MODULE_1_react_router_dom__["b" /* Link */],
																																								{ to: '/news' },
																																								'Baca Berita Lainnya\xA0',
																																								__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement('i', { className: 'fas fa-angle-double-right' })
																																				)
																																)
																												)
																								)
																				),
																				__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																								'div',
																								{ className: 'col-md-12 col-sm-12 col-xs-12 col-lg-4' },
																								__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																												'div',
																												{ className: 'row pt-2' },
																												__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(__WEBPACK_IMPORTED_MODULE_5__subtitleBar_SubtitleBar_js__["a" /* default */], { title: appsTitle })
																								),
																								__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																												'div',
																												{ className: 'row' },
																												__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement('div', { className: 'col-md-12 col-sm-12 col-xs-12 col-lg-12' })
																								),
																								__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																												'div',
																												{ className: 'row pt-3' },
																												__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																																'div',
																																{ className: 'col-md-12 col-sm-12 col-xs-12 col-lg-12' },
																																__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(__WEBPACK_IMPORTED_MODULE_5__subtitleBar_SubtitleBar_js__["a" /* default */], { title: youtubeTitle })
																												)
																								),
																								__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																												'div',
																												{ className: 'row' },
																												__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																																'div',
																																{ className: 'col-md-12 col-sm-12 col-xs-12 col-lg-12' },
																																__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement('iframe', { width: '100%', height: '250', src: 'https://www.youtube.com/embed/yOS39k6nTgw', frameborder: '0', allow: 'autoplay; encrypted-media', allowfullscreen: true })
																												)
																								),
																								__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																												'div',
																												{ className: 'row pt-1' },
																												__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																																'div',
																																{ className: 'col-md-12 col-sm-12 col-xs-12 col-lg-12' },
																																__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(__WEBPACK_IMPORTED_MODULE_5__subtitleBar_SubtitleBar_js__["a" /* default */], { title: 'Facebook' })
																												)
																								),
																								__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																												'div',
																												{ className: 'row pt-1' },
																												__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																																'div',
																																{ className: 'col-md-12 col-sm-12 col-xs-12 col-lg-12' },
																																__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement('iframe', { src: 'https://www.facebook.com/plugins/page.php?href=https%3A%2F%2Fwww.facebook.com%2Fbaristandindustrisby%2F&tabs=timeline&width=340&height=500&small_header=false&adapt_container_width=true&hide_cover=false&show_facepile=true&appId',
																																				width: '340', height: '500', style: { border: 'none', overflow: 'hidden' }, scrolling: 'no', frameborder: '0', allowTransparency: 'true', allow: 'encrypted-media' })
																												)
																								),
																								__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																												'div',
																												{ className: 'row pt-1' },
																												__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																																'div',
																																{ className: 'col-md-12 col-sm-12 col-xs-12 col-lg-12' },
																																__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(__WEBPACK_IMPORTED_MODULE_5__subtitleBar_SubtitleBar_js__["a" /* default */], { title: 'Lokasi' })
																												)
																								),
																								__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																												'div',
																												{ className: 'row pt-1' },
																												__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																																'div',
																																{ className: 'col-md-12 col-sm-12 col-xs-12 col-lg-12' },
																																__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement('iframe', { src: 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2387.3237969013076!2d112.75911906618435!3d-7.306397284362777!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd7fba6bdd17477%3A0xe869fe9454ad6517!2sBalai+Riset+Dan+Standarisasi+Industri!5e0!3m2!1sid!2sid!4v1532921272508',
																																				width: '100%', height: '350', frameborder: '0', style: { border: 0 }, allowfullscreen: true })
																												)
																								),
																								__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																												'div',
																												{ className: 'row pt-1' },
																												__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																																'div',
																																{ className: 'col-md-12 col-sm-12 col-xs-12 col-lg-12' },
																																__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																																				'div',
																																				{ className: 'tab-box' },
																																				__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																																								'div',
																																								{ className: 'menus' },
																																								__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																																												'div',
																																												{ className: 'menu-1', id: 'menu-1' },
																																												__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																																																'div',
																																																{ className: 'label label-active' },
																																																'Sering dikunjungi'
																																												)
																																								),
																																								__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																																												'div',
																																												{ className: 'menu-2', id: 'menu-2' },
																																												__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																																																'div',
																																																{ className: 'label ' },
																																																'Terbaru'
																																												)
																																								)
																																				),
																																				__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																																								'div',
																																								{ className: 'contents' },
																																								__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																																												'div',
																																												{ className: 'content-1' },
																																												__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																																																'a',
																																																{ href: '#', style: { textDecoration: 'none', color: 'inherit' } },
																																																__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																																																				'div',
																																																				{ className: 'content-li' },
																																																				__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																																																								'div',
																																																								{ className: 'number-cont' },
																																																								__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																																																												'div',
																																																												{ className: 'number-circle' },
																																																												'1'
																																																								)
																																																				),
																																																				__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																																																								'div',
																																																								{ className: 'title-cont' },
																																																								__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																																																												'p',
																																																												null,
																																																												'Keterangan mengenai aplikasi tersebut apa yang bisa kanlukan'
																																																								)
																																																				)
																																																)
																																												),
																																												__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																																																'a',
																																																{ href: '#', style: { textDecoration: 'none', color: 'inherit' } },
																																																__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																																																				'div',
																																																				{ className: 'content-li' },
																																																				__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																																																								'div',
																																																								{ className: 'number-cont' },
																																																								__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																																																												'div',
																																																												{ className: 'number-circle' },
																																																												'2'
																																																								)
																																																				),
																																																				__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																																																								'div',
																																																								{ className: 'title-cont' },
																																																								__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																																																												'p',
																																																												null,
																																																												'Keterangan mengenai aplikasi tersebut apa yang bisa dilakukan'
																																																								)
																																																				)
																																																)
																																												),
																																												__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																																																'a',
																																																{ href: '#', style: { textDecoration: 'none', color: 'inherit' } },
																																																__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																																																				'div',
																																																				{ className: 'content-li' },
																																																				__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																																																								'div',
																																																								{ className: 'number-cont' },
																																																								__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																																																												'div',
																																																												{ className: 'number-circle' },
																																																												'3'
																																																								)
																																																				),
																																																				__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																																																								'div',
																																																								{ className: 'title-cont' },
																																																								__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																																																												'p',
																																																												null,
																																																												'Keterangan mengenai aplikasi tersebut apa yang bisa dilakukan'
																																																								)
																																																				)
																																																)
																																												),
																																												__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																																																'a',
																																																{ href: '#', style: { textDecoration: 'none', color: 'inherit' } },
																																																__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																																																				'div',
																																																				{ className: 'content-li' },
																																																				__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																																																								'div',
																																																								{ className: 'number-cont' },
																																																								__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																																																												'div',
																																																												{ className: 'number-circle' },
																																																												'4'
																																																								)
																																																				),
																																																				__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																																																								'div',
																																																								{ className: 'title-cont' },
																																																								__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																																																												'p',
																																																												null,
																																																												'Keterangan mengenai aplikasi tersebut apa yang bisa dilakukan'
																																																								)
																																																				)
																																																)
																																												),
																																												__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																																																'a',
																																																{ href: '#', style: { textDecoration: 'none', color: 'inherit' } },
																																																__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																																																				'div',
																																																				{ className: 'content-li' },
																																																				__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																																																								'div',
																																																								{ className: 'number-cont' },
																																																								__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																																																												'div',
																																																												{ className: 'number-circle' },
																																																												'5'
																																																								)
																																																				),
																																																				__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																																																								'div',
																																																								{ className: 'title-cont' },
																																																								__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																																																												'p',
																																																												null,
																																																												'Keterangan mengenai aplikasi tersebut apa yang bisa dilakukan'
																																																								)
																																																				)
																																																)
																																												)
																																								),
																																								__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																																												'div',
																																												{ className: 'content-2', style: { display: 'none' } },
																																												__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																																																'a',
																																																{ href: '#', style: { textDecoration: 'none', color: 'inherit' } },
																																																__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																																																				'div',
																																																				{ className: 'content-li' },
																																																				__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																																																								'div',
																																																								{ className: 'number-cont' },
																																																								__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																																																												'div',
																																																												{ className: 'number-circle' },
																																																												'1'
																																																								)
																																																				),
																																																				__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																																																								'div',
																																																								{ className: 'title-cont' },
																																																								__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																																																												'p',
																																																												null,
																																																												'Keterangan mengenai aplikasi tersebut apa yang bisa dilwakukan'
																																																								)
																																																				)
																																																)
																																												),
																																												__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																																																'a',
																																																{ href: '#', style: { textDecoration: 'none', color: 'inherit' } },
																																																__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																																																				'div',
																																																				{ className: 'content-li' },
																																																				__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																																																								'div',
																																																								{ className: 'number-cont' },
																																																								__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																																																												'div',
																																																												{ className: 'number-circle' },
																																																												'2'
																																																								)
																																																				),
																																																				__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																																																								'div',
																																																								{ className: 'title-cont' },
																																																								__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																																																												'p',
																																																												null,
																																																												'Keterangan mengenai aplikasi tersebut apa yang bisa dilakukan'
																																																								)
																																																				)
																																																)
																																												),
																																												__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																																																'a',
																																																{ href: '#', style: { textDecoration: 'none', color: 'inherit' } },
																																																__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																																																				'div',
																																																				{ className: 'content-li' },
																																																				__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																																																								'div',
																																																								{ className: 'number-cont' },
																																																								__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																																																												'div',
																																																												{ className: 'number-circle' },
																																																												'3'
																																																								)
																																																				),
																																																				__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																																																								'div',
																																																								{ className: 'title-cont' },
																																																								__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																																																												'p',
																																																												null,
																																																												'Keterangan mengenai aplikasi tersebut apa yang bisa dilakukan'
																																																								)
																																																				)
																																																)
																																												),
																																												__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																																																'a',
																																																{ href: '#', style: { textDecoration: 'none', color: 'inherit' } },
																																																__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																																																				'div',
																																																				{ className: 'content-li' },
																																																				__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																																																								'div',
																																																								{ className: 'number-cont' },
																																																								__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																																																												'div',
																																																												{ className: 'number-circle' },
																																																												'4'
																																																								)
																																																				),
																																																				__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																																																								'div',
																																																								{ className: 'title-cont' },
																																																								__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																																																												'p',
																																																												null,
																																																												'Keterangan mengenai aplikasi tersebut apa yang bisa dilakukan'
																																																								)
																																																				)
																																																)
																																												),
																																												__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																																																'a',
																																																{ href: '#', style: { textDecoration: 'none', color: 'inherit' } },
																																																__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																																																				'div',
																																																				{ className: 'content-li' },
																																																				__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																																																								'div',
																																																								{ className: 'number-cont' },
																																																								__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																																																												'div',
																																																												{ className: 'number-circle' },
																																																												'5'
																																																								)
																																																				),
																																																				__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																																																								'div',
																																																								{ className: 'title-cont' },
																																																								__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
																																																												'p',
																																																												null,
																																																												'Keterangan mengenai aplikasi tersebut apa yang bisa dilakukan'
																																																								)
																																																				)
																																																)
																																												)
																																								)
																																				)
																																)
																												)
																								)
																				)
																)
												);
								}
				}]);

				return home;
}(__WEBPACK_IMPORTED_MODULE_0_react___default.a.Component);

/* harmony default export */ __webpack_exports__["default"] = (home);

/***/ }),

/***/ 111:
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
/* harmony import */ var __WEBPACK_IMPORTED_MODULE_0_react__ = __webpack_require__(0);
/* harmony import */ var __WEBPACK_IMPORTED_MODULE_0_react___default = __webpack_require__.n(__WEBPACK_IMPORTED_MODULE_0_react__);
/* harmony import */ var __WEBPACK_IMPORTED_MODULE_1__carouselItem_js__ = __webpack_require__(112);
var _createClass = function () { function defineProperties(target, props) { for (var i = 0; i < props.length; i++) { var descriptor = props[i]; descriptor.enumerable = descriptor.enumerable || false; descriptor.configurable = true; if ("value" in descriptor) descriptor.writable = true; Object.defineProperty(target, descriptor.key, descriptor); } } return function (Constructor, protoProps, staticProps) { if (protoProps) defineProperties(Constructor.prototype, protoProps); if (staticProps) defineProperties(Constructor, staticProps); return Constructor; }; }();

function _classCallCheck(instance, Constructor) { if (!(instance instanceof Constructor)) { throw new TypeError("Cannot call a class as a function"); } }

function _possibleConstructorReturn(self, call) { if (!self) { throw new ReferenceError("this hasn't been initialised - super() hasn't been called"); } return call && (typeof call === "object" || typeof call === "function") ? call : self; }

function _inherits(subClass, superClass) { if (typeof superClass !== "function" && superClass !== null) { throw new TypeError("Super expression must either be null or a function, not " + typeof superClass); } subClass.prototype = Object.create(superClass && superClass.prototype, { constructor: { value: subClass, enumerable: false, writable: true, configurable: true } }); if (superClass) Object.setPrototypeOf ? Object.setPrototypeOf(subClass, superClass) : subClass.__proto__ = superClass; }




var carousel = function (_React$Component) {
	_inherits(carousel, _React$Component);

	function carousel(props) {
		_classCallCheck(this, carousel);

		var _this = _possibleConstructorReturn(this, (carousel.__proto__ || Object.getPrototypeOf(carousel)).call(this, props));

		_this.state = {
			carouselItems: [{
				id: 1,
				title: "Making Indonesia asdasdas: Strategi RI ss Revolusi Industri Ke-4",
				subTitle: "Langkah langkah baik dari prisedien demi bblablaba",
				imageUrl: "blog1.jpg",
				imageAlt: "Indonesia 4.0"
			}, {
				id: 2,
				title: "Making Indonesia 4.0: Strategi RI ss Revolusi Industri Ke-4",
				subTitle: "Langkah langkah asdasdas dari prisedien demi bblablaba",
				imageUrl: "blog1.jpg",
				imageAlt: "Indonesia 4.0"
			}, {
				id: 3,
				title: "Making Indonesia 4.0: Strategi RI ss Revolusi Industri Ke-4",
				subTitle: "Langkah langkah baik dari prisedien demi bblablaba",
				imageUrl: "blog1.jpg",
				imageAlt: "Indonesia 4.0"
			}]
		};

		return _this;
	}

	_createClass(carousel, [{
		key: 'componentWillMount',
		value: function componentWillMount() {}
	}, {
		key: 'render',
		value: function render() {
			var carItems = this.state.carouselItems.map(function (item, i) {
				return __WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(__WEBPACK_IMPORTED_MODULE_1__carouselItem_js__["a" /* default */], { key: i, item: item, index: i });
			});
			return __WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
				'div',
				{ id: 'carouselExampleControls', className: 'carousel slide custom-carousel', 'data-ride': 'carousel' },
				__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
					'div',
					{ className: 'carousel-inner' },
					carItems
				),
				__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
					'a',
					{ className: 'carousel-control-prev', href: '#carouselExampleControls', role: 'button', 'data-slide': 'prev' },
					__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement('span', { className: 'carousel-control-prev-icon', 'aria-hidden': 'true' }),
					__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
						'span',
						{ className: 'sr-only' },
						'Previous'
					)
				),
				__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
					'a',
					{ className: 'carousel-control-next', href: '#carouselExampleControls', role: 'button', 'data-slide': 'next' },
					__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement('span', { className: 'carousel-control-next-icon', 'aria-hidden': 'true' }),
					__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
						'span',
						{ className: 'sr-only' },
						'Next'
					)
				)
			);
		}
	}]);

	return carousel;
}(__WEBPACK_IMPORTED_MODULE_0_react___default.a.Component);

/* harmony default export */ __webpack_exports__["a"] = (carousel);

/***/ }),

/***/ 112:
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
/* harmony import */ var __WEBPACK_IMPORTED_MODULE_0_react__ = __webpack_require__(0);
/* harmony import */ var __WEBPACK_IMPORTED_MODULE_0_react___default = __webpack_require__.n(__WEBPACK_IMPORTED_MODULE_0_react__);
var _createClass = function () { function defineProperties(target, props) { for (var i = 0; i < props.length; i++) { var descriptor = props[i]; descriptor.enumerable = descriptor.enumerable || false; descriptor.configurable = true; if ("value" in descriptor) descriptor.writable = true; Object.defineProperty(target, descriptor.key, descriptor); } } return function (Constructor, protoProps, staticProps) { if (protoProps) defineProperties(Constructor.prototype, protoProps); if (staticProps) defineProperties(Constructor, staticProps); return Constructor; }; }();

function _classCallCheck(instance, Constructor) { if (!(instance instanceof Constructor)) { throw new TypeError("Cannot call a class as a function"); } }

function _possibleConstructorReturn(self, call) { if (!self) { throw new ReferenceError("this hasn't been initialised - super() hasn't been called"); } return call && (typeof call === "object" || typeof call === "function") ? call : self; }

function _inherits(subClass, superClass) { if (typeof superClass !== "function" && superClass !== null) { throw new TypeError("Super expression must either be null or a function, not " + typeof superClass); } subClass.prototype = Object.create(superClass && superClass.prototype, { constructor: { value: subClass, enumerable: false, writable: true, configurable: true } }); if (superClass) Object.setPrototypeOf ? Object.setPrototypeOf(subClass, superClass) : subClass.__proto__ = superClass; }



var carouselItem = function (_React$Component) {
	_inherits(carouselItem, _React$Component);

	function carouselItem(props) {
		_classCallCheck(this, carouselItem);

		return _possibleConstructorReturn(this, (carouselItem.__proto__ || Object.getPrototypeOf(carouselItem)).call(this, props));
	}

	_createClass(carouselItem, [{
		key: "render",
		value: function render() {
			var _props = this.props,
			    index = _props.index,
			    item = _props.item;

			var classes = index == 1 ? "carousel-item active" : "carousel-item";
			return __WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
				"div",
				{ className: classes },
				__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement("img", { className: "d-block w-100", src: window.location.origin + "/img/" + item.imageUrl, alt: item.imageAlt }),
				__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
					"div",
					{ className: "carousel-caption" },
					__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
						"h5",
						null,
						item.title
					),
					__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
						"p",
						null,
						item.subTitle
					)
				)
			);
		}
	}]);

	return carouselItem;
}(__WEBPACK_IMPORTED_MODULE_0_react___default.a.Component);

/* harmony default export */ __webpack_exports__["a"] = (carouselItem);

/***/ }),

/***/ 113:
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
/* harmony import */ var __WEBPACK_IMPORTED_MODULE_0_react__ = __webpack_require__(0);
/* harmony import */ var __WEBPACK_IMPORTED_MODULE_0_react___default = __webpack_require__.n(__WEBPACK_IMPORTED_MODULE_0_react__);
/* harmony import */ var __WEBPACK_IMPORTED_MODULE_1_prop_types__ = __webpack_require__(1);
/* harmony import */ var __WEBPACK_IMPORTED_MODULE_1_prop_types___default = __webpack_require__.n(__WEBPACK_IMPORTED_MODULE_1_prop_types__);
/* harmony import */ var __WEBPACK_IMPORTED_MODULE_2_react_router_dom__ = __webpack_require__(7);
var _createClass = function () { function defineProperties(target, props) { for (var i = 0; i < props.length; i++) { var descriptor = props[i]; descriptor.enumerable = descriptor.enumerable || false; descriptor.configurable = true; if ("value" in descriptor) descriptor.writable = true; Object.defineProperty(target, descriptor.key, descriptor); } } return function (Constructor, protoProps, staticProps) { if (protoProps) defineProperties(Constructor.prototype, protoProps); if (staticProps) defineProperties(Constructor, staticProps); return Constructor; }; }();

function _classCallCheck(instance, Constructor) { if (!(instance instanceof Constructor)) { throw new TypeError("Cannot call a class as a function"); } }

function _possibleConstructorReturn(self, call) { if (!self) { throw new ReferenceError("this hasn't been initialised - super() hasn't been called"); } return call && (typeof call === "object" || typeof call === "function") ? call : self; }

function _inherits(subClass, superClass) { if (typeof superClass !== "function" && superClass !== null) { throw new TypeError("Super expression must either be null or a function, not " + typeof superClass); } subClass.prototype = Object.create(superClass && superClass.prototype, { constructor: { value: subClass, enumerable: false, writable: true, configurable: true } }); if (superClass) Object.setPrototypeOf ? Object.setPrototypeOf(subClass, superClass) : subClass.__proto__ = superClass; }





var AppsCard = function (_React$Component) {
	_inherits(AppsCard, _React$Component);

	function AppsCard(props) {
		_classCallCheck(this, AppsCard);

		return _possibleConstructorReturn(this, (AppsCard.__proto__ || Object.getPrototypeOf(AppsCard)).call(this, props));
	}

	_createClass(AppsCard, [{
		key: 'render',
		value: function render() {
			var _props = this.props,
			    id = _props.id,
			    name = _props.name,
			    desc = _props.desc,
			    image = _props.image,
			    url = _props.url;

			return __WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
				'a',
				{ href: url, style: { textDecoration: 'none', color: 'inherit' }, target: '_blank' },
				__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
					'div',
					{ className: 'appcard-box', style: { marginTop: 0 } },
					__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
						'div',
						{ className: 'appcard-img' },
						__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement('img', { src: 'img/' + image })
					),
					__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
						'div',
						{ className: 'appcard-content' },
						__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
							'h6',
							null,
							name
						),
						__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
							'p',
							null,
							desc
						)
					)
				)
			);
		}
	}]);

	return AppsCard;
}(__WEBPACK_IMPORTED_MODULE_0_react___default.a.Component);

/* unused harmony default export */ var _unused_webpack_default_export = (AppsCard);


AppsCard.propTypes = {
	name: __WEBPACK_IMPORTED_MODULE_1_prop_types___default.a.string.isRequired,
	desc: __WEBPACK_IMPORTED_MODULE_1_prop_types___default.a.string.isRequired,
	image: __WEBPACK_IMPORTED_MODULE_1_prop_types___default.a.string.isRequired,
	url: __WEBPACK_IMPORTED_MODULE_1_prop_types___default.a.string.isRequired
};

/***/ }),

/***/ 114:
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
/* harmony import */ var __WEBPACK_IMPORTED_MODULE_0_react__ = __webpack_require__(0);
/* harmony import */ var __WEBPACK_IMPORTED_MODULE_0_react___default = __webpack_require__.n(__WEBPACK_IMPORTED_MODULE_0_react__);
/* harmony import */ var __WEBPACK_IMPORTED_MODULE_1_react_router_dom__ = __webpack_require__(7);
/* harmony import */ var __WEBPACK_IMPORTED_MODULE_2_prop_types__ = __webpack_require__(1);
/* harmony import */ var __WEBPACK_IMPORTED_MODULE_2_prop_types___default = __webpack_require__.n(__WEBPACK_IMPORTED_MODULE_2_prop_types__);
var _createClass = function () { function defineProperties(target, props) { for (var i = 0; i < props.length; i++) { var descriptor = props[i]; descriptor.enumerable = descriptor.enumerable || false; descriptor.configurable = true; if ("value" in descriptor) descriptor.writable = true; Object.defineProperty(target, descriptor.key, descriptor); } } return function (Constructor, protoProps, staticProps) { if (protoProps) defineProperties(Constructor.prototype, protoProps); if (staticProps) defineProperties(Constructor, staticProps); return Constructor; }; }();

function _classCallCheck(instance, Constructor) { if (!(instance instanceof Constructor)) { throw new TypeError("Cannot call a class as a function"); } }

function _possibleConstructorReturn(self, call) { if (!self) { throw new ReferenceError("this hasn't been initialised - super() hasn't been called"); } return call && (typeof call === "object" || typeof call === "function") ? call : self; }

function _inherits(subClass, superClass) { if (typeof superClass !== "function" && superClass !== null) { throw new TypeError("Super expression must either be null or a function, not " + typeof superClass); } subClass.prototype = Object.create(superClass && superClass.prototype, { constructor: { value: subClass, enumerable: false, writable: true, configurable: true } }); if (superClass) Object.setPrototypeOf ? Object.setPrototypeOf(subClass, superClass) : subClass.__proto__ = superClass; }





var NewsCard = function (_React$Component) {
  _inherits(NewsCard, _React$Component);

  function NewsCard(props) {
    _classCallCheck(this, NewsCard);

    return _possibleConstructorReturn(this, (NewsCard.__proto__ || Object.getPrototypeOf(NewsCard)).call(this, props));
  }

  _createClass(NewsCard, [{
    key: 'render',
    value: function render() {
      var _props = this.props,
          id = _props.id,
          title = _props.title,
          desc = _props.desc,
          imageUrl = _props.imageUrl;

      return __WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
        'div',
        { className: 'newscard-box' },
        __WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
          'div',
          { className: 'newscard-img' },
          __WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
            __WEBPACK_IMPORTED_MODULE_1_react_router_dom__["b" /* Link */],
            { to: 'news/' + id },
            __WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement('img', { src: 'img/' + imageUrl })
          )
        ),
        __WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
          'div',
          { className: 'newscard-content' },
          __WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
            __WEBPACK_IMPORTED_MODULE_1_react_router_dom__["b" /* Link */],
            { to: 'news/' + id },
            __WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
              'h5',
              { className: 'newscard-title' },
              title
            )
          ),
          __WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
            'p',
            { className: 'newscard-desc' },
            desc,
            __WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
              __WEBPACK_IMPORTED_MODULE_1_react_router_dom__["b" /* Link */],
              { to: 'news/' + id },
              __WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement('i', { className: 'fas fa-angle-double-right' })
            )
          )
        )
      );
    }
  }]);

  return NewsCard;
}(__WEBPACK_IMPORTED_MODULE_0_react___default.a.Component);

/* harmony default export */ __webpack_exports__["a"] = (NewsCard);


NewsCard.propTypes = {
  title: __WEBPACK_IMPORTED_MODULE_2_prop_types___default.a.string.isRequired,
  desc: __WEBPACK_IMPORTED_MODULE_2_prop_types___default.a.string.isRequired,
  imageUrl: __WEBPACK_IMPORTED_MODULE_2_prop_types___default.a.string.isRequired
};

/***/ }),

/***/ 115:
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
/* harmony import */ var __WEBPACK_IMPORTED_MODULE_0_react__ = __webpack_require__(0);
/* harmony import */ var __WEBPACK_IMPORTED_MODULE_0_react___default = __webpack_require__.n(__WEBPACK_IMPORTED_MODULE_0_react__);
/* harmony import */ var __WEBPACK_IMPORTED_MODULE_1_prop_types__ = __webpack_require__(1);
/* harmony import */ var __WEBPACK_IMPORTED_MODULE_1_prop_types___default = __webpack_require__.n(__WEBPACK_IMPORTED_MODULE_1_prop_types__);
var _createClass = function () { function defineProperties(target, props) { for (var i = 0; i < props.length; i++) { var descriptor = props[i]; descriptor.enumerable = descriptor.enumerable || false; descriptor.configurable = true; if ("value" in descriptor) descriptor.writable = true; Object.defineProperty(target, descriptor.key, descriptor); } } return function (Constructor, protoProps, staticProps) { if (protoProps) defineProperties(Constructor.prototype, protoProps); if (staticProps) defineProperties(Constructor, staticProps); return Constructor; }; }();

function _classCallCheck(instance, Constructor) { if (!(instance instanceof Constructor)) { throw new TypeError("Cannot call a class as a function"); } }

function _possibleConstructorReturn(self, call) { if (!self) { throw new ReferenceError("this hasn't been initialised - super() hasn't been called"); } return call && (typeof call === "object" || typeof call === "function") ? call : self; }

function _inherits(subClass, superClass) { if (typeof superClass !== "function" && superClass !== null) { throw new TypeError("Super expression must either be null or a function, not " + typeof superClass); } subClass.prototype = Object.create(superClass && superClass.prototype, { constructor: { value: subClass, enumerable: false, writable: true, configurable: true } }); if (superClass) Object.setPrototypeOf ? Object.setPrototypeOf(subClass, superClass) : subClass.__proto__ = superClass; }




var SubtitleBar = function (_React$Component) {
	_inherits(SubtitleBar, _React$Component);

	function SubtitleBar(props) {
		_classCallCheck(this, SubtitleBar);

		return _possibleConstructorReturn(this, (SubtitleBar.__proto__ || Object.getPrototypeOf(SubtitleBar)).call(this, props));
	}

	_createClass(SubtitleBar, [{
		key: 'render',
		value: function render() {
			var title = this.props.title;
			return __WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
				'div',
				{ className: 'title-line' },
				__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
					'div',
					{ className: 'text' },
					__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
						'h4',
						null,
						title
					)
				),
				__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement(
					'div',
					{ className: 'lines' },
					__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement('hr', { className: 'line-1' }),
					__WEBPACK_IMPORTED_MODULE_0_react___default.a.createElement('hr', { className: 'line-2' })
				)
			);
		}
	}]);

	return SubtitleBar;
}(__WEBPACK_IMPORTED_MODULE_0_react___default.a.Component);

SubtitleBar.propTypes = {
	title: __WEBPACK_IMPORTED_MODULE_1_prop_types___default.a.string.isRequired
};

/* harmony default export */ __webpack_exports__["a"] = (SubtitleBar);

/***/ })

});