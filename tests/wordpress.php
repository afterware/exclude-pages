<?php
$add_page = static function ( $title, $parent = 0 ) {
    $id = wp_insert_post( array( 'post_title' => $title, 'post_type' => 'page', 'post_status' => 'publish', 'post_parent' => $parent ), true );
    if ( is_wp_error( $id ) ) throw new RuntimeException( 'Cannot create the page hierarchy.' );
    return $id;
};
$parent = $add_page( 'Hidden section' );
$child = $add_page( 'Hidden child', $parent );
$grandchild = $add_page( 'Hidden grandchild', $child );
$visible = $add_page( 'Visible section' );
update_option( EP_OPTION_NAME, (string) $parent );
$ids = wp_list_pluck( get_pages( array( 'include' => array( $grandchild, $visible ) ) ), 'ID' );
if ( $ids !== array( $visible ) ) throw new RuntimeException( 'A filtered listing did not honor the excluded ancestor.' );
add_filter( 'ep_admin_bail_out', '__return_true' );
$ids = wp_list_pluck( get_pages( array( 'include' => array( $grandchild, $visible ) ) ), 'ID' );
remove_filter( 'ep_admin_bail_out', '__return_true' );
if ( ! in_array( $grandchild, $ids, true ) ) throw new RuntimeException( 'The admin bypass must preserve excluded pages.' );
echo "PASS nested page exclusion, visible sibling and administrative bypass\n";
