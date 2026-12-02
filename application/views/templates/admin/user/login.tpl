<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<title>Đánh giá năng lực</title>
	<meta name="viewport" content="width=device-width, initial-scale=1.0">	
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
	<link rel="stylesheet" href="{base_url()}css/esc_admin.css" type="text/css"/>
	<link rel="stylesheet" href="{base_url()}css/font-awesome.min.css" type="text/css"/>
	<link rel="stylesheet" href="{base_url()}css/circle.css" type="text/css"/>
	<script src="{base_url()}js/jquery.js"></script>
	<script src="{base_url()}js/jquery-ui.min.js"></script>
	<script src="{base_url()}js/esc.js"></script>
	<script src="{base_url()}js/jquery.backstretch.min.js" type="text/javascript"></script>
</head>
<body>
	<!-- BEGIN LOGIN -->
	<div class="login-page">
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
		<div class="login-wrapper">
			<div class="login-logo">
				<h1><img src="{base_url()}/images/fonterra-logo.png" alt="Logo Fonterra"/></h1>
			</div>
			<div class="login-content">
				<form class="login-form" action="{$smarty.server.REQUEST_URI}" method="post">
					<h2 class="login-header">Đăng nhập</h2>
					<div class="login-body">
						<div class="group-control">
							<div class="login-input">
								<i class="fa fa-user"></i>
								<input type="text"  placeholder="Tên đăng nhập" name="username"/>
							</div>
						</div>
						<div class="group-control">
							<div class="login-input">
								<i class="fa fa-lock"></i>
								<input type="password"  placeholder="Mật khẩu" name="password"/>
							</div>
						</div>
						<div class="group-control">
							<div class="row-fluid">
								<button type="submit" class="button pull-right">Đăng nhập <i class="fa fa-sign-in"></i></button>
							</div>
						</div>
						<div class="group-control">
							<div class="forgot-password"><span>Quên mật khẩu?</span></div>
						</div>
					</div>
				</form>
				<form class="forget-form" style="display:none" action="{base_url()}admin/user/forget" method="post">
					<h2 class="login-header">Quên mật khẩu</h2>
					<div class="login-body">
						<div class="group-control">
							<label for="email">Hãy nhập email của bạn để được khởi tạo lại mật khẩu mới</label>
							<div class="login-input">
								<i class="fa fa-envelope"></i>
								<input type="text"  placeholder="Email" name="email"/>
							</div>
						</div>
						<div class="group-control">
							<span class="button login-back">Quay lại <i class="fa fa-arrow-circle-o-left" aria-hidden="true"></i></span>
							<button type="submit" class="button pull-right">Khởi tạo <i class="fa fa-arrow-circle-o-right" aria-hidden="true"></i></button>
						</div>
					</div>
				</form>
			</div>
		</div>
	</div>
	<script>
		esc(".forgot-password > span").click(function(){
			esc(".login-form").hide();
			esc(".forget-form").show();
		});
		esc(".button.login-back").click(function(){
			esc(".login-form").show();
			esc(".forget-form").hide();
		});
	</script>
	<script>
	jQuery(document).ready(function() {   
		   // init background slide images
		   $.backstretch([
			"{base_url()}images/login-bg-1.jpg",
			"{base_url()}images/login-bg-2.jpg"
			], {
			  fade: 1000,
			  duration: 8000
		}
		);
	});
	</script>
</body>
</html>