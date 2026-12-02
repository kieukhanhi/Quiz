<?php
/* Smarty version 3.1.29, created on 2024-09-06 16:58:59
  from "/home/danhgia/domains/joblinks.idn.vn/public_html/application/views/templates/home.tpl" */

if ($_smarty_tpl->smarty->ext->_validateCompiled->decodeProperties($_smarty_tpl, array (
  'has_nocache_code' => false,
  'version' => '3.1.29',
  'unifunc' => 'content_66dad263d83679_13044915',
  'file_dependency' => 
  array (
    'af3dc303e0043da3171ac54d8108aa2b18cee658' => 
    array (
      0 => '/home/danhgia/domains/joblinks.idn.vn/public_html/application/views/templates/home.tpl',
      1 => 1725616701,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_66dad263d83679_13044915 ($_smarty_tpl) {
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
<!--			<div class="dashboard-option-item">
				<a href="<?php echo base_url();?>
passport" class="button">H&S Passport</a>
			</div>-->
		</div>
	</div>
</div><?php }
}
