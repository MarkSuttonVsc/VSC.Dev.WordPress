<?php
/*
Plugin Name: PCC Subscription Table Shortcode 
Text Identifier: subscription-table-shortcode
Custom Post Type: None
Plugin URI: 
Description: A short code to display a table of active subscriptions for the current user, using the Paid Memberships Pro plugin. 
Version: 1.0 
Version Date: 2026-12-11
Version Notes: Plugin (PCP) Checked for WordPress 7.2, using database cache for improved performance.
Requires at least: 7.2
Requires PHP: 8.0
Author: Mark D Sutton
Author URI: https://visual-software.co.uk
License: GPLv2
Licence URI: https://www.gnu.org/licenses/gpl-2.0.html
*/

/*  Copyright 2026 Mark Sutton  (email : mark@visual-software.co.uk)

    This program is free software; you can redistribute it and/or modify
    it under the terms of the GNU General Public License as published by
    the Free Software Foundation; either version 2 of the License, or
    (at your option) any later version.

    This program is distributed in the hope that it will be useful,
    but WITHOUT ANY WARRANTY; without even the implied warranty of
    MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
    GNU General Public License for more details.

    You should have received a copy of the GNU General Public License
    along with this program; if not, write to the Free Software
    Foundation, Inc., 51 Franklin St, Fifth Floor, Boston, MA  02110-1301  USA
*/

if (!defined('ABSPATH')) exit; // Exit if accessed directly

function get_pms_fields( $user_id)
{
    global $wpdb;
    
    //this custom query has been formatted as one line to pass PCP checks
    //using $wpdb->prepare to prevent SQL injection
    //using $wpdb->wp_cache_get to utilize caching

    $cacheKey = "pms_fields_{$user_id}";
    $results = wp_cache_get($cacheKey);
    if ($results === false) {
        $results = $wpdb->get_results($wpdb->prepare(
            "SELECT user_id, status, post_title, expiration_date FROM {$wpdb->prefix}pms_member_subscriptions 
            INNER JOIN {$wpdb->prefix}posts 
              ON ({$wpdb->prefix}posts.id = {$wpdb->prefix}pms_member_subscriptions.subscription_plan_id) 
            WHERE status='active' AND {$wpdb->prefix}pms_member_subscriptions.user_id = %s", $user_id));
        wp_cache_set($cacheKey, $results);
    }

    //returns an array (rows, cols)
    return $results;
}

function pms_shortcode_output()
{
    $user_id = get_current_user_id();
    if ($user_id == 0) {
        return "*** User is not signed in ***";
    }

    $results = get_pms_fields($user_id);
    $content = '';
    if (is_countable($results) && count($results) > 0) {
        $content .= "<table class='pcc-pms-table'>";
        $content .= '<thead><tr><th>Subscription</th><th>Expires</th></thead>';
        $content .= "<tbody>";


        for ($i = 0; $i < count($results); $i++) {
            $content .= "<tr><td>" . esc_html($results[$i]->post_title) . "</td><td>";
            $expirationDate = !empty($results[$i]->expiration_date) ? (new DateTimeImmutable($results[$i]->expiration_date))->format('d/m/Y') : '';
            $content .= $expirationDate . "</td></tr>";
        }
        $content .= "</tbody>";
        $content .= "</table>";
    } else {
        $content .= "<div class='pcc-pms-not-valid-member'>Not a Member</div>";
    }


    return $content;
}

add_shortcode('subscription-table', 'pms_shortcode_output');

//no closing tag in plugin file!