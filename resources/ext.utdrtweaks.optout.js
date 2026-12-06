// Matomo requires its tracking queue to be named `_paq`.
/* eslint-disable no-underscore-dangle */
const matomoQueue = window._paq || [];
window._paq = matomoQueue;
/* eslint-enable no-underscore-dangle */
let matomoLoaded = false;
const form = document.getElementById( 'mw-content-text' ).querySelector( 'form' );
let messageBox = document.createElement( 'div' );
form.prepend( messageBox );
const checkbox = document.getElementById( 'wpOptout' );
form.addEventListener( 'submit', ( event ) => {
	event.preventDefault();
	if ( !matomoLoaded ) {
		checkbox.checked = false;
		messageBox.remove();
		messageBox = mw.util.messageBox( mw.msg( 'utdr-optout-error' ), 'error' );
		form.prepend( messageBox );
		return;
	}
	if ( checkbox.checked ) {
		matomoQueue.push( [ 'optUserOut' ] );
	} else {
		matomoQueue.push( [ 'forgetUserOptOut' ] );
	}
	messageBox.remove();
	messageBox = mw.util.messageBox( mw.msg( 'utdr-optout-success' ), 'success' );
	form.prepend( messageBox );
} );
matomoQueue.push( [ function () {
	matomoLoaded = true;
	if ( this.isUserOptedOut() ) {
		checkbox.checked = true;
	}
} ] );
