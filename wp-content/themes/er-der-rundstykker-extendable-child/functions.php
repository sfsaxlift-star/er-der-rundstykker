<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function erdr_enqueue_assets() {
    wp_enqueue_style( 'extendable-style', get_template_directory_uri() . '/style.css', array(), wp_get_theme( get_template() )->get( 'Version' ) );
    wp_enqueue_style( 'erdr-child-style', get_stylesheet_uri(), array( 'extendable-style' ), wp_get_theme()->get( 'Version' ) );
}
add_action( 'wp_enqueue_scripts', 'erdr_enqueue_assets' );

/**
 * Settings page: the only thing that can't be computed automatically is
 * whether Monday's sales goals were met.
 */
function erdr_register_settings() {
    register_setting( 'erdr_settings', 'erdr_monday_sales_goal_met', array(
        'type'              => 'boolean',
        'default'           => false,
        'sanitize_callback' => 'rest_sanitize_boolean',
    ) );

    add_settings_section( 'erdr_main', __( 'Rundstykker', 'er-der-rundstykker' ), '__return_false', 'erdr-settings' );

    add_settings_field(
        'erdr_monday_sales_goal_met',
        __( 'Er salgsmålene nået denne uge?', 'er-der-rundstykker' ),
        'erdr_sales_goal_field_html',
        'erdr-settings',
        'erdr_main'
    );
}
add_action( 'admin_init', 'erdr_register_settings' );

function erdr_sales_goal_field_html() {
    $checked = get_option( 'erdr_monday_sales_goal_met' );
    ?>
    <label>
        <input type="checkbox" name="erdr_monday_sales_goal_met" value="1" <?php checked( $checked ); ?>>
        <?php esc_html_e( 'Ja — der er rundstykker på mandag', 'er-der-rundstykker' ); ?>
    </label>
    <p class="description"><?php esc_html_e( 'Fredagens plads/tidspunkt beregnes automatisk ud fra ugenummer og kræver ingen indstilling.', 'er-der-rundstykker' ); ?></p>
    <?php
}

function erdr_settings_page_html() {
    ?>
    <div class="wrap">
        <h1><?php esc_html_e( 'Rundstykker', 'er-der-rundstykker' ); ?></h1>
        <form method="post" action="options.php">
            <?php
            settings_fields( 'erdr_settings' );
            do_settings_sections( 'erdr-settings' );
            submit_button();
            ?>
        </form>
    </div>
    <?php
}

function erdr_add_settings_page() {
    add_options_page(
        __( 'Rundstykker', 'er-der-rundstykker' ),
        __( 'Rundstykker', 'er-der-rundstykker' ),
        'manage_options',
        'erdr-settings',
        'erdr_settings_page_html'
    );
}
add_action( 'admin_menu', 'erdr_add_settings_page' );

/**
 * Works out today's rundstykker status.
 *
 * Monday: always place 10, 09:00 — but only if sales goals were met.
 * Friday: alternates by ISO week number — even week = place 6 @ 09:00,
 *         odd week = place 10 @ 08:15.
 * Any other day: no rundstykker.
 */
function erdr_get_today_status() {
    $weekday = (int) current_time( 'N' ); // 1 = Monday ... 7 = Sunday

    if ( 1 === $weekday ) {
        $goal_met = get_option( 'erdr_monday_sales_goal_met' );

        return array(
            'available' => (bool) $goal_met,
            'place'     => 10,
            'time'      => '09:00',
            'note'      => $goal_met ? '' : __( 'Kun hvis salgsmålene bliver nået i denne uge.', 'er-der-rundstykker' ),
        );
    }

    if ( 5 === $weekday ) {
        $week = (int) current_time( 'W' );
        $even = ( 0 === $week % 2 );

        return array(
            'available' => true,
            'place'     => $even ? 6 : 10,
            'time'      => $even ? '09:00' : '08:15',
            'note'      => '',
        );
    }

    return array(
        'available' => false,
        'place'     => null,
        'time'      => null,
        'note'      => '',
    );
}

/**
 * [rundstykker_status] — drop this shortcode block anywhere in a page's
 * content to show today's live status. Everything else on the page is
 * normal, freely-editable block content.
 */
function erdr_status_shortcode() {
    $status = erdr_get_today_status();
    $today  = date_i18n( 'l \d. j. F', current_time( 'timestamp' ) );

    ob_start();
    ?>
    <div class="erdr-status erdr-status--<?php echo $status['available'] ? 'yes' : 'no'; ?>">
        <svg class="erdr-status__icon" viewBox="0 0 64 64" aria-hidden="true">
            <ellipse cx="32" cy="36" rx="25" ry="21" fill="#b97a3f"/>
            <ellipse cx="32" cy="32" rx="25" ry="21" fill="#dd9f56"/>
            <ellipse cx="32" cy="28" rx="22" ry="17" fill="#eec07f"/>
            <path d="M13 29 L51 29" stroke="#a5652f" stroke-width="2.2" stroke-linecap="round"/>
            <path d="M32 12 L32 44" stroke="#a5652f" stroke-width="2.2" stroke-linecap="round"/>
            <circle cx="20" cy="21" r="0.9" fill="#a5652f" opacity="0.6"/>
            <circle cx="26" cy="17" r="0.9" fill="#a5652f" opacity="0.6"/>
            <circle cx="40" cy="18" r="0.9" fill="#a5652f" opacity="0.6"/>
            <circle cx="45" cy="23" r="0.9" fill="#a5652f" opacity="0.6"/>
        </svg>
        <p class="erdr-status__eyebrow"><?php echo esc_html( $today ); ?></p>
        <p class="erdr-status__answer">
            <?php echo $status['available'] ? esc_html__( 'JA', 'er-der-rundstykker' ) : esc_html__( 'NEJ', 'er-der-rundstykker' ); ?>
        </p>
        <?php if ( $status['available'] ) : ?>
            <p class="erdr-status__detail">
                <?php
                printf(
                    /* translators: 1: place number, 2: time */
                    esc_html__( 'Nr. %1$s · kl. %2$s', 'er-der-rundstykker' ),
                    esc_html( $status['place'] ),
                    esc_html( $status['time'] )
                );
                ?>
            </p>
        <?php endif; ?>
        <?php if ( ! empty( $status['note'] ) ) : ?>
            <p class="erdr-status__note"><?php echo esc_html( $status['note'] ); ?></p>
        <?php endif; ?>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode( 'rundstykker_status', 'erdr_status_shortcode' );
