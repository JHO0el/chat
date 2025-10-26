<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
    <div class="content">
        <div class="row">
            <div class="col-xl-12">
                <div class="d-sm-flex justify-content-between align-items-center">
                    <h3 class="mb-0">Metas</h3>
                    <div class="d-flex">
                        <?php if(has_permission('goals','','create')){ ?>
                        <div class="_buttons">
                            <a href="<?php echo admin_url('goals/goal'); ?>" class="btn btn-primary pull-left display-block"><i class="fas fa-plus me-1"></i><?php echo _l('new_goal'); ?></a>
                        </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
            <div class="col-md-12 mt-8">
                <div class="panel_s">
                    <div class="panel-body">

                    <div class="mx-n4 pt-3 mt-0 px-2 mx-lg-n6 px-xl-5 px-lg-5 bg-white border-top border-bottom border-200 position-relative top-1" style="min-height:350px;">
                        <div class="">

                        <?php render_datatable(array(
                            _l('goal_subject'),
                            _l('staff_member'),
                            _l('goal_achievement'),
                            _l('goal_start_date'),
                            _l('goal_end_date'),
                            _l('goal_type'),
                            _l('goal_progress'),
                            array(
								'name'=>'',
								'th_attrs'=>array('class'=>'unsorting')
							   )
                            ),'goals'); ?>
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
        initDataTable('.table-goals', window.location.href, [6], [6]);
        $('.table-goals').DataTable().on('draw', function() {
            var rows = $('.table-goals').find('tr');
            $.each(rows, function() {
                var td = $(this).find('td').eq(6);
                var percent = $(td).find('input[name="percent"]').val();
                $(td).find('.goal-progress').circleProgress({
                    value: percent,
                    size: 45,
                    animation: false,
                    fill: {
                        gradient: ["#28b8da", "#059DC1"]
                    }
                })
            })
        })
    });
</script>
</body>
</html>
