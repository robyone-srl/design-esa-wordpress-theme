<?php
global $refpost, $img_url, $img_alt, $img_caption, $avatar_size_class;

$post_target = ! empty( $refpost ) ? $refpost : get_the_ID();
$has_thumbnail = has_post_thumbnail( $post_target );

if ( empty( $avatar_size_class ) ) {
    $avatar_size_class = 'size-xl';
}

$img_url     = '';
$img_alt     = '';
$img_caption = '';
$img_title   = '';

if ( $has_thumbnail ) {
    $img_url = get_the_post_thumbnail_url( $post_target, 'post-thumbnail' );

    if ( $img_url ) {
        $attachment_id = attachment_url_to_postid( $img_url );
        $img           = $attachment_id ? get_post( $attachment_id ) : null;

        if ( $img ) {
            $img_title   = $img->post_title;
            $img_alt     = get_post_meta( $img->ID, '_wp_attachment_image_alt', true ) ?: '';
            $img_caption = $img->post_excerpt;
        }
    }
}
?>

<?php if ( ! empty( $img_url ) ) : ?>
    <div
        class="avatar <?php echo esc_attr( $avatar_size_class ); ?>"
        style="background-size: cover; background-position: center; background-image: url('<?php echo esc_url( $img_url ); ?>');"
    ></div>
<?php endif; ?>