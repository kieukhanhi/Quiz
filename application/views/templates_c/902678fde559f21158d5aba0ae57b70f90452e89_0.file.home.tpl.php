<?php
/* Smarty version 3.1.29, created on 2017-08-14 14:23:33
  from "/home/danhgia/domains/joblinks.idn.vn/application/views/templates/home.tpl" */

if ($_smarty_tpl->smarty->ext->_validateCompiled->decodeProperties($_smarty_tpl, array (
  'has_nocache_code' => false,
  'version' => '3.1.29',
  'unifunc' => 'content_59914ff58bc162_91062161',
  'file_dependency' => 
  array (
    '902678fde559f21158d5aba0ae57b70f90452e89' => 
    array (
      0 => '/home/danhgia/domains/joblinks.idn.vn/application/views/templates/home.tpl',
      1 => 1502695393,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_59914ff58bc162_91062161 ($_smarty_tpl) {
?>
<div class="container">
	<div class="dashboard-options">
		<div class="row-fluid">
			<?php if ($_smarty_tpl->tpl_vars['session']->value['title'] != 'DSRRRR') {?>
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
