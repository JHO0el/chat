<?php defined('BASEPATH') or exit('No direct script access allowed');
$is_admin = is_admin();
$i = 0;
foreach ($statuses as $status) {
  $total_pages = ceil($this->opportunities_model->do_kanban_query($status['id'],$this->input->get('search'),$this->input->get('assigned'),1,array(),true)/get_option('opportunities_kanban_limit'));

  $settings = '';
  // foreach(get_system_favourite_colors() as $color){
  //   $color_selected_class = 'cpicker-small';
  //   if($color == $status['color']){
  //     $color_selected_class = 'cpicker-big';
  //   }
  //   $settings .= "<div class='kanban-cpicker cpicker ".$color_selected_class."' data-color='".$color."' style='background:".$color.";border:1px solid ".$color."'></div>";
  // }
  ?>
  <ul class="col-11 col-lg-3" data-col-status-id="<?php echo $status['id']; ?>" data-total-pages="<?php echo $total_pages; ?>">
    <li class="kan-ban-col-wrapper">
      <div class="border-right panel_s">
        <?php
          $status_color = '';
          if(!empty($status["color"])){
            $status_color = 'style="color:black;border-bottom:3px solid '.$status['color'].'"';
          }
          $custom_summary = get_opportunities_summary_by_search($this->input->get('search'),$this->input->get('assigned'));
        ?>
        <div class="panel-heading-bg px-3"  data-status-id="<?php echo $status['id']; ?>" >
          <!-- <div class="kan-ban-step-indicator<?php if($status['isdefault'] == 1){ echo ' kan-ban-step-indicator-full'; } ?>"></div> -->

          <div class=" d-flex justify-content-between  align-items-start py-2 fw-bold" <?php if($status['isdefault'] == 1){ ?>data-toggle="tooltip" data-title="<?php echo _l('opportunities_converted_to_client') . ' - '. _l('client'); ?>"<?php } ?> <?php echo $status_color; ?>>
            <p class="heading pointer" <?php if($is_admin){ ?> data-order="<?php echo $status['statusorder']; ?>" data-color="<?php echo $status['color']; ?>" data-name="<?php echo $status['name']; ?>" onclick="edit_status(this,<?php echo $status['id']; ?>); return false;" <?php } ?>> <i class="fa fa-reorder pointer fs--1 me-2"></i><?php echo $status['name']; ?>
            </p>

            <p class="">
                <span class="badge text-bg-secondary  fs--2 "><i class="fas fa-money-bill-alt"></i>
                  <?php echo app_format_money($custom_summary[$statusSummaryIndex = array_search($status['id'], array_column($custom_summary, 'id'))]['value'], $base_currency) ?></span>
                  <span class="badge text-bg-secondary fs--2 ms-1"><i class="fas fa-users me-1"></i><?php echo $custom_summary[$statusSummaryIndex]['total']?></span>
            </p>
          </div>

      <!-- <a href="#" onclick="return false;" class="pull-right color-white kanban-color-picker kanban-stage-color-picker<?php if($status['isdefault'] == 1){ echo ' kanban-stage-color-picker-last'; } ?>" data-placement="bottom" data-toggle="popover" data-content="
            <div class='text-center'>
              <button type='button' return false;' class='btn btn-primary btn-block mtop10 new-opportunity-from-status'>
                <?php echo _l('new_opportunity'); ?>
              </button>
            </div>
            <?php if (is_admin()){?>
            <hr />
            <div class='kan-ban-settings cpicker-wrapper'>
              <?php echo $settings; ?>
            </div><?php } ?>" data-html="true" data-trigger="focus">
            <i class="fa fa-angle-down"></i>
          </a> -->
        </div>
        <div class="kan-ban-content-wrapper scrollbar" style="max-height: auto !important;border-radius: 0px 0px 10px 10px;">
          <div class="kan-ban-content" >
            <ul class="status opportunities-status sortable" data-opportunity-status-id="<?php echo $status['id']; ?>" style="margin-bottom: 40px;">
              <?php
              $opportunities = $this->opportunities_model->do_kanban_query($status['id'],$this->input->get('search'),$this->input->get('assigned'),1,array('sort_by'=>$this->input->get('sort_by'),'sort'=>$this->input->get('sort')));
              $total_opportunities = count($opportunities);
              foreach ($opportunities as $opportunity) {
                $this->load->view('admin/opportunities/_kan_ban_card', array('opportunity'=>$opportunity,'status'=>$status,'base_currency'=>$base_currency));
              } ?>
              <?php if($total_opportunities > 0 ){ ?>
              <li class="text-center not-sortable kanban-load-more" data-load-status="<?php echo $status['id']; ?>">
                <a href="#" class="btn btn-default  btn-block<?php if($total_pages <= 1){echo ' disabled';} ?>" data-page="1" style="margin-top:10px" onclick="kanban_load_more(<?php echo $status['id']; ?>,this,'opportunities/opportunities_kanban_load_more',315,360); return false;";>
                <?php echo _l('load_more'); ?>
                </a>
             </li>
             <?php } ?>
             <li class="text-center not-sortable mtop30 kanban-empty<?php if($total_opportunities > 0){echo ' hide';} ?>" style="margin-bottom:20px">
                <h4 style="font-size:12px">
                <i class="fas fa-info" aria-hidden="true"></i><br /><br />
                <?php echo _l('no_opportunities_found'); ?></h4>
              </li>
            </ul>
          </div>
        </div>
      </li>
    </ul>
    <?php $i++; } ?>
