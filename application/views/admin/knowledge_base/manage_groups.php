<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
    <div class="content fit">
        <div class="row">
            <div class="col-md-12">
                <div class="row align-items-center justify-content-between ps-2 g-2 mb-3">
                    <div class="col-auto mb-2">
                        <h2 class="mb-0">Grupos de contratos</h2>
                    </div>
                    <div class="col-auto">
                        <?php if(has_permission('knowledge_base','','create')){ ?>
                            <a href="#" onclick="new_kb_group(); return false;" class="btn btn-primary pull-left display-block">
                                <i class="fas fa-plus"></i> <?php echo _l('new_group'); ?>
                            </a>
                        <?php } ?>
                        <a href="<?php echo admin_url('knowledge_base'); ?>" class="btn btn-default pull-left display-block mleft5">
                            <i class="fas fa-layer-group me-1"></i><?php echo _l('als_all_articles'); ?>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-12 mt-10">
                <div class="panel_s">
                    <div class="panel-body">

                        <?php if(count($groups) > 0){ ?>
                            <div class="mx-n3 pt-3 mt-0 px-2 mx-lg-n6 px-xl-5 px-lg-5 bg-white border-top border-bottom border-200 position-relative top-1" style="min-height:350px;">
                                <div class="">
                                    <table class="table dt-table">
                                        <thead>
                                            <th><?php echo _l('group_table_name_heading'); ?></th>
                                            <th><?php echo _l('group_table_isactive_heading'); ?></th>
                                            <th><?php echo _l('options'); ?></th>
                                        </thead>
                                        <tbody class="fs--1">
                                            <?php foreach($groups as $group){ ?>
                                                <tr>
                                                    <td><?php echo $group['name']; ?> <span class="badge mleft5"><?php echo total_rows(db_prefix().'knowledge_base','articlegroup='.$group['groupid']); ?></span></td>
                                                    <td>
                                                        <div class="onoffswitch">
                                                            <input type="checkbox" id="<?php echo $group['groupid']; ?>" data-id="<?php echo $group['groupid']; ?>" class="onoffswitch-checkbox" <?php if(!has_permission('knowledge_base','','edit')){ echo 'disabled'; } ?> data-switch-url="<?php echo admin_url(); ?>knowledge_base/change_group_status" <?php if($group['active'] == 1){echo 'checked';} ?>>
                                                            <label class="onoffswitch-label" for="<?php echo $group['groupid']; ?>"></label>
                                                        </div>
                                                    </td>
                                                    <td class="">
                                                        <div class="d-flex">
                                                            <?php if(has_permission('knowledge_base','','edit')){ ?>
                                                                <a href="#" onclick="edit_kb_group(this,<?php echo $group['groupid']; ?>); return false" data-name="<?php echo $group['name']; ?>" data-color="<?php echo $group['color']; ?>" data-description="<?php echo clear_textarea_breaks($group['description']); ?>" data-order="<?php echo $group['group_order']; ?>" data-active="<?php echo $group['active']; ?>" data-slug="<?php echo $group['group_slug']; ?>" class="btn btn-outline-warning btn-icon fs--1"><i class="fas fa-pencil"></i></a>
                                                            <?php } ?>
                                                            <?php if(has_permission('knowledge_base','','delete')){ ?>
                                                                <a href="<?php echo admin_url('knowledge_base/delete_group/'.$group['groupid']); ?>" class="btn btn-outline-danger btn-icon _delete ms-1"><i class="fas fa-trash fs--1"></i></a>
                                                            <?php } ?>
                                                        </div>
                                                    </td>
                                                </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        <?php } else { ?>
                            <p class="no-margin"><?php echo _l('kb_no_groups_found'); ?></p>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $this->load->view('admin/knowledge_base/group'); ?>
<?php init_tail(); ?>
</body>
</html>
