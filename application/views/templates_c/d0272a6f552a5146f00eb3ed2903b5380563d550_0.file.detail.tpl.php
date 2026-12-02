<?php
/* Smarty version 3.1.29, created on 2017-02-22 15:20:20
  from "/home/demoesc/domains/demo.esc.vn/public_html/fonterra/application/views/templates/admin/passport_result/detail.tpl" */

if ($_smarty_tpl->smarty->ext->_validateCompiled->decodeProperties($_smarty_tpl, array (
  'has_nocache_code' => false,
  'version' => '3.1.29',
  'unifunc' => 'content_58ad49c44e5603_92022890',
  'file_dependency' => 
  array (
    'd0272a6f552a5146f00eb3ed2903b5380563d550' => 
    array (
      0 => '/home/demoesc/domains/demo.esc.vn/public_html/fonterra/application/views/templates/admin/passport_result/detail.tpl',
      1 => 1487751617,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_58ad49c44e5603_92022890 ($_smarty_tpl) {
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
			<a href="<?php echo base_url();?>
admin/passport_result/view/<?php echo $_smarty_tpl->tpl_vars['uid']->value;?>
/<?php echo $_smarty_tpl->tpl_vars['year']->value;?>
">Kết quả tổng quát</a>
			<i class="fa fa-angle-right" aria-hidden="true"></i>
		</li>
		<li>
			<span>Kết quả chi tiết</span>
		</li>
	</ul>
</div>
<div class="body-content">
	<div class="body-content-header">
		<h1 class="content-title">Kết quả chi tiết</h1>
	</div>
	<div class="body-content-body">
		<form method="post" enctype="multipart/form-data">
			<div class="form-top-control">
				<div class="row-fluid">
					<div class="control-right">
						<a href="<?php echo base_url();?>
admin/passport_result/view/<?php echo $_smarty_tpl->tpl_vars['uid']->value;?>
/<?php echo $_smarty_tpl->tpl_vars['year']->value;?>
" class="button default"><i class="fa fa-sign-out" aria-hidden="true"></i> Thoát</a>
					</div>
				</div>
			</div>
			<div class="form-content">
				<h2 class="item-header" style="text-align: left"><?php echo $_smarty_tpl->tpl_vars['question']->value;?>
. <?php echo $_smarty_tpl->tpl_vars['passport']->value['name'];?>
</h2>
				<div class="item-body">
					<div class="row-fluid">
						<div class="passport-detail-description"><?php echo $_smarty_tpl->tpl_vars['passport']->value['description'];?>
</div>
						<div class="passport-detail" method="POST">
							<div class="row-fluid">
								<div class="span7">
									<table>
										<tr>
											<td><label for="date">Ngày hoàn thành: </label></td>
											<td><input type="text" name="date" id="date" value="<?php echo $_smarty_tpl->tpl_vars['passport']->value['datecomplete'];?>
" readonly></td>
										</tr>
										<tr>
											<td><label for="taskname">Nội dung: </label></td>
											<td><input type="text" name="taskname" id="taskname" value="<?php echo $_smarty_tpl->tpl_vars['passport']->value['taskname'];?>
" readonly></td>
										</tr>
										<tr>
											<td><label for="comment">Diễn giải: </label></td>
											<td><textarea name="comment" id="comment" rows="4" disabled><?php echo $_smarty_tpl->tpl_vars['passport']->value['comment'];?>
</textarea></td>
										</tr>
										<tr>
											<td><label for="date">Quản lý nhận email </label></td>
											<td><input type="text" name="date" id="date" value="<?php echo $_smarty_tpl->tpl_vars['manager']->value['code'];?>
 - <?php echo $_smarty_tpl->tpl_vars['manager']->value['name'];?>
" readonly></td>
										</tr>
										<tr>
											<td><label for="date">Admin nhận email: </label></td>
											<td><input type="text" name="date" id="date" value="<?php echo $_smarty_tpl->tpl_vars['admin']->value['code'];?>
 - <?php echo $_smarty_tpl->tpl_vars['admin']->value['name'];?>
" readonly></td>
										</tr>
									</table>
								</div>
								<?php if ($_smarty_tpl->tpl_vars['passport']->value['feedback']) {?>
								<div class="span5 feedback-form">
									<div>
										<label for="feedback">Trao đổi</label><br>
										<input type="text" name="feedback" id="feedback">
									</div>
									<div>
										<div>Nội dung trao đổi</div>
										<div class="feedback-content">
											<?php if ($_smarty_tpl->tpl_vars['feedback_contents']->value) {?>
											<?php
$_from = $_smarty_tpl->tpl_vars['feedback_contents']->value;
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
											<div class="feedback-item<?php if (!$_smarty_tpl->tpl_vars['v']->value['admin_id']) {?> feedback_admin<?php }?>"><span><?php echo $_smarty_tpl->tpl_vars['v']->value['feedback'];?>
</span></div>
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
											<?php }?>
										</div>
									</div>
									<div style="text-align: center">
										<button type="submit" class="button green" name="submit" value="submit"><i class="fa fa-paper-plane" aria-hidden="true"></i> Gửi</button>
									</div>
								</div>
								<?php }?>
							</div>
						</div>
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
			esc(document).ready(function(){
				esc(".feedback-content").scrollTop(999999999);
			});
			$("#feedback").keypress(function(e) {
			    if(e.which == 13) {}
			});
		<?php echo '</script'; ?>
>
	</div>
</div><?php }
}
