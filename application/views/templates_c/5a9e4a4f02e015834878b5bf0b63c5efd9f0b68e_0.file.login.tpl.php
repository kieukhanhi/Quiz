<?php
/* Smarty version 3.1.29, created on 2017-02-25 11:41:43
  from "/home/danhgia/domains/joblinks.idn.vn/public_html/demo/application/views/templates/login.tpl" */

if ($_smarty_tpl->smarty->ext->_validateCompiled->decodeProperties($_smarty_tpl, array (
  'has_nocache_code' => false,
  'version' => '3.1.29',
  'unifunc' => 'content_58b10b07f3d5e4_09109584',
  'file_dependency' => 
  array (
    '5a9e4a4f02e015834878b5bf0b63c5efd9f0b68e' => 
    array (
      0 => '/home/danhgia/domains/joblinks.idn.vn/public_html/demo/application/views/templates/login.tpl',
      1 => 1487996702,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_58b10b07f3d5e4_09109584 ($_smarty_tpl) {
?>
<div class="container">
	<div class="row-fluid">
		<div class="login" id="login-form">
			<div class="form-header">
				<h2 class="form-title">Đăng nhập</h2>
			</div>
			<div class="form-body">
				<form action="<?php echo $_SERVER['REQUEST_URI'];?>
" method="post">
					<div class="form-control only-label">
						<span>Bạn cần đăng nhập để tiếp tục</span>
					</div>
					<div class="form-control">
						<input type="text" id="username" name="username" value="" placeholder="Tên đăng nhập" />
					</div>
					<div class="form-control">
						<input type="password" id="password" name="password" value="" placeholder="Mật khẩu" />
					</div>
					<div class="form-control">
						<input type=submit name="login" value="Đăng nhập"/>
					</div>
					<div class="form-control only-label forgot-password">
						<a href="javascript:void(0);">Quên mật khẩu?</a>
					</div>
				</form>
			</div>
		</div>
		<div class="login" id="forget-form" style="display:none">
			<div class="form-header">
				<h2 class="form-title">Quên mật khẩu</h2>
			</div>
			<div class="form-body">
				<form action="/user/forget" method="post">
					<div class="form-control only-label">
						<span>Hãy nhập email của bạn để được khởi tạo lại mật khẩu mới</span>
					</div>
					<div class="form-control">
						<input type="text" id="email" name="email" value="" placeholder="Email" />
					</div>
					<div class="form-control">
						<input type=submit name="login" value="Khởi tạo"/>
					</div>
					<div class="form-control">
						<span class="button login-back">Quay lại</span>
					</div>
				</form>
			</div>
		</div>
	</div>
	<?php echo '<script'; ?>
>
		esc(".forgot-password > a").click(function(){
			esc("#login-form").hide();
			esc("#forget-form").show();
		});
		esc(".button.login-back").click(function(){
			esc("#login-form").show();
			esc("#forget-form").hide();
		});
	<?php echo '</script'; ?>
>
</div><?php }
}
