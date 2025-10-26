<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<!-- <div class="form-group items-wrapper select-placeholder<?php if(has_permission('items','','create')){ echo ' input-group-select'; } ?>" >
  <div class="<?php if(has_permission('items','','create')){ echo 'input-group input-group-select'; } ?>" style="width:390px">
    <label for="custom_view" class="form-label " style="padding:0" >Articulos</label>
    <select name="item_select" class="form-control selectpicker no-margin<?php if($ajaxItems == true){echo ' ajax-search';} ?><?php if(has_permission('items','','create')){ echo ' _select_input_group'; } ?>" data-width="false" id="item_select" data-none-selected-text="<?php echo _l('add_item'); ?>" data-live-search="true">
        <option value=""></option>
        <?php foreach($items as $group_id=>$_items){ ?>
          <optgroup data-group-id="<?php echo $group_id; ?>" label="<?php echo $_items[0]['group_name']; ?>">
            <?php foreach($_items as $item){ ?>
              <option value="<?php echo $item['id']; ?>" data-subtext="<?php echo strip_tags(mb_substr($item['long_description'],0,200)).'...'; ?>">(<?php echo app_format_number($item['rate']); ; ?>) <?php echo $item['description']; ?></option>
            <?php } ?>
          </optgroup>
        <?php } ?>
    </select>
    <?php if(has_permission('items','','create')){ ?>
      <div class="input-group-text">
        <a href="#" data-toggle="modal" style="color:black" data-target="#sales_item_modal">
          <i class="fa fa-plus"></i>
        </a>
      </div>
    <?php } ?>

  </div>
</div> -->
<label for="custom_view" class="form-label " style="padding:0" >Articulos</label>
<div class="input-group mb-3">
  <select name="item_select" class="form-control selectpicker no-margin<?php if($ajaxItems == true){echo ' ajax-search';} ?><?php if(has_permission('items','','create')){ echo ' _select_input_group'; } ?>" data-width="false" id="item_select" data-none-selected-text="<?php echo _l('add_item'); ?>" data-live-search="true">
        <option value=""></option>
        <?php foreach($items as $group_id=>$_items){ ?>
          <optgroup data-group-id="<?php echo $group_id; ?>" label="<?php echo $_items[0]['group_name']; ?>">
            <?php foreach($_items as $item){ ?>
              <option value="<?php echo $item['id']; ?>" data-subtext="<?php echo strip_tags(mb_substr($item['long_description'],0,200)).'...'; ?>">(<?php echo app_format_number($item['rate']); ; ?>) <?php echo $item['description']; ?></option>
            <?php } ?>
          </optgroup>
        <?php } ?>
    </select>
    <?php if(has_permission('items','','create')){ ?>
      <span class="input-group-text">
        <a href="#" data-toggle="modal" style="color:black" data-target="#sales_item_modal"><i class="fa fa-plus"></i></a>
      </span>
    <?php } ?>
</div>

