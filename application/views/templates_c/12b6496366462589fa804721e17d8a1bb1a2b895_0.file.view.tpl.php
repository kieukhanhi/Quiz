<?php
/* Smarty version 3.1.29, created on 2017-02-27 09:19:33
  from "/home/danhgia/domains/joblinks.idn.vn/public_html/demo/application/views/templates/admin/passport_result/view.tpl" */

if ($_smarty_tpl->smarty->ext->_validateCompiled->decodeProperties($_smarty_tpl, array (
  'has_nocache_code' => false,
  'version' => '3.1.29',
  'unifunc' => 'content_58b38cb532f929_76523231',
  'file_dependency' => 
  array (
    '12b6496366462589fa804721e17d8a1bb1a2b895' => 
    array (
      0 => '/home/danhgia/domains/joblinks.idn.vn/public_html/demo/application/views/templates/admin/passport_result/view.tpl',
      1 => 1487998916,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_58b38cb532f929_76523231 ($_smarty_tpl) {
?>
<div class="pathway">
	<ul>
		<li>
			<i class="fa fa-home" aria-hidden="true"></i>
			<a href="<?php echo base_url();?>
admin">Trang chủ</a>
			<i class="fa fa-angle-right" aria-hidden="true"></i>
		</li>
		<li>
			<a href="<?php echo base_url();?>
admin/passport_result">Kết quả H&S Passport</a>
			<i class="fa fa-angle-right" aria-hidden="true"></i>
		</li>
		<li>
			<span>Kết quả tổng quát</span>
		</li>
	</ul>
</div>
<div class="body-content">
	<div class="body-content-header">
		<h1 class="content-title">Kết quả tổng quát</h1>
	</div>
	<div class="body-content-body">
		<form method="post" enctype="multipart/form-data">
			<div class="form-top-control">
				<div class="row-fluid">
					<div class="control-right">
						<a href="<?php echo base_url();?>
admin/passport_result/" class="button default"><i class="fa fa-sign-out" aria-hidden="true"></i> Thoát</a>
					</div>
				</div>
			</div>
			<div class="form-content">
				<div class="item-body">
					<div class="row-fluid">
						<table class="passport-table">
							<?php
$_from = $_smarty_tpl->tpl_vars['quizzes']->value;
if (!is_array($_from) && !is_object($_from)) {
settype($_from, 'array');
}
$__foreach_v_0_saved_item = isset($_smarty_tpl->tpl_vars['v']) ? $_smarty_tpl->tpl_vars['v'] : false;
$__foreach_v_0_saved_key = isset($_smarty_tpl->tpl_vars['k']) ? $_smarty_tpl->tpl_vars['k'] : false;
$_smarty_tpl->tpl_vars['v'] = new Smarty_Variable();
$_smarty_tpl->tpl_vars['k'] = new Smarty_Variable();
$_smarty_tpl->tpl_vars['v']->_loop = false;
foreach ($_from as $_smarty_tpl->tpl_vars['k']->value => $_smarty_tpl->tpl_vars['v']->value) {
$_smarty_tpl->tpl_vars['v']->_loop = true;
$__foreach_v_0_saved_local_item = $_smarty_tpl->tpl_vars['v'];
?>
							<tr>
								<td><strong><?php echo $_smarty_tpl->tpl_vars['k']->value+1;?>
. <?php echo $_smarty_tpl->tpl_vars['v']->value['name'];?>
</strong><br><?php echo $_smarty_tpl->tpl_vars['v']->value['description'];?>
</td>
								<td class="<?php if ($_smarty_tpl->tpl_vars['v']->value['time1']['done']) {
if ($_smarty_tpl->tpl_vars['v']->value['time1']['feedback']) {?>feedback<?php } else { ?>active<?php }
} else { ?>fail<?php }?>"><a href="<?php echo base_url();?>
admin/passport_result/detail/<?php echo $_smarty_tpl->tpl_vars['id']->value;?>
/<?php echo $_smarty_tpl->tpl_vars['v']->value['id'];?>
/<?php echo $_smarty_tpl->tpl_vars['k']->value+1;?>
/1/<?php echo $_smarty_tpl->tpl_vars['year']->value;?>
"><?php if ($_smarty_tpl->tpl_vars['v']->value['time1']['done']) {
echo $_smarty_tpl->tpl_vars['v']->value['time1']['taskname'];?>
<br><?php echo $_smarty_tpl->tpl_vars['v']->value['time1']['datecomplete'];
} else { ?>Chưa hoàn thành<?php }?></a></td>
								<?php if ($_smarty_tpl->tpl_vars['v']->value['time2']['done'] >= 0) {?>
								<td class="<?php if ($_smarty_tpl->tpl_vars['v']->value['time2']['done']) {
if ($_smarty_tpl->tpl_vars['v']->value['time2']['feedback']) {?>feedback<?php } else { ?>active<?php }
} else { ?>fail<?php }?>"><a href="<?php echo base_url();?>
admin/passport_result/detail/<?php echo $_smarty_tpl->tpl_vars['id']->value;?>
/<?php echo $_smarty_tpl->tpl_vars['v']->value['id'];?>
/<?php echo $_smarty_tpl->tpl_vars['k']->value+1;?>
/2/<?php echo $_smarty_tpl->tpl_vars['year']->value;?>
"><?php if ($_smarty_tpl->tpl_vars['v']->value['time2']['done']) {
echo $_smarty_tpl->tpl_vars['v']->value['time2']['taskname'];?>
<br><?php echo $_smarty_tpl->tpl_vars['v']->value['time2']['datecomplete'];
} else { ?>Chưa hoàn thành<?php }?></a></td>
								<?php } else { ?>
								<td></td>
								<?php }?>
							</tr>
							<?php
$_smarty_tpl->tpl_vars['v'] = $__foreach_v_0_saved_local_item;
}
if ($__foreach_v_0_saved_item) {
$_smarty_tpl->tpl_vars['v'] = $__foreach_v_0_saved_item;
}
if ($__foreach_v_0_saved_key) {
$_smarty_tpl->tpl_vars['k'] = $__foreach_v_0_saved_key;
}
?>
						</table>
					</div>
				</div>
			</div>
		</form>
		<?php echo '<script'; ?>
>
			esc(".display-value > span").click(function(){
				esc(this).toggleClass("active");
				esc(this).parent().children("ul").slideToggle();
			});
			esc(".selectbox > .display-value > ul > li").click(function(){
				esc(this).parent().children("li").removeClass("active");
				esc(this).addClass("active");
				var value = esc(this).attr("value");
				var text = esc(this).text();
				esc(this).parent().parent().children("span").text(text);
				esc(this).parent().parent().parent().parent().children("select").val(value);
				esc(this).parent().slideToggle();
			});
		<?php echo '</script'; ?>
>
	</div>
</div><?php }
}
