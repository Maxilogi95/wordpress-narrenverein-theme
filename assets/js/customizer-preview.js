/* Narrenverein — Customizer live-preview */
( function () {
    'use strict';

    var colorStyleId = 'nv-color-overrides';
    var colorVarMap  = {
        narrenverein_color_primary:      '--color-primary',
        narrenverein_color_primary_dark: '--color-primary-dark',
        narrenverein_color_accent:       '--color-accent',
        narrenverein_color_bg:           '--color-bg',
    };
    var currentColors = {};

    function getOrCreateStyle( id ) {
        var el = document.getElementById( id );
        if ( ! el ) {
            el = document.createElement( 'style' );
            el.id = id;
            document.head.appendChild( el );
        }
        return el;
    }

    function rebuildColors() {
        var css = '';
        Object.keys( colorVarMap ).forEach( function ( key ) {
            var val = currentColors[ key ];
            if ( val && /^#[0-9a-fA-F]{3,6}$/.test( val ) ) {
                css += colorVarMap[ key ] + ':' + val + ';';
            }
        } );
        getOrCreateStyle( colorStyleId ).textContent = css ? ':root{' + css + '}' : '';
    }

    Object.keys( colorVarMap ).forEach( function ( settingId ) {
        wp.customize( settingId, function ( value ) {
            value.bind( function ( newVal ) {
                currentColors[ settingId ] = newVal;
                rebuildColors();
            } );
        } );
    } );

    // ── Text content updates ──────────────────────────────────────────────────
    function bindText( settingId, selector ) {
        wp.customize( settingId, function ( value ) {
            value.bind( function ( newVal ) {
                document.querySelectorAll( selector ).forEach( function ( el ) {
                    el.textContent = newVal;
                } );
            } );
        } );
    }

    bindText( 'narrenverein_hero_h1',     '.nv-hero-h1' );
    bindText( 'narrenverein_hero_subline','.nv-hero-subline' );
    bindText( 'narrenverein_footer_copyright', '.site-footer__copyright-text' );

    // ── Hero overlay / vignette live preview ─────────────────────────────────
    wp.customize( 'narrenverein_hero_overlay_opacity', function ( value ) {
        value.bind( function ( v ) {
            document.documentElement.style.setProperty( '--hero-overlay-opacity', parseFloat( v ) );
        } );
    } );

    wp.customize( 'narrenverein_hero_vignette_opacity', function ( value ) {
        value.bind( function ( v ) {
            document.documentElement.style.setProperty( '--hero-vignette-opacity', parseFloat( v ) );
        } );
    } );

}() );
