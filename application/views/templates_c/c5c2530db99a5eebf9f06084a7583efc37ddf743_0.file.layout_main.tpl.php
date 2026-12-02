<?php
/* Smarty version 3.1.29, created on 2017-05-29 15:52:15
  from "/home/danhgia/domains/joblinks.idn.vn/application/views/templates/admin/layout_main.tpl" */

if ($_smarty_tpl->smarty->ext->_validateCompiled->decodeProperties($_smarty_tpl, array (
  'has_nocache_code' => false,
  'version' => '3.1.29',
  'unifunc' => 'content_592be13f372c78_91525569',
  'file_dependency' => 
  array (
    'c5c2530db99a5eebf9f06084a7583efc37ddf743' => 
    array (
      0 => '/home/danhgia/domains/joblinks.idn.vn/application/views/templates/admin/layout_main.tpl',
      1 => 1487996727,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:admin/component/page_head.tpl' => 1,
    'file:admin/component/page_footer.tpl' => 1,
  ),
),false)) {
function content_592be13f372c78_91525569 ($_smarty_tpl) {
$_smarty_tpl->smarty->ext->_subtemplate->render($_smarty_tpl, "file:admin/component/page_head.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>

<?php $_smarty_tpl->smarty->ext->_subtemplate->render($_smarty_tpl, ((string)$_smarty_tpl->tpl_vars['main']->value).".tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
?>

<?php $_smarty_tpl->smarty->ext->_subtemplate->render($_smarty_tpl, "file:admin/component/page_footer.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>

<?php }
}
