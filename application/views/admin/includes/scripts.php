<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php include_once(APPPATH.'views/admin/includes/helpers_bottom.php'); ?>

<?php hooks()->do_action('before_js_scripts_render'); ?>

<?php echo app_compile_scripts();

/**
 * Global function for custom field of type hyperlink
 */
echo get_custom_fields_hyperlink_js_function(); ?>
<?php
/**
 * Check for any alerts stored in session
 */
app_js_alerts();
?>
<?php
/**
 * Check pusher real time notifications
 */
if(get_option('pusher_realtime_notifications') == 1){ ?>
   <script type="text/javascript">
   $(function(){
         // Enable pusher logging - don't include this in production
         Pusher.logToConsole = false;
         <?php $pusher_options = hooks()->apply_filters('pusher_options', array(['disableStats'=>true]));
            if(!isset($pusher_options['cluster']) && get_option('pusher_cluster') != ''){
                  $pusher_options['cluster'] = get_option('pusher_cluster');
            }
         ?>
         var pusher_options = <?php echo json_encode($pusher_options); ?>;
         var pusher = new Pusher("<?php echo get_option('pusher_app_key'); ?>", pusher_options);
         var channel = pusher.subscribe('notifications-channel-<?php echo get_staff_user_id(); ?>');

         channel.bind('notification', function(data) {
            fetch_notifications();
         });
   });
   </script>
<?php } ?>

<audio id="miAudio" style="display:none" controls>
   <source type="audio/mp3" src="<?php echo base_url('assets/sounds/bell.mp3'); ?>">
</audio>

<div class="notifications-box" id="notifications-box">

</div>

<div class="myAlert-bottom alert alert-soft-danger" id="alert-notification" >
  <a href="#" class="close" onclick="hideAlert()" style="color:white;opacity:0.8 !important;">&times;</a>
  <div class="alert-body">
  </div>
</div>

<script src="<?php echo base_url('assets/js/app.js?v=' . get_app_version_js()); ?>" defer></script>
<script src="<?php echo base_url('assets/vendors/popper/popper.min.js'); ?>" defer></script>
<script src="<?php echo base_url('assets/vendors/anchorjs/anchor.min.js'); ?>" defer></script>
<!-- <script src="<?php echo base_url('assets/vendors/is/is.min.js'); ?>" defer></script> -->
<script src="<?php echo base_url('assets/vendors/fontawesome/all.min.js'); ?>" defer></script>

<script src="<?php echo base_url('assets/vendors/lodash/lodash.min.js'); ?>" defer></script>
<!-- <script src="<?php echo base_url('assets/vendors/list.js/list.min.js'); ?>" defer></script> -->
<script src="<?php echo base_url('assets/vendors/feather-icons/feather.min.js'); ?>" defer></script>
<script src="<?php echo base_url('assets/vendors/dayjs/dayjs.min.js'); ?>" defer></script>
<script src="<?php echo base_url('assets/js2/phoenix.js'); ?>" defer></script>
<!-- <script src="<?php echo base_url('assets/vendors/prism/prism.js'); ?>" defer></script> -->
<script src="<?php echo base_url('assets/vendors/bootstrap/bootstrap.min.js'); ?>" defer></script>
<script src="https://cdn.jsdelivr.net/npm/intro.js-mit@3.0.0/intro.min.js"></script>
<!-- <script src="https://code.highcharts.com/highcharts.js"></script> -->


<script>
   document.addEventListener('DOMContentLoaded', function() {
      <?php if(get_company_is_trial()){ ?>
         $('#clock').removeClass('d-none');
         $('#clock-2').removeClass('d-none');
         $.post('<?php echo admin_url() . 'company/check_expires'?>',{}).done(function (response) {
            var data = JSON.parse(response);

            if(data.is_expired){
               $('#trial-modal').modal('show');
            } else {
               const expiryDate = data.time;


               function updateCountdown(expiryDate) {
                  const now = new Date();
                  const expiry = new Date(expiryDate);
                  const timeDifference = expiry - now;

                  //if (timeDifference <= 0) {
                    // return "Tiempo expirado";
                  //}

                  const days = Math.floor(timeDifference / (1000 * 60 * 60 * 24));
                  const hours = Math.floor((timeDifference % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                  const minutes = Math.floor((timeDifference % (1000 * 60 * 60)) / (1000 * 60));
                  const seconds = Math.floor((timeDifference % (1000 * 60)) / 1000);

                  $('#clock').removeClass('d-none');
                  $('#clock-2').removeClass('d-none');

                  return {
                     days: days,
                     hours: hours.toString().padStart(2, '0'),
                     minutes: minutes.toString().padStart(2, '0'),
                     seconds: seconds.toString().padStart(2, '0')
                  };
               }

               function displayCountdown() {
                  const countdown = updateCountdown(expiryDate);
                  //if (countdown === "Tiempo expirado") {
                //     $('#clock').text(countdown);
                 //    return;
                  //}
                  if(countdown.days >= 2){
                     $('#trial-time').text(
                     `${countdown.days} días`
                     );
                     $('#trial-time-2').text(
                        `${countdown.days} días`
                        );
                  }
                  else{
                     $('#trial-time').html(
                     `${countdown.hours}:${countdown.minutes}:${countdown.seconds}`
                     );
                     $('#trial-time-2').html(
                     `${countdown.hours}:${countdown.minutes}:${countdown.seconds}`
                     );
                  }

               }
               setInterval(displayCountdown, 1000);
         }

         }).fail(function (data) { });


      <?php } else{ ?>
         $('#clock').removeClass('clock-container-resp');
         $('#clock').addClass('d-none');
      <?php }?>
  });


</script>
<?php app_admin_footer(); ?>
