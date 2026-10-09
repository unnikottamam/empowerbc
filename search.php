<?php
/**
 * Search — disabled; redirects to home page.
 *
 * @package empower
 */

wp_redirect( home_url( '/' ), 301 );
exit;
