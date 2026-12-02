<?php
/* Smarty version 3.1.29, created on 2019-08-02 17:08:55
  from "/home/danhgia/domains/joblinks.idn.vn/public_html/application/views/templates/admin/passport_quizz/add.tpl" */

if ($_smarty_tpl->smarty->ext->_validateCompiled->decodeProperties($_smarty_tpl, array (
  'has_nocache_code' => false,
  'version' => '3.1.29',
  'unifunc' => 'content_5d440bb719bb15_49810840',
  'file_dependency' => 
  array (
    '0ae185faf3866a1373544b7b0fdbcf333cb9ad33' => 
    array (
      0 => '/home/danhgia/domains/joblinks.idn.vn/public_html/application/views/templates/admin/passport_quizz/add.tpl',
      1 => 1533950572,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_5d440bb719bb15_49810840 ($_smarty_tpl) {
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
admin/passport_quizzz">Hệ thống câu hỏi</a>
			<i class="fa fa-angle-right" aria-hidden="true"></i>
		</li>
		<li>
			<span>Tạo câu hỏi</span>
		</li>
	</ul>
</div>
<div class="body-content">
	<div class="body-content-header">
		<h1 class="content-title">Tạo câu hỏi</h1>
	</div>
	<div class="body-content-body">
		<form method="post" enctype="multipart/form-data">
			<div class="form-top-control">
				<div class="row-fluid">
					<div class="control-right">
						<button type="submit" class="button green" name="submit" value="submit"><i class="fa fa-floppy-o" aria-hidden="true"></i> Lưu</button>
						<a href="<?php echo base_url();?>
admin/passport_quizz" class="button default"><i class="fa fa-sign-out" aria-hidden="true"></i> Thoát</a>
					</div>
				</div>
			</div>
			<div class="form-content">
				<div class="item-body">
					<div class="row-fluid">
						<div class="span6">
							<div class="group-control">
								<label>Câu hỏi</label>
								<input class="form-control" name="name" placeholder="Câu hỏi">
							</div>
							<div class="group-control">
								<label>Mô tả</label>
								<textarea rows="5" class="form-control" name="description" placeholder="Mô tả"></textarea>
							</div>
							<div class="group-control">
								<label>Lưu ý</label>
								<textarea rows="4" class="form-control" name="note" placeholder="Lưu ý"></textarea>
							</div>
							<div class="group-control">
								<label>Trao đổi</label>
								<select name="feedback" class="form-control">
									<option value="0">Không</option>
									<option value="1">Có</option>
								</select>
								<div class="selectbox onlyselectbox">
									<span class="display-value">
										<span>Không</span>
										<ul>
											<li value="0">Không</li>
											<li value="1" class="active">Có</li>
										</ul>
									</span>
								</div>
							</div>
						</div>
						<div class="span6">
							<?php if ($_smarty_tpl->tpl_vars['admin']->value) {?>
							<div class="group-control">
								<label>Người nhận mail</label>
								<select name="admin_id" class="form-control">
									<?php
$_from = $_smarty_tpl->tpl_vars['admin']->value;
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
									<option value="<?php echo $_smarty_tpl->tpl_vars['v']->value['id'];?>
"<?php if (!$_smarty_tpl->tpl_vars['k']->value) {?> selected<?php }?>><?php echo $_smarty_tpl->tpl_vars['v']->value['code'];?>
 - <?php echo $_smarty_tpl->tpl_vars['v']->value['name'];?>
</option>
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
								</select>
								<div class="selectbox onlyselectbox">
									<span class="display-value">
										<span><?php echo $_smarty_tpl->tpl_vars['admin']->value[0]['code'];?>
 - <?php echo $_smarty_tpl->tpl_vars['admin']->value[0]['name'];?>
</span>
										<ul>
											<?php
$_from = $_smarty_tpl->tpl_vars['admin']->value;
if (!is_array($_from) && !is_object($_from)) {
settype($_from, 'array');
}
$__foreach_v_1_saved_item = isset($_smarty_tpl->tpl_vars['v']) ? $_smarty_tpl->tpl_vars['v'] : false;
$__foreach_v_1_saved_key = isset($_smarty_tpl->tpl_vars['k']) ? $_smarty_tpl->tpl_vars['k'] : false;
$_smarty_tpl->tpl_vars['v'] = new Smarty_Variable();
$_smarty_tpl->tpl_vars['k'] = new Smarty_Variable();
$_smarty_tpl->tpl_vars['v']->_loop = false;
foreach ($_from as $_smarty_tpl->tpl_vars['k']->value => $_smarty_tpl->tpl_vars['v']->value) {
$_smarty_tpl->tpl_vars['v']->_loop = true;
$__foreach_v_1_saved_local_item = $_smarty_tpl->tpl_vars['v'];
?>
											<li value="<?php echo $_smarty_tpl->tpl_vars['v']->value['id'];?>
"<?php if (!$_smarty_tpl->tpl_vars['k']->value) {?> class="active"<?php }?>><?php echo $_smarty_tpl->tpl_vars['v']->value['code'];?>
 - <?php echo $_smarty_tpl->tpl_vars['v']->value['name'];?>
</li>
											<?php
$_smarty_tpl->tpl_vars['v'] = $__foreach_v_1_saved_local_item;
}
if ($__foreach_v_1_saved_item) {
$_smarty_tpl->tpl_vars['v'] = $__foreach_v_1_saved_item;
}
if ($__foreach_v_1_saved_key) {
$_smarty_tpl->tpl_vars['k'] = $__foreach_v_1_saved_key;
}
?>
										</ul>
									</span>
								</div>
							</div>
							<?php }?>
							<div class="group-control">
								<label>Nhóm làm bài</label>
								<div class="checkbox">
									<?php
$_from = $_smarty_tpl->tpl_vars['gid']->value;
if (!is_array($_from) && !is_object($_from)) {
settype($_from, 'array');
}
$__foreach_v_2_saved_item = isset($_smarty_tpl->tpl_vars['v']) ? $_smarty_tpl->tpl_vars['v'] : false;
$__foreach_v_2_saved_key = isset($_smarty_tpl->tpl_vars['k']) ? $_smarty_tpl->tpl_vars['k'] : false;
$_smarty_tpl->tpl_vars['v'] = new Smarty_Variable();
$_smarty_tpl->tpl_vars['k'] = new Smarty_Variable();
$_smarty_tpl->tpl_vars['v']->_loop = false;
foreach ($_from as $_smarty_tpl->tpl_vars['k']->value => $_smarty_tpl->tpl_vars['v']->value) {
$_smarty_tpl->tpl_vars['v']->_loop = true;
$__foreach_v_2_saved_local_item = $_smarty_tpl->tpl_vars['v'];
?>
									<label><input name="gid[]" value="<?php echo $_smarty_tpl->tpl_vars['v']->value['gid'];?>
" type="checkbox"><?php echo $_smarty_tpl->tpl_vars['v']->value['group_name'];?>
</label>
									<?php
$_smarty_tpl->tpl_vars['v'] = $__foreach_v_2_saved_local_item;
}
if ($__foreach_v_2_saved_item) {
$_smarty_tpl->tpl_vars['v'] = $__foreach_v_2_saved_item;
}
if ($__foreach_v_2_saved_key) {
$_smarty_tpl->tpl_vars['k'] = $__foreach_v_2_saved_key;
}
?>
								</div>
							</div>
							<div class="group-control">
								<label>Trạng thái</label>
								<select name="status" class="form-control">
									<option value="1">Hoạt động</option>
									<option value="0">Tạm dừng</option>
								</select>
								<div class="selectbox onlyselectbox">
									<span class="display-value">
										<span>Hoạt động</span>
										<ul>
											<li value="1" class="active">Hoạt động</li>
											<li value="0">Tạm dừng</li>
										</ul>
									</span>
								</div>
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
		<?php echo '</script'; ?>
>
	</div>
</div><?php }
}
