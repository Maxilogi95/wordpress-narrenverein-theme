/**
 * Narrenverein — contact-form.js
 * - Disables submit button until all required fields are valid.
 * - Shows inline email validation error on blur.
 * - Saves field values to sessionStorage before submit;
 *   restores them on the ?kontakt=error/mail-error redirect.
 */
( function () {
    'use strict';

    var STORAGE_KEY = 'narrenverein_contact_saved';
    var form     = document.querySelector( '.nv-contact-form' );
    var submit   = form && form.querySelector( '[name="narrenverein_contact_submit"]' );

    if ( ! form || ! submit ) { return; }

    var nameInput    = document.getElementById( 'narrenverein_name' );
    var emailInput   = document.getElementById( 'narrenverein_email' );
    var subjectInput = document.getElementById( 'narrenverein_subject' );
    var messageInput = document.getElementById( 'narrenverein_message' );
    var dsgvoInput   = form.querySelector( '[name="narrenverein_dsgvo"]' );

    // ── Email validation ────────────────────────────────────────────────────

    function isValidEmail( val ) {
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test( val.trim() );
    }

    function getOrCreateErrorMsg( input ) {
        var id  = input.id + '-error';
        var msg = document.getElementById( id );
        if ( ! msg ) {
            msg = document.createElement( 'span' );
            msg.id        = id;
            msg.className = 'nv-form-error-msg';
            msg.setAttribute( 'role', 'alert' );
            input.parentNode.insertBefore( msg, input.nextSibling );
        }
        return msg;
    }

    function showEmailError() {
        if ( emailInput.value && ! isValidEmail( emailInput.value ) ) {
            emailInput.classList.add( 'nv-form-input--error' );
            getOrCreateErrorMsg( emailInput ).textContent =
                'Bitte eine gültige E-Mail-Adresse eingeben.';
        }
    }

    function clearEmailError() {
        emailInput.classList.remove( 'nv-form-input--error' );
        var msg = document.getElementById( 'narrenverein_email-error' );
        if ( msg ) { msg.textContent = ''; }
    }

    emailInput.addEventListener( 'blur',  showEmailError );
    emailInput.addEventListener( 'input', clearEmailError );

    // ── Button enable / disable ─────────────────────────────────────────────

    function updateButton() {
        var ok = nameInput.value.trim()     !== '' &&
                 isValidEmail( emailInput.value )  &&
                 messageInput.value.trim()  !== '' &&
                 dsgvoInput.checked;
        submit.disabled = ! ok;
    }

    submit.disabled = true;
    nameInput.addEventListener(    'input',  updateButton );
    emailInput.addEventListener(   'input',  updateButton );
    messageInput.addEventListener( 'input',  updateButton );
    dsgvoInput.addEventListener(   'change', updateButton );

    // ── Field persistence (sessionStorage) ─────────────────────────────────

    var params = new URLSearchParams( window.location.search );
    var status = params.get( 'kontakt' );
    if ( status === 'error' || status === 'mail-error' ) {
        try {
            var saved = sessionStorage.getItem( STORAGE_KEY );
            if ( saved ) {
                var data = JSON.parse( saved );
                if ( data.name    ) { nameInput.value    = data.name; }
                if ( data.email   ) { emailInput.value   = data.email; }
                if ( data.subject && subjectInput ) { subjectInput.value = data.subject; }
                if ( data.message ) { messageInput.value = data.message; }
                // DSGVO checkbox intentionally NOT restored — user must re-consent
                sessionStorage.removeItem( STORAGE_KEY );
                updateButton();
            }
        } catch ( e ) { /* ignore storage errors (private browsing, quota) */ }
    }

    // Save values just before submit (covers both success and error paths)
    form.addEventListener( 'submit', function () {
        try {
            sessionStorage.setItem( STORAGE_KEY, JSON.stringify( {
                name:    nameInput.value,
                email:   emailInput.value,
                subject: subjectInput ? subjectInput.value : '',
                message: messageInput.value,
            } ) );
        } catch ( e ) { /* ignore storage errors */ }
    } );

}() );
