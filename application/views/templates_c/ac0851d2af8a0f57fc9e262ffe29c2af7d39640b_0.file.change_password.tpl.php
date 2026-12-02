<?php
/* Smarty version 3.1.29, created on 2016-07-07 11:11:28
  from "/home/danhgia/domains/joblinks.idn.vn/application/views/templates/change_password.tpl" */

if ($_smarty_tpl->smarty->ext->_validateCompiled->decodeProperties($_smarty_tpl, array (
  'has_nocache_code' => false,
  'version' => '3.1.29',
  'unifunc' => 'content_577dd670378573_66403412',
  'file_dependency' => 
  array (
    'ac0851d2af8a0f57fc9e262ffe29c2af7d39640b' => 
    array (
      0 => '/home/danhgia/domains/joblinks.idn.vn/application/views/templates/change_password.tpl',
      1 => 1464689451,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_577dd670378573_66403412 ($_smarty_tpl) {
?>
<div class="container">
	<div class="row-fluid">
		<div class="login">
			<div class="form-header">
				<h2 class="form-title">Đổi mật khẩu</h2>
			</div>
			<div class="form-body">
				<form action="<?php echo $_SERVER['REQUEST_URI'];?>
" method="post">
					<div class="form-control">
						<input type="password" id="password" name="password" value="" placeholder="Mật khẩu hiện tại" />
					</div>
					<div class="form-control">
						<input type="password" id="new_password" name="new_password" value="" placeholder="Mật khẩu mới" />
					</div>
					<div class="form-control">
						<input type="password" id="renew_password" name="renew_password" value="" placeholder="Xác nhận mật khẩu mới" />
					</div>
					<div class="form-control">
						<div class="row-fluid">
							<div class="span6">
								<button type="submit" class="button">Lưu thay đổi</button>
							</div>
							<div class="span6">
								<button type="button" class="button cancel" onclick="window.location.href = '<?php echo base_url();?>
';">Thoát</button>
							</div>
						</div>
					</div>
				</form>
			</div>
		</div>
	</div>
</div><?php }
}
