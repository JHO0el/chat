<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
    <div class="content fit">
        <div class="row">
        <div class="col-md-12">
				<div class="row align-items-center justify-content-between ps-0 g-2 mb-6">
                    <div class="col-auto mb-2">
                        <h3 class="mb-0">Campos Personalizados</h3>
                    </div>
                    <div class="col-auto">
                            <a href="<?php echo admin_url('custom_fields/field'); ?>" class="btn btn-primary pull-left display-block"><i class="fas fa-plus me-1"></i><?php echo _l('new_custom_field'); ?></a>
                    </div>
				</div>
			</div>
            <div class="col-md-12">
             <div class="panel_s">
                 <div class="panel-body">
                    <div class="clearfix"></div>
                    <div class="clearfix"></div>
                    <div id="" class="mt-2 table-leads-custom">
                        <div class="mx-n3 pt-3 mt-0 px-2 mx-lg-n6 px-xl-5 px-lg-5 bg-white border-top border-bottom border-200 position-relative top-1" style="min-height:350px;">
                            <?php render_datatable(
                                array(
                                    _l('id'),
                                    _l('custom_field_dt_field_name'),
                                    _l('custom_field_dt_field_to'),
                                    _l('custom_field_dt_field_type'),
                                    _l('kb_article_slug'),
                                    _l('custom_field_add_edit_active'),
                                    ),'custom-fields'); ?>
                        </div>
                        </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php init_tail(); ?>
    <script>
        $(function(){
            initDataTable('.table-custom-fields', window.location.href);
        });
    </script>
</body>
</html>
