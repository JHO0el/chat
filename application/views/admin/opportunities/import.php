<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div class="content fit">
  <div>
    <div class="row">
    <div class="col-md-12">
				<div class="row align-items-center justify-content-between ps-0 g-2 mb-3">
				<div class="col-12 col-md-auto mb-2">
					<h3 class="mb-0">Importar oportunidades</h3>
				</div>
				<div class="col-auto">
        <?php echo $this->import->downloadSampleFormHtml(); ?>
				</div>
				</div>
			</div>
      <div class="col-md-12">
        <div class="panel_s">
          <div class="panel-body card p-4">
            <p class="bold fs--1 mb-1">* Para asignar clientes a diferentes asesores, abrir el excel de ejemplo y usar su número identificador en la columna <small class="text-info fs--1">Assigned</small>.</p>
            <p class="bold fs--1">* En el caso de dejar vacio la columna <small class="text-info fs--1">Assigned</small> se tomará automaticamente el asesor actual.</p>

            <h4 class="fw-bold fs--1">Simulación de datos </h4>
            <p class="bold fs--1 mb-1">* Si existen clientes ya registrados (Teléfono o Email) no se mostrarán en la lista. </p>
            <p class="bold fs--1">* Si los datos son correctos, subir el mismo archivo y hacer click en importar.</p>
            <?php echo $this->import->maxInputVarsWarningHtml(); ?>

            <?php if(!$this->import->isSimulation()) { ?>
              <!-- <?php echo $this->import->importGuidelinesInfoHtml(); ?> -->
              <?php echo $this->import->createSampleTableHtml(); ?>
            <?php } else { ?>
              <!-- <?php echo $this->import->simulationDataInfo(); ?> -->
              <?php echo $this->import->createSampleTableHtml(true); ?>
            <?php } ?>
            <div class="row mt-3">
              <div class="col-md-4">
                <?php echo form_open_multipart($this->uri->uri_string(),array('id'=>'import_form')) ;?>
                <?php echo form_hidden('opportunities_import','true'); ?>
                <?php echo render_input('file_csv','archivo CSV','','file'); ?>
                <?php
                echo render_opportunities_status_select($statuses, ($this->input->post('status') ? $this->input->post('status') : get_option('opportunities_default_status')),'opportunity_import_status','status', [], true);
                echo render_opportunities_source_select($sources, ($this->input->post('source') ? $this->input->post('source') : get_option('opportunities_default_source')),'opportunity_import_source');
                ?>

                <?php if(!is_admin()){
                   echo form_hidden('responsible',get_staff_user_id());
                 } ?>

                <?php if(is_admin()){
                  echo render_select('responsible',$members,array('staffid',array('firstname','lastname')),'Asesor',$this->input->post('responsible'));
                 } ?>

                <div class="form-group mt-4 d-flex gap-2">
                  <button type="button" class="btn btn-primary import btn-import-submit"><i class="fas fa-file-import me-2"></i><?php echo _l('import'); ?></button>
                  <button type="button" class="btn btn-primary simulate btn-import-submit"><i class="fas fa-file-alt me-2"></i><?php echo _l('simulate_import'); ?></button>
                </div>
                <?php echo form_close(); ?>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<?php init_tail(); ?>
<script src="<?php echo base_url('assets/plugins/jquery-validation/additional-methods.min.js'); ?>"></script>
<script>
 $(function(){
    appValidateForm($('#import_form'),{file_csv:{required:true,extension: "xlsx"},source:'required',status:'required'});
 });
</script>
</body>
</html>
