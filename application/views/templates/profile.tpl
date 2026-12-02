<div class="container">
	<div class="user-profile">
		<h1 class="user-profile-header">Thông tin cá nhân</h1>
		<div class="user-profile-body">
			<form action="{$smarty.server.REQUEST_URI}" method="post">
				<div class="row-fluid">
					<div class="span6">
						<div class="group-control">
							<label for="name">Họ và tên:</label>
							<input type="text" id="name" name="name" value="{$profile['name']}" />
						</div>
						<div class="group-control">
							<label for="phone">Điện thoại:</label>
							<input type="text" id="phone" name="phone" value="{$profile['phone']}" />
						</div>
						<div class="group-control">
							<label for="passport">CCCD:</label>
							<input type="text" id="passport" name="passport" value="{$profile['passport']}" />
						</div>
						<div class="group-control">
							<label for="address">Địa chỉ:</label>
							<input type="text" id="address" name="address" value="{$profile['address']}" />
						</div>
						<div class="group-control">
							<label for="email">Email:</label>
							<input type="text" id="email" name="email" value="{$profile['email']}" />
						</div>
					</div>
					<div class="span6">
						<div class="group-control">
							<label for="code">Mã số:</label>
							<input type="text" id="code" name="code" value="{$profile['code']}" readonly />
						</div>
						<div class="group-control">
							<label for="title">Chức vụ:</label>
							<input type="text" id="title" name="title" value="{$profile['title']}" readonly />
						</div>
						<div class="group-control">
							<label for="location">Khu vực:</label>
							<input type="text" id="location" name="location" value="{$profile['location']}" readonly />
						</div>
						<div class="group-control">
							<label for="starting_day">Ngày bắt đầu:</label>
							<input type="text" id="starting_day" name="starting_day" value="{$profile['starting_day']|date_format:'%d/%m/%Y'}" readonly />
						</div>
						<div class="group-control button-control">
							<div class="row-fluid">
								<div class="span6">
									<button type="submit" class="button">Lưu thay đổi</button>
								</div>
								<div class="span6">
									<button type="button" class="button cancel" onclick="window.location.href = '{base_url()}';">Thoát</button>
								</div>
							</div>
						</div>
					</div>
				</div>
			</form>
		</div>
	</div>
</div>