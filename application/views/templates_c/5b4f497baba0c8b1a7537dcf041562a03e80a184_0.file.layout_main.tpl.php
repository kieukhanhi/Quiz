<?php
/* Smarty version 3.1.29, created on 2017-02-03 09:22:20
  from "/home/demoesc/domains/demo.esc.vn/public_html/fonterra/application/views/templates/layout_main.tpl" */

if ($_smarty_tpl->smarty->ext->_validateCompiled->decodeProperties($_smarty_tpl, array (
  'has_nocache_code' => false,
  'version' => '3.1.29',
  'unifunc' => 'content_5893e95cd18630_38749548',
  'file_dependency' => 
  array (
    '5b4f497baba0c8b1a7537dcf041562a03e80a184' => 
    array (
      0 => '/home/demoesc/domains/demo.esc.vn/public_html/fonterra/application/views/templates/layout_main.tpl',
      1 => 1486087474,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:component/page_head.tpl' => 1,
    'file:component/page_footer.tpl' => 1,
  ),
),false)) {
function content_5893e95cd18630_38749548 ($_smarty_tpl) {
$_smarty_tpl->smarty->ext->_subtemplate->render($_smarty_tpl, "file:component/page_head.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>

<?php $_smarty_tpl->smarty->ext->_subtemplate->render($_smarty_tpl, ((string)$_smarty_tpl->tpl_vars['main']->value).".tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
?>

<?php $_smarty_tpl->smarty->ext->_subtemplate->render($_smarty_tpl, "file:component/page_footer.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>

<?php }
}
