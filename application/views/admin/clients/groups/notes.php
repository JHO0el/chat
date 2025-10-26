<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php if(isset($client)){ ?>
<div class="border-bottom border-translucent mb-4 mx-n3 px-2 pb-2  mx-lg-n2 px-lg-2">
   <div class="row">
        <div class="col-md-12">
            <div class="row align-items-center justify-content-between ps-2 g-2 mb-3">
                <div class="col-auto mb-2">
                    <h2 class="mb-0"><?php echo _l('contracts_notes_tab'); ?></h2>
                </div>
                <div class="col-auto">
                    <a href="#" class="btn btn-primary  " onclick="slideToggle('.usernote'); return false;"><span class="fas fa-plus fs--1 me-1"></span><?php echo _l('new_note'); ?></a>
                </div>
            </div>
        </div>
   </div>
</div>
</div>
 <div class="clearfix"></div>
 <div class="usernote d-none mt-4 mb-4">
    <?php echo form_open(admin_url( 'misc/add_note/'.$client->userid.'/customer'), array('id'=>'save-note') ); ?>
    <?php echo render_textarea( 'description', 'note_description', '',array( 'rows'=>5)); ?>
    <button type="submit" class="btn btn-primary mt-2 pull-right mbot15">
        <?php echo _l( 'submit'); ?>
    </button>
    <?php echo form_close(); ?>
</div>
<div class="clearfix"></div>
<div class="mtop15">
    <table class="table dt-table" data-order-col="2" data-order-type="desc">
        <thead>
            <tr>
                <th width="40%">
                    <?php echo _l( 'clients_notes_table_description_heading'); ?>
                </th>
                <th>
                    <?php echo _l( 'clients_notes_table_addedfrom_heading'); ?>
                </th>
                <th>
                    <?php echo _l( 'clients_notes_table_dateadded_heading'); ?>
                </th>
                <th class="unsorting">
                </th>
            </tr>
        </thead>
        <tbody class="fs--1">
            <?php foreach($user_notes as $note){ ?>
            <tr>
                <td width="40%">
                  <div data-note-description="<?php echo $note['id']; ?>" class="fs--1">
                    <?php echo check_for_links($note['description']); ?>
                </div>
                <div data-note-edit-textarea="<?php echo $note['id']; ?>" class="hide">
                    <textarea name="description" class="form-control" rows="4"><?php echo clear_textarea_breaks($note['description']); ?></textarea>
                    <div class="text-right mtop15">
                      <button type="button" class="btn btn-default" onclick="toggle_edit_note(<?php echo $note['id']; ?>);return false;"><?php echo _l('cancel'); ?></button>
                      <button type="button" class="btn btn-warning" onclick="edit_note(<?php echo $note['id']; ?>);"><?php echo _l('update_note'); ?></button>
                  </div>
              </div>
          </td>
          <td>
            <?php echo '<a href="'.admin_url( 'profile/'.$note[ 'addedfrom']). '" class="fw-bold">'.$note[ 'firstname'] . ' ' . $note[ 'lastname'] . '</a>' ?>
        </td>
        <td data-order="<?php echo $note['dateadded']; ?>">
         <?php if(!empty($note['date_contacted'])){ ?>
           <span data-toggle="tooltip" data-title="<?php echo html_escape(_dt($note['date_contacted'])); ?>">
              <i class="fa fa-phone-square text-success font-medium valign" aria-hidden="true"></i>
          </span>
          <?php } ?>
          <?php echo _dt($note[ 'dateadded']); ?>
        </td>
        <td >
            <div class="btn-group">
                <a href="#" class="dropdown-toggle fs-1 text-black me-1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fas fa-ellipsis-h"></i>
                </a>
                <ul class="dropdown-menu dropdown-menu-right">
                <li>
                    <a href="#" class="fw-semi-bold" onclick="toggle_edit_note(<?php echo $note['id']; ?>);return false;"> <i class="fas fa-pencil-alt me-1"></i><?php echo _l('edit'); ?></a>
                <li>
                <li>
                    <a href="<?php echo admin_url('misc/delete_note/'. $note['id']); ?>" class="text-danger _delete"><i class="fas fa-trash"></i> <?php echo _l('delete'); ?></a>
                </li>
            </div>
        </td>
    </tr>
    <?php } ?>
</tbody>
</table>
</div>
<?php } ?>
