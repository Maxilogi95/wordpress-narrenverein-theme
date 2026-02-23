<?php
declare(strict_types=1);
/**
 * Narrenverein — inc/post-types.php
 * Custom Post Types: events + gallery, taxonomy event_type, meta boxes.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// ── Register CPTs ────────────────────────────────────────────────────────────

add_action( 'init', 'narrenverein_register_post_types' );

function narrenverein_register_post_types(): void {

    // CPT: events (Termine)
    register_post_type( 'events', [
        'labels' => [
            'name'               => __( 'Termine', 'narrenverein' ),
            'singular_name'      => __( 'Termin', 'narrenverein' ),
            'add_new'            => __( 'Termin hinzufügen', 'narrenverein' ),
            'add_new_item'       => __( 'Neuen Termin hinzufügen', 'narrenverein' ),
            'edit_item'          => __( 'Termin bearbeiten', 'narrenverein' ),
            'all_items'          => __( 'Alle Termine', 'narrenverein' ),
            'search_items'       => __( 'Termine suchen', 'narrenverein' ),
        ],
        'public'            => true,
        'has_archive'       => true,
        'rewrite'           => [ 'slug' => 'termine' ],
        'supports'          => [ 'title', 'editor', 'thumbnail' ],
        'show_in_rest'      => false,
        'menu_icon'         => 'dashicons-calendar-alt',
        'menu_position'     => 5,
    ] );

    // CPT: gallery (Galerien)
    register_post_type( 'gallery', [
        'labels' => [
            'name'               => __( 'Galerien', 'narrenverein' ),
            'singular_name'      => __( 'Galerie', 'narrenverein' ),
            'add_new'            => __( 'Galerie hinzufügen', 'narrenverein' ),
            'add_new_item'       => __( 'Neue Galerie hinzufügen', 'narrenverein' ),
            'edit_item'          => __( 'Galerie bearbeiten', 'narrenverein' ),
            'all_items'          => __( 'Alle Galerien', 'narrenverein' ),
        ],
        'public'            => true,
        'has_archive'       => true,
        'rewrite'           => [ 'slug' => 'galerie' ],
        'supports'          => [ 'title', 'thumbnail' ],
        'show_in_rest'      => false,
        'menu_icon'         => 'dashicons-format-gallery',
        'menu_position'     => 6,
    ] );
}

// ── Register taxonomy: event_type ────────────────────────────────────────────

add_action( 'init', 'narrenverein_register_taxonomies' );

function narrenverein_register_taxonomies(): void {
    register_taxonomy( 'event_type', 'events', [
        'labels' => [
            'name'              => __( 'Veranstaltungstypen', 'narrenverein' ),
            'singular_name'     => __( 'Veranstaltungstyp', 'narrenverein' ),
            'all_items'         => __( 'Alle Typen', 'narrenverein' ),
            'add_new_item'      => __( 'Neuen Typ hinzufügen', 'narrenverein' ),
        ],
        'public'            => true,
        'hierarchical'      => false,
        'show_in_rest'      => false,
        'rewrite'           => [ 'slug' => 'veranstaltungstyp' ],
    ] );
}

// ── Events meta box ──────────────────────────────────────────────────────────

add_action( 'add_meta_boxes', 'narrenverein_add_event_meta_box' );

function narrenverein_add_event_meta_box(): void {
    add_meta_box(
        'narrenverein_event_details',
        __( 'Termin-Details', 'narrenverein' ),
        'narrenverein_render_event_meta_box',
        'events',
        'normal',
        'high'
    );
}

function narrenverein_render_event_meta_box( WP_Post $post ): void {
    wp_nonce_field( 'narrenverein_save_event_meta', 'narrenverein_event_nonce' );

    $date         = get_post_meta( $post->ID, 'narrenverein_event_date', true );
    $time         = get_post_meta( $post->ID, 'narrenverein_event_time', true );
    $time_end     = get_post_meta( $post->ID, 'narrenverein_event_time_end', true );
    $location     = get_post_meta( $post->ID, 'narrenverein_event_location', true );
    $location_url = get_post_meta( $post->ID, 'narrenverein_event_location_url', true );
    $cancelled    = (bool) get_post_meta( $post->ID, 'narrenverein_event_cancelled', true );
    ?>
    <table class="form-table">
        <tr>
            <th><label for="narrenverein_event_date"><?php esc_html_e( 'Datum *', 'narrenverein' ); ?></label></th>
            <td><input type="date" id="narrenverein_event_date" name="narrenverein_event_date" value="<?php echo esc_attr( $date ); ?>" required></td>
        </tr>
        <tr>
            <th><label for="narrenverein_event_time"><?php esc_html_e( 'Uhrzeit (von)', 'narrenverein' ); ?></label></th>
            <td><input type="time" id="narrenverein_event_time" name="narrenverein_event_time" value="<?php echo esc_attr( $time ); ?>"></td>
        </tr>
        <tr>
            <th><label for="narrenverein_event_time_end"><?php esc_html_e( 'Uhrzeit (bis)', 'narrenverein' ); ?></label></th>
            <td><input type="time" id="narrenverein_event_time_end" name="narrenverein_event_time_end" value="<?php echo esc_attr( $time_end ); ?>"></td>
        </tr>
        <tr>
            <th><label for="narrenverein_event_location"><?php esc_html_e( 'Ort', 'narrenverein' ); ?></label></th>
            <td><input type="text" id="narrenverein_event_location" name="narrenverein_event_location" value="<?php echo esc_attr( $location ); ?>" class="regular-text"></td>
        </tr>
        <tr>
            <th><label for="narrenverein_event_location_url"><?php esc_html_e( 'Ort – Karten-Link (optional)', 'narrenverein' ); ?></label></th>
            <td><input type="url" id="narrenverein_event_location_url" name="narrenverein_event_location_url" value="<?php echo esc_attr( $location_url ); ?>" class="regular-text"></td>
        </tr>
        <tr>
            <th><?php esc_html_e( 'Abgesagt?', 'narrenverein' ); ?></th>
            <td>
                <label>
                    <input type="checkbox" name="narrenverein_event_cancelled" value="1" <?php checked( $cancelled ); ?>>
                    <?php esc_html_e( 'Veranstaltung ist abgesagt', 'narrenverein' ); ?>
                </label>
            </td>
        </tr>
    </table>
    <?php
}

add_action( 'save_post_events', 'narrenverein_save_event_meta' );

function narrenverein_save_event_meta( int $post_id ): void {
    // Nonce check
    if (
        ! isset( $_POST['narrenverein_event_nonce'] ) ||
        ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['narrenverein_event_nonce'] ) ), 'narrenverein_save_event_meta' )
    ) {
        return;
    }
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }
    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }

    $date = sanitize_text_field( wp_unslash( $_POST['narrenverein_event_date'] ?? '' ) );
    if ( $date && preg_match( '/^\d{4}-\d{2}-\d{2}$/', $date ) ) {
        update_post_meta( $post_id, 'narrenverein_event_date', $date );
    }

    $time = sanitize_text_field( wp_unslash( $_POST['narrenverein_event_time'] ?? '' ) );
    if ( preg_match( '/^\d{2}:\d{2}$/', $time ) ) {
        update_post_meta( $post_id, 'narrenverein_event_time', $time );
    } else {
        delete_post_meta( $post_id, 'narrenverein_event_time' );
    }

    $time_end = sanitize_text_field( wp_unslash( $_POST['narrenverein_event_time_end'] ?? '' ) );
    if ( preg_match( '/^\d{2}:\d{2}$/', $time_end ) ) {
        update_post_meta( $post_id, 'narrenverein_event_time_end', $time_end );
    } else {
        delete_post_meta( $post_id, 'narrenverein_event_time_end' );
    }

    update_post_meta( $post_id, 'narrenverein_event_location',     sanitize_text_field( wp_unslash( $_POST['narrenverein_event_location']     ?? '' ) ) );
    update_post_meta( $post_id, 'narrenverein_event_location_url', esc_url_raw( wp_unslash( $_POST['narrenverein_event_location_url']         ?? '' ) ) );
    update_post_meta( $post_id, 'narrenverein_event_cancelled',    isset( $_POST['narrenverein_event_cancelled'] ) ? '1' : '' );
}

// ── Gallery meta box ─────────────────────────────────────────────────────────

add_action( 'add_meta_boxes', 'narrenverein_add_gallery_meta_box' );

function narrenverein_add_gallery_meta_box(): void {
    add_meta_box(
        'narrenverein_gallery_details',
        __( 'Galerie-Details', 'narrenverein' ),
        'narrenverein_render_gallery_meta_box',
        'gallery',
        'normal',
        'high'
    );
}

function narrenverein_render_gallery_meta_box( WP_Post $post ): void {
    wp_nonce_field( 'narrenverein_save_gallery_meta', 'narrenverein_gallery_nonce' );

    $date         = get_post_meta( $post->ID, 'narrenverein_gallery_date', true );
    $event_link   = (int) get_post_meta( $post->ID, 'narrenverein_gallery_event_link', true );
    $images_json  = get_post_meta( $post->ID, 'narrenverein_gallery_images', true );
    $images       = $images_json ? json_decode( $images_json, true ) : [];
    if ( ! is_array( $images ) ) {
        $images = [];
    }
    ?>
    <table class="form-table">
        <tr>
            <th><label for="narrenverein_gallery_date"><?php esc_html_e( 'Datum', 'narrenverein' ); ?></label></th>
            <td><input type="date" id="narrenverein_gallery_date" name="narrenverein_gallery_date" value="<?php echo esc_attr( $date ); ?>"></td>
        </tr>
        <tr>
            <th><label for="narrenverein_gallery_event_link"><?php esc_html_e( 'Zugehöriger Termin (ID)', 'narrenverein' ); ?></label></th>
            <td>
                <input type="number" id="narrenverein_gallery_event_link" name="narrenverein_gallery_event_link"
                       value="<?php echo esc_attr( $event_link ?: '' ); ?>" min="0" style="width:100px">
                <p class="description"><?php esc_html_e( 'Optional: Beitrags-ID eines Termins eingeben.', 'narrenverein' ); ?></p>
            </td>
        </tr>
        <tr>
            <th><?php esc_html_e( 'Bilder', 'narrenverein' ); ?></th>
            <td>
                <div id="nv-gallery-images-preview" style="display:flex;flex-wrap:wrap;gap:8px;margin-bottom:8px">
                    <?php foreach ( $images as $img_id ) : ?>
                        <?php $src = wp_get_attachment_image_src( (int) $img_id, 'thumbnail' ); ?>
                        <?php if ( $src ) : ?>
                            <img src="<?php echo esc_url( $src[0] ); ?>" style="width:80px;height:80px;object-fit:cover;border-radius:3px" alt="">
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
                <input type="hidden" id="narrenverein_gallery_images_hidden" name="narrenverein_gallery_images_hidden"
                       value="<?php echo esc_attr( $images_json ?: '[]' ); ?>">
                <button type="button" class="button" id="nv-gallery-images-select">
                    <?php esc_html_e( 'Bilder aus Mediathek wählen', 'narrenverein' ); ?>
                </button>
                <button type="button" class="button" id="nv-gallery-images-clear" style="margin-left:4px">
                    <?php esc_html_e( 'Auswahl leeren', 'narrenverein' ); ?>
                </button>
                <script>
                jQuery(function($){
                    var frame;
                    $('#nv-gallery-images-select').on('click', function(){
                        if (frame) { frame.open(); return; }
                        frame = wp.media({
                            title: '<?php esc_html_e( 'Galeriebilder auswählen', 'narrenverein' ); ?>',
                            button: { text: '<?php esc_html_e( 'Auswahl übernehmen', 'narrenverein' ); ?>' },
                            multiple: true
                        });
                        frame.on('select', function(){
                            var sel = frame.state().get('selection');
                            var ids = sel.map(function(a){ return a.get('id'); });
                            $('#narrenverein_gallery_images_hidden').val(JSON.stringify(ids));
                            var $p = $('#nv-gallery-images-preview').empty();
                            sel.each(function(a){
                                var sizes = a.get('sizes');
                                var url = sizes && sizes.thumbnail ? sizes.thumbnail.url : a.get('url');
                                $p.append('<img src="'+url+'" style="width:80px;height:80px;object-fit:cover;border-radius:3px" alt="">');
                            });
                        });
                        frame.open();
                    });
                    $('#nv-gallery-images-clear').on('click', function(){
                        $('#narrenverein_gallery_images_hidden').val('[]');
                        $('#nv-gallery-images-preview').empty();
                    });
                });
                </script>
            </td>
        </tr>
    </table>
    <?php
}

add_action( 'save_post_gallery', 'narrenverein_save_gallery_meta' );

function narrenverein_save_gallery_meta( int $post_id ): void {
    if (
        ! isset( $_POST['narrenverein_gallery_nonce'] ) ||
        ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['narrenverein_gallery_nonce'] ) ), 'narrenverein_save_gallery_meta' )
    ) {
        return;
    }
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }
    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }

    $date = sanitize_text_field( wp_unslash( $_POST['narrenverein_gallery_date'] ?? '' ) );
    if ( $date && preg_match( '/^\d{4}-\d{2}-\d{2}$/', $date ) ) {
        update_post_meta( $post_id, 'narrenverein_gallery_date', $date );
    } else {
        delete_post_meta( $post_id, 'narrenverein_gallery_date' );
    }

    $event_link = absint( $_POST['narrenverein_gallery_event_link'] ?? 0 );
    update_post_meta( $post_id, 'narrenverein_gallery_event_link', $event_link );

    // Sanitize JSON array of image IDs
    $raw_json  = wp_unslash( $_POST['narrenverein_gallery_images_hidden'] ?? '[]' );
    $decoded   = json_decode( $raw_json, true );
    if ( is_array( $decoded ) ) {
        $clean_ids = array_map( 'absint', $decoded );
        $clean_ids = array_filter( $clean_ids );
        update_post_meta( $post_id, 'narrenverein_gallery_images', wp_json_encode( array_values( $clean_ids ) ) );
    }
}

// ── Query ordering for events ────────────────────────────────────────────────

add_action( 'pre_get_posts', 'narrenverein_events_query' );

function narrenverein_events_query( WP_Query $query ): void {
    if ( is_admin() || ! $query->is_main_query() ) {
        return;
    }

    if ( ! $query->is_post_type_archive( 'events' ) && ! $query->is_tax( 'event_type' ) ) {
        return;
    }

    $query->set( 'meta_key', 'narrenverein_event_date' );
    $query->set( 'orderby', 'meta_value' );
    $query->set( 'order', 'ASC' );
    $query->set( 'posts_per_page', 20 );

    // Year filter
    $year = absint( $_GET['nv_year'] ?? 0 );

    // Event type filter
    $event_type_slug = sanitize_key( $_GET['event-type'] ?? '' );
    if ( $event_type_slug ) {
        $query->set( 'tax_query', [
            [
                'taxonomy' => 'event_type',
                'field'    => 'slug',
                'terms'    => $event_type_slug,
            ],
        ] );
    }

    if ( $year ) {
        $query->set( 'meta_query', [
            [
                'key'     => 'narrenverein_event_date',
                'value'   => [ $year . '-01-01', $year . '-12-31' ],
                'compare' => 'BETWEEN',
                'type'    => 'DATE',
            ],
        ] );
    }
}

// ── Admin enqueue for gallery media picker ───────────────────────────────────

add_action( 'admin_enqueue_scripts', 'narrenverein_cpt_admin_enqueue' );

function narrenverein_cpt_admin_enqueue( string $hook ): void {
    if ( ! in_array( $hook, [ 'post.php', 'post-new.php' ], true ) ) {
        return;
    }
    $screen = get_current_screen();
    if ( $screen && in_array( $screen->post_type, [ 'gallery', 'events' ], true ) ) {
        wp_enqueue_media();
        wp_enqueue_script( 'jquery' );
    }
}
