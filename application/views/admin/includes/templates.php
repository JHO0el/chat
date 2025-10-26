<?php defined('BASEPATH') or exit('No direct script access allowed');
$len = count($templates);
$i = 0;
?>
<div id="templates-wrapper" class="ptop15" data-total="<?php echo $len; ?>">

<?php foreach($templates as $template){ ?>
<div class="media templates-wrapper <?php if($i == 0) echo 'mtop15' ?>">
    <div class="media-body">
        <?php if($template['addedfrom'] == get_staff_user_id() || is_admin()){ ?>
        <button class="pull-right mright5 btn btn-outline-danger btn-icon" onclick="delete_template(this,'<?php echo $rel_type ?>',<?php echo $template['id']; ?>, <?php echo $rel_id ?>);return false;"><i class="fas fa-trash fs--2"></i></button>
        <button class="pull-right mright5 btn btn-outline-warning btn-icon" onclick="edit_template('<?php echo $rel_type ?>',<?php echo $template['id']; ?>, <?php echo $rel_id ?>);return false;"><i class="fas fa-pencil fs--2"></i></button>
        <?php } ?>
        <button class="pull-right mright5 btn btn-outline-success btn-icon" onclick="insert_template(this,'<?php echo $rel_type ?>',<?php echo $template['id']; ?>);return false;"><i class="fas fa-plus"></i></button>
        <div data-template-content="<?php echo $template['id']; ?>"class="bold">
           <?php echo check_for_links($template['name']); ?>
        </div>
    </div>
    <?php if ($i >= 0 && $i != $len - 1) {
        echo '<hr />';
    }
    ?>
</div>
<?php
$i++;
} ?>
</div>
