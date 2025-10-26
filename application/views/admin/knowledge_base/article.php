<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div class="content fit">
<div id="wrapper">
      <?php echo form_open($this->uri->uri_string(),array('id'=>'article-form')); ?>
      <div class="row">
         <div class="col-md-8 col-md-offset-2">
            <div class="panel_s">
               <div class="panel-body card p-4">
                  <div >
                     <?php if(has_permission('knowledge_base','','delete')){ ?>
                        <a href="<?php echo admin_url('knowledge_base/delete_article/'.$article->articleid); ?>" class="btn btn-outline-danger _delete pull-right ms-2 ml-2"><?php echo _l('delete'); ?></a>
                     <?php } ?>
                     <?php if(has_permission('knowledge_base','','create')){ ?>
                        <a href="<?php echo admin_url('knowledge_base/article'); ?>" class="btn btn-primary pull-right "><i class="fas fa-plus me-1"></i><?php echo _l('kb_article_new_article'); ?></a>
                     <?php } ?>
                  </div>
                  <h4 class="no-margin">
                     <?php echo $title; ?>
                     <?php if(isset($article)){ ?>
                     <br />
                     <small>
                     <?php if($article->staff_article == 1){ ?>
                     <a class="fs--1"href="<?php echo admin_url('knowledge_base/view/'.$article->slug); ?>" target="_blank"><?php echo admin_url('knowledge_base/view/'.$article->slug); ?></a>
                     <?php } else { ?>
                     <a class="fs--1"href="<?php echo site_url('knowledge-base/article/'.$article->slug); ?>" target="_blank"><?php echo site_url('knowledge-base/article/'.$article->slug); ?></a>
                     <?php } ?>
                     </small>
                     <?php } ?>
                  </h4>
                  <?php if(isset($article)){ ?>
                  <p>
                     <small>
                        <?php echo _l('article_total_views'); ?>: <?php echo total_rows(db_prefix().'views_tracking',array('rel_type'=>'kb_article','rel_id'=>$article->articleid)); ?>
                     </small>

                  <div class="clearfix"></div>
                  </p>

                  <?php } ?>
                  <hr class="hr-panel-heading" />
                  <div class="clearfix"></div>
                  <?php $value = (isset($article) ? $article->subject : ''); ?>
                  <?php $attrs = (isset($article) ? array() : array('autofocus'=>true)); ?>
                  <?php echo render_input('subject','kb_article_add_edit_subject',$value,'text',$attrs); ?>
                  <?php if(isset($article)){
                     echo render_input('slug','kb_article_slug',$article->slug,'text');
                     } ?>
                  <?php $value = (isset($article) ? $article->articlegroup : ''); ?>
                  <?php if(has_permission('knowledge_base','','create')){
                     echo render_select_with_input_group('articlegroup',get_kb_groups(),array('groupid','name'),'kb_article_add_edit_group',$value,'<a href="#" onclick="new_kb_group();return false;"><i class="fa fa-plus"></i></a>');
                     } else {
                     echo render_select('articlegroup',get_kb_groups(),array('groupid','name'),'kb_article_add_edit_group',$value);
                     }
                     ?>
                  <div class="checkbox checkbox-primary">
                     <input type="checkbox" id="staff_article" name="staff_article" <?php if(isset($article) && $article->staff_article == 1){echo 'checked';} ?>>
                     <label for="staff_article"><?php echo _l('internal_article'); ?></label>
                  </div>
                  <div class="checkbox checkbox-primary">
                     <input type="checkbox" id="disabled" name="disabled" <?php if(isset($article) && $article->active_article == 0){echo 'checked';} ?>>
                     <label for="disabled"><?php echo _l('kb_article_disabled'); ?></label>
                  </div>
                  <p class="fw-bold fs--1"><?php echo _l('kb_article_description'); ?></p>
                  <?php $contents = ''; if(isset($article)){$contents = $article->description;} ?>
                  <?php echo render_textarea('description','',$contents,array(),array(),'','tinymce tinymce-manual'); ?>
               </div>
            </div>
         </div>
         <?php if((has_permission('knowledge_base','','create') && !isset($article)) || has_permission('knowledge_base','','edit') && isset($article)){ ?>
         <div class="btn-bottom-toolbar btn-toolbar-container-out text-right">
            <button type="submit" class="btn btn-success pull-right"><i class="fas fa-save me-1"></i><span><?php echo _l('submit'); ?></span></button>
         </div>
         <?php } ?>
      </div>
      <?php echo form_close(); ?>
   </div>
</div>
<?php $this->load->view('admin/knowledge_base/group'); ?>
<?php init_tail(); ?>
<script>
   $(function(){
     init_editor('#description', {append_plugins: 'stickytoolbar'});
     appValidateForm($('#article-form'),{subject:'required',articlegroup:'required'});
   });
   $('#article-form').submit(function() {
        var errors = $('#article-form .text-danger').filter(function() {
            var style = $(this).attr('style');
            var id = $(this).attr('id');
            return $(this).is('p') && id && (!style || style.trim() === '');
        });

        if (errors.length === 0) {
                $(this).find('button[type="submit"]').prop('disabled', true).find('span').text('Guardando...');
        }
      });
</script>
</body>
</html>
