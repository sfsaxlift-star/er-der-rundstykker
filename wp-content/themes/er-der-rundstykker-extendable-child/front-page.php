<?php
$erdr_status = erdr_get_today_status();
$erdr_today  = date_i18n( 'l \d. j. F', current_time( 'timestamp' ) );
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<main class="rundstykker-page">
    <div class="rundstykker-card rundstykker-card--<?php echo $erdr_status['available'] ? 'yes' : 'no'; ?>">
        <svg class="rundstykker-icon" viewBox="0 0 64 64" aria-hidden="true">
            <ellipse cx="32" cy="38" rx="26" ry="18" fill="#e8a860"/>
            <ellipse cx="32" cy="34" rx="26" ry="18" fill="#f3c081"/>
            <path d="M20 30 Q26 24 32 30 Q38 24 44 30" stroke="#c9873f" stroke-width="2.5" fill="none" stroke-linecap="round"/>
        </svg>

        <p class="rundstykker-date"><?php echo esc_html( $erdr_today ); ?></p>

        <?php if ( $erdr_status['available'] ) : ?>
            <p class="rundstykker-status rundstykker-status--yes"><?php esc_html_e( 'JA', 'er-der-rundstykker' ); ?></p>
            <p class="rundstykker-headline"><?php esc_html_e( 'Der er rundstykker i dag!', 'er-der-rundstykker' ); ?></p>
            <p class="rundstykker-details">
                <?php
                printf(
                    /* translators: 1: place number, 2: time */
                    esc_html__( 'Plads %1$s kl. %2$s', 'er-der-rundstykker' ),
                    esc_html( $erdr_status['place'] ),
                    esc_html( $erdr_status['time'] )
                );
                ?>
            </p>
        <?php else : ?>
            <p class="rundstykker-status rundstykker-status--no"><?php esc_html_e( 'NEJ', 'er-der-rundstykker' ); ?></p>
            <p class="rundstykker-headline"><?php esc_html_e( 'Ingen rundstykker i dag', 'er-der-rundstykker' ); ?></p>
        <?php endif; ?>

        <?php if ( ! empty( $erdr_status['note'] ) ) : ?>
            <p class="rundstykker-note"><?php echo esc_html( $erdr_status['note'] ); ?></p>
        <?php endif; ?>
    </div>
</main>

<?php wp_footer(); ?>
</body>
</html>
