( function () {
	'use strict';

	function setMode( mode ) {
		var root = document.documentElement;
		var isLight = 'light' === mode;

		root.classList.toggle( 'is-light-mode', isLight );
		root.classList.toggle( 'is-dark-mode', ! isLight );
		root.setAttribute( 'data-blogit-mode', mode );

		try {
			window.localStorage.setItem( 'blogit-color-mode', mode );
		} catch ( error ) {}

		document.querySelectorAll( '.blogit-theme-toggle__button' ).forEach( function ( button ) {
			button.setAttribute( 'aria-pressed', isLight ? 'true' : 'false' );
			button.setAttribute( 'aria-label', isLight ? 'Switch to dark mode' : 'Switch to light mode' );
		} );
	}

	function getInitialMode() {
		try {
			var stored = window.localStorage.getItem( 'blogit-color-mode' );
			if ( 'light' === stored || 'dark' === stored ) {
				return stored;
			}
		} catch ( error ) {}

		return 'dark';
	}

	function initThemeToggle() {
		setMode( getInitialMode() );

		document.querySelectorAll( '.blogit-theme-toggle__button' ).forEach( function ( button ) {
			button.addEventListener( 'click', function () {
				var nextMode = document.documentElement.classList.contains( 'is-light-mode' ) ? 'dark' : 'light';
				setMode( nextMode );
			} );
		} );
	}

	function initReadingProgress() {
		var progressBar = document.getElementById( 'reading-progress' );
		if ( ! progressBar ) { return; }

		window.addEventListener( 'scroll', function () {
			var scrollTop = window.scrollY || document.documentElement.scrollTop;
			var docHeight = document.documentElement.scrollHeight - document.documentElement.clientHeight;
			var progress = docHeight > 0 ? ( scrollTop / docHeight ) * 100 : 0;
			progressBar.style.width = progress + '%';
		}, { passive: true } );
	}

	function init() { initThemeToggle(); initReadingProgress(); }

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}
} )();
