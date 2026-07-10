<?php
$erdr_status = erdr_get_today_status();
get_header();
?>

<main class="rundstykker-page">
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
</main>

<?php get_footer(); ?>
