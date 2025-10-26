<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div class="content fit">
    <div>
        <div class="row">
        <div class="col-md-12">
				<div class="row align-items-center justify-content-between ps-0 g-2 mb-6">
				<div class="col-auto mb-2">
					<h3 class="mb-0">Categorias de gastos</h3>
				</div>
				<div class="col-auto">
                    <a href="#" onclick="new_category(); return false;" class="btn btn-primary pull-left display-block"><i class="fas fa-plus me-2"></i><?php echo _l('new_expense_category'); ?></a>
				</div>
				</div>
			</div>
            <div class="col-md-12">
                <div class="panel_s">
                    <div class="panel-body">
                      <div class="_buttons">

                    </div>
                    <div class="clearfix"></div>
                    <hr class="hr-panel-heading" />
                    <div class="clearfix"></div>
                    <div class="mx-n3 pt-3 mt-0 px-2 mx-lg-n6 px-xl-5 px-lg-5 bg-white border-top border-bottom border-200 position-relative top-1" style="min-height:350px;">
            				<div class="">
                            <?php render_datatable(array(_l('name'),_l('dt_expense_description'),_l('options')),'expenses-categories'); ?>
                        </div>
                     </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
<?php $this->load->view('admin/expenses/expense_category'); ?>
<?php init_tail(); ?>
<script>
    $(function(){
        initDataTable('.table-expenses-categories', window.location.href, [2], [2]);
    });
</script>
</body>
</html>
