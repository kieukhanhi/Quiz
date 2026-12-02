<?php
/* Smarty version 3.1.29, created on 2018-08-14 08:36:18
  from "/home/danhgia/domains/joblinks.idn.vn/public_html/application/views/templates/admin/layout_main.tpl" */

if ($_smarty_tpl->smarty->ext->_validateCompiled->decodeProperties($_smarty_tpl, array (
  'has_nocache_code' => false,
  'version' => '3.1.29',
  'unifunc' => 'content_5b723212e63dc5_95263731',
  'file_dependency' => 
  array (
    '8b9dbdd44367baa4edfc68a38f7eccdd5ad5c23f' => 
    array (
      0 => '/home/danhgia/domains/joblinks.idn.vn/public_html/application/views/templates/admin/layout_main.tpl',
      1 => 1533950559,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:admin/component/page_head.tpl' => 1,
    'file:admin/component/page_footer.tpl' => 1,
  ),
),false)) {
function content_5b723212e63dc5_95263731 ($_smarty_tpl) {
$_smarty_tpl->smarty->ext->_subtemplate->render($_smarty_tpl, "file:admin/component/page_head.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>

<?php $_smarty_tpl->smarty->ext->_subtemplate->render($_smarty_tpl, ((string)$_smarty_tpl->tpl_vars['main']->value).".tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
?>

<?php $_smarty_tpl->smarty->ext->_subtemplate->render($_smarty_tpl, "file:admin/component/page_footer.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>

<?php }
}
