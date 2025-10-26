

<div class="card position-relative border-0">


<ul class="dropdown-menu notifications animated fadeIn width400"  data-total-unread="<?php echo $current_user->total_unread_notifications; ?>">
  <li class="not_mark_all_as_read">
    <a href="#" onclick="mark_all_notifications_as_read_inline(); return false;"><?php echo _l('mark_all_as_read'); ?></a>
  </li>
  <?php
  $_notifications = $this->misc_model->get_user_notifications();
  foreach($_notifications as $notification){ ?>
    <li class="relative notification-wrapper" data-notification-id="<?php echo $notification['id']; ?>">
      <?php if(!empty($notification['link'])){ ?>
        <a href="<?php echo admin_url($notification['link']); ?>" class="notification-top notification-link">
        <?php } ?>
        <div class="notification-box<?php if($notification['isread_inline'] == 0){echo ' unread';} ?>">
          <?php
          if(($notification['fromcompany'] == NULL && $notification['fromuserid'] != 0) || ($notification['fromcompany'] == NULL && $notification['fromclientid'] != 0)){
            if($notification['fromuserid'] != 0){
             echo staff_profile_image($notification['fromuserid'],array('staff-profile-image-small','img-circle notification-image','pull-left'));
           } else {
            echo '<img src="'.contact_profile_image_url($notification['fromclientid']).'" class="client-profile-image-small img-circle pull-left notification-image">';
          }
        }
        ?>
        <div class="media-body">
          <?php
          $additional_data = '';
          if(!empty($notification['additional_data'])){
            $additional_data = unserialize($notification['additional_data']);

            $i = 0;
            foreach($additional_data as $data){
              if(strpos($data,'<lang>') !== false){
                $lang = get_string_between($data, '<lang>', '</lang>');
                $temp = _l($lang);
                if(strpos($temp,'project_status_') !== FALSE){
                  $status = get_project_status_by_id(strafter($temp, 'project_status_'));
                  $temp = $status['name'];
                }
                $additional_data[$i] = $temp;
              }
              $i++;
            }
          }

          // if(!empty($additional_data[1])){
          //   ($notification['date'])
          // }
          $description = _l($notification['description'], $additional_data);
          if(($notification['fromcompany'] == NULL && $notification['fromuserid'] != 0)
            || ($notification['fromcompany'] == NULL && $notification['fromclientid'] != 0)){
           if($notification['fromuserid'] != 0){
            $description = $notification['from_fullname']. ' - ' . $description;
          } else {
            $description = $notification['from_fullname']. ' - ' . $description . '<br /><span class="label inline-block mtop5 label-info">'._l('is_customer_indicator').'</span>';
          }
        }
        echo '<span class="notification-title">'. $description .'</span>'; ?><br />
        <small class="text-muted">
          <span class="text-has-action notification-date" data-placement="right" data-toggle="tooltip" data-title="<?php echo _dt($notification['date']); ?>">
            <!-- <?php echo _df($notification['date']); ?> -->
            <?php echo _df(!empty($additional_data[1]) ? $additional_data[1] : $notification['date']); ?>
          </span>
        </small>
      </div>
    </div>
    <?php if(!empty($notification['link'])){ ?>
    </a>
  <?php } ?>
  <?php if($notification['isread_inline'] == 0){ ?>
    <a href="#" class="text-muted pull-right not-mark-as-read-inline" onclick="set_notification_read_inline(<?php echo $notification['id']; ?>);" data-placement="left" data-toggle="tooltip" data-title="<?php echo _l('mark_as_read'); ?>"><small><i class="fa fa-circle-thin" aria-hidden="true"></i></small></a>
  <?php } ?>
</li>
<?php } ?>
<?php if(count($_notifications) != 0){ ?>
  <li class="divider no-mbot"></li>
<?php } ?>
<li class="text-center">
  <?php if(count($_notifications) > 0){ ?>
    <a href="<?php echo admin_url('profile?notifications=true'); ?>"><?php echo _l('nav_view_all_notifications'); ?></a>
  <?php } else { ?>
    <?php echo _l('nav_no_notifications'); ?>
  <?php } ?>
</li>
</ul>

<div class="card-header p-2">
   <div class="d-flex justify-content-between">
      <h5 class="text-black mb-0">Notificaciones</h5><button class="btn btn-link p-0 fs--1 fw-normal" type="button">Marcar todo como leído</button>
   </div>
</div>
<div class="card-body p-0">
   <div class="scrollbar-overlay" style="height: 27rem;">
      <div class="border-300">


        <?php
        $_notifications = $this->misc_model->get_user_notifications();
        foreach ($_notifications as $notification) { ?>

          <?php if (!empty($notification['link'])) { ?>
            <a href="<?php echo admin_url($notification['link']); ?>" style="text-decoration: none; ">
              <?php } ?>
              <div class=" px-2 px-sm-3 py-0 border-300 notification-card position-relative border-bottom <?php if ($notification['isread_inline'] == 0) {
                echo ' unread';
              } ?>">
            <div class="notification-box">
              <div class="d-flex align-items-center justify-content-between position-relative">
                <div class="d-flex">
                  <div class="avatar avatar-m status-online me-1">

                    <?php
                    if (($notification['fromcompany'] == NULL && $notification['fromuserid'] != 0) || ($notification['fromcompany'] == NULL && $notification['fromclientid'] != 0)) {
                      if ($notification['fromuserid'] != 0) {
                        echo staff_profile_image($notification['fromuserid'], array('rounded-circle'));
                      } else {
                        echo '<img src="' . contact_profile_image_url($notification['fromclientid']) . '" class="rounded-circle">';
                      }
                    }
                    ?>
                  </div>
                  <div class="flex-1 me-sm-2">

                    <?php
                    $additional_data = '';
                    if (!empty($notification['additional_data'])) {
                      $additional_data = unserialize($notification['additional_data']);

                      $i = 0;
                      foreach ($additional_data as $data) {
                        if (strpos($data, '<lang>') !== false) {
                          $lang = get_string_between($data, '<lang>', '</lang>');
                          $temp = _l($lang);
                          if (strpos($temp, 'project_status_') !== FALSE) {
                            $status = get_project_status_by_id(strafter($temp, 'project_status_'));
                            $temp = $status['name'];
                          }
                          $additional_data[$i] = $temp;
                        }
                        $i++;
                      }
                    }
                    $description = _l($notification['description'], $additional_data);
                    $username = '';
                    if (
                      ($notification['fromcompany'] == NULL && $notification['fromuserid'] != 0)
                      || ($notification['fromcompany'] == NULL && $notification['fromclientid'] != 0)
                    ) {
                      if ($notification['fromuserid'] != 0) {
                        $username = $notification['from_fullname'];
                      } else {
                        $description = $description . '<br /><span class="label inline-block mtop5 label-info">' . _l('is_customer_indicator') . '</span>';
                      }
                    }
                    echo '<h4 class="fs--1 text-black">' . $username . '
                            </h4> <p class="fs--1 text-1000 mb-2 mb-sm-1 fw-semibold">
                          ' . $description . '<span class="ms-2 text-400 fw-bold fs--2">
                          </span>
                        </p>'
                      ?>
                       <span class="text-has-action notification-date d-none" data-placement="right" data-toggle="tooltip" data-title="<?php echo _dt($notification['date']); ?>">
                          <?php echo _df(!empty($additional_data[1]) ? $additional_data[1] : $notification['date']); ?>
                        </span>
                    <p class="text-600 fs--3 mb-0"><span class="me-1 fas fa-clock"></span><span class="fw-bold notification-time">
                        <?php echo time_ago($notification['date']); ?>
                      </span>
                    </p>
                  </div>
                </div>
              </div>
            </div>
            </div>
          </a>
        <?php } ?>

        </div>
                        </div>
                     </div>
                     <div class="card-footer p-0 border-top border-0">
                       <div class="my-2 text-center fw-bold fs--2 text-600">
                          <?php if(count($_notifications) > 0){ ?>
                            <a class="fw-bolder" href="<?php echo admin_url('profile?notifications=true'); ?>"><?php echo _l('nav_view_all_notifications'); ?></a>
                            <?php } else { ?>
                              <?php echo _l('nav_no_notifications'); ?>
                          <?php } ?>
                        </div>
                     </div>
                </div>
