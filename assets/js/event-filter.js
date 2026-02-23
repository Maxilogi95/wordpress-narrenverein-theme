/**
 * Narrenverein — event-filter.js
 * Auto-submit event archive filter on select change.
 * Loaded only on events archive.
 */

( function () {
    'use strict';

    var yearSelect = document.getElementById( 'nv-filter-year' );
    var typeSelect = document.getElementById( 'nv-filter-type' );

    function autoSubmit() {
        var form = this.closest( 'form' );
        if ( form ) {
            form.submit();
        }
    }

    if ( yearSelect ) {
        yearSelect.addEventListener( 'change', autoSubmit );
    }
    if ( typeSelect ) {
        typeSelect.addEventListener( 'change', autoSubmit );
    }
}() );
