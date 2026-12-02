<?php
/* Smarty version 3.1.29, created on 2018-08-11 09:59:34
  from "/home/demoesc/domains/demo.esc.vn/public_html/danhgia1/application/views/templates/admin/layout_main.tpl" */

if ($_smarty_tpl->smarty->ext->_validateCompiled->decodeProperties($_smarty_tpl, array (
  'has_nocache_code' => false,
  'version' => '3.1.29',
  'unifunc' => 'content_5b6e51160bfe07_14330870',
  'file_dependency' => 
  array (
    'e588097fe27245441f56cbaf130384ec9ca3d571' => 
    array (
      0 => '/home/demoesc/domains/demo.esc.vn/public_html/danhgia1/application/views/templates/admin/layout_main.tpl',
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
function content_5b6e51160bfe07_14330870 ($_smarty_tpl) {
$_smarty_tpl->smarty->ext->_subtemplate->render($_smarty_tpl, "file:admin/component/page_head.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>

<?php $_smarty_tpl->smarty->ext->_subtemplate->render($_smarty_tpl, ((string)$_smarty_tpl->tpl_vars['main']->value).".tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
?>

<?php $_smarty_tpl->smarty->ext->_subtemplate->render($_smarty_tpl, "file:admin/component/page_footer.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>

<?php }
}
