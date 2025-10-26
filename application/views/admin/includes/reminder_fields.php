<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php echo form_hidden('rel_id',$id); ?>
<?php echo form_hidden('rel_type',$name); ?>
<div class="row g-6">
    <div class="<?php echo $name == 'lead' || $name =='opportunity' ? ' col-12 col-lg-7':' col-12' ?>">

      <?php echo render_datetime_input('date','set_reminder_date','',array('data-date-min-date'=>_d(date('Y-m-d')))); ?>
      <?php
        if($name === 'lead'){
          // echo '<h1> ****'.$lead->activity_id.'</h1>';
          $selected = '';
          if(isset($lead)){
            $selected = $lead->activity_id;
          }
          else if(isset($activity_id)){
            $selected = $activity_id;
          }
          echo render_leads_activity_select($activities, $selected,'lead_add_edit_select_activity');
        }

        if($name === 'opportunity'){
          // echo '<h1> ****'.$lead->activity_id.'</h1>';
          $selected = '';
          if(isset($opportunity)){
            $selected = $opportunity->activity_id;
          }
          else if(isset($activity_id)){
            $selected = $activity_id;
          }
          echo render_leads_activity_select($activities, $selected,'opportunity_add_edit_select_activity');
        }
     ?>

      <?php echo render_textarea('description','reminder_description'); ?>
        <!-- <?php echo render_select('staff',$members,array('staffid',array('firstname','lastname')),'reminder_set_to',get_staff_user_id(),array('data-current-staff'=>get_staff_user_id())); ?> -->

      <?php if(is_email_template_active('reminder-email-staff')) { ?>
        <div class="form-group">
          <div class="checkbox checkbox-primary">
            <input type="checkbox" name="notify_by_email" id="notify_by_email">
            <label for="notify_by_email"><?php echo _l('reminder_notify_me_by_email'); ?></label>
          </div>
        </div>
      <?php } ?>
    </div>

    <?php if($name ==='lead' || $name === 'opportunity'){ ?>
      <div class="col-12 col-lg-5">
        <div id='calendar-reminder' class="calendar-reminder">
        </div>
      </div>
    <?php }?>

</div>
<script>
  $(document).ready(function () {
    var calendarEl = $('#calendar-reminder');

    calendarEl.html(
      `<div class=""></div><div class="loader-3" style="left:inherit !important;">
        <div class="pulse"></div>
        <div class="pulse"></div>
        <div class="pulse"></div>
      </div>`
    );

    var calendar = new FullCalendar.Calendar(calendarEl[0], {
      initialView: 'timeGridDay',
      slotMinTime: '08:00:00',
      slotMaxTime: '20:00:00',
      locale: 'es',
      headerToolbar: {
        left: 'prev,next',
        center: 'title',
        right: ''
      },
      allDaySlot: false,
      eventContent: function (arg) {
        var eventTitle = arg.event.title;
        var description = arg.event.extendedProps.description;
        var eventHtml =
          '<div class="fc-content"><p class="badge badge-phoenix badge-phoenix-secondary mb-0">' +
          eventTitle +
          '</p><p class="fs--2 mb-0" style="color:gray; mt-1">' +
          description +
          '</p></div>';

        return { html: eventHtml };
      },
      events: function (info, successCallback, failureCallback) {
        var selectedDate = info.startStr.split('T')[0];
        fetch(admin_url + 'misc/reminders_by_date/' + selectedDate)
          .then(function (response) {
            return response.json();
          })
          .then(function (data) {
            calendarEl.find('p').remove();

            var transformedData = data.map(function (event) {
              let titlecustom = '';

              if (event.title != null) {
                titlecustom = event.title;
              } else {
                if (event.rel_type === 'lead') {
                  titlecustom = 'lead';
                } else if (event.rel_type === 'proposal') {
                  titlecustom = 'propuesta';
                } else if (event.rel_type === 'customer') {
                  titlecustom = 'cliente';
                } else if (event.rel_type === 'estimate') {
                  titlecustom = 'presupuesto';
                } else if (event.rel_type === 'ticket') {
                  titlecustom = 'ticket';
                } else if (event.rel_type === 'task') {
                  titlecustom = 'tarea';
                } else if (event.rel_type === 'invoice') {
                  titlecustom = 'factura';
                } else if (event.rel_type === 'expense') {
                  titlecustom = 'gasto';
                } else if (event.rel_type === 'opportunity') {
                  titlecustom = 'oportunidad';
                }
              }

              return {
                start: event.date,
                title: titlecustom,
                description: event.description ? event.description.substring(0, 10) : ''
              };
            });
            successCallback(transformedData);
          })
          .catch(function (error) {
            failureCallback(error);
          });
      }
    });

    setTimeout(() => {
      calendar.render();
    }, 3000);
  });
</script>

