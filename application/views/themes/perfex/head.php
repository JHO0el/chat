<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="<?php echo $locale; ?>">

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="user-scalable=no, width=device-width, initial-scale=1, maximum-scale=1">
    <link rel="manifest" href="assets/img/favicons/manifest.json"  href="<?php echo base_url(); ?>assets/img/favicons/manifest.json" >
	<title>
		<?php if (isset($title)) {
			echo $title;
		} ?>
	</title>
	<link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>assets/css2/theme-rtl.css">
	<link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>assets/css2/theme.css">
	<link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>assets/css2/user-rtl.css">
	<link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>assets/css2/user.css">
	<link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>assets/css2/index.css">
	<link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>assets/css2/index.css">
	<link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>assets/css2/index.css">

	<link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>assets/vendors/flatpickr/flatpickr.min.css">
	<link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>assets/vendors/prism/prism-okaidia.css">
	<link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>assets/vendors/simplebar/simplebar.min.css">

    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.8/css/line.css">


	<!-- <?php echo compile_theme_css(); ?> -->
	<link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@300;400;600;700;800;900&amp;display=swap"
		rel="stylesheet">
	<script src="<?php echo base_url('assets/js2/config.js'); ?>"></script>
	<script src="<?php echo base_url('assets/vendors/simplebar/simplebar.min.js'); ?>"></script>
	<script src="<?php echo base_url('assets/vendors/imagesloaded/imagesloaded.pkgd.min.js'); ?>"></script>




	<script src="<?php echo base_url('assets/plugins/jquery/jquery.min.js'); ?>"></script>

	<script>
      var phoenixIsRTL = window.config.config.phoenixIsRTL;
      if (phoenixIsRTL) {
        var linkDefault = document.getElementById('style-default');
        var userLinkDefault = document.getElementById('user-style-default');
        linkDefault.setAttribute('disabled', true);
        userLinkDefault.setAttribute('disabled', true);
        document.querySelector('html').setAttribute('dir', 'rtl');
      } else {
        var linkRTL = document.getElementById('style-rtl');
        var userLinkRTL = document.getElementById('user-style-rtl');
        linkRTL.setAttribute('disabled', true);
        userLinkRTL.setAttribute('disabled', true);
      }
    </script>
	<?php app_customers_head(); ?>

</head>

<body class="customers <?php echo strtolower($this->agent->browser()); ?><?php if (is_mobile()) {
	   echo ' mobile';
   } ?><?php if (isset($bodyclass)) {
		echo ' ' . $bodyclass;
	} ?>" <?php if ($isRTL == 'true') {
		 echo 'dir="rtl"';
	 } ?>>
	<?php hooks()->do_action('customers_after_body_start'); ?>
