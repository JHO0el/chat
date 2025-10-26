<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
    <div class="content fit">
        <div class="row">
            <div class="col-md-12">
                <div class="row align-items-center justify-content-between ps-2 g-2 mb-3">
                    <div class="col-auto mb-2">
                        <h2 class="mb-0">Estados</h2>
                    </div>
                    <div class="col-auto">
                        <a href="#" onclick="new_status(); return false;"
                               class="btn btn-primary pull-left display-block">
                               <i class="fas fa-plus me-2"></i>
                                Nuevo estado
                            </a>
                    </div>
                </div>
            </div>
            <div class="col-md-12">
                <div class="panel_s">
                    <div class="panel-body">

                        <div class="clearfix"></div>
                        <?php if (count($statuses) > 0) { ?>
                            <div class="mx-n3 pt-3 mt-8 px-2 mx-lg-n6 px-xl-5 px-lg-5 bg-white border-top border-bottom border-200 position-relative top-1" style="min-height:350px;">
                                <div class="">
                            <table class="table dt-table fs--1" data-order-col="1" data-order-type="asc">
                                <thead>
                                <th><?php echo _l('id'); ?></th>
                                <th><?php echo _l('estimate_request_status_table_name'); ?></th>
                                <th><?php echo _l('options'); ?></th>
                                </thead>
                                <tbody>
                                <?php foreach ($statuses as $status) { ?>
                                    <tr>
                                        <td>
                                            <?php echo $status['id']; ?>
                                        </td>
                                        <td><a href="#"
                                               onclick="edit_status(this,<?php echo $status['id']; ?>);return false;"
                                               data-color="<?php echo $status['color']; ?>"
                                               data-name="<?php echo $status['name']; ?>"
                                               class="fw-bold"
                                               data-order="<?php echo $status['statusorder']; ?>"><?php echo $status['name']; ?></a><br/>
                                            <span class="text-muted">
											<?php echo _l('estimate_request_table_total', total_rows(db_prefix() . 'estimate_requests', array('status' => $status['id'],'companyid'=>get_staff_company_id()))); ?></span>
                                        </td>
                                        <td>
                                            <a href="#"
                                               onclick="edit_status(this,<?php echo $status['id']; ?>);return false;"
                                               data-color="<?php echo $status['color']; ?>"
                                               data-name="<?php echo $status['name']; ?>"
                                               data-order="<?php echo $status['statusorder']; ?>"
                                               class="btn btn-outline-warning btn-icon fs--2"><i
                                                        class="fa fa-pencil"></i></a>
                                            <?php
                                                if (empty($status['flag'])) { ?>
                                                    <a href="<?php echo admin_url('estimate_request/delete_status/' . $status['id']); ?>"
                                                       class="btn btn-outline-danger btn-icon _delete fs--2"><i
                                                                class="fa fa-remove"></i></a>
                                                <?php } ?>
                                        </td>
                                    </tr>
                                <?php } ?>
                                </tbody>
                            </table>
                                                </div></div>
                        <?php } else { ?>
                            <p class="no-margin"><?php echo _l('estimate_request_statuses_not_found'); ?></p>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
</div>
<?php include_once(APPPATH . 'views/admin/estimate_request/status.php'); ?>
<?php init_tail(); ?>
</body>
</html>
