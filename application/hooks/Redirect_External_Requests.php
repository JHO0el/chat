<?php
defined('BASEPATH') OR exit('No direct script access allowed');

function redirect_external_requests() {
    $CI =& get_instance();

    $referrer = $CI->input->server('HTTP_REFERER');

    $current_url = current_url();

    $landing_page = base_url();

    // Las URLs permitidas desde la landing page
    $allowed_urls = [
        base_url('admin/authentication'),
        base_url('admin/authentication/register'),
        base_url('pricing'),
        // base_url('admin/authentication/confirmation_email'),
        // base_url('admin/authentication/reset_password'),
    ];

    if (in_array($current_url, $allowed_urls)) {
        if (empty($referrer) || parse_url($referrer, PHP_URL_HOST) . '/' != parse_url($landing_page, PHP_URL_HOST) . '/') {
            redirect(base_url());
            exit;
        }
    }
}
