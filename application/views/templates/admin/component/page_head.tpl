<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<title>Đánh giá năng lực</title>
	<meta name="viewport" content="width=device-width, initial-scale=1.0">	
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
	<link rel="stylesheet" href="{base_url()}css/esc_admin.css" type="text/css"/>
	<link rel="stylesheet" href="{base_url()}css/font-awesome.min.css" type="text/css"/>
	<link rel="stylesheet" href="{base_url()}css/circle.css" type="text/css"/>
	<link rel="stylesheet" href="{base_url()}css/jquery-ui.min.css" type="text/css"/>
	<script src="{base_url()}js/jquery.js"></script>
	<script src="{base_url()}js/jquery-ui.min.js"></script>
	<script src="{base_url()}js/esc.js"></script>
</head>
<body>
	<header class="header">
		<div class="container">
			<div class="row-fluid">
				<div class="logo">
					<a href="{base_url()}admin"><img src="{base_url()}images/admin/logo-admin.png" alt="logo fonterra"/></a>
				</div>
				<span class="mobile_menu">
					<i class="fa fa-bars" aria-hidden="true"></i>
					<script>
						esc(".mobile_menu").click(function(){
							var w_height = esc(window).height();
							var s_height = esc(".sidebar").outerHeight();
							var f_height = esc("footer.footer").outerHeight();
							var h_height = esc("header.header").outerHeight();
							esc(".body-wrapper").css("min-height",w_height-f_height-h_height);
							esc(".main-content > .wrapper").addClass("mobile");
							esc(".sidebar").slideToggle();
						});
					</script>
				</span>
				{if isset($session) && $session['code']}
				<div class="user-login">
					<div class="user-login-header">
						{if $session['name']}
							{$session['name']} [{$session['title']}]
						{else}
							{$session['code']}
						{/if}
						<img src="{base_url()}images/no-avatar.jpg"/>
					</div>
					<div class="user-login-body" style="display: none;">
						<ul>
							{if $session['title'] == 'HR' || $session['title'] == 'SC'}
							<li><a href="{base_url()}admin/user/view/{$session['id']}"><i class="fa fa-user" aria-hidden="true"></i> Thông tin cá nhân</a></li>
							{/if}
							<li><a href="{base_url()}admin/user/changepass"><i class="fa fa-lock" aria-hidden="true"></i> Đổi mật khẩu</a></li>
							<li><a href="{base_url()}admin/user/logout"><i class="fa fa-sign-out" aria-hidden="true"></i> Đăng xuất</a></li>
						</ul>
					</div>
					<script>
						esc(".user-login > .user-login-header").click(function(){
							esc(".user-login > .user-login-body").slideToggle();
						});
					</script>
				</div>
				{/if}
			</div>
		</div>
	</header>
	<div class="body">
		<div class="body-wrapper">
			{if isset($error) && $error}
				<div class="alert alert-{$error_type}">
					<div class="alert-message">{$error}</div>
					<script>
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
					</script>
				</div>
			{/if}
			<div class="row-fluid">
				<div class="sidebar long-sidebar">
					<div class="minimus">
						<span class="menu-title">Menu {$session['title']}</span>
						<label class="minimus-button"></label>
					</div>
					<ul class="menu-admin">
						<li class="menu-item{if isset($menu_active) && $menu_active=='dashboard'} menu-active{/if}">
							<a href="{base_url()}admin">
								<i class="fa fa-home" aria-hidden="true"></i>
								<span class="menu-title">Bảng điều khiển</span>
								<span class="arrow"></span>
							</a>
						</li>
						{if $session['title'] == 'HR' OR $session['title'] == 'SC' OR $session['title'] == 'HO'}
						<li class="menu-item{if isset($menu_active) && $menu_active=='quizzes_cate'} menu-active{/if}">
							<a href="{base_url()}admin/quizzes_cate">
								<i class="fa fa-folder-open" aria-hidden="true"></i>
								<span class="menu-title">Chủ đề</span>
								<span class="arrow"></span>
							</a>							
						</li>
						<li class="menu-item{if isset($menu_active) && $menu_active=='evaluations'} menu-active{/if}">
							<a href="{base_url()}admin/evaluations">
								<i class="fa fa-calendar" aria-hidden="true"></i>
								<span class="menu-title">Đợt đánh giá</span>
								<span class="arrow"></span>
							</a>
						</li>
						<li class="menu-item{if isset($menu_active) && $menu_active=='quizzes_exam'} menu-active{/if}">
							<a href="{base_url()}admin/quizzes_exam">
								<i class="fa fa-th-list" aria-hidden="true"></i>
								<span class="menu-title">Quản lý bộ đề</span>
								<span class="arrow"></span>
							</a>
						</li>
						<li class="menu-item menu-parent{if isset($menu_active) && $menu_active=='quizzes_bank'} menu-active{/if}">
							<a href="javascript:void(0);">
								<i class="fa fa-question-circle" aria-hidden="true"></i>
								<span class="menu-title">Quản lý câu hỏi</span>
								<span class="arrow{if isset($menu_active) && $menu_active=='quizzes_bank'} active{/if}"></span>
							</a>
							<ul class="menu-child"{if isset($menu_active) && $menu_active=='quizzes_bank'} style="display:block"{/if}>
								<li class="menu-item-child{if isset($submenu_active) && $submenu_active=='quizzes_bank'} menu-active{/if}">
									<a href="{base_url()}admin/quizzes_bank">
										<i class="fa fa-list-ol" aria-hidden="true"></i>
										<span>Danh sách câu hỏi</span>
									</a>
								</li>
								<li class="menu-item-child{if isset($submenu_active) && $submenu_active=='quizzes_bank_import'} menu-active{/if}">
									<a href="{base_url()}admin/quizzes_bank/importExcel">
										<i class="fa fa-download" aria-hidden="true"></i>
										<span>Import câu hỏi</span>
									</a>
								</li>
							</ul>
						</li>
						{/if}
						<li class="menu-item menu-parent{if isset($menu_active) && $menu_active=='attitude'} menu-active{/if}">
							<a href="javascript:void(0);">
								<i class="fa fa-comments" aria-hidden="true"></i>
								<span class="menu-title">Đánh giá thái độ</span>
								<span class="arrow{if isset($menu_active) && $menu_active=='attitude'} active{/if}"></span>
							</a>
							<ul class="menu-child"{if isset($menu_active) && $menu_active=='attitude'} style="display:block"{/if}>
								{if $session['title'] == 'HR' OR $session['title'] == 'SC' OR $session['title'] == 'HO'}
								<li class="menu-item-child{if isset($submenu_active) && $submenu_active=='attitude_criterias'} menu-active{/if}">
									<a href="{base_url()}admin/attitude_criterias">
										<i class="fa fa-bullseye" aria-hidden="true"></i>
										<span>Tiêu chí</span>
									</a>
								</li>
								{/if}
								{if $session['title'] == 'HR' OR $session['title'] == 'SC' OR $session['title'] == 'HO' OR $session['title'] == 'SS' OR $session['title'] == 'KAS' OR $session['title'] == 'KATL'}
								<li class="menu-item-child{if isset($submenu_active) && $submenu_active=='attitude'} menu-active{/if}">
									<a href="{base_url()}admin/attitude">
										<i class="fa fa-pencil-square-o" aria-hidden="true"></i>
										<span>Đánh giá</span>
									</a>
								</li>
								{/if}
								{if $session['title'] == 'HR' OR $session['title'] == 'SC' OR $session['title'] == 'HO' OR $session['title'] == 'MSM' OR $session['title'] == 'RSM' OR $session['title'] == 'KAM' OR $session['title'] == 'ADM' OR $session['title'] == 'MCM'}
								<li class="menu-item-child{if isset($submenu_active) && $submenu_active=='attitude_results'} menu-active{/if}">
									<a href="{base_url()}admin/attitude_results">
										<i class="fa fa-files-o" aria-hidden="true"></i>
										<span>Kết quả</span>
									</a>
								</li>
								{/if}
							</ul>
						</li>
						{if $session['title'] == 'HR' OR $session['title'] == 'SC' OR $session['title'] == 'HO' OR $session['title'] == 'ADM'}
						<li class="menu-item menu-parent{if isset($menu_active) && $menu_active=='user'} menu-active{/if}">
							<a href="javascript:void(0);">
								<i class="fa fa-users" aria-hidden="true"></i>
								<span class="menu-title">Quản lý  nhân viên</span>
								<span class="arrow{if isset($menu_active) && $menu_active=='user'} active{/if}"></span>
							</a>
							<ul class="menu-child"{if isset($menu_active) && $menu_active=='user'} style="display:block"{/if}>
								<li class="menu-item-child{if isset($submenu_active) && $submenu_active=='employer-list'} menu-active{/if}">
									<a href="{base_url()}admin/user">
										<i class="fa fa-list-ol" aria-hidden="true"></i>
										<span>Danh sách nhân viên</span>
									</a>
								</li>
								{if $session['title'] != 'ADM'}
								<li class="menu-item-child{if isset($submenu_active) && $submenu_active=='manager-list'} menu-active{/if}">
									<a href="{base_url()}admin/user/manager">
										<i class="fa fa-list-ol" aria-hidden="true"></i>
										<span>Danh sách quản lý</span>
									</a>
								</li>
								<li class="menu-item-child{if isset($submenu_active) && $submenu_active=='feedback-list'} menu-active{/if}">
									<a href="{base_url()}admin/user/feedback">
										<i class="fa fa-list" aria-hidden="true"></i>
										<span>Danh sách phản hồi</span>
									</a>
								</li>
								<li class="menu-item-child{if isset($submenu_active) && $submenu_active=='user-import'} menu-active{/if}">
									<a href="{base_url()}admin/user/import">
										<i class="fa fa-download" aria-hidden="true"></i>
										<span>Import nhân viên</span>
									</a>
								</li>
								{/if}
							</ul>
						</li>
						{/if}
						{if $session['title'] == 'HR' OR $session['title'] == 'SC' OR $session['title'] == 'HO'}
						<li class="menu-item menu-parent{if isset($menu_active) && $menu_active=='performances'} menu-active{/if}">
							<a href="javascript:void(0);">
								<i class="fa fa-file-text" aria-hidden="true"></i>
								<span class="menu-title">Sale performances</span>
								<span class="arrow{if isset($menu_active) && $menu_active=='performances'} active{/if}"></span>
							</a>
							<ul class="menu-child"{if isset($menu_active) && $menu_active=='performances'} style="display:block"{/if}>
								<li class="menu-item-child{if isset($submenu_active) && $submenu_active=='performances'} menu-active{/if}">
									<a href="{base_url()}admin/performances">
										<i class="fa fa-list-ol" aria-hidden="true"></i>
										<span>Sale performances</span>
									</a>
								</li>
								<li class="menu-item-child{if isset($submenu_active) && $submenu_active=='performances-import'} menu-active{/if}">
									<a href="{base_url()}admin/performances/import">
										<i class="fa fa-download" aria-hidden="true"></i>
										<span>Import sale performances</span>
									</a>
								</li>
							</ul>
						</li>
						{/if}
						{if $session['title'] == 'HR' OR $session['title'] == 'SC' OR $session['title'] == 'HO'}
						<li class="menu-item menu-parent{if isset($menu_active) && $menu_active=='email'} menu-active{/if}">
							<a href="javascript:void(0);">
								<i class="fa fa-envelope" aria-hidden="true"></i>
								<span class="menu-title">Quản lý email</span>
								<span class="arrow{if isset($menu_active) && $menu_active=='email'} active{/if}"></span>
							</a>
							<ul class="menu-child"{if isset($menu_active) && $menu_active=='email'} style="display:block"{/if}>
								<li class="menu-item-child{if isset($submenu_active) && $submenu_active=='email-list'} menu-active{/if}">
									<a href="{base_url()}admin/email">
										<i class="fa fa-list-ol" aria-hidden="true"></i>
										<span>Gửi email nhân viên</span>
									</a>
								</li>
							</ul>
						</li>
						{/if}
						{if $session['title'] == 'HR' OR $session['title'] == 'SC' OR $session['title'] == 'HO'}
						<li class="menu-item menu-parent{if isset($menu_active) && $menu_active=='report'} menu-active{/if}">
							<a href="javascript:void(0);">
								<i class="fa fa-file-text" aria-hidden="true"></i>
								<span class="menu-title">Báo cáo</span>
								<span class="arrow{if isset($menu_active) && $menu_active=='report'} active{/if}"></span>
							</a>
							<ul class="menu-child"{if isset($menu_active) && $menu_active=='report'} style="display:block"{/if}>
								<li class="menu-item-child{if isset($submenu_active) && $submenu_active=='report-list'} menu-active{/if}">
									<a href="{base_url()}admin/report">
										<i class="fa fa-list-ol" aria-hidden="true"></i>
										<span>Thống kê kết quả</span>
									</a>
								</li>
							</ul>
						</li>
						{/if}
						{if $session['title'] != 'ADM'}
						<li class="menu-item menu-parent{if isset($menu_active) && $menu_active=='help'} menu-active{/if}">
							<a href="{base_url()}admin/help">
								<i class="fa fa-info-circle" aria-hidden="true"></i>
								<span class="menu-title">Hướng dẫn</span>
							</a>
						</li>
						{/if}
						<li class="menu-item menu-parent{if isset($menu_active) && $menu_active=='passport'} menu-active{/if}">
							<a href="javascript:void(0);">
								<i class="fa fa-file-text" aria-hidden="true"></i>
								<span class="menu-title">H&S Passport</span>
								<span class="arrow{if isset($menu_active) && $menu_active=='passport'} active{/if}"></span>
							</a>
							<ul class="menu-child"{if isset($menu_active) && $menu_active=='passport'} style="display:block"{/if}>
								{if $session['title'] == 'HR' OR $session['title'] == 'HO'}
								<li class="menu-item-child{if isset($submenu_active) && $submenu_active=='passport_quizz'} menu-active{/if}">
									<a href="{base_url()}admin/passport_quizz">
										<i class="fa fa-list-ol" aria-hidden="true"></i>
										<span>Hệ thống câu hỏi</span>
									</a>
								</li>
								{/if}
								<li class="menu-item-child{if isset($submenu_active) && $submenu_active=='passport_result'} menu-active{/if}">
									<a href="{base_url()}admin/passport_result">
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
	