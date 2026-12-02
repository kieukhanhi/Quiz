<div class="pathway">
	<ul>
		<li>
			<i class="fa fa-home" aria-hidden="true"></i>
			<a href="{base_url()}admin">Trang chủ</a>
			<i class="fa fa-angle-right" aria-hidden="true"></i>
		</li>
		<li>
			<a href="{base_url()}admin/user">Danh sách nhân viên</a>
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
						<a href="{base_url()}admin" class="button default"><i class="fa fa-sign-out" aria-hidden="true"></i> Thoát</a>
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
</div>