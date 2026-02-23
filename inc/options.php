<?php
declare(strict_types=1);
/**
 * Narrenverein — inc/options.php
 * Admin settings page: Appearance > Narrenverein Einstellungen.
 * Sections A–L for all structured group content.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// ── Register settings ────────────────────────────────────────────────────────

add_action( 'admin_init', 'narrenverein_register_settings' );

function narrenverein_register_settings(): void {
    $options = [
        // A: Verein
        'narrenverein_group_name'    => [ 'sanitize_callback' => 'sanitize_text_field' ],
        'narrenverein_group_tagline' => [ 'sanitize_callback' => 'sanitize_text_field' ],
        'narrenverein_email'         => [ 'sanitize_callback' => 'sanitize_email' ],
        'narrenverein_phone'         => [ 'sanitize_callback' => 'sanitize_text_field' ],
        'narrenverein_address'       => [ 'sanitize_callback' => 'sanitize_text_field' ],
        'narrenverein_instagram_url' => [ 'sanitize_callback' => 'esc_url_raw' ],
        'narrenverein_facebook_url'  => [ 'sanitize_callback' => 'esc_url_raw' ],
        'narrenverein_youtube_url'   => [ 'sanitize_callback' => 'esc_url_raw' ],

        // B: Hero
        'narrenverein_hero_image_id'        => [ 'sanitize_callback' => 'absint' ],
        'narrenverein_hero_h1'              => [ 'sanitize_callback' => 'sanitize_text_field' ],
        'narrenverein_hero_subline'         => [ 'sanitize_callback' => 'sanitize_text_field' ],
        'narrenverein_hero_btn1_text'       => [ 'sanitize_callback' => 'sanitize_text_field' ],
        'narrenverein_hero_btn1_url'        => [ 'sanitize_callback' => 'esc_url_raw' ],
        'narrenverein_hero_btn2_text'       => [ 'sanitize_callback' => 'sanitize_text_field' ],
        'narrenverein_hero_btn2_url'        => [ 'sanitize_callback' => 'esc_url_raw' ],
        'narrenverein_hero_overlay_opacity' => [ 'sanitize_callback' => 'narrenverein_sanitize_opacity' ],

        // C: Kurzvorstellung
        'narrenverein_intro_text'      => [ 'sanitize_callback' => 'wp_kses_post' ],
        'narrenverein_intro_image_id'  => [ 'sanitize_callback' => 'absint' ],
        'narrenverein_intro_cta_text'  => [ 'sanitize_callback' => 'sanitize_text_field' ],
        'narrenverein_intro_cta_url'   => [ 'sanitize_callback' => 'esc_url_raw' ],

        // D: Häs-Highlight
        'narrenverein_haes_highlight_image_id' => [ 'sanitize_callback' => 'absint' ],
        'narrenverein_haes_highlight_title'    => [ 'sanitize_callback' => 'sanitize_text_field' ],
        'narrenverein_haes_highlight_text'     => [ 'sanitize_callback' => 'sanitize_textarea_field' ],
        'narrenverein_haes_highlight_cta_text' => [ 'sanitize_callback' => 'sanitize_text_field' ],
        'narrenverein_haes_highlight_cta_url'  => [ 'sanitize_callback' => 'esc_url_raw' ],

        // E: Impressionen (JSON array of attachment IDs)
        'narrenverein_impressionen_images' => [ 'sanitize_callback' => 'narrenverein_sanitize_impressionen_images' ],

        // F: Häs Bestandteile (JSON repeater)
        'narrenverein_haes_bestandteile' => [ 'sanitize_callback' => 'narrenverein_sanitize_haes_bestandteile' ],

        // G: Über uns
        'narrenverein_ueber_intro_image_id'   => [ 'sanitize_callback' => 'absint' ],
        'narrenverein_ueber_intro_text'       => [ 'sanitize_callback' => 'wp_kses_post' ],
        'narrenverein_brauchtum_text'         => [ 'sanitize_callback' => 'wp_kses_post' ],
        'narrenverein_brauchtum_image_id'     => [ 'sanitize_callback' => 'absint' ],
        'narrenverein_zunftleben_text'        => [ 'sanitize_callback' => 'wp_kses_post' ],
        'narrenverein_zunftleben_image_id'    => [ 'sanitize_callback' => 'absint' ],

        // H: Mitmachen
        'narrenverein_mitmachen_why'          => [ 'sanitize_callback' => 'wp_kses_post' ],
        'narrenverein_mitmachen_requirements' => [ 'sanitize_callback' => 'wp_kses_post' ],
        'narrenverein_mitmachen_process'      => [ 'sanitize_callback' => 'wp_kses_post' ],
        'narrenverein_mitmachen_contact_name' => [ 'sanitize_callback' => 'sanitize_text_field' ],
        'narrenverein_mitmachen_contact_role' => [ 'sanitize_callback' => 'sanitize_text_field' ],
        'narrenverein_mitmachen_contact_email'=> [ 'sanitize_callback' => 'sanitize_email' ],
        'narrenverein_mitmachen_contact_phone'=> [ 'sanitize_callback' => 'sanitize_text_field' ],

        // I: Häs Detail page
        'narrenverein_haes_overview_text'     => [ 'sanitize_callback' => 'wp_kses_post' ],
        'narrenverein_haes_overview_image_id' => [ 'sanitize_callback' => 'absint' ],
        'narrenverein_haes_bedeutung_text'    => [ 'sanitize_callback' => 'wp_kses_post' ],
        'narrenverein_haes_bedeutung_image_id'=> [ 'sanitize_callback' => 'absint' ],

        // J: Map
        'narrenverein_osm_lat' => [ 'sanitize_callback' => 'narrenverein_sanitize_coordinate' ],
        'narrenverein_osm_lng' => [ 'sanitize_callback' => 'narrenverein_sanitize_coordinate' ],

        // K: Footer
        'narrenverein_footer_copyright' => [ 'sanitize_callback' => 'sanitize_text_field' ],
        'narrenverein_footer_tagline'   => [ 'sanitize_callback' => 'sanitize_text_field' ],

        // L: Termine teaser
        'narrenverein_termine_teaser_count' => [ 'sanitize_callback' => 'narrenverein_sanitize_teaser_count' ],

        // M: Ansprechpartner (JSON repeater)
        'narrenverein_ansprechpartner' => [ 'sanitize_callback' => 'narrenverein_sanitize_ansprechpartner' ],
    ];

    foreach ( $options as $key => $args ) {
        register_setting( 'narrenverein_options_group', $key, $args );
    }
}

/**
 * Sanitize opacity value (0.0 – 1.0).
 */
function narrenverein_sanitize_opacity( $val ): float {
    $f = (float) $val;
    return max( 0.0, min( 1.0, $f ) );
}

/**
 * Sanitize teaser count (3–5).
 */
function narrenverein_sanitize_teaser_count( $val ): int {
    $i = (int) $val;
    return max( 3, min( 5, $i ) );
}

// ── Admin menu ───────────────────────────────────────────────────────────────

add_action( 'admin_menu', 'narrenverein_add_settings_page' );

function narrenverein_add_settings_page(): void {
    add_theme_page(
        __( 'Narrenverein Einstellungen', 'narrenverein' ),
        __( 'Narrenverein Einstellungen', 'narrenverein' ),
        'manage_options',
        'narrenverein-einstellungen',
        'narrenverein_render_settings_page'
    );
}

// ── Admin assets ─────────────────────────────────────────────────────────────

add_action( 'admin_enqueue_scripts', 'narrenverein_admin_enqueue' );

function narrenverein_admin_enqueue( string $hook ): void {
    if ( 'appearance_page_narrenverein-einstellungen' !== $hook ) {
        return;
    }
    wp_enqueue_media();
    wp_enqueue_script(
        'nv-admin',
        get_template_directory_uri() . '/assets/js/admin.js',
        [ 'jquery' ],
        wp_get_theme()->get( 'Version' ),
        true
    );

    // Enrich Häs Bestandteile with thumbnail URLs
    $raw_bestandteile = (array) get_option( 'narrenverein_haes_bestandteile', [] );
    foreach ( $raw_bestandteile as &$item ) {
        $img_id = absint( $item['image_id'] ?? 0 );
        if ( $img_id ) {
            $src             = wp_get_attachment_image_src( $img_id, 'thumbnail' );
            $item['img_url'] = $src ? $src[0] : '';
        } else {
            $item['img_url'] = '';
        }
    }
    unset( $item );

    // Impressionen: get thumbnail URLs
    $impressionen_ids = (array) get_option( 'narrenverein_impressionen_images', [] );
    $impressionen_items = [];
    foreach ( $impressionen_ids as $img_id ) {
        $img_id = absint( $img_id );
        if ( ! $img_id ) {
            continue;
        }
        $src = wp_get_attachment_image_src( $img_id, 'thumbnail' );
        $impressionen_items[] = [
            'id'  => $img_id,
            'url' => $src ? $src[0] : '',
        ];
    }

    $raw_ap = (array) get_option( 'narrenverein_ansprechpartner', [] );

    wp_add_inline_script(
        'nv-admin',
        'var nvAdminData = ' . wp_json_encode( [
            'bestandteileData'    => array_values( $raw_bestandteile ),
            'impressionenData'    => $impressionen_items,
            'ansprechpartnerData' => array_values( $raw_ap ),
        ] ) . ';',
        'before'
    );
}

// ── Settings page HTML ───────────────────────────────────────────────────────

function narrenverein_render_settings_page(): void {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }
    ?>
    <div class="wrap">
        <h1><?php esc_html_e( 'Narrenverein Einstellungen', 'narrenverein' ); ?></h1>

        <?php settings_errors( 'narrenverein_options_group' ); ?>

        <form method="post" action="options.php">
            <?php settings_fields( 'narrenverein_options_group' ); ?>

            <!-- ── A: Verein ──────────────────────────────── -->
            <h2><?php esc_html_e( 'A: Verein', 'narrenverein' ); ?></h2>
            <table class="form-table" role="presentation">
                <tr>
                    <th scope="row"><label for="narrenverein_group_name"><?php esc_html_e( 'Vereinsname *', 'narrenverein' ); ?></label></th>
                    <td><input type="text" id="narrenverein_group_name" name="narrenverein_group_name" value="<?php echo esc_attr( get_option( 'narrenverein_group_name' ) ); ?>" class="regular-text" required></td>
                </tr>
                <tr>
                    <th scope="row"><label for="narrenverein_group_tagline"><?php esc_html_e( 'Tagline / Motto', 'narrenverein' ); ?></label></th>
                    <td><input type="text" id="narrenverein_group_tagline" name="narrenverein_group_tagline" value="<?php echo esc_attr( get_option( 'narrenverein_group_tagline' ) ); ?>" class="regular-text" placeholder="<?php esc_attr_e( 'z. B. Schwäbisch-alemannische Weißnarren seit 1952', 'narrenverein' ); ?>"></td>
                </tr>
                <tr>
                    <th scope="row"><label for="narrenverein_email"><?php esc_html_e( 'E-Mail', 'narrenverein' ); ?></label></th>
                    <td><input type="email" id="narrenverein_email" name="narrenverein_email" value="<?php echo esc_attr( get_option( 'narrenverein_email' ) ); ?>" class="regular-text"></td>
                </tr>
                <tr>
                    <th scope="row"><label for="narrenverein_phone"><?php esc_html_e( 'Telefon', 'narrenverein' ); ?></label></th>
                    <td><input type="text" id="narrenverein_phone" name="narrenverein_phone" value="<?php echo esc_attr( get_option( 'narrenverein_phone' ) ); ?>" class="regular-text"></td>
                </tr>
                <tr>
                    <th scope="row"><label for="narrenverein_address"><?php esc_html_e( 'Adresse (Footer)', 'narrenverein' ); ?></label></th>
                    <td><input type="text" id="narrenverein_address" name="narrenverein_address" value="<?php echo esc_attr( get_option( 'narrenverein_address' ) ); ?>" class="regular-text"></td>
                </tr>
                <tr>
                    <th scope="row"><label for="narrenverein_instagram_url"><?php esc_html_e( 'Instagram URL', 'narrenverein' ); ?></label></th>
                    <td><input type="url" id="narrenverein_instagram_url" name="narrenverein_instagram_url" value="<?php echo esc_attr( get_option( 'narrenverein_instagram_url' ) ); ?>" class="regular-text"></td>
                </tr>
                <tr>
                    <th scope="row"><label for="narrenverein_facebook_url"><?php esc_html_e( 'Facebook URL', 'narrenverein' ); ?></label></th>
                    <td><input type="url" id="narrenverein_facebook_url" name="narrenverein_facebook_url" value="<?php echo esc_attr( get_option( 'narrenverein_facebook_url' ) ); ?>" class="regular-text"></td>
                </tr>
                <tr>
                    <th scope="row"><label for="narrenverein_youtube_url"><?php esc_html_e( 'YouTube URL', 'narrenverein' ); ?></label></th>
                    <td><input type="url" id="narrenverein_youtube_url" name="narrenverein_youtube_url" value="<?php echo esc_attr( get_option( 'narrenverein_youtube_url' ) ); ?>" class="regular-text"></td>
                </tr>
            </table>

            <hr style="margin:2em 0">

            <!-- ── B: Hero ──────────────────────────────────── -->
            <h2><?php esc_html_e( 'B: Hero (Startseite)', 'narrenverein' ); ?></h2>
            <table class="form-table" role="presentation">
                <tr>
                    <th scope="row"><?php esc_html_e( 'Hero-Bild', 'narrenverein' ); ?></th>
                    <td>
                        <input type="hidden" id="narrenverein_hero_image_id" name="narrenverein_hero_image_id"
                               value="<?php echo esc_attr( get_option( 'narrenverein_hero_image_id', 0 ) ); ?>">
                        <div id="nv-hero-img-preview" style="margin-bottom:8px">
                            <?php
                            $hero_id = (int) get_option( 'narrenverein_hero_image_id', 0 );
                            if ( $hero_id ) {
                                echo wp_get_attachment_image( $hero_id, 'thumbnail', false, [ 'style' => 'max-width:200px;border-radius:4px' ] );
                            }
                            ?>
                        </div>
                        <button type="button" class="button nv-img-upload"
                                data-id-target="#narrenverein_hero_image_id"
                                data-preview-target="#nv-hero-img-preview">
                            <?php esc_html_e( 'Bild wählen', 'narrenverein' ); ?>
                        </button>
                        <button type="button" class="button nv-img-remove"
                                data-id-target="#narrenverein_hero_image_id"
                                data-preview-target="#nv-hero-img-preview">
                            <?php esc_html_e( 'Entfernen', 'narrenverein' ); ?>
                        </button>
                        <p class="description" style="margin-top:6px"><?php esc_html_e( 'Empfohlene Bildgröße: 1920 × 1080 px (16:9)', 'narrenverein' ); ?></p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="narrenverein_hero_h1"><?php esc_html_e( 'Überschrift (H1)', 'narrenverein' ); ?></label></th>
                    <td><input type="text" id="narrenverein_hero_h1" name="narrenverein_hero_h1"
                               value="<?php echo esc_attr( get_option( 'narrenverein_hero_h1' ) ); ?>"
                               class="large-text" placeholder="<?php esc_attr_e( 'Die Narren – Schwäbisch-alemannische Fasnet', 'narrenverein' ); ?>"></td>
                </tr>
                <tr>
                    <th scope="row"><label for="narrenverein_hero_subline"><?php esc_html_e( 'Subline / Untertitel', 'narrenverein' ); ?></label></th>
                    <td><input type="text" id="narrenverein_hero_subline" name="narrenverein_hero_subline"
                               value="<?php echo esc_attr( get_option( 'narrenverein_hero_subline' ) ); ?>"
                               class="large-text"></td>
                </tr>
                <tr>
                    <th scope="row"><?php esc_html_e( 'Button 1', 'narrenverein' ); ?></th>
                    <td>
                        <input type="text" name="narrenverein_hero_btn1_text"
                               value="<?php echo esc_attr( get_option( 'narrenverein_hero_btn1_text', 'Mitmachen' ) ); ?>"
                               placeholder="<?php esc_attr_e( 'Button-Text', 'narrenverein' ); ?>" class="regular-text" style="margin-right:8px">
                        <input type="url" name="narrenverein_hero_btn1_url"
                               value="<?php echo esc_attr( get_option( 'narrenverein_hero_btn1_url' ) ); ?>"
                               placeholder="https://..." class="regular-text">
                    </td>
                </tr>
                <tr>
                    <th scope="row"><?php esc_html_e( 'Button 2', 'narrenverein' ); ?></th>
                    <td>
                        <input type="text" name="narrenverein_hero_btn2_text"
                               value="<?php echo esc_attr( get_option( 'narrenverein_hero_btn2_text', 'Termine' ) ); ?>"
                               placeholder="<?php esc_attr_e( 'Button-Text', 'narrenverein' ); ?>" class="regular-text" style="margin-right:8px">
                        <input type="url" name="narrenverein_hero_btn2_url"
                               value="<?php echo esc_attr( get_option( 'narrenverein_hero_btn2_url' ) ); ?>"
                               placeholder="https://..." class="regular-text">
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="narrenverein_hero_overlay_opacity"><?php esc_html_e( 'Overlay-Deckkraft (0–1)', 'narrenverein' ); ?></label></th>
                    <td>
                        <input type="number" id="narrenverein_hero_overlay_opacity" name="narrenverein_hero_overlay_opacity"
                               value="<?php echo esc_attr( get_option( 'narrenverein_hero_overlay_opacity', '0.62' ) ); ?>"
                               min="0" max="1" step="0.05" style="width:80px">
                        <p class="description"><?php esc_html_e( '0 = transparent, 1 = komplett schwarz', 'narrenverein' ); ?></p>
                    </td>
                </tr>
            </table>

            <hr style="margin:2em 0">

            <!-- ── C: Kurzvorstellung ─────────────────────── -->
            <h2><?php esc_html_e( 'C: Kurzvorstellung (Startseite Sektion 2)', 'narrenverein' ); ?></h2>
            <table class="form-table" role="presentation">
                <tr>
                    <th scope="row"><label for="narrenverein_intro_text"><?php esc_html_e( 'Einleitungstext', 'narrenverein' ); ?></label></th>
                    <td>
                        <?php wp_editor( get_option( 'narrenverein_intro_text', '' ), 'narrenverein_intro_text', [ 'textarea_rows' => 6, 'teeny' => true ] ); ?>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><?php esc_html_e( 'Bild', 'narrenverein' ); ?></th>
                    <td>
                        <input type="hidden" id="narrenverein_intro_image_id" name="narrenverein_intro_image_id"
                               value="<?php echo esc_attr( get_option( 'narrenverein_intro_image_id', 0 ) ); ?>">
                        <div id="nv-intro-img-preview" style="margin-bottom:8px">
                            <?php $iid = (int) get_option( 'narrenverein_intro_image_id', 0 ); if ( $iid ) { echo wp_get_attachment_image( $iid, 'thumbnail', false, [ 'style' => 'max-width:200px;border-radius:4px' ] ); } ?>
                        </div>
                        <button type="button" class="button nv-img-upload" data-id-target="#narrenverein_intro_image_id" data-preview-target="#nv-intro-img-preview"><?php esc_html_e( 'Bild wählen', 'narrenverein' ); ?></button>
                        <button type="button" class="button nv-img-remove" data-id-target="#narrenverein_intro_image_id" data-preview-target="#nv-intro-img-preview"><?php esc_html_e( 'Entfernen', 'narrenverein' ); ?></button>
                        <p class="description" style="margin-top:6px"><?php esc_html_e( 'Empfohlene Bildgröße: 1200 × 800 px (3:2)', 'narrenverein' ); ?></p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><?php esc_html_e( 'CTA-Button', 'narrenverein' ); ?></th>
                    <td>
                        <input type="text" name="narrenverein_intro_cta_text" value="<?php echo esc_attr( get_option( 'narrenverein_intro_cta_text', 'Mehr erfahren' ) ); ?>" class="regular-text" style="margin-right:8px" placeholder="Text">
                        <input type="url" name="narrenverein_intro_cta_url" value="<?php echo esc_attr( get_option( 'narrenverein_intro_cta_url' ) ); ?>" class="regular-text" placeholder="https://...">
                    </td>
                </tr>
            </table>

            <hr style="margin:2em 0">

            <!-- ── D: Häs-Highlight ───────────────────────── -->
            <h2><?php esc_html_e( 'D: Häs-Highlight (Startseite Sektion 4)', 'narrenverein' ); ?></h2>
            <table class="form-table" role="presentation">
                <tr>
                    <th scope="row"><?php esc_html_e( 'Hintergrundbild', 'narrenverein' ); ?></th>
                    <td>
                        <input type="hidden" id="narrenverein_haes_highlight_image_id" name="narrenverein_haes_highlight_image_id"
                               value="<?php echo esc_attr( get_option( 'narrenverein_haes_highlight_image_id', 0 ) ); ?>">
                        <div id="nv-haes-hl-img-preview" style="margin-bottom:8px">
                            <?php $hid = (int) get_option( 'narrenverein_haes_highlight_image_id', 0 ); if ( $hid ) { echo wp_get_attachment_image( $hid, 'thumbnail', false, [ 'style' => 'max-width:200px;border-radius:4px' ] ); } ?>
                        </div>
                        <button type="button" class="button nv-img-upload" data-id-target="#narrenverein_haes_highlight_image_id" data-preview-target="#nv-haes-hl-img-preview"><?php esc_html_e( 'Bild wählen', 'narrenverein' ); ?></button>
                        <button type="button" class="button nv-img-remove" data-id-target="#narrenverein_haes_highlight_image_id" data-preview-target="#nv-haes-hl-img-preview"><?php esc_html_e( 'Entfernen', 'narrenverein' ); ?></button>
                        <p class="description" style="margin-top:6px"><?php esc_html_e( 'Empfohlene Bildgröße: 1920 × 1080 px (16:9)', 'narrenverein' ); ?></p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="narrenverein_haes_highlight_title"><?php esc_html_e( 'Titel', 'narrenverein' ); ?></label></th>
                    <td><input type="text" id="narrenverein_haes_highlight_title" name="narrenverein_haes_highlight_title" value="<?php echo esc_attr( get_option( 'narrenverein_haes_highlight_title', 'Das Häs' ) ); ?>" class="regular-text"></td>
                </tr>
                <tr>
                    <th scope="row"><label for="narrenverein_haes_highlight_text"><?php esc_html_e( 'Text', 'narrenverein' ); ?></label></th>
                    <td><textarea id="narrenverein_haes_highlight_text" name="narrenverein_haes_highlight_text" class="large-text" rows="3"><?php echo esc_textarea( get_option( 'narrenverein_haes_highlight_text' ) ); ?></textarea></td>
                </tr>
                <tr>
                    <th scope="row"><?php esc_html_e( 'CTA-Button', 'narrenverein' ); ?></th>
                    <td>
                        <input type="text" name="narrenverein_haes_highlight_cta_text" value="<?php echo esc_attr( get_option( 'narrenverein_haes_highlight_cta_text', 'Zum Häs' ) ); ?>" class="regular-text" style="margin-right:8px" placeholder="Text">
                        <input type="url" name="narrenverein_haes_highlight_cta_url" value="<?php echo esc_attr( get_option( 'narrenverein_haes_highlight_cta_url' ) ); ?>" class="regular-text" placeholder="https://...">
                    </td>
                </tr>
            </table>

            <hr style="margin:2em 0">

            <!-- ── E: Impressionen ─────────────────────────── -->
            <h2><?php esc_html_e( 'E: Impressionen (Bildergrid, Startseite Sektion 5)', 'narrenverein' ); ?></h2>
            <p class="description" style="margin-bottom:1em"><?php esc_html_e( 'Bis zu 6 Bilder für das Impressionen-Grid auf der Startseite.', 'narrenverein' ); ?></p>

            <input type="hidden" id="narrenverein_impressionen_images_hidden" name="narrenverein_impressionen_images"
                   value="<?php echo esc_attr( wp_json_encode( (array) get_option( 'narrenverein_impressionen_images', [] ) ) ); ?>">

            <div id="nv-impressionen-preview" style="display:flex;flex-wrap:wrap;gap:8px;margin-bottom:12px">
                <!-- populated by admin.js -->
            </div>

            <button type="button" class="button button-primary" id="nv-impressionen-select">
                <?php esc_html_e( 'Bilder wählen (bis zu 6)', 'narrenverein' ); ?>
            </button>
            <button type="button" class="button" id="nv-impressionen-clear" style="margin-left:4px">
                <?php esc_html_e( 'Auswahl leeren', 'narrenverein' ); ?>
            </button>
            <p class="description" style="margin-top:6px"><?php esc_html_e( 'Empfohlene Bildgröße pro Bild: 600 × 450 px (4:3)', 'narrenverein' ); ?></p>

            <hr style="margin:2em 0">

            <!-- ── F: Häs Bestandteile ──────────────────────── -->
            <h2><?php esc_html_e( 'F: Häs Bestandteile', 'narrenverein' ); ?></h2>
            <p class="description" style="margin-bottom:1em"><?php esc_html_e( 'Die einzelnen Teile des Häs (z. B. Maske, Gewand, Gürtel). Werden auf der Häs-Seite angezeigt. Empfohlene Bildgröße je Bestandteil: 600 × 800 px (3:4).', 'narrenverein' ); ?></p>

            <input type="hidden" id="narrenverein_haes_bestandteile_hidden" name="narrenverein_haes_bestandteile"
                   value="<?php echo esc_attr( wp_json_encode( (array) get_option( 'narrenverein_haes_bestandteile', [] ) ) ); ?>">

            <template id="bestandteil-tpl">
                <div class="nv-bestandteil-item" style="border:1px solid #ddd;padding:12px;margin-bottom:12px;border-radius:4px;background:#fff">
                    <div style="display:grid;grid-template-columns:80px 1fr 1fr auto auto;gap:8px;align-items:start">
                        <div>
                            <input type="hidden" data-field="image_id" value="0">
                            <img class="nv-bt-img-preview" src="" alt="" style="width:72px;height:72px;object-fit:cover;border-radius:3px;display:none;border:1px solid #ddd">
                            <button type="button" class="button nv-bt-img-upload" style="margin-top:4px;display:block;font-size:11px;padding:2px 6px"><?php esc_html_e( 'Bild', 'narrenverein' ); ?></button>
                            <button type="button" class="button nv-bt-img-remove" style="margin-top:2px;display:none;font-size:11px;padding:2px 6px"><?php esc_html_e( 'Entf.', 'narrenverein' ); ?></button>
                        </div>
                        <input type="text" data-field="name" placeholder="<?php esc_attr_e( 'Name (z. B. Larve)', 'narrenverein' ); ?>" class="regular-text">
                        <input type="text" data-field="description" placeholder="<?php esc_attr_e( 'Kurzbeschreibung', 'narrenverein' ); ?>" class="regular-text">
                        <textarea data-field="detail" placeholder="<?php esc_attr_e( 'Detailtext…', 'narrenverein' ); ?>" class="regular-text" rows="2" style="resize:vertical"></textarea>
                        <div style="display:flex;flex-direction:column;gap:4px">
                            <button type="button" class="button nv-bt-move-up" title="Nach oben">↑</button>
                            <button type="button" class="button nv-bt-move-down" title="Nach unten">↓</button>
                            <button type="button" class="button nv-bt-remove"><?php esc_html_e( '✕', 'narrenverein' ); ?></button>
                        </div>
                    </div>
                </div>
            </template>

            <div id="nv-bestandteile-list" style="margin-bottom:12px"></div>
            <button type="button" class="button button-primary" id="nv-bestandteile-add">
                <?php esc_html_e( '+ Bestandteil hinzufügen', 'narrenverein' ); ?>
            </button>

            <hr style="margin:2em 0">

            <!-- ── G: Über uns ─────────────────────────────── -->
            <h2><?php esc_html_e( 'G: Über uns', 'narrenverein' ); ?></h2>
            <?php narrenverein_img_editor_row( 'narrenverein_ueber_intro_image_id', 'Intro-Bild', 'nv-ueber-intro-img', __( 'Empfohlene Bildgröße: 1200 × 800 px (3:2)', 'narrenverein' ) ); ?>
            <?php narrenverein_textarea_row( 'narrenverein_ueber_intro_text', 'Intro-Text' ); ?>
            <?php narrenverein_textarea_row( 'narrenverein_brauchtum_text', 'Brauchtum – Text' ); ?>
            <?php narrenverein_img_editor_row( 'narrenverein_brauchtum_image_id', 'Brauchtum – Bild', 'nv-brauchtum-img', __( 'Empfohlene Bildgröße: 1200 × 800 px (3:2)', 'narrenverein' ) ); ?>
            <?php narrenverein_textarea_row( 'narrenverein_zunftleben_text', 'Zunftleben – Text' ); ?>
            <?php narrenverein_img_editor_row( 'narrenverein_zunftleben_image_id', 'Zunftleben – Bild', 'nv-zunftleben-img', __( 'Empfohlene Bildgröße: 1200 × 800 px (3:2)', 'narrenverein' ) ); ?>

            <hr style="margin:2em 0">

            <!-- ── H: Mitmachen ────────────────────────────── -->
            <h2><?php esc_html_e( 'H: Mitmachen', 'narrenverein' ); ?></h2>
            <?php narrenverein_textarea_row( 'narrenverein_mitmachen_why', 'Warum mitmachen?' ); ?>
            <?php narrenverein_textarea_row( 'narrenverein_mitmachen_requirements', 'Voraussetzungen' ); ?>
            <?php narrenverein_textarea_row( 'narrenverein_mitmachen_process', 'Ablauf / Schritte' ); ?>
            <table class="form-table" role="presentation">
                <tr>
                    <th scope="row"><label for="narrenverein_mitmachen_contact_name"><?php esc_html_e( 'Ansprechperson – Name', 'narrenverein' ); ?></label></th>
                    <td><input type="text" id="narrenverein_mitmachen_contact_name" name="narrenverein_mitmachen_contact_name" value="<?php echo esc_attr( get_option( 'narrenverein_mitmachen_contact_name' ) ); ?>" class="regular-text"></td>
                </tr>
                <tr>
                    <th scope="row"><label for="narrenverein_mitmachen_contact_role"><?php esc_html_e( 'Ansprechperson – Funktion', 'narrenverein' ); ?></label></th>
                    <td><input type="text" id="narrenverein_mitmachen_contact_role" name="narrenverein_mitmachen_contact_role" value="<?php echo esc_attr( get_option( 'narrenverein_mitmachen_contact_role' ) ); ?>" class="regular-text" placeholder="<?php esc_attr_e( 'z. B. Zunftmeister', 'narrenverein' ); ?>"></td>
                </tr>
                <tr>
                    <th scope="row"><label for="narrenverein_mitmachen_contact_email"><?php esc_html_e( 'Ansprechperson – E-Mail', 'narrenverein' ); ?></label></th>
                    <td><input type="email" id="narrenverein_mitmachen_contact_email" name="narrenverein_mitmachen_contact_email" value="<?php echo esc_attr( get_option( 'narrenverein_mitmachen_contact_email' ) ); ?>" class="regular-text"></td>
                </tr>
                <tr>
                    <th scope="row"><label for="narrenverein_mitmachen_contact_phone"><?php esc_html_e( 'Ansprechperson – Telefon', 'narrenverein' ); ?></label></th>
                    <td><input type="text" id="narrenverein_mitmachen_contact_phone" name="narrenverein_mitmachen_contact_phone" value="<?php echo esc_attr( get_option( 'narrenverein_mitmachen_contact_phone' ) ); ?>" class="regular-text"></td>
                </tr>
            </table>

            <hr style="margin:2em 0">

            <!-- ── I: Häs Detail ───────────────────────────── -->
            <h2><?php esc_html_e( 'I: Häs – Detail-Seite', 'narrenverein' ); ?></h2>
            <?php narrenverein_textarea_row( 'narrenverein_haes_overview_text', 'Übersicht – Text' ); ?>
            <?php narrenverein_img_editor_row( 'narrenverein_haes_overview_image_id', 'Übersicht – Bild', 'nv-haes-overview-img', __( 'Empfohlene Bildgröße: 1200 × 800 px (3:2)', 'narrenverein' ) ); ?>
            <?php narrenverein_textarea_row( 'narrenverein_haes_bedeutung_text', 'Bedeutung – Text' ); ?>
            <?php narrenverein_img_editor_row( 'narrenverein_haes_bedeutung_image_id', 'Bedeutung – Bild', 'nv-haes-bedeutung-img', __( 'Empfohlene Bildgröße: 1200 × 800 px (3:2)', 'narrenverein' ) ); ?>

            <hr style="margin:2em 0">

            <!-- ── J: OSM Koordinaten ──────────────────────── -->
            <h2><?php esc_html_e( 'J: OpenStreetMap – Koordinaten', 'narrenverein' ); ?></h2>
            <table class="form-table" role="presentation">
                <tr>
                    <th scope="row"><label for="narrenverein_osm_lat"><?php esc_html_e( 'Breitengrad (Lat)', 'narrenverein' ); ?></label></th>
                    <td><input type="text" id="narrenverein_osm_lat" name="narrenverein_osm_lat"
                               value="<?php echo esc_attr( get_option( 'narrenverein_osm_lat', '48.087400' ) ); ?>"
                               style="width:140px" placeholder="48.087400"></td>
                </tr>
                <tr>
                    <th scope="row"><label for="narrenverein_osm_lng"><?php esc_html_e( 'Längengrad (Lng)', 'narrenverein' ); ?></label></th>
                    <td><input type="text" id="narrenverein_osm_lng" name="narrenverein_osm_lng"
                               value="<?php echo esc_attr( get_option( 'narrenverein_osm_lng', '9.218900' ) ); ?>"
                               style="width:140px" placeholder="9.218900"></td>
                </tr>
            </table>

            <hr style="margin:2em 0">

            <!-- ── K: Footer ──────────────────────────────── -->
            <h2><?php esc_html_e( 'K: Footer', 'narrenverein' ); ?></h2>
            <table class="form-table" role="presentation">
                <tr>
                    <th scope="row"><label for="narrenverein_footer_copyright"><?php esc_html_e( 'Copyright-Text', 'narrenverein' ); ?></label></th>
                    <td>
                        <input type="text" id="narrenverein_footer_copyright" name="narrenverein_footer_copyright"
                               value="<?php echo esc_attr( get_option( 'narrenverein_footer_copyright' ) ); ?>"
                               class="regular-text">
                        <p class="description"><?php esc_html_e( 'Leer = Vereinsname wird verwendet.', 'narrenverein' ); ?></p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="narrenverein_footer_tagline"><?php esc_html_e( 'Footer-Tagline', 'narrenverein' ); ?></label></th>
                    <td><input type="text" id="narrenverein_footer_tagline" name="narrenverein_footer_tagline"
                               value="<?php echo esc_attr( get_option( 'narrenverein_footer_tagline' ) ); ?>"
                               class="regular-text"></td>
                </tr>
            </table>

            <hr style="margin:2em 0">

            <!-- ── L: Termine Teaser ─────────────────────── -->
            <h2><?php esc_html_e( 'L: Termine-Teaser', 'narrenverein' ); ?></h2>
            <table class="form-table" role="presentation">
                <tr>
                    <th scope="row"><label for="narrenverein_termine_teaser_count"><?php esc_html_e( 'Anzahl Termine auf Startseite', 'narrenverein' ); ?></label></th>
                    <td>
                        <input type="number" id="narrenverein_termine_teaser_count" name="narrenverein_termine_teaser_count"
                               value="<?php echo esc_attr( get_option( 'narrenverein_termine_teaser_count', 3 ) ); ?>"
                               min="3" max="5" style="width:60px">
                        <p class="description"><?php esc_html_e( '3–5 nächste Termine', 'narrenverein' ); ?></p>
                    </td>
                </tr>
            </table>

            <hr style="margin:2em 0">

            <!-- ── M: Ansprechpartner ─────────────────────── -->
            <h2><?php esc_html_e( 'M: Ansprechpartner (Kontakt-Seite)', 'narrenverein' ); ?></h2>
            <p class="description" style="margin-bottom:1em">
                <?php esc_html_e( 'Ansprechpersonen mit Funktion — werden auf der Kontakt-Seite angezeigt.', 'narrenverein' ); ?>
            </p>

            <input type="hidden" id="narrenverein_ansprechpartner_hidden" name="narrenverein_ansprechpartner"
                   value="<?php echo esc_attr( wp_json_encode( (array) get_option( 'narrenverein_ansprechpartner', [] ) ) ); ?>">

            <template id="ansprechpartner-tpl">
                <div class="nv-ap-item" style="border:1px solid #ddd;padding:12px;margin-bottom:8px;border-radius:4px;background:#fff">
                    <div style="display:grid;grid-template-columns:140px 160px 1fr 130px auto;gap:8px;align-items:center">
                        <input type="text"  data-field="role"  placeholder="<?php esc_attr_e( 'Funktion', 'narrenverein' ); ?>" style="width:100%">
                        <input type="text"  data-field="name"  placeholder="<?php esc_attr_e( 'Name *', 'narrenverein' ); ?>" style="width:100%">
                        <input type="email" data-field="email" placeholder="<?php esc_attr_e( 'E-Mail (optional)', 'narrenverein' ); ?>" style="width:100%">
                        <input type="text"  data-field="phone" placeholder="<?php esc_attr_e( 'Telefon', 'narrenverein' ); ?>" style="width:100%">
                        <div style="display:flex;flex-direction:column;gap:4px">
                            <button type="button" class="button nv-ap-move-up"   title="Nach oben">↑</button>
                            <button type="button" class="button nv-ap-move-down" title="Nach unten">↓</button>
                            <button type="button" class="button nv-ap-remove"><?php esc_html_e( '✕', 'narrenverein' ); ?></button>
                        </div>
                    </div>
                </div>
            </template>

            <div id="nv-ansprechpartner-list" style="margin-bottom:12px"></div>
            <button type="button" class="button button-primary" id="nv-ansprechpartner-add">
                <?php esc_html_e( '+ Ansprechperson hinzufügen', 'narrenverein' ); ?>
            </button>

            <?php submit_button( __( 'Einstellungen speichern', 'narrenverein' ) ); ?>
        </form>
    </div>
    <?php
}

// ── Helper functions for settings page rows ───────────────────────────────────

function narrenverein_textarea_row( string $key, string $label ): void {
    ?>
    <table class="form-table" role="presentation">
        <tr>
            <th scope="row"><label><?php echo esc_html( $label ); ?></label></th>
            <td>
                <?php
                wp_editor(
                    (string) get_option( $key, '' ),
                    $key,
                    [ 'textarea_rows' => 5, 'teeny' => true, 'textarea_name' => $key ]
                );
                ?>
            </td>
        </tr>
    </table>
    <?php
}

function narrenverein_img_editor_row( string $key, string $label, string $preview_id, string $hint = '' ): void {
    $img_id = (int) get_option( $key, 0 );
    ?>
    <table class="form-table" role="presentation">
        <tr>
            <th scope="row"><?php echo esc_html( $label ); ?></th>
            <td>
                <input type="hidden" id="<?php echo esc_attr( $key ); ?>" name="<?php echo esc_attr( $key ); ?>"
                       value="<?php echo esc_attr( $img_id ); ?>">
                <div id="<?php echo esc_attr( $preview_id ); ?>" style="margin-bottom:8px">
                    <?php if ( $img_id ) { echo wp_get_attachment_image( $img_id, 'thumbnail', false, [ 'style' => 'max-width:150px;border-radius:4px' ] ); } ?>
                </div>
                <button type="button" class="button nv-img-upload"
                        data-id-target="#<?php echo esc_attr( $key ); ?>"
                        data-preview-target="#<?php echo esc_attr( $preview_id ); ?>">
                    <?php esc_html_e( 'Bild wählen', 'narrenverein' ); ?>
                </button>
                <button type="button" class="button nv-img-remove"
                        data-id-target="#<?php echo esc_attr( $key ); ?>"
                        data-preview-target="#<?php echo esc_attr( $preview_id ); ?>">
                    <?php esc_html_e( 'Entfernen', 'narrenverein' ); ?>
                </button>
                <?php if ( $hint ) : ?>
                    <p class="description" style="margin-top:6px"><?php echo esc_html( $hint ); ?></p>
                <?php endif; ?>
            </td>
        </tr>
    </table>
    <?php
}
