<?php
/* Smarty version 3.1.29, created on 2020-08-11 14:26:54
  from "/home/danhgia/domains/joblinks.idn.vn/public_html/application/views/templates/admin/component/page_head.tpl" */

if ($_smarty_tpl->smarty->ext->_validateCompiled->decodeProperties($_smarty_tpl, array (
  'has_nocache_code' => false,
  'version' => '3.1.29',
  'unifunc' => 'content_5f32483e03f770_21618515',
  'file_dependency' => 
  array (
    'ac37ab2cbb703f50f42d8c2996d5fb372fb1eb06' => 
    array (
      0 => '/home/danhgia/domains/joblinks.idn.vn/public_html/application/views/templates/admin/component/page_head.tpl',
      1 => 1597130784,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_5f32483e03f770_21618515 ($_smarty_tpl) {
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<title>Đánh giá năng lực</title>
	<meta name="viewport" content="width=device-width, initial-scale=1.0">	
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
	<link rel="stylesheet" href="<?php echo base_url();?>
css/esc_admin.css" type="text/css"/>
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
				<div class="logo">
					<a href="<?php echo base_url();?>
admin"><img src="<?php echo base_url();?>
images/admin/logo-admin.png" alt="logo fonterra"/></a>
				</div>
				<span class="mobile_menu">
					<i class="fa fa-bars" aria-hidden="true"></i>
					<?php echo '<script'; ?>
>
						esc(".mobile_menu").click(function(){
							var w_height = esc(window).height();
							var s_height = esc(".sidebar").outerHeight();
							var f_height = esc("footer.footer").outerHeight();
							var h_height = esc("header.header").outerHeight();
							esc(".body-wrapper").css("min-height",w_height-f_height-h_height);
							esc(".main-content > .wrapper").addClass("mobile");
							esc(".sidebar").slideToggle();
						});
					<?php echo '</script'; ?>
>
				</span>
				<?php if (isset($_smarty_tpl->tpl_vars['session']->value) && $_smarty_tpl->tpl_vars['session']->value['code']) {?>
				<div class="user-login">
					<div class="user-login-header">
						<?php if ($_smarty_tpl->tpl_vars['session']->value['name']) {?>
							<?php echo $_smarty_tpl->tpl_vars['session']->value['name'];?>
 [<?php echo $_smarty_tpl->tpl_vars['session']->value['title'];?>
]
						<?php } else { ?>
							<?php echo $_smarty_tpl->tpl_vars['session']->value['code'];?>

						<?php }?>
						<img src="<?php echo base_url();?>
images/no-avatar.jpg"/>
					</div>
					<div class="user-login-body" style="display: none;">
						<ul>
							<?php if ($_smarty_tpl->tpl_vars['session']->value['title'] == 'HR' || $_smarty_tpl->tpl_vars['session']->value['title'] == 'SC') {?>
							<li><a href="<?php echo base_url();?>
admin/user/view/<?php echo $_smarty_tpl->tpl_vars['session']->value['id'];?>
"><i class="fa fa-user" aria-hidden="true"></i> Thông tin cá nhân</a></li>
							<?php }?>
							<li><a href="<?php echo base_url();?>
admin/user/changepass"><i class="fa fa-lock" aria-hidden="true"></i> Đổi mật khẩu</a></li>
							<li><a href="<?php echo base_url();?>
admin/user/logout"><i class="fa fa-sign-out" aria-hidden="true"></i> Đăng xuất</a></li>
						</ul>
					</div>
					<?php echo '<script'; ?>
>
						esc(".user-login > .user-login-header").click(function(){
							esc(".user-login > .user-login-body").slideToggle();
						});
					<?php echo '</script'; ?>
>
				</div>
				<?php }?>
			</div>
		</div>
	</header>
	<div class="body">
		<div class="body-wrapper">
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
								}, 5000);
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
			<?php }?>
			<div class="row-fluid">
				<div class="sidebar long-sidebar">
					<div class="minimus">
						<span class="menu-title">Menu <?php echo $_smarty_tpl->tpl_vars['session']->value['title'];?>
</span>
						<label class="minimus-button"></label>
					</div>
					<ul class="menu-admin">
						<li class="menu-item<?php if (isset($_smarty_tpl->tpl_vars['menu_active']->value) && $_smarty_tpl->tpl_vars['menu_active']->value == 'dashboard') {?> menu-active<?php }?>">
							<a href="<?php echo base_url();?>
admin">
								<i class="fa fa-home" aria-hidden="true"></i>
								<span class="menu-title">Bảng điều khiển</span>
								<span class="arrow"></span>
							</a>
						</li>
						<?php if ($_smarty_tpl->tpl_vars['session']->value['title'] == 'HR' || $_smarty_tpl->tpl_vars['session']->value['title'] == 'SC' || $_smarty_tpl->tpl_vars['session']->value['title'] == 'HO') {?>
						<li class="menu-item<?php if (isset($_smarty_tpl->tpl_vars['menu_active']->value) && $_smarty_tpl->tpl_vars['menu_active']->value == 'quizzes_cate') {?> menu-active<?php }?>">
							<a href="<?php echo base_url();?>
admin/quizzes_cate">
								<i class="fa fa-folder-open" aria-hidden="true"></i>
								<span class="menu-title">Chủ đề</span>
								<span class="arrow"></span>
							</a>							
						</li>
						<li class="menu-item<?php if (isset($_smarty_tpl->tpl_vars['menu_active']->value) && $_smarty_tpl->tpl_vars['menu_active']->value == 'evaluations') {?> menu-active<?php }?>">
							<a href="<?php echo base_url();?>
admin/evaluations">
								<i class="fa fa-calendar" aria-hidden="true"></i>
								<span class="menu-title">Đợt đánh giá</span>
								<span class="arrow"></span>
							</a>
						</li>
						<li class="menu-item<?php if (isset($_smarty_tpl->tpl_vars['menu_active']->value) && $_smarty_tpl->tpl_vars['menu_active']->value == 'quizzes_exam') {?> menu-active<?php }?>">
							<a href="<?php echo base_url();?>
admin/quizzes_exam">
								<i class="fa fa-th-list" aria-hidden="true"></i>
								<span class="menu-title">Quản lý bộ đề</span>
								<span class="arrow"></span>
							</a>
						</li>
						<li class="menu-item menu-parent<?php if (isset($_smarty_tpl->tpl_vars['menu_active']->value) && $_smarty_tpl->tpl_vars['menu_active']->value == 'quizzes_bank') {?> menu-active<?php }?>">
							<a href="javascript:void(0);">
								<i class="fa fa-question-circle" aria-hidden="true"></i>
								<span class="menu-title">Quản lý câu hỏi</span>
								<span class="arrow<?php if (isset($_smarty_tpl->tpl_vars['menu_active']->value) && $_smarty_tpl->tpl_vars['menu_active']->value == 'quizzes_bank') {?> active<?php }?>"></span>
							</a>
							<ul class="menu-child"<?php if (isset($_smarty_tpl->tpl_vars['menu_active']->value) && $_smarty_tpl->tpl_vars['menu_active']->value == 'quizzes_bank') {?> style="display:block"<?php }?>>
								<li class="menu-item-child<?php if (isset($_smarty_tpl->tpl_vars['submenu_active']->value) && $_smarty_tpl->tpl_vars['submenu_active']->value == 'quizzes_bank') {?> menu-active<?php }?>">
									<a href="<?php echo base_url();?>
admin/quizzes_bank">
										<i class="fa fa-list-ol" aria-hidden="true"></i>
										<span>Danh sách câu hỏi</span>
									</a>
								</li>
								<li class="menu-item-child<?php if (isset($_smarty_tpl->tpl_vars['submenu_active']->value) && $_smarty_tpl->tpl_vars['submenu_active']->value == 'quizzes_bank_import') {?> menu-active<?php }?>">
									<a href="<?php echo base_url();?>
admin/quizzes_bank/importExcel">
										<i class="fa fa-download" aria-hidden="true"></i>
										<span>Import câu hỏi</span>
									</a>
								</li>
							</ul>
						</li>
						<?php }?>
						<li class="menu-item menu-parent<?php if (isset($_smarty_tpl->tpl_vars['menu_active']->value) && $_smarty_tpl->tpl_vars['menu_active']->value == 'attitude') {?> menu-active<?php }?>">
							<a href="javascript:void(0);">
								<i class="fa fa-comments" aria-hidden="true"></i>
								<span class="menu-title">Đánh giá thái độ</span>
								<span class="arrow<?php if (isset($_smarty_tpl->tpl_vars['menu_active']->value) && $_smarty_tpl->tpl_vars['menu_active']->value == 'attitude') {?> active<?php }?>"></span>
							</a>
							<ul class="menu-child"<?php if (isset($_smarty_tpl->tpl_vars['menu_active']->value) && $_smarty_tpl->tpl_vars['menu_active']->value == 'attitude') {?> style="display:block"<?php }?>>
								<?php if ($_smarty_tpl->tpl_vars['session']->value['title'] == 'HR' || $_smarty_tpl->tpl_vars['session']->value['title'] == 'SC' || $_smarty_tpl->tpl_vars['session']->value['title'] == 'HO') {?>
								<li class="menu-item-child<?php if (isset($_smarty_tpl->tpl_vars['submenu_active']->value) && $_smarty_tpl->tpl_vars['submenu_active']->value == 'attitude_criterias') {?> menu-active<?php }?>">
									<a href="<?php echo base_url();?>
admin/attitude_criterias">
										<i class="fa fa-bullseye" aria-hidden="true"></i>
										<span>Tiêu chí</span>
									</a>
								</li>
								<?php }?>
								<?php if ($_smarty_tpl->tpl_vars['session']->value['title'] == 'HR' || $_smarty_tpl->tpl_vars['session']->value['title'] == 'SC' || $_smarty_tpl->tpl_vars['session']->value['title'] == 'HO' || $_smarty_tpl->tpl_vars['session']->value['title'] == 'SS' || $_smarty_tpl->tpl_vars['session']->value['title'] == 'KAS' || $_smarty_tpl->tpl_vars['session']->value['title'] == 'KATL') {?>
								<li class="menu-item-child<?php if (isset($_smarty_tpl->tpl_vars['submenu_active']->value) && $_smarty_tpl->tpl_vars['submenu_active']->value == 'attitude') {?> menu-active<?php }?>">
									<a href="<?php echo base_url();?>
admin/attitude">
										<i class="fa fa-pencil-square-o" aria-hidden="true"></i>
										<span>Đánh giá</span>
									</a>
								</li>
								<?php }?>
								<?php if ($_smarty_tpl->tpl_vars['session']->value['title'] == 'HR' || $_smarty_tpl->tpl_vars['session']->value['title'] == 'SC' || $_smarty_tpl->tpl_vars['session']->value['title'] == 'HO' || $_smarty_tpl->tpl_vars['session']->value['title'] == 'MSM' || $_smarty_tpl->tpl_vars['session']->value['title'] == 'RSM' || $_smarty_tpl->tpl_vars['session']->value['title'] == 'KAM' || $_smarty_tpl->tpl_vars['session']->value['title'] == 'ADM' || $_smarty_tpl->tpl_vars['session']->value['title'] == 'MCM') {?>
								<li class="menu-item-child<?php if (isset($_smarty_tpl->tpl_vars['submenu_active']->value) && $_smarty_tpl->tpl_vars['submenu_active']->value == 'attitude_results') {?> menu-active<?php }?>">
									<a href="<?php echo base_url();?>
admin/attitude_results">
										<i class="fa fa-files-o" aria-hidden="true"></i>
										<span>Kết quả</span>
									</a>
								</li>
								<?php }?>
							</ul>
						</li>
						<?php if ($_smarty_tpl->tpl_vars['session']->value['title'] == 'HR' || $_smarty_tpl->tpl_vars['session']->value['title'] == 'SC' || $_smarty_tpl->tpl_vars['session']->value['title'] == 'HO' || $_smarty_tpl->tpl_vars['session']->value['title'] == 'ADM') {?>
						<li class="menu-item menu-parent<?php if (isset($_smarty_tpl->tpl_vars['menu_active']->value) && $_smarty_tpl->tpl_vars['menu_active']->value == 'user') {?> menu-active<?php }?>">
							<a href="javascript:void(0);">
								<i class="fa fa-users" aria-hidden="true"></i>
								<span class="menu-title">Quản lý  nhân viên</span>
								<span class="arrow<?php if (isset($_smarty_tpl->tpl_vars['menu_active']->value) && $_smarty_tpl->tpl_vars['menu_active']->value == 'user') {?> active<?php }?>"></span>
							</a>
							<ul class="menu-child"<?php if (isset($_smarty_tpl->tpl_vars['menu_active']->value) && $_smarty_tpl->tpl_vars['menu_active']->value == 'user') {?> style="display:block"<?php }?>>
								<li class="menu-item-child<?php if (isset($_smarty_tpl->tpl_vars['submenu_active']->value) && $_smarty_tpl->tpl_vars['submenu_active']->value == 'employer-list') {?> menu-active<?php }?>">
									<a href="<?php echo base_url();?>
admin/user">
										<i class="fa fa-list-ol" aria-hidden="true"></i>
										<span>Danh sách nhân viên</span>
									</a>
								</li>
								<?php if ($_smarty_tpl->tpl_vars['session']->value['title'] != 'ADM') {?>
								<li class="menu-item-child<?php if (isset($_smarty_tpl->tpl_vars['submenu_active']->value) && $_smarty_tpl->tpl_vars['submenu_active']->value == 'manager-list') {?> menu-active<?php }?>">
									<a href="<?php echo base_url();?>
admin/user/manager">
										<i class="fa fa-list-ol" aria-hidden="true"></i>
										<span>Danh sách quản lý</span>
									</a>
								</li>
								<li class="menu-item-child<?php if (isset($_smarty_tpl->tpl_vars['submenu_active']->value) && $_smarty_tpl->tpl_vars['submenu_active']->value == 'feedback-list') {?> menu-active<?php }?>">
									<a href="<?php echo base_url();?>
admin/user/feedback">
										<i class="fa fa-list" aria-hidden="true"></i>
										<span>Danh sách phản hồi</span>
									</a>
								</li>
								<li class="menu-item-child<?php if (isset($_smarty_tpl->tpl_vars['submenu_active']->value) && $_smarty_tpl->tpl_vars['submenu_active']->value == 'user-import') {?> menu-active<?php }?>">
									<a href="<?php echo base_url();?>
admin/user/import">
										<i class="fa fa-download" aria-hidden="true"></i>
										<span>Import nhân viên</span>
									</a>
								</li>
								<?php }?>
							</ul>
						</li>
						<?php }?>
						<?php if ($_smarty_tpl->tpl_vars['session']->value['title'] == 'HR' || $_smarty_tpl->tpl_vars['session']->value['title'] == 'SC' || $_smarty_tpl->tpl_vars['session']->value['title'] == 'HO') {?>
						<li class="menu-item menu-parent<?php if (isset($_smarty_tpl->tpl_vars['menu_active']->value) && $_smarty_tpl->tpl_vars['menu_active']->value == 'performances') {?> menu-active<?php }?>">
							<a href="javascript:void(0);">
								<i class="fa fa-file-text" aria-hidden="true"></i>
								<span class="menu-title">Sale performances</span>
								<span class="arrow<?php if (isset($_smarty_tpl->tpl_vars['menu_active']->value) && $_smarty_tpl->tpl_vars['menu_active']->value == 'performances') {?> active<?php }?>"></span>
							</a>
							<ul class="menu-child"<?php if (isset($_smarty_tpl->tpl_vars['menu_active']->value) && $_smarty_tpl->tpl_vars['menu_active']->value == 'performances') {?> style="display:block"<?php }?>>
								<li class="menu-item-child<?php if (isset($_smarty_tpl->tpl_vars['submenu_active']->value) && $_smarty_tpl->tpl_vars['submenu_active']->value == 'performances') {?> menu-active<?php }?>">
									<a href="<?php echo base_url();?>
admin/performances">
										<i class="fa fa-list-ol" aria-hidden="true"></i>
										<span>Sale performances</span>
									</a>
								</li>
								<li class="menu-item-child<?php if (isset($_smarty_tpl->tpl_vars['submenu_active']->value) && $_smarty_tpl->tpl_vars['submenu_active']->value == 'performances-import') {?> menu-active<?php }?>">
									<a href="<?php echo base_url();?>
admin/performances/import">
										<i class="fa fa-download" aria-hidden="true"></i>
										<span>Import sale performances</span>
									</a>
								</li>
							</ul>
						</li>
						<?php }?>
						<?php if ($_smarty_tpl->tpl_vars['session']->value['title'] == 'HR' || $_smarty_tpl->tpl_vars['session']->value['title'] == 'SC' || $_smarty_tpl->tpl_vars['session']->value['title'] == 'HO') {?>
						<li class="menu-item menu-parent<?php if (isset($_smarty_tpl->tpl_vars['menu_active']->value) && $_smarty_tpl->tpl_vars['menu_active']->value == 'email') {?> menu-active<?php }?>">
							<a href="javascript:void(0);">
								<i class="fa fa-envelope" aria-hidden="true"></i>
								<span class="menu-title">Quản lý email</span>
								<span class="arrow<?php if (isset($_smarty_tpl->tpl_vars['menu_active']->value) && $_smarty_tpl->tpl_vars['menu_active']->value == 'email') {?> active<?php }?>"></span>
							</a>
							<ul class="menu-child"<?php if (isset($_smarty_tpl->tpl_vars['menu_active']->value) && $_smarty_tpl->tpl_vars['menu_active']->value == 'email') {?> style="display:block"<?php }?>>
								<li class="menu-item-child<?php if (isset($_smarty_tpl->tpl_vars['submenu_active']->value) && $_smarty_tpl->tpl_vars['submenu_active']->value == 'email-list') {?> menu-active<?php }?>">
									<a href="<?php echo base_url();?>
admin/email">
										<i class="fa fa-list-ol" aria-hidden="true"></i>
										<span>Gửi email nhân viên</span>
									</a>
								</li>
							</ul>
						</li>
						<?php }?>
						<?php if ($_smarty_tpl->tpl_vars['session']->value['title'] == 'HR' || $_smarty_tpl->tpl_vars['session']->value['title'] == 'SC' || $_smarty_tpl->tpl_vars['session']->value['title'] == 'HO') {?>
						<li class="menu-item menu-parent<?php if (isset($_smarty_tpl->tpl_vars['menu_active']->value) && $_smarty_tpl->tpl_vars['menu_active']->value == 'report') {?> menu-active<?php }?>">
							<a href="javascript:void(0);">
								<i class="fa fa-file-text" aria-hidden="true"></i>
								<span class="menu-title">Báo cáo</span>
								<span class="arrow<?php if (isset($_smarty_tpl->tpl_vars['menu_active']->value) && $_smarty_tpl->tpl_vars['menu_active']->value == 'report') {?> active<?php }?>"></span>
							</a>
							<ul class="menu-child"<?php if (isset($_smarty_tpl->tpl_vars['menu_active']->value) && $_smarty_tpl->tpl_vars['menu_active']->value == 'report') {?> style="display:block"<?php }?>>
								<li class="menu-item-child<?php if (isset($_smarty_tpl->tpl_vars['submenu_active']->value) && $_smarty_tpl->tpl_vars['submenu_active']->value == 'report-list') {?> menu-active<?php }?>">
									<a href="<?php echo base_url();?>
admin/report">
										<i class="fa fa-list-ol" aria-hidden="true"></i>
										<span>Thống kê kết quả</span>
									</a>
								</li>
							</ul>
						</li>
						<?php }?>
						<?php if ($_smarty_tpl->tpl_vars['session']->value['title'] != 'ADM') {?>
						<li class="menu-item menu-parent<?php if (isset($_smarty_tpl->tpl_vars['menu_active']->value) && $_smarty_tpl->tpl_vars['menu_active']->value == 'help') {?> menu-active<?php }?>">
							<a href="<?php echo base_url();?>
admin/help">
								<i class="fa fa-info-circle" aria-hidden="true"></i>
								<span class="menu-title">Hướng dẫn</span>
							</a>
						</li>
						<?php }?>
						<li class="menu-item menu-parent<?php if (isset($_smarty_tpl->tpl_vars['menu_active']->value) && $_smarty_tpl->tpl_vars['menu_active']->value == 'passport') {?> menu-active<?php }?>">
							<a href="javascript:void(0);">
								<i class="fa fa-file-text" aria-hidden="true"></i>
								<span class="menu-title">H&S Passport</span>
								<span class="arrow<?php if (isset($_smarty_tpl->tpl_vars['menu_active']->value) && $_smarty_tpl->tpl_vars['menu_active']->value == 'passport') {?> active<?php }?>"></span>
							</a>
							<ul class="menu-child"<?php if (isset($_smarty_tpl->tpl_vars['menu_active']->value) && $_smarty_tpl->tpl_vars['menu_active']->value == 'passport') {?> style="display:block"<?php }?>>
								<?php if ($_smarty_tpl->tpl_vars['session']->value['title'] == 'HR' || $_smarty_tpl->tpl_vars['session']->value['title'] == 'HO') {?>
								<li class="menu-item-child<?php if (isset($_smarty_tpl->tpl_vars['submenu_active']->value) && $_smarty_tpl->tpl_vars['submenu_active']->value == 'passport_quizz') {?> menu-active<?php }?>">
									<a href="<?php echo base_url();?>
admin/passport_quizz">
										<i class="fa fa-list-ol" aria-hidden="true"></i>
										<span>Hệ thống câu hỏi</span>
									</a>
								</li>
								<?php }?>
								<li class="menu-item-child<?php if (isset($_smarty_tpl->tpl_vars['submenu_active']->value) && $_smarty_tpl->tpl_vars['submenu_active']->value == 'passport_result') {?> menu-active<?php }?>">
									<a href="<?php echo base_url();?>
admin/passport_result">
										<i class="fa fa-list-ol" aria-hidden="true"></i>
										<span>Kết quả</span>
									</a>
								</li>
							</ul>
						</li>
					</ul>
				</div>
				<div class="main-content">
					<div class="wrapper">
	<?php }
}
