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
			<span>Tạo nhân viên</span>
		</li>
	</ul>
</div>
<div class="body-content">
	<div class="body-content-header">
		<h1 class="content-title">Tạo nhân viên</h1>
	</div>
	<div class="body-content-body">
		<form method="POST">
			<div class="form-top-control">
				<div class="row-fluid">
					<div class="control-right">
						<button type="submit" class="button green" name="submit" value="submit"><i class="fa fa-floppy-o" aria-hidden="true"></i> Lưu</button>
						<a href="{base_url()}admin/user" class="button default"><i class="fa fa-sign-out" aria-hidden="true"></i> Thoát</a>
					</div>
				</div>
			</div>
			<div class="form-content">
				<div class="item-body">
					<div class="row-fluid">
						<div class="span6">
							<div class="group-control">
								<label for="code">Mã nhân viên (Tên đăng nhập)</label>
								<input name="code" id="code" value="" type="text">
							</div>
							<div class="group-control">
								<label for="name">Họ & Tên</label>
								<input name="name" id="name" value="" type="text">
							</div>
							<div class="group-control">
								<label for="password">Mật khẩu</label>
								<input name="password" id="password" value="" type="password">
							</div>
							<div class="group-control">
								<label for="password2">Xác nhận mật khẩu</label>
								<input name="password2" id="password2" value="" type="password">
							</div>
							<div class="group-control">
								<label for="phone">Điện thoại</label>
								<input name="phone" id="phone" value="" type="text">
							</div>
							<div class="group-control">
								<label for="passport">CCCD</label>
								<input name="passport" id="passport" value="" type="text">
							</div>
							<div class="group-control">
								<label for="address">Địa chỉ</label>
								<input name="address" id="address" value="" type="text">
							</div>
							<div class="group-control">
								<label for="email">Email</label>
								<input name="email" id="email" value="" type="text">
							</div>
							<div class="group-control">
								<label for="location">Khu vực</label>
								<input name="location" id="location" value="" type="text">
							</div>
						</div>
						<div class="span6">
							<div class="group-control">
								<label for="title">Chức vụ</label>
								<select name="gid">
								{foreach from=$title key=k1 item=v1 }
									<option value="{$v1.gid}" >{$v1.code}</option>
								{/foreach}
								</select>
								<div class="selectbox onlyselectbox">
									<span class="display-value">
										<span>{$title[0].code}</span>
										<ul>
										{foreach from=$title key=k1 item=v1 }
											<li value="{$v1.gid}"{if !$k1} class="active"{/if}>{$v1.code}</li>
										{/foreach}
										</ul>
									</span>
								</div>
							</div>
							<div class="group-control">
								<label for="code_team_leader">Trưởng nhóm</label>
								<select name="code_team_leader">
									<option value="">Chọn trưởng nhóm</option>
								{foreach from=$leader_list key=k4 item=v4 }
									<option value="{$v4.code}" >{$v4.code} - {$v4.name}</option>
								{/foreach}
								</select>
								<div class="selectbox onlyselectbox">
									<span class="display-value">
										<span>Chọn trưởng nhóm</span>
										<ul>
											<li value="" class="active">Chọn trưởng nhóm</li>
										{foreach from=$leader_list key=k4 item=v4 }
											<li value="{$v4.code}">{$v4.code} - {$v4.name}</li>
										{/foreach}
										</ul>
									</span>
								</div>
							</div>
							<div class="group-control">
								<label for="code_sales_sup">Giám sát</label>
								<select name="code_sales_sup">
									<option value="">Chọn giám sát</option>
								{foreach from=$sup_list key=k4 item=v4 }
									<option value="{$v4.code}" >{$v4.code} - {$v4.name}</option>
								{/foreach}
								</select>
								<div class="selectbox onlyselectbox">
									<span class="display-value">
										<span>Chọn giám sát</span>
										<ul>
											<li value="" class="active">Chọn giám sát</li>
										{foreach from=$sup_list key=k4 item=v4 }
											<li value="{$v4.code}">{$v4.code} - {$v4.name}</li>
										{/foreach}
										</ul>
									</span>
								</div>
							</div>
							<div class="group-control">
								<label for="code_rsm">Quản lý vùng</label>
								<select name="code_rsm">
									<option value="">Chọn quản lý vùng</option>
								{foreach from=$man_list key=k3 item=v3 }
									<option value="{$v3.code}" >{$v3.code} - {$v3.name}</option>
								{/foreach}
								</select>
								<div class="selectbox onlyselectbox">
									<span class="display-value">
										<span>Chọn quản lý vùng</span>
										<ul>
											<li value="" class="active">Chọn quản lý vùng</li>
										{foreach from=$man_list key=k3 item=v3 }
											<li value="{$v3.code}">{$v3.code} - {$v3.name}</li>
										{/foreach}
										</ul>
									</span>
								</div>
							</div>
							<div class="group-control">
								<label for="note">Lưu ý</label>
								<textarea rows="7" name="note" id="note" value="" type="text"></textarea>
							</div>
							<div class="group-control">
								<label for="starting_day">Ngày bắt đầu</label>
								<input name="starting_day" id="starting_day" value="" type="text">
							</div>
							<div class="group-control">
								<label for="status">Trạng thái</label>
								<select name="status">
									<option value="active">Đang hoạt động</option> 
									<option value="maternity">Thai sản</option> 
									<option value="inactive">Đang tạm dừng</option>
									<option value="pregnant">Đang có thai</option>
									<option value="course">Tham gia khóa học</option>
								</select>
								<div class="selectbox onlyselectbox">
									<span class="display-value">
										<span>Đang hoạt động</span>
										<ul>
											<li value="active" class="active">Đang hoạt động</li> 
											<li value="maternity">Thai sản</li> 
											<li value="inactive">Đang tạm dừng</li>
											<li value="pregnant">Đang có thai</li>
											<li value="course">Tham gia khóa học</li>
										</ul>
									</span>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</form>
		<script>
			esc("#starting_day").datepicker({
				changeMonth: true,
				changeYear: true,
				yearRange:'-50:+0',
				numberOfMonths: 1,
				showButtonPanel: true
			});
			esc(".display-value > span").click(function(){
				esc(this).toggleClass("active");
				esc(this).parent().children("ul").slideToggle();
			});
			esc(".selectbox > .display-value > ul > li").click(function(){
				esc(this).parent().children("li").removeClass("active");
				esc(this).addClass("active");
				var value = esc(this).attr("value");
				var text = esc(this).text();
				esc(this).parent().parent().children("span").text(text);
				esc(this).parent().parent().parent().parent().children("select").val(value);
				esc(this).parent().slideToggle();
			});
		</script>
	</div>
</div>