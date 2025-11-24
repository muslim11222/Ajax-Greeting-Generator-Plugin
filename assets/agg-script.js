



jQuery(document).ready(function($) {
     $(document).on('click', '#agg-btn', function() {
          let name = $('#agg-name').val();


          $.post(agg_ajax_object.ajax_url, {
               action: 'agg_generate_greeting',
               name: name
          }, function(response) {
               $('#agg-result').text(response.message);
          });
     });
});
