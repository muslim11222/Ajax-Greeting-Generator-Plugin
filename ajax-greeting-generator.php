<?php 


/**
 * Plugin Name: Ajax Greeting Generator
 * Description: A simple WordPress plugin that generates greetings using AJAX.
 * Version: 1.0
 * Author: Muslim khan
 */

if(!defined('ABSPATH')){
     exit; // exit if accessed directly
}

define('AGG_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('AGG_PLUGIN_URL', plugin_dir_url(__FILE__));

// include necessary files
include_once AGG_PLUGIN_DIR . 'includes/agg-handler.php';

new AGG_Handler();

?>
