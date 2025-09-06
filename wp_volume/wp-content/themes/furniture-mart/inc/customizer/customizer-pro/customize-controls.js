( function( api ) {

	// Extends our custom "furniture-mart" section.
	api.sectionConstructor['furniture-mart'] = api.Section.extend( {

		// No events for this type of section.
		attachEvents: function () {},

		// Always make the section active.
		isContextuallyActive: function () {
			return true;
		}
	} );

} )( wp.customize );