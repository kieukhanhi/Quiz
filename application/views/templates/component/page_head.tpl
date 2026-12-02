<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<title>{$title}</title>
	<meta name="viewport" content="width=device-width, initial-scale=1.0">	
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
	<link rel="stylesheet" href="{base_url()}css/esc.css" type="text/css"/>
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
				<div class="logo{if !isset($session)} pull-left{/if}">
					<h1><a href="{base_url()}"><img src="{base_url()}images/fonterra-logo.png" alt="Logo Fonterra" /></a></h1>
				</div>
				<div class="header-right">
					{if isset($session) && $session['code'] && !$non_quizz}
					<div class="start_quizzes">
						<a href="{base_url()}quizzes">Bắt đầu trắc nghiệm</a>
					</div>
					{/if}
					<div class="feedback{if !isset($session)} pull-right{/if}">
<!--						<div class="feedback-button">
							<span>Phản hồi</span>
						</div>-->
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
										<input type="hidden" id="page" name="page" value="{$smarty.server.REQUEST_URI}" placeholder="Email" />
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
						<script>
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
						</script>
					</div>
					{if isset($session) && $session['code']}
					<div class="user-login">
						<div class="user-login-header">
							{if $session['name']}
								{$session['name']}
							{else}
								{$session['code']}
							{/if}
							<img src="{base_url()}images/no-avatar.jpg"/>
						</div>
						<div class="user-login-body" style="display: none;">
							<ul>
								<li><a href="{base_url()}user/profile"><i class="fa fa-user" aria-hidden="true"></i> Thông tin cá nhân</a></li>
								<li><a href="{base_url()}user/changepass"><i class="fa fa-lock" aria-hidden="true"></i> Đổi mật khẩu</a></li>
								<li><a href="{base_url()}user/logout"><i class="fa fa-sign-out" aria-hidden="true"></i> Đăng xuất</a></li>
							</ul>
						</div>
						<script>
							esc(".user-login > .user-login-header").click(function(){
								esc(".user-login > .user-login-body").slideToggle();
							});
						</script>
					{/if}
				</div>
			</div>
		</div>
	</header>
	<div class="body">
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
			</script>
		</div>
	{/if}