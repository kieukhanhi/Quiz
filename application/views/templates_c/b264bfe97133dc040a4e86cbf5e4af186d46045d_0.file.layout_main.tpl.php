<?php
/* Smarty version 3.1.29, created on 2018-08-14 07:34:33
  from "/home/danhgia/domains/joblinks.idn.vn/public_html/application/views/templates/layout_main.tpl" */

if ($_smarty_tpl->smarty->ext->_validateCompiled->decodeProperties($_smarty_tpl, array (
  'has_nocache_code' => false,
  'version' => '3.1.29',
  'unifunc' => 'content_5b722399edb243_82570243',
  'file_dependency' => 
  array (
    'b264bfe97133dc040a4e86cbf5e4af186d46045d' => 
    array (
      0 => '/home/danhgia/domains/joblinks.idn.vn/public_html/application/views/templates/layout_main.tpl',
      1 => 1533950543,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:component/page_head.tpl' => 1,
    'file:component/page_footer.tpl' => 1,
  ),
),false)) {
function content_5b722399edb243_82570243 ($_smarty_tpl) {
$_smarty_tpl->smarty->ext->_subtemplate->render($_smarty_tpl, "file:component/page_head.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>

<?php $_smarty_tpl->smarty->ext->_subtemplate->render($_smarty_tpl, ((string)$_smarty_tpl->tpl_vars['main']->value).".tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
?>

<?php $_smarty_tpl->smarty->ext->_subtemplate->render($_smarty_tpl, "file:component/page_footer.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>

<?php }
}
