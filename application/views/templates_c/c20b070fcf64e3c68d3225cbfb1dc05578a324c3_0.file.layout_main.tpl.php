<?php
/* Smarty version 3.1.29, created on 2017-02-25 11:41:43
  from "/home/danhgia/domains/joblinks.idn.vn/public_html/demo/application/views/templates/layout_main.tpl" */

if ($_smarty_tpl->smarty->ext->_validateCompiled->decodeProperties($_smarty_tpl, array (
  'has_nocache_code' => false,
  'version' => '3.1.29',
  'unifunc' => 'content_58b10b07eb0110_44601884',
  'file_dependency' => 
  array (
    'c20b070fcf64e3c68d3225cbfb1dc05578a324c3' => 
    array (
      0 => '/home/danhgia/domains/joblinks.idn.vn/public_html/demo/application/views/templates/layout_main.tpl',
      1 => 1487996702,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:component/page_head.tpl' => 1,
    'file:component/page_footer.tpl' => 1,
  ),
),false)) {
function content_58b10b07eb0110_44601884 ($_smarty_tpl) {
$_smarty_tpl->smarty->ext->_subtemplate->render($_smarty_tpl, "file:component/page_head.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>

<?php $_smarty_tpl->smarty->ext->_subtemplate->render($_smarty_tpl, ((string)$_smarty_tpl->tpl_vars['main']->value).".tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
?>

<?php $_smarty_tpl->smarty->ext->_subtemplate->render($_smarty_tpl, "file:component/page_footer.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>

<?php }
}
