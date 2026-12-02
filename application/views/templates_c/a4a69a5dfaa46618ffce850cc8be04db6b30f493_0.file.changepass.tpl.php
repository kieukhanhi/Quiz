<?php
/* Smarty version 3.1.29, created on 2018-09-13 12:07:44
  from "/home/danhgia/domains/joblinks.idn.vn/public_html/application/views/templates/admin/user/changepass.tpl" */

if ($_smarty_tpl->smarty->ext->_validateCompiled->decodeProperties($_smarty_tpl, array (
  'has_nocache_code' => false,
  'version' => '3.1.29',
  'unifunc' => 'content_5b99f0a06f75b8_46500037',
  'file_dependency' => 
  array (
    'a4a69a5dfaa46618ffce850cc8be04db6b30f493' => 
    array (
      0 => '/home/danhgia/domains/joblinks.idn.vn/public_html/application/views/templates/admin/user/changepass.tpl',
      1 => 1533950574,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_5b99f0a06f75b8_46500037 ($_smarty_tpl) {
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
			<span>Đổi mật khẩu</span>
		</li>
	</ul>
</div>
<div class="body-content">
	<div class="body-content-header">
		<h1 class="content-title">Đổi mật khẩu</h1>
	</div>
	<div class="body-content-body change-pass">
		<form method="POST">
			<div class="form-top-control">
				<div class="row-fluid">
					<div class="control-right">
						<button type="submit" class="button green" name="submit" value="submit"><i class="fa fa-floppy-o" aria-hidden="true"></i> Lưu</button>
						<a href="<?php echo base_url();?>
admin" class="button default"><i class="fa fa-sign-out" aria-hidden="true"></i> Thoát</a>
					</div>
				</div>
			</div>
			<div class="form-content">
				<div class="item-body">
					<div class="group-control">
						<label for="password">Mật khẩu hiện tại</label>
						<input name="password" id="password" value="" type="password">
					</div>
					<div class="group-control">
						<label for="new_password">Mật khẩu mới</label>
						<input name="new_password" id="new_password" value="" type="password">
					</div>
					<div class="group-control">
						<label for="renew_password">Xác nhận mật khẩu mới</label>
						<input name="renew_password" id="renew_password" value="" type="password">
					</div>
				</div>
			</div>
		</div>
	</div>
</div><?php }
}
