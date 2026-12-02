<?php
/* Smarty version 3.1.29, created on 2017-05-16 09:22:11
  from "/home/danhgia/domains/joblinks.idn.vn/public_html/demo/application/views/templates/admin/user/edit.tpl" */

if ($_smarty_tpl->smarty->ext->_validateCompiled->decodeProperties($_smarty_tpl, array (
  'has_nocache_code' => false,
  'version' => '3.1.29',
  'unifunc' => 'content_591a6253002256_26274484',
  'file_dependency' => 
  array (
    '35e8670de6e8894178d5b7464983b055d33a7154' => 
    array (
      0 => '/home/danhgia/domains/joblinks.idn.vn/public_html/demo/application/views/templates/admin/user/edit.tpl',
      1 => 1487998096,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_591a6253002256_26274484 ($_smarty_tpl) {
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
			<span>Chỉnh sửa nhân viên</span>
		</li>
	</ul>
</div>
<div class="body-content">
	<div class="body-content-header">
		<h1 class="content-title">Chỉnh sửa nhân viên</h1>
	</div>
	<div class="body-content-body">
		<form method="POST">
			<div class="form-top-control">
				<div class="row-fluid">
					<div class="control-right">
						<?php if ($_smarty_tpl->tpl_vars['u_title']->value == 'HR' || $_smarty_tpl->tpl_vars['u_title']->value == 'SC') {?>
						<button type="submit" class="button green" name="submit" value="submit"><i class="fa fa-floppy-o" aria-hidden="true"></i> Lưu</button>
						<?php }?>
						<a href="<?php if ($_smarty_tpl->tpl_vars['u_title']->value == 'HR' || $_smarty_tpl->tpl_vars['u_title']->value == 'SC') {
echo base_url();?>
admin/user<?php } else { ?>/admin<?php }?>" class="button default"><i class="fa fa-sign-out" aria-hidden="true"></i> Thoát</a>
					</div>
				</div>
			</div>
			<div class="form-content">
				<div class="item-body">
					<div class="row-fluid">
						<div class="span6">
							<div class="group-control">
								<label for="code">Mã nhân viên (Tên đăng nhập)</label>
								<input name="code" id="code" value="<?php echo $_smarty_tpl->tpl_vars['user']->value['code'];?>
" type="text" readonly="readonly" >
							</div>
							<div class="group-control">
								<label for="name">Họ & Tên</label>
								<input name="name" id="name" value="<?php echo $_smarty_tpl->tpl_vars['user']->value['name'];?>
" type="text">
							</div>
							<div class="group-control">
								<label for="phone">Điện thoại</label>
								<input name="phone" id="phone" value="<?php echo $_smarty_tpl->tpl_vars['user']->value['phone'];?>
" type="text">
							</div>
							<div class="group-control">
								<label for="passport">Passport</label>
								<input name="passport" id="passport" value="<?php echo $_smarty_tpl->tpl_vars['user']->value['passport'];?>
" type="text">
							</div>
							<div class="group-control">
								<label for="address">Địa chỉ</label>
								<input name="address" id="address" value="<?php echo $_smarty_tpl->tpl_vars['user']->value['address'];?>
" type="text">
							</div>
							<div class="group-control">
								<label for="email">Email</label>
								<input name="email" id="email" value="<?php echo $_smarty_tpl->tpl_vars['user']->value['email'];?>
" type="text">
							</div>
							<div class="group-control">
								<label for="location">Khu vực</label>
								<input name="location" id="location" value="<?php echo $_smarty_tpl->tpl_vars['user']->value['location'];?>
" type="text" <?php if ($_smarty_tpl->tpl_vars['user']->value['title'] != 'HR' || $_smarty_tpl->tpl_vars['user']->value['title'] != 'SC') {?>readonly="readonly" <?php }?>>
							</div>
							<div class="group-control">
								<label for="starting_day">Ngày bắt đầu</label>
								<input name="starting_day" id="starting_day" value="<?php echo $_smarty_tpl->tpl_vars['user']->value['starting_day'];?>
" type="text">
							</div>
						</div>
						<div class="span6">
							<div class="group-control">
								<label for="title">Chức vụ</label>
								<select name="gid">
								<?php if ($_smarty_tpl->tpl_vars['user']->value['title'] != 'HR' || $_smarty_tpl->tpl_vars['user']->value['title'] != 'SC') {?>
									<option value="<?php echo $_smarty_tpl->tpl_vars['user']->value['gid'];?>
" selected ><?php echo $_smarty_tpl->tpl_vars['user']->value['title'];?>
</option>
								<?php } else { ?>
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
"<?php if ($_smarty_tpl->tpl_vars['v1']->value['code'] == $_smarty_tpl->tpl_vars['user']->value['title']) {?> selected<?php }?> ><?php echo $_smarty_tpl->tpl_vars['v1']->value['code'];?>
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
								<?php }?>
								</select>
								<div class="selectbox onlyselectbox">
									<span class="display-value">
										<span><?php if ($_smarty_tpl->tpl_vars['user']->value['title']) {
echo $_smarty_tpl->tpl_vars['user']->value['title'];
} else {
echo $_smarty_tpl->tpl_vars['title']->value[0]['title'];
}?></span>
										<ul>
										<?php if ($_smarty_tpl->tpl_vars['user']->value['title'] != 'HR' || $_smarty_tpl->tpl_vars['user']->value['title'] != 'SC') {?>
											<li value="<?php echo $_smarty_tpl->tpl_vars['user']->value['gid'];?>
" class="active" ><?php echo $_smarty_tpl->tpl_vars['user']->value['title'];?>
</li>
										<?php } else { ?>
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
"<?php if ($_smarty_tpl->tpl_vars['user']->value['title']) {
if ($_smarty_tpl->tpl_vars['v1']->value['code'] == $_smarty_tpl->tpl_vars['user']->value['title']) {?> class="active"<?php }
} else {
if (!$_smarty_tpl->tpl_vars['k1']->value) {?> class="active"<?php }
}?>><?php echo $_smarty_tpl->tpl_vars['v1']->value['code'];?>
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
										<?php }?>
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
"<?php if ($_smarty_tpl->tpl_vars['v4']->value['code'] == $_smarty_tpl->tpl_vars['user']->value['code_team_leader']) {?> selected<?php }?> ><?php echo $_smarty_tpl->tpl_vars['v4']->value['code'];?>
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
										<span><?php if (!$_smarty_tpl->tpl_vars['user']->value['code_team_leader']) {?>Chọn trưởng nhóm<?php } else {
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
if ($_smarty_tpl->tpl_vars['v4']->value['code'] == $_smarty_tpl->tpl_vars['user']->value['code_team_leader']) {
echo $_smarty_tpl->tpl_vars['v4']->value['code'];?>
 - <?php echo $_smarty_tpl->tpl_vars['v4']->value['name'];
}
$_smarty_tpl->tpl_vars['v4'] = $__foreach_v4_3_saved_local_item;
}
if ($__foreach_v4_3_saved_item) {
$_smarty_tpl->tpl_vars['v4'] = $__foreach_v4_3_saved_item;
}
if ($__foreach_v4_3_saved_key) {
$_smarty_tpl->tpl_vars['k4'] = $__foreach_v4_3_saved_key;
}
}?></span>
										<ul>
											<li value=""<?php if (!$_smarty_tpl->tpl_vars['user']->value['code_team_leader']) {?> class="active"<?php }?>>Chọn trưởng nhóm</li>
										<?php
$_from = $_smarty_tpl->tpl_vars['leader_list']->value;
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
											<li value="<?php echo $_smarty_tpl->tpl_vars['v4']->value['code'];?>
"<?php if ($_smarty_tpl->tpl_vars['v4']->value['code'] == $_smarty_tpl->tpl_vars['user']->value['code_team_leader']) {?> class="active"<?php }?>><?php echo $_smarty_tpl->tpl_vars['v4']->value['code'];?>
 - <?php echo $_smarty_tpl->tpl_vars['v4']->value['name'];?>
</li>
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
$__foreach_v4_5_saved_item = isset($_smarty_tpl->tpl_vars['v4']) ? $_smarty_tpl->tpl_vars['v4'] : false;
$__foreach_v4_5_saved_key = isset($_smarty_tpl->tpl_vars['k4']) ? $_smarty_tpl->tpl_vars['k4'] : false;
$_smarty_tpl->tpl_vars['v4'] = new Smarty_Variable();
$_smarty_tpl->tpl_vars['k4'] = new Smarty_Variable();
$_smarty_tpl->tpl_vars['v4']->_loop = false;
foreach ($_from as $_smarty_tpl->tpl_vars['k4']->value => $_smarty_tpl->tpl_vars['v4']->value) {
$_smarty_tpl->tpl_vars['v4']->_loop = true;
$__foreach_v4_5_saved_local_item = $_smarty_tpl->tpl_vars['v4'];
?>
									<option value="<?php echo $_smarty_tpl->tpl_vars['v4']->value['code'];?>
"<?php if ($_smarty_tpl->tpl_vars['v4']->value['code'] == $_smarty_tpl->tpl_vars['user']->value['code_sales_sup']) {?> selected<?php }?> ><?php echo $_smarty_tpl->tpl_vars['v4']->value['code'];?>
 - <?php echo $_smarty_tpl->tpl_vars['v4']->value['name'];?>
</option>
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
								</select>
								<div class="selectbox onlyselectbox">
									<span class="display-value">
										<span><?php if (!$_smarty_tpl->tpl_vars['user']->value['code_sales_sup']) {?>Chọn giám sát<?php } else {
$_from = $_smarty_tpl->tpl_vars['sup_list']->value;
if (!is_array($_from) && !is_object($_from)) {
settype($_from, 'array');
}
$__foreach_v4_6_saved_item = isset($_smarty_tpl->tpl_vars['v4']) ? $_smarty_tpl->tpl_vars['v4'] : false;
$__foreach_v4_6_saved_key = isset($_smarty_tpl->tpl_vars['k4']) ? $_smarty_tpl->tpl_vars['k4'] : false;
$_smarty_tpl->tpl_vars['v4'] = new Smarty_Variable();
$_smarty_tpl->tpl_vars['k4'] = new Smarty_Variable();
$_smarty_tpl->tpl_vars['v4']->_loop = false;
foreach ($_from as $_smarty_tpl->tpl_vars['k4']->value => $_smarty_tpl->tpl_vars['v4']->value) {
$_smarty_tpl->tpl_vars['v4']->_loop = true;
$__foreach_v4_6_saved_local_item = $_smarty_tpl->tpl_vars['v4'];
if ($_smarty_tpl->tpl_vars['v4']->value['code'] == $_smarty_tpl->tpl_vars['user']->value['code_sales_sup']) {
echo $_smarty_tpl->tpl_vars['v4']->value['code'];?>
 - <?php echo $_smarty_tpl->tpl_vars['v4']->value['name'];
}
$_smarty_tpl->tpl_vars['v4'] = $__foreach_v4_6_saved_local_item;
}
if ($__foreach_v4_6_saved_item) {
$_smarty_tpl->tpl_vars['v4'] = $__foreach_v4_6_saved_item;
}
if ($__foreach_v4_6_saved_key) {
$_smarty_tpl->tpl_vars['k4'] = $__foreach_v4_6_saved_key;
}
}?></span>
										<ul>
											<li value=""<?php if (!$_smarty_tpl->tpl_vars['user']->value['code_sales_sup']) {?> class="active"<?php }?>>Chọn giám sát</li>
										<?php
$_from = $_smarty_tpl->tpl_vars['sup_list']->value;
if (!is_array($_from) && !is_object($_from)) {
settype($_from, 'array');
}
$__foreach_v4_7_saved_item = isset($_smarty_tpl->tpl_vars['v4']) ? $_smarty_tpl->tpl_vars['v4'] : false;
$__foreach_v4_7_saved_key = isset($_smarty_tpl->tpl_vars['k4']) ? $_smarty_tpl->tpl_vars['k4'] : false;
$_smarty_tpl->tpl_vars['v4'] = new Smarty_Variable();
$_smarty_tpl->tpl_vars['k4'] = new Smarty_Variable();
$_smarty_tpl->tpl_vars['v4']->_loop = false;
foreach ($_from as $_smarty_tpl->tpl_vars['k4']->value => $_smarty_tpl->tpl_vars['v4']->value) {
$_smarty_tpl->tpl_vars['v4']->_loop = true;
$__foreach_v4_7_saved_local_item = $_smarty_tpl->tpl_vars['v4'];
?>
											<li value="<?php echo $_smarty_tpl->tpl_vars['v4']->value['code'];?>
"<?php if ($_smarty_tpl->tpl_vars['v4']->value['code'] == $_smarty_tpl->tpl_vars['user']->value['code_sales_sup']) {?> class="active"<?php }?>><?php echo $_smarty_tpl->tpl_vars['v4']->value['code'];?>
 - <?php echo $_smarty_tpl->tpl_vars['v4']->value['name'];?>
</li>
										<?php
$_smarty_tpl->tpl_vars['v4'] = $__foreach_v4_7_saved_local_item;
}
if ($__foreach_v4_7_saved_item) {
$_smarty_tpl->tpl_vars['v4'] = $__foreach_v4_7_saved_item;
}
if ($__foreach_v4_7_saved_key) {
$_smarty_tpl->tpl_vars['k4'] = $__foreach_v4_7_saved_key;
}
?>
										</ul>
									</span>
								</div>
							</div>
							<div class="group-control">
								<label for="code_rsm">Quản lý vùng - <?php echo $_smarty_tpl->tpl_vars['user']->value['code_rsm'];?>
</label>
								<select name="code_rsm">
									<option value="">Chọn quản lý vùng</option>
								<?php
$_from = $_smarty_tpl->tpl_vars['man_list']->value;
if (!is_array($_from) && !is_object($_from)) {
settype($_from, 'array');
}
$__foreach_v4_8_saved_item = isset($_smarty_tpl->tpl_vars['v4']) ? $_smarty_tpl->tpl_vars['v4'] : false;
$__foreach_v4_8_saved_key = isset($_smarty_tpl->tpl_vars['k4']) ? $_smarty_tpl->tpl_vars['k4'] : false;
$_smarty_tpl->tpl_vars['v4'] = new Smarty_Variable();
$_smarty_tpl->tpl_vars['k4'] = new Smarty_Variable();
$_smarty_tpl->tpl_vars['v4']->_loop = false;
foreach ($_from as $_smarty_tpl->tpl_vars['k4']->value => $_smarty_tpl->tpl_vars['v4']->value) {
$_smarty_tpl->tpl_vars['v4']->_loop = true;
$__foreach_v4_8_saved_local_item = $_smarty_tpl->tpl_vars['v4'];
?>
									<option value="<?php echo $_smarty_tpl->tpl_vars['v4']->value['code'];?>
"<?php if ($_smarty_tpl->tpl_vars['v4']->value['code'] == $_smarty_tpl->tpl_vars['user']->value['code_rsm']) {?> selected<?php }?> ><?php echo $_smarty_tpl->tpl_vars['v4']->value['code'];?>
-<?php echo $_smarty_tpl->tpl_vars['v4']->value['name'];?>
</option>
								<?php
$_smarty_tpl->tpl_vars['v4'] = $__foreach_v4_8_saved_local_item;
}
if ($__foreach_v4_8_saved_item) {
$_smarty_tpl->tpl_vars['v4'] = $__foreach_v4_8_saved_item;
}
if ($__foreach_v4_8_saved_key) {
$_smarty_tpl->tpl_vars['k4'] = $__foreach_v4_8_saved_key;
}
?>
								</select>
								<div class="selectbox onlyselectbox">
									<span class="display-value">
										<span><?php if (!$_smarty_tpl->tpl_vars['user']->value['code_rsm']) {?>Chọn quản lí vùng<?php } else {
$_from = $_smarty_tpl->tpl_vars['man_list']->value;
if (!is_array($_from) && !is_object($_from)) {
settype($_from, 'array');
}
$__foreach_v4_9_saved_item = isset($_smarty_tpl->tpl_vars['v4']) ? $_smarty_tpl->tpl_vars['v4'] : false;
$__foreach_v4_9_saved_key = isset($_smarty_tpl->tpl_vars['k4']) ? $_smarty_tpl->tpl_vars['k4'] : false;
$_smarty_tpl->tpl_vars['v4'] = new Smarty_Variable();
$_smarty_tpl->tpl_vars['k4'] = new Smarty_Variable();
$_smarty_tpl->tpl_vars['v4']->_loop = false;
foreach ($_from as $_smarty_tpl->tpl_vars['k4']->value => $_smarty_tpl->tpl_vars['v4']->value) {
$_smarty_tpl->tpl_vars['v4']->_loop = true;
$__foreach_v4_9_saved_local_item = $_smarty_tpl->tpl_vars['v4'];
if ($_smarty_tpl->tpl_vars['v4']->value['code'] == $_smarty_tpl->tpl_vars['user']->value['code_rsm']) {
echo $_smarty_tpl->tpl_vars['v4']->value['code'];?>
 - <?php echo $_smarty_tpl->tpl_vars['v4']->value['name'];
}
$_smarty_tpl->tpl_vars['v4'] = $__foreach_v4_9_saved_local_item;
}
if ($__foreach_v4_9_saved_item) {
$_smarty_tpl->tpl_vars['v4'] = $__foreach_v4_9_saved_item;
}
if ($__foreach_v4_9_saved_key) {
$_smarty_tpl->tpl_vars['k4'] = $__foreach_v4_9_saved_key;
}
}?></span>
										<ul>
											<li value="" class="active">Chọn quản lý vùng</li>
										<?php
$_from = $_smarty_tpl->tpl_vars['man_list']->value;
if (!is_array($_from) && !is_object($_from)) {
settype($_from, 'array');
}
$__foreach_v4_10_saved_item = isset($_smarty_tpl->tpl_vars['v4']) ? $_smarty_tpl->tpl_vars['v4'] : false;
$__foreach_v4_10_saved_key = isset($_smarty_tpl->tpl_vars['k4']) ? $_smarty_tpl->tpl_vars['k4'] : false;
$_smarty_tpl->tpl_vars['v4'] = new Smarty_Variable();
$_smarty_tpl->tpl_vars['k4'] = new Smarty_Variable();
$_smarty_tpl->tpl_vars['v4']->_loop = false;
foreach ($_from as $_smarty_tpl->tpl_vars['k4']->value => $_smarty_tpl->tpl_vars['v4']->value) {
$_smarty_tpl->tpl_vars['v4']->_loop = true;
$__foreach_v4_10_saved_local_item = $_smarty_tpl->tpl_vars['v4'];
?>
											<li value="<?php echo $_smarty_tpl->tpl_vars['v4']->value['code'];?>
"<?php if ($_smarty_tpl->tpl_vars['v4']->value['code'] == $_smarty_tpl->tpl_vars['user']->value['code_rsm']) {?> class="active"<?php }?>><?php echo $_smarty_tpl->tpl_vars['v4']->value['code'];?>
 - <?php echo $_smarty_tpl->tpl_vars['v4']->value['name'];?>
</li>
										<?php
$_smarty_tpl->tpl_vars['v4'] = $__foreach_v4_10_saved_local_item;
}
if ($__foreach_v4_10_saved_item) {
$_smarty_tpl->tpl_vars['v4'] = $__foreach_v4_10_saved_item;
}
if ($__foreach_v4_10_saved_key) {
$_smarty_tpl->tpl_vars['k4'] = $__foreach_v4_10_saved_key;
}
?>
										</ul>
									</span>
								</div>
							</div>
							<div class="group-control">
								<label for="note">Lưu ý</label>
								<textarea rows="7" name="note" id="note" type="text"><?php echo $_smarty_tpl->tpl_vars['user']->value['note'];?>
</textarea>
							</div>
							<div class="group-control">
								<label for="status">Trạng thái</label>
								<select name="status">
									<option value="active"<?php if ($_smarty_tpl->tpl_vars['user']->value['status'] == 'active') {?> selected<?php }?>>Đang hoạt động</option> 
									<option value="maternity"<?php if ($_smarty_tpl->tpl_vars['user']->value['status'] == 'maternity') {?> selected<?php }?>>Thai sản</option> 
									<option value="inactive"<?php if ($_smarty_tpl->tpl_vars['user']->value['status'] == 'inactive') {?> selected<?php }?>>Đang tạm dừng</option>
									<option value="pregnant"<?php if ($_smarty_tpl->tpl_vars['user']->value['status'] == 'pregnant') {?> selected<?php }?>>Đang có thai</option>
									<option value="course"<?php if ($_smarty_tpl->tpl_vars['user']->value['status'] == 'course') {?> selected<?php }?>>Tham gia khóa học</option>
								</select>
								<div class="selectbox onlyselectbox">
									<span class="display-value">
										<span><?php if ($_smarty_tpl->tpl_vars['user']->value['status'] == 'active') {?>Đang hoạt động<?php } else {
if ($_smarty_tpl->tpl_vars['user']->value['status'] == 'maternity') {?>Thai sản<?php } else {
if ($_smarty_tpl->tpl_vars['user']->value['status'] == 'inactive') {?>Đang tạm dừng<?php } else {
if ($_smarty_tpl->tpl_vars['user']->value['status'] == 'pregnant') {?>Đang có thai<?php } else { ?>Tham gia khóa học<?php }
}
}
}?></span>
										<ul>
											<li value="active"<?php if ($_smarty_tpl->tpl_vars['user']->value['status'] == 'active') {?> class="active"<?php }?>>Đang hoạt động</li> 
											<li value="maternity"<?php if ($_smarty_tpl->tpl_vars['user']->value['status'] == 'maternity') {?> class="active"<?php }?>>Thai sản</li> 
											<li value="inactive"<?php if ($_smarty_tpl->tpl_vars['user']->value['status'] == 'inactive') {?> class="active"<?php }?>>Đang tạm dừng</li>
											<li value="pregnant"<?php if ($_smarty_tpl->tpl_vars['user']->value['status'] == 'pregnant') {?> class="active"<?php }?>>Đang có thai</li>
											<li value="course"<?php if ($_smarty_tpl->tpl_vars['user']->value['status'] == 'course') {?> class="active"<?php }?>>Tham gia khóa học</li>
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
