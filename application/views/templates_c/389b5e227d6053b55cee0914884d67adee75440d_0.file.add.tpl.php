<?php
/* Smarty version 3.1.29, created on 2018-08-13 13:19:40
  from "/home/demoesc/domains/demo.esc.vn/public_html/danhgia1/application/views/templates/admin/user/add.tpl" */

if ($_smarty_tpl->smarty->ext->_validateCompiled->decodeProperties($_smarty_tpl, array (
  'has_nocache_code' => false,
  'version' => '3.1.29',
  'unifunc' => 'content_5b7122fc7539c8_48183451',
  'file_dependency' => 
  array (
    '389b5e227d6053b55cee0914884d67adee75440d' => 
    array (
      0 => '/home/demoesc/domains/demo.esc.vn/public_html/danhgia1/application/views/templates/admin/user/add.tpl',
      1 => 1533950574,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_5b7122fc7539c8_48183451 ($_smarty_tpl) {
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
admin/user">Danh sách nhân viên</a>
			<i class="fa fa-angle-right" aria-hidden="true"></i>
		</li>
		<li>
			<span>Tạo nhân viên</span>
		</li>
	</ul>
</div>
<div class="body-content">
	<div class="body-content-header">
		<h1 class="content-title">Tạo nhân viên</h1>
	</div>
	<div class="body-content-body">
		<form method="POST">
			<div class="form-top-control">
				<div class="row-fluid">
					<div class="control-right">
						<button type="submit" class="button green" name="submit" value="submit"><i class="fa fa-floppy-o" aria-hidden="true"></i> Lưu</button>
						<a href="<?php echo base_url();?>
admin/user" class="button default"><i class="fa fa-sign-out" aria-hidden="true"></i> Thoát</a>
					</div>
				</div>
			</div>
			<div class="form-content">
				<div class="item-body">
					<div class="row-fluid">
						<div class="span6">
							<div class="group-control">
								<label for="code">Mã nhân viên (Tên đăng nhập)</label>
								<input name="code" id="code" value="" type="text">
							</div>
							<div class="group-control">
								<label for="name">Họ & Tên</label>
								<input name="name" id="name" value="" type="text">
							</div>
							<div class="group-control">
								<label for="password">Mật khẩu</label>
								<input name="password" id="password" value="" type="password">
							</div>
							<div class="group-control">
								<label for="password2">Xác nhận mật khẩu</label>
								<input name="password2" id="password2" value="" type="password">
							</div>
							<div class="group-control">
								<label for="phone">Điện thoại</label>
								<input name="phone" id="phone" value="" type="text">
							</div>
							<div class="group-control">
								<label for="passport">Passport</label>
								<input name="passport" id="passport" value="" type="text">
							</div>
							<div class="group-control">
								<label for="address">Địa chỉ</label>
								<input name="address" id="address" value="" type="text">
							</div>
							<div class="group-control">
								<label for="email">Email</label>
								<input name="email" id="email" value="" type="text">
							</div>
							<div class="group-control">
								<label for="location">Khu vực</label>
								<input name="location" id="location" value="" type="text">
							</div>
						</div>
						<div class="span6">
							<div class="group-control">
								<label for="title">Chức vụ</label>
								<select name="gid">
								<?php
$_from = $_smarty_tpl->tpl_vars['title']->value;
if (!is_array($_from) && !is_object($_from)) {
settype($_from, 'array');
}
$__foreach_v1_0_saved_item = isset($_smarty_tpl->tpl_vars['v1']) ? $_smarty_tpl->tpl_vars['v1'] : false;
$__foreach_v1_0_saved_key = isset($_smarty_tpl->tpl_vars['k1']) ? $_smarty_tpl->tpl_vars['k1'] : false;
$_smarty_tpl->tpl_vars['v1'] = new Smarty_Variable();
$_smarty_tpl->tpl_vars['k1'] = new Smarty_Variable();
$_smarty_tpl->tpl_vars['v1']->_loop = false;
foreach ($_from as $_smarty_tpl->tpl_vars['k1']->value => $_smarty_tpl->tpl_vars['v1']->value) {
$_smarty_tpl->tpl_vars['v1']->_loop = true;
$__foreach_v1_0_saved_local_item = $_smarty_tpl->tpl_vars['v1'];
?>
									<option value="<?php echo $_smarty_tpl->tpl_vars['v1']->value['gid'];?>
" ><?php echo $_smarty_tpl->tpl_vars['v1']->value['code'];?>
</option>
								<?php
$_smarty_tpl->tpl_vars['v1'] = $__foreach_v1_0_saved_local_item;
}
if ($__foreach_v1_0_saved_item) {
$_smarty_tpl->tpl_vars['v1'] = $__foreach_v1_0_saved_item;
}
if ($__foreach_v1_0_saved_key) {
$_smarty_tpl->tpl_vars['k1'] = $__foreach_v1_0_saved_key;
}
?>
								</select>
								<div class="selectbox onlyselectbox">
									<span class="display-value">
										<span><?php echo $_smarty_tpl->tpl_vars['title']->value[0]['code'];?>
</span>
										<ul>
										<?php
$_from = $_smarty_tpl->tpl_vars['title']->value;
if (!is_array($_from) && !is_object($_from)) {
settype($_from, 'array');
}
$__foreach_v1_1_saved_item = isset($_smarty_tpl->tpl_vars['v1']) ? $_smarty_tpl->tpl_vars['v1'] : false;
$__foreach_v1_1_saved_key = isset($_smarty_tpl->tpl_vars['k1']) ? $_smarty_tpl->tpl_vars['k1'] : false;
$_smarty_tpl->tpl_vars['v1'] = new Smarty_Variable();
$_smarty_tpl->tpl_vars['k1'] = new Smarty_Variable();
$_smarty_tpl->tpl_vars['v1']->_loop = false;
foreach ($_from as $_smarty_tpl->tpl_vars['k1']->value => $_smarty_tpl->tpl_vars['v1']->value) {
$_smarty_tpl->tpl_vars['v1']->_loop = true;
$__foreach_v1_1_saved_local_item = $_smarty_tpl->tpl_vars['v1'];
?>
											<li value="<?php echo $_smarty_tpl->tpl_vars['v1']->value['gid'];?>
"<?php if (!$_smarty_tpl->tpl_vars['k1']->value) {?> class="active"<?php }?>><?php echo $_smarty_tpl->tpl_vars['v1']->value['code'];?>
</li>
										<?php
$_smarty_tpl->tpl_vars['v1'] = $__foreach_v1_1_saved_local_item;
}
if ($__foreach_v1_1_saved_item) {
$_smarty_tpl->tpl_vars['v1'] = $__foreach_v1_1_saved_item;
}
if ($__foreach_v1_1_saved_key) {
$_smarty_tpl->tpl_vars['k1'] = $__foreach_v1_1_saved_key;
}
?>
										</ul>
									</span>
								</div>
							</div>
							<div class="group-control">
								<label for="code_team_leader">Trưởng nhóm</label>
								<select name="code_team_leader">
									<option value="">Chọn trưởng nhóm</option>
								<?php
$_from = $_smarty_tpl->tpl_vars['leader_list']->value;
if (!is_array($_from) && !is_object($_from)) {
settype($_from, 'array');
}
$__foreach_v4_2_saved_item = isset($_smarty_tpl->tpl_vars['v4']) ? $_smarty_tpl->tpl_vars['v4'] : false;
$__foreach_v4_2_saved_key = isset($_smarty_tpl->tpl_vars['k4']) ? $_smarty_tpl->tpl_vars['k4'] : false;
$_smarty_tpl->tpl_vars['v4'] = new Smarty_Variable();
$_smarty_tpl->tpl_vars['k4'] = new Smarty_Variable();
$_smarty_tpl->tpl_vars['v4']->_loop = false;
foreach ($_from as $_smarty_tpl->tpl_vars['k4']->value => $_smarty_tpl->tpl_vars['v4']->value) {
$_smarty_tpl->tpl_vars['v4']->_loop = true;
$__foreach_v4_2_saved_local_item = $_smarty_tpl->tpl_vars['v4'];
?>
									<option value="<?php echo $_smarty_tpl->tpl_vars['v4']->value['code'];?>
" ><?php echo $_smarty_tpl->tpl_vars['v4']->value['code'];?>
 - <?php echo $_smarty_tpl->tpl_vars['v4']->value['name'];?>
</option>
								<?php
$_smarty_tpl->tpl_vars['v4'] = $__foreach_v4_2_saved_local_item;
}
if ($__foreach_v4_2_saved_item) {
$_smarty_tpl->tpl_vars['v4'] = $__foreach_v4_2_saved_item;
}
if ($__foreach_v4_2_saved_key) {
$_smarty_tpl->tpl_vars['k4'] = $__foreach_v4_2_saved_key;
}
?>
								</select>
								<div class="selectbox onlyselectbox">
									<span class="display-value">
										<span>Chọn trưởng nhóm</span>
										<ul>
											<li value="" class="active">Chọn trưởng nhóm</li>
										<?php
$_from = $_smarty_tpl->tpl_vars['leader_list']->value;
if (!is_array($_from) && !is_object($_from)) {
settype($_from, 'array');
}
$__foreach_v4_3_saved_item = isset($_smarty_tpl->tpl_vars['v4']) ? $_smarty_tpl->tpl_vars['v4'] : false;
$__foreach_v4_3_saved_key = isset($_smarty_tpl->tpl_vars['k4']) ? $_smarty_tpl->tpl_vars['k4'] : false;
$_smarty_tpl->tpl_vars['v4'] = new Smarty_Variable();
$_smarty_tpl->tpl_vars['k4'] = new Smarty_Variable();
$_smarty_tpl->tpl_vars['v4']->_loop = false;
foreach ($_from as $_smarty_tpl->tpl_vars['k4']->value => $_smarty_tpl->tpl_vars['v4']->value) {
$_smarty_tpl->tpl_vars['v4']->_loop = true;
$__foreach_v4_3_saved_local_item = $_smarty_tpl->tpl_vars['v4'];
?>
											<li value="<?php echo $_smarty_tpl->tpl_vars['v4']->value['code'];?>
"><?php echo $_smarty_tpl->tpl_vars['v4']->value['code'];?>
 - <?php echo $_smarty_tpl->tpl_vars['v4']->value['name'];?>
</li>
										<?php
$_smarty_tpl->tpl_vars['v4'] = $__foreach_v4_3_saved_local_item;
}
if ($__foreach_v4_3_saved_item) {
$_smarty_tpl->tpl_vars['v4'] = $__foreach_v4_3_saved_item;
}
if ($__foreach_v4_3_saved_key) {
$_smarty_tpl->tpl_vars['k4'] = $__foreach_v4_3_saved_key;
}
?>
										</ul>
									</span>
								</div>
							</div>
							<div class="group-control">
								<label for="code_sales_sup">Giám sát</label>
								<select name="code_sales_sup">
									<option value="">Chọn giám sát</option>
								<?php
$_from = $_smarty_tpl->tpl_vars['sup_list']->value;
if (!is_array($_from) && !is_object($_from)) {
settype($_from, 'array');
}
$__foreach_v4_4_saved_item = isset($_smarty_tpl->tpl_vars['v4']) ? $_smarty_tpl->tpl_vars['v4'] : false;
$__foreach_v4_4_saved_key = isset($_smarty_tpl->tpl_vars['k4']) ? $_smarty_tpl->tpl_vars['k4'] : false;
$_smarty_tpl->tpl_vars['v4'] = new Smarty_Variable();
$_smarty_tpl->tpl_vars['k4'] = new Smarty_Variable();
$_smarty_tpl->tpl_vars['v4']->_loop = false;
foreach ($_from as $_smarty_tpl->tpl_vars['k4']->value => $_smarty_tpl->tpl_vars['v4']->value) {
$_smarty_tpl->tpl_vars['v4']->_loop = true;
$__foreach_v4_4_saved_local_item = $_smarty_tpl->tpl_vars['v4'];
?>
									<option value="<?php echo $_smarty_tpl->tpl_vars['v4']->value['code'];?>
" ><?php echo $_smarty_tpl->tpl_vars['v4']->value['code'];?>
 - <?php echo $_smarty_tpl->tpl_vars['v4']->value['name'];?>
</option>
								<?php
$_smarty_tpl->tpl_vars['v4'] = $__foreach_v4_4_saved_local_item;
}
if ($__foreach_v4_4_saved_item) {
$_smarty_tpl->tpl_vars['v4'] = $__foreach_v4_4_saved_item;
}
if ($__foreach_v4_4_saved_key) {
$_smarty_tpl->tpl_vars['k4'] = $__foreach_v4_4_saved_key;
}
?>
								</select>
								<div class="selectbox onlyselectbox">
									<span class="display-value">
										<span>Chọn giám sát</span>
										<ul>
											<li value="" class="active">Chọn giám sát</li>
										<?php
$_from = $_smarty_tpl->tpl_vars['sup_list']->value;
if (!is_array($_from) && !is_object($_from)) {
settype($_from, 'array');
}
$__foreach_v4_5_saved_item = isset($_smarty_tpl->tpl_vars['v4']) ? $_smarty_tpl->tpl_vars['v4'] : false;
$__foreach_v4_5_saved_key = isset($_smarty_tpl->tpl_vars['k4']) ? $_smarty_tpl->tpl_vars['k4'] : false;
$_smarty_tpl->tpl_vars['v4'] = new Smarty_Variable();
$_smarty_tpl->tpl_vars['k4'] = new Smarty_Variable();
$_smarty_tpl->tpl_vars['v4']->_loop = false;
foreach ($_from as $_smarty_tpl->tpl_vars['k4']->value => $_smarty_tpl->tpl_vars['v4']->value) {
$_smarty_tpl->tpl_vars['v4']->_loop = true;
$__foreach_v4_5_saved_local_item = $_smarty_tpl->tpl_vars['v4'];
?>
											<li value="<?php echo $_smarty_tpl->tpl_vars['v4']->value['code'];?>
"><?php echo $_smarty_tpl->tpl_vars['v4']->value['code'];?>
 - <?php echo $_smarty_tpl->tpl_vars['v4']->value['name'];?>
</li>
										<?php
$_smarty_tpl->tpl_vars['v4'] = $__foreach_v4_5_saved_local_item;
}
if ($__foreach_v4_5_saved_item) {
$_smarty_tpl->tpl_vars['v4'] = $__foreach_v4_5_saved_item;
}
if ($__foreach_v4_5_saved_key) {
$_smarty_tpl->tpl_vars['k4'] = $__foreach_v4_5_saved_key;
}
?>
										</ul>
									</span>
								</div>
							</div>
							<div class="group-control">
								<label for="code_rsm">Quản lý vùng</label>
								<select name="code_rsm">
									<option value="">Chọn quản lý vùng</option>
								<?php
$_from = $_smarty_tpl->tpl_vars['man_list']->value;
if (!is_array($_from) && !is_object($_from)) {
settype($_from, 'array');
}
$__foreach_v3_6_saved_item = isset($_smarty_tpl->tpl_vars['v3']) ? $_smarty_tpl->tpl_vars['v3'] : false;
$__foreach_v3_6_saved_key = isset($_smarty_tpl->tpl_vars['k3']) ? $_smarty_tpl->tpl_vars['k3'] : false;
$_smarty_tpl->tpl_vars['v3'] = new Smarty_Variable();
$_smarty_tpl->tpl_vars['k3'] = new Smarty_Variable();
$_smarty_tpl->tpl_vars['v3']->_loop = false;
foreach ($_from as $_smarty_tpl->tpl_vars['k3']->value => $_smarty_tpl->tpl_vars['v3']->value) {
$_smarty_tpl->tpl_vars['v3']->_loop = true;
$__foreach_v3_6_saved_local_item = $_smarty_tpl->tpl_vars['v3'];
?>
									<option value="<?php echo $_smarty_tpl->tpl_vars['v3']->value['code'];?>
" ><?php echo $_smarty_tpl->tpl_vars['v3']->value['code'];?>
 - <?php echo $_smarty_tpl->tpl_vars['v3']->value['name'];?>
</option>
								<?php
$_smarty_tpl->tpl_vars['v3'] = $__foreach_v3_6_saved_local_item;
}
if ($__foreach_v3_6_saved_item) {
$_smarty_tpl->tpl_vars['v3'] = $__foreach_v3_6_saved_item;
}
if ($__foreach_v3_6_saved_key) {
$_smarty_tpl->tpl_vars['k3'] = $__foreach_v3_6_saved_key;
}
?>
								</select>
								<div class="selectbox onlyselectbox">
									<span class="display-value">
										<span>Chọn quản lý vùng</span>
										<ul>
											<li value="" class="active">Chọn quản lý vùng</li>
										<?php
$_from = $_smarty_tpl->tpl_vars['man_list']->value;
if (!is_array($_from) && !is_object($_from)) {
settype($_from, 'array');
}
$__foreach_v3_7_saved_item = isset($_smarty_tpl->tpl_vars['v3']) ? $_smarty_tpl->tpl_vars['v3'] : false;
$__foreach_v3_7_saved_key = isset($_smarty_tpl->tpl_vars['k3']) ? $_smarty_tpl->tpl_vars['k3'] : false;
$_smarty_tpl->tpl_vars['v3'] = new Smarty_Variable();
$_smarty_tpl->tpl_vars['k3'] = new Smarty_Variable();
$_smarty_tpl->tpl_vars['v3']->_loop = false;
foreach ($_from as $_smarty_tpl->tpl_vars['k3']->value => $_smarty_tpl->tpl_vars['v3']->value) {
$_smarty_tpl->tpl_vars['v3']->_loop = true;
$__foreach_v3_7_saved_local_item = $_smarty_tpl->tpl_vars['v3'];
?>
											<li value="<?php echo $_smarty_tpl->tpl_vars['v3']->value['code'];?>
"><?php echo $_smarty_tpl->tpl_vars['v3']->value['code'];?>
 - <?php echo $_smarty_tpl->tpl_vars['v3']->value['name'];?>
</li>
										<?php
$_smarty_tpl->tpl_vars['v3'] = $__foreach_v3_7_saved_local_item;
}
if ($__foreach_v3_7_saved_item) {
$_smarty_tpl->tpl_vars['v3'] = $__foreach_v3_7_saved_item;
}
if ($__foreach_v3_7_saved_key) {
$_smarty_tpl->tpl_vars['k3'] = $__foreach_v3_7_saved_key;
}
?>
										</ul>
									</span>
								</div>
							</div>
							<div class="group-control">
								<label for="note">Lưu ý</label>
								<textarea rows="7" name="note" id="note" value="" type="text"></textarea>
							</div>
							<div class="group-control">
								<label for="starting_day">Ngày bắt đầu</label>
								<input name="starting_day" id="starting_day" value="" type="text">
							</div>
							<div class="group-control">
								<label for="status">Trạng thái</label>
								<select name="status">
									<option value="active">Đang hoạt động</option> 
									<option value="maternity">Thai sản</option> 
									<option value="inactive">Đang tạm dừng</option>
									<option value="pregnant">Đang có thai</option>
									<option value="course">Tham gia khóa học</option>
								</select>
								<div class="selectbox onlyselectbox">
									<span class="display-value">
										<span>Đang hoạt động</span>
										<ul>
											<li value="active" class="active">Đang hoạt động</li> 
											<li value="maternity">Thai sản</li> 
											<li value="inactive">Đang tạm dừng</li>
											<li value="pregnant">Đang có thai</li>
											<li value="course">Tham gia khóa học</li>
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
			esc("#starting_day").datepicker({
				changeMonth: true,
				changeYear: true,
				yearRange:'-50:+0',
				numberOfMonths: 1,
				showButtonPanel: true
			});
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
