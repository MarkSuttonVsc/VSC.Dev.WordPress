<?php
/*
Plugin Name: VSC User Data Display 
Text Identifier: user-data-display-shortcode
Custom Post Type: None
Plugin URI: 
Description: A short code to display the string value of a given field for the current user data. E.g. [current-user-data fieldname="first_name"]
Version: 1.4 
Version Date: 2026-12-11
Version Notes: Plugin (PCP) Checked for WordPress 7.0.3, using database cache for improved performance. Does not support PMS fields any more.
Requires at least: 7.0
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

add_shortcode('current-user-data', 'shortcode_output');

function shortcode_output($atts, $content = NULL)
{
    $user_id = get_current_user_id();
    if ($user_id == 0) {
        return "*** User is not signed in ***";
    }

    $fieldname = $atts['fieldname'];
    if ($fieldname == "") {
        return "*** No field name specified ***";
    }

    if ($fieldname == "first_name" || $fieldname == "last_name" || $fieldname == "boat_name") {
        $meta = get_user_meta($user_id, $fieldname, true);
        if (!is_array($meta)) {
            return esc_html($meta);
        } else {
            $comma_list = implode(', ', $meta);
            return $comma_list;
        }
    } 
    else {
            return "*** Field name is not supported ***" . $fieldname;
    }
}

//no closing tag in plugin file!