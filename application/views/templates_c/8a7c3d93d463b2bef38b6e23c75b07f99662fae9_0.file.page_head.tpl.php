<?php
/* Smarty version 3.1.29, created on 2017-02-27 08:54:28
  from "/home/danhgia/domains/joblinks.idn.vn/public_html/demo/application/views/templates/component/page_head.tpl" */

if ($_smarty_tpl->smarty->ext->_validateCompiled->decodeProperties($_smarty_tpl, array (
  'has_nocache_code' => false,
  'version' => '3.1.29',
  'unifunc' => 'content_58b386d4e3d1e3_03916636',
  'file_dependency' => 
  array (
    '8a7c3d93d463b2bef38b6e23c75b07f99662fae9' => 
    array (
      0 => '/home/danhgia/domains/joblinks.idn.vn/public_html/demo/application/views/templates/component/page_head.tpl',
      1 => 1488160466,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_58b386d4e3d1e3_03916636 ($_smarty_tpl) {
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<title><?php echo $_smarty_tpl->tpl_vars['title']->value;?>
</title>
	<meta name="viewport" content="width=device-width, initial-scale=1.0">	
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
	<link rel="stylesheet" href="<?php echo base_url();?>
css/esc.css" type="text/css"/>
	<link rel="stylesheet" href="<?php echo base_url();?>
css/font-awesome.min.css" type="text/css"/>
	<link rel="stylesheet" href="<?php echo base_url();?>
css/circle.css" type="text/css"/>
	<link rel="stylesheet" href="<?php echo base_url();?>
css/jquery-ui.min.css" type="text/css"/>
	<?php echo '<script'; ?>
 src="<?php echo base_url();?>
js/jquery.js"><?php echo '</script'; ?>
>
	<?php echo '<script'; ?>
 src="<?php echo base_url();?>
js/jquery-ui.min.js"><?php echo '</script'; ?>
>
	<?php echo '<script'; ?>
 src="<?php echo base_url();?>
js/esc.js"><?php echo '</script'; ?>
>
</head>
<body>
	<header class="header">
		<div class="container">
			<div class="row-fluid">
				<div class="logo<?php if (!isset($_smarty_tpl->tpl_vars['session']->value)) {?> pull-left<?php }?>">
					<h1><a href="<?php echo base_url();?>
"><img src="<?php echo base_url();?>
images/fonterra-logo.png" alt="Logo Fonterra" /></a></h1>
				</div>
				<div class="header-right">
					<?php if (isset($_smarty_tpl->tpl_vars['session']->value) && $_smarty_tpl->tpl_vars['session']->value['code'] && !$_smarty_tpl->tpl_vars['non_quizz']->value) {?>
					<div class="start_quizzes">
						<a href="<?php echo base_url();?>
quizzes">Bắt đầu trắc nghiệm</a>
					</div>
					<?php }?>
					<div class="feedback<?php if (!isset($_smarty_tpl->tpl_vars['session']->value)) {?> pull-right<?php }?>">
						<div class="feedback-button">
							<span>Phản hồi</span>
						</div>
						<div class="feedback-popup">
							<div class="feedback-popup-content">
								<div class="form-header">
									<h2 class="form-title">Phản hồi</h2>
								</div>
								<div class="form-body">
									<form action="/user/feedback" method="post">
										<div class="form-control">
											<input type="text" id="fullname" name="fullname" value="" placeholder="Họ và tên" />
										</div>
										<div class="form-control">
											<input type="text" id="code" name="code" value="" placeholder="Tên đăng nhập" />
										</div>
										<div class="form-control">
											<input type="text" id="phone" name="phone" value="" placeholder="Số điện thoại" />
										</div>
										<div class="form-control">
											<input type="text" id="email" name="email" value="" placeholder="Email" />
										</div>
										<div class="form-control">
											<textarea id="note" rows="3" name="note"  placeholder="Nội dung phản hồi"></textarea>
										</div>
										<input type="hidden" id="page" name="page" value="<?php echo $_SERVER['REQUEST_URI'];?>
" placeholder="Email" />
										<div class="form-control">
											<button type="submit" class="button" name="send">Gửi phản hồi</button>
										</div>
										<div class="form-control">
											<span class="button cancel">Hủy</span>
										</div>
									</form>
								</div>
							</div>
							<div class="feedback-popup-background" style="display: none"></div>
						</div>
						<?php echo '<script'; ?>
>
							esc(".feedback-button > span").click(function(){
								var popup = esc(".feedback > .feedback-popup .feedback-popup-content");
								var bgpopup = esc(".feedback > .feedback-popup .feedback-popup-background");
								popup.show();
								var height = esc(window).height();
								var width = esc(window).width();
								var p_height = esc(popup).outerHeight();
								var p_width = esc(popup).outerWidth();
								popup.hide();
								if(height>p_height){
									esc(popup).css("top",(height-p_height)/2)
								}
								if(width>p_width){
									esc(popup).css("left",(width-p_width)/2)
								}
								bgpopup.show();
								popup.slideToggle();
							});
							esc(".feedback > .feedback-popup .button.cancel").click(function(){
								var popup = esc(".feedback > .feedback-popup .feedback-popup-content");
								var bgpopup = esc(".feedback > .feedback-popup .feedback-popup-background");
								bgpopup.hide();
								popup.hide();
							});
						<?php echo '</script'; ?>
>
					</div>
					<?php if (isset($_smarty_tpl->tpl_vars['session']->value) && $_smarty_tpl->tpl_vars['session']->value['code']) {?>
					<div class="user-login">
						<div class="user-login-header">
							<?php if ($_smarty_tpl->tpl_vars['session']->value['name']) {?>
								<?php echo $_smarty_tpl->tpl_vars['session']->value['name'];?>

							<?php } else { ?>
								<?php echo $_smarty_tpl->tpl_vars['session']->value['code'];?>

							<?php }?>
							<img src="<?php echo base_url();?>
images/no-avatar.jpg"/>
						</div>
						<div class="user-login-body" style="display: none;">
							<ul>
								<li><a href="<?php echo base_url();?>
user/profile"><i class="fa fa-user" aria-hidden="true"></i> Thông tin cá nhân</a></li>
								<li><a href="<?php echo base_url();?>
user/changepass"><i class="fa fa-lock" aria-hidden="true"></i> Đổi mật khẩu</a></li>
								<li><a href="<?php echo base_url();?>
user/logout"><i class="fa fa-sign-out" aria-hidden="true"></i> Đăng xuất</a></li>
							</ul>
						</div>
						<?php echo '<script'; ?>
>
							esc(".user-login > .user-login-header").click(function(){
								esc(".user-login > .user-login-body").slideToggle();
							});
						<?php echo '</script'; ?>
>
					<?php }?>
				</div>
			</div>
		</div>
	</header>
	<div class="body">
	<?php if (isset($_smarty_tpl->tpl_vars['error']->value) && $_smarty_tpl->tpl_vars['error']->value) {?>
		<div class="alert alert-<?php echo $_smarty_tpl->tpl_vars['error_type']->value;?>
">
			<div class="alert-message"><?php echo $_smarty_tpl->tpl_vars['error']->value;?>
</div>
			<?php echo '<script'; ?>
>
				esc(document).ready(function(){
					var width = esc(".alert").outerWidth();
					esc(".alert").css("margin-right",- width - 10);
					setTimeout(function(){ 
						esc(".alert").css("margin-right",0);
						esc(".alert").css("opacity",1);
						esc(".alert").css("visibility","visible");
						setTimeout(function(){
							esc(".alert").css("margin-right",- width - 10);
							esc(".alert").css("opacity",0);
							esc(".alert").css("visibility","hidden");
						}, 3000);
					}, 500);
				});
				esc(".alert").click(function (){
					var width = esc(".alert").outerWidth();
					esc(this).css("margin-right",- width - 10);
					esc(this).css("margin-right",- width - 10);
					esc(this).css("opacity",0);
					esc(this).css("visibility","hidden");
				});
			<?php echo '</script'; ?>
>
		</div>
	<?php }
}
}
