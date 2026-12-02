<?php
/* Smarty version 3.1.29, created on 2017-05-09 15:30:06
  from "/home/danhgia/domains/joblinks.idn.vn/public_html/demo/application/views/templates/home.tpl" */

if ($_smarty_tpl->smarty->ext->_validateCompiled->decodeProperties($_smarty_tpl, array (
  'has_nocache_code' => false,
  'version' => '3.1.29',
  'unifunc' => 'content_59117e0e117f99_68782947',
  'file_dependency' => 
  array (
    '74a427c06149b6c1330835be4e6196b652802ded' => 
    array (
      0 => '/home/danhgia/domains/joblinks.idn.vn/public_html/demo/application/views/templates/home.tpl',
      1 => 1494318604,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_59117e0e117f99_68782947 ($_smarty_tpl) {
?>
<div class="container">
	<div class="dashboard-options">
		<div class="row-fluid">
			<?php if ($_smarty_tpl->tpl_vars['session']->value['title'] != 'DSR') {?>
			<div class="dashboard-option-item">
				<a href="<?php echo base_url();?>
member" class="button">Trắc nghiệm</a>
			</div>
			<?php }?>
			<div class="dashboard-option-item">
				<a href="<?php echo base_url();?>
passport" class="button">H&S Passport</a>
			</div>
		</div>
	</div>
</div><?php }
}
