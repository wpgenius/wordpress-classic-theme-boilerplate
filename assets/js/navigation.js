/**
 * Opens and closes the primary menu on small screens.
 *
 * The "Menu" button is shown below 48em (assets/css/style.css); it toggles the
 * is-open class on the menu and keeps aria-expanded in step. Escape closes
 * the menu and returns focus to the button.
 */
( function () {
	const nav = document.getElementById( 'site-navigation' );
	if ( ! nav ) {
		return;
	}
	const button = nav.querySelector( '.menu-toggle' );
	if ( ! button ) {
		return;
	}

	const setOpen = ( open ) => {
		nav.classList.toggle( 'is-open', open );
		button.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
	};

	button.addEventListener( 'click', () => {
		setOpen( button.getAttribute( 'aria-expanded' ) !== 'true' );
	} );

	nav.addEventListener( 'keydown', ( event ) => {
		if ( event.key === 'Escape' && nav.classList.contains( 'is-open' ) ) {
			setOpen( false );
			button.focus();
		}
	} );
} )();
