<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<div class="row">
  <?php
  $alertclass = "";
  if($this->session->flashdata('message-success')){
    $alertclass = "success";
  } else if ($this->session->flashdata('message-warning')){
    $alertclass = "warning";
  } else if ($this->session->flashdata('message-info')){
    $alertclass = "info";
  } else if ($this->session->flashdata('message-danger')){
    $alertclass = "danger";
  }

  if($this->session->flashdata('message-'.$alertclass)){ ?>
    <div class="col-lg-12 mb-4 " id="alerts">
      <div class="text-center p-2 fw-bold fs--1 alert23 alert-soft-<?php echo $alertclass; ?>">
      <!-- <div class="text-center alert23 alert-<?php echo $alertclass; ?>"> -->
        <?php
        echo $this->session->flashdata('message-'.$alertclass);
        ?>
      </div>
    </div>
  <?php } ?>
</div>
