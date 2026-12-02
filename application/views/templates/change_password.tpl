<div class="container">
	<div class="row-fluid">
		<div class="login">
			<div class="form-header">
				<h2 class="form-title">Đổi mật khẩu</h2>
			</div>
			<div class="form-body">
				<form action="{$smarty.server.REQUEST_URI}" method="post">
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
								<button type="button" class="button cancel" onclick="window.location.href = '{base_url()}';">Thoát</button>
							</div>
						</div>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>