<?php
/* Smarty version 3.1.29, created on 2016-06-28 16:47:20
  from "/home/danhgia/domains/joblinks.idn.vn/application/views/templates/layout_main.tpl" */

if ($_smarty_tpl->smarty->ext->_validateCompiled->decodeProperties($_smarty_tpl, array (
  'has_nocache_code' => false,
  'version' => '3.1.29',
  'unifunc' => 'content_577247a8d49f62_19602752',
  'file_dependency' => 
  array (
    '57f5b22e5bfc1eb24c5c8e1b099feedd24302e8b' => 
    array (
      0 => '/home/danhgia/domains/joblinks.idn.vn/application/views/templates/layout_main.tpl',
      1 => 1464178586,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:component/page_head.tpl' => 1,
    'file:component/page_footer.tpl' => 1,
  ),
),false)) {
function content_577247a8d49f62_19602752 ($_smarty_tpl) {
$_smarty_tpl->smarty->ext->_subtemplate->render($_smarty_tpl, "file:component/page_head.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>

<?php $_smarty_tpl->smarty->ext->_subtemplate->render($_smarty_tpl, ((string)$_smarty_tpl->tpl_vars['main']->value).".tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
?>

<?php $_smarty_tpl->smarty->ext->_subtemplate->render($_smarty_tpl, "file:component/page_footer.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>

<?php }
}
