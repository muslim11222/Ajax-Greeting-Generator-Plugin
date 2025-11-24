<?php 


if(!defined('ABSPATH')){
     exit; // exit if accessed directly
}

class AGG_Handler {

     public function __construct() {
          add_action('wp_enqueue_scripts', array($this, 'agg_enqueue_scripts'));

          //shortcode to display greeting button
          add_shortcode('agg_greeting_button', array($this, 'agg_display_button'));

          // AJAX action for logged-in users
          add_action('wp_ajax_agg_generate_greeting', array($this, 'agg_generate_greeting'));
          // AJAX action for non-logged-in users
          add_action('wp_ajax_nopriv_agg_generate_greeting', array($this,'agg_generate_greeting'));
     }


     // Function to generate greeting
     public function agg_generate_greeting() {
          $name = isset($_POST['name']) ? sanitize_text_field($_POST['name']) : '';

          if(empty($name)) {
               wp_send_json(array(
                    'status' => 'error',
                    'message' => 'Name cannot be empty.'
               ));
          }

          wp_send_json(array(
               'status' => 'success',
               'message' => "Hello, {$name}!"
          ));
     }

     // Function to display greeting button
     public function agg_display_button(){
          ob_start(); ?>

        <div class="agg-wrapper">
            <input type="text" id="agg-name" placeholder="Enter your name"><br><br>
            <button id="agg-btn">Generate Greeting</button>
            <p id="agg-result" style="margin-top:10px;"></p>
        </div>

        <?php
        return ob_get_clean();
     }

     // Enqueue scripts and styles
     public function agg_enqueue_scripts(){
          wp_enqueue_script('agg-ajax-script',
           AGG_PLUGIN_URL . 'assets/agg-script.js', array('jquery'), null, true );

          wp_localize_script('agg-ajax-script', 'agg_ajax_object', array(
            'ajax_url' => admin_url('admin-ajax.php')
          ));
     }
}

?>
