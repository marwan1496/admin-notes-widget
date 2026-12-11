( function () {
	document.addEventListener( 'click', function ( event ) {
		var link = event.target.closest ? event.target.closest( 'a.adnotes-delete' ) : null;
		if ( link && ! window.confirm( link.getAttribute( 'data-confirm' ) ) ) {
			event.preventDefault();
		}
	} );
}() );
