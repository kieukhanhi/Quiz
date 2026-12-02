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
			<span>Chỉnh sửa nhân viên</span>
		</li>
	</ul>
</div>
<div class="body-content">
	<div class="body-content-header">
		<h1 class="content-title">Chỉnh sửa nhân viên</h1>
	</div>
	<div class="body-content-body">
		<form method="POST">
			<div class="form-top-control">
				<div class="row-fluid">
					<div class="control-right">
						{if $u_title == 'HR' || $u_title == 'SC'}
						<button type="submit" class="button green" name="submit" value="submit"><i class="fa fa-floppy-o" aria-hidden="true"></i> Lưu</button>
						{/if}
						<a href="{if $u_title == 'HR' || $u_title == 'SC'}{base_url()}admin/user{else}/admin{/if}" class="button default"><i class="fa fa-sign-out" aria-hidden="true"></i> Thoát</a>
					</div>
				</div>
			</div>
			<div class="form-content">
				<div class="item-body">
					<div class="row-fluid">
						<div class="span6">
							<div class="group-control">
								<label for="code">Mã nhân viên (Tên đăng nhập)</label>
								<input name="code" id="code" value="{$user.code}" type="text" readonly="readonly" >
							</div>
							<div class="group-control">
								<label for="name">Họ & Tên</label>
								<input name="name" id="name" value="{$user.name}" type="text">
							</div>
							<div class="group-control">
								<label for="phone">Điện thoại</label>
								<input name="phone" id="phone" value="{$user.phone}" type="text">
							</div>
							<div class="group-control">
								<label for="passport">CCCD</label>
								<input name="passport" id="passport" value="{$user.passport}" type="text">
							</div>
							<div class="group-control">
								<label for="address">Địa chỉ</label>
								<input name="address" id="address" value="{$user.address}" type="text">
							</div>
							<div class="group-control">
								<label for="email">Email</label>
								<input name="email" id="email" value="{$user.email}" type="text">
							</div>
							<div class="group-control">
								<label for="location">Khu vực</label>
								<input name="location" id="location" value="{$user.location}" type="text" {if $user.title != 'HR' || $user.title != 'SC'}readonly="readonly" {/if}>
							</div>
							<div class="group-control">
								<label for="starting_day">Ngày bắt đầu</label>
								<input name="starting_day" id="starting_day" value="{$user.starting_day}" type="text">
							</div>
						</div>
						<div class="span6">
							<div class="group-control">
								<label for="title">Chức vụ</label>
								<select name="gid">
								{if $user.title != 'HR' || $user.title != 'SC'}
									<option value="{$user.gid}" selected >{$user.title}</option>
								{else}
								{foreach from=$title key=k1 item=v1}
									<option value="{$v1.gid}"{if $v1.code == $user.title} selected{/if} >{$v1.code}</option>
								{/foreach}
								{/if}
								</select>
								<div class="selectbox onlyselectbox">
									<span class="display-value">
										<span>{if $user.title}{$user.title}{else}{$title[0].title}{/if}</span>
										<ul>
										{if $user.title != 'HR' || $user.title != 'SC'}
											<li value="{$user.gid}" class="active" >{$user.title}</li>
										{else}
										{foreach from=$title key=k1 item=v1 }
											<li value="{$v1.gid}"{if $user.title}{if $v1.code == $user.title} class="active"{/if}{else}{if !$k1} class="active"{/if}{/if}>{$v1.code}</li>
										{/foreach}
										{/if}
										</ul>
									</span>
								</div>
							</div>
							<div class="group-control">
								<label for="code_team_leader">Trưởng nhóm</label>
								<select name="code_team_leader">
									<option value="">Chọn trưởng nhóm</option>
								{foreach from=$leader_list key=k4 item=v4 }
									<option value="{$v4.code}"{if $v4.code == $user.code_team_leader} selected{/if} >{$v4.code} - {$v4.name}</option>
								{/foreach}
								</select>
								<div class="selectbox onlyselectbox">
									<span class="display-value">
										<span>{if !$user.code_team_leader}Chọn trưởng nhóm{else}{foreach from=$leader_list key=k4 item=v4 }{if $v4.code == $user.code_team_leader}{$v4.code} - {$v4.name}{/if}{/foreach}{/if}</span>
										<ul>
											<li value=""{if !$user.code_team_leader} class="active"{/if}>Chọn trưởng nhóm</li>
										{foreach from=$leader_list key=k4 item=v4 }
											<li value="{$v4.code}"{if $v4.code == $user.code_team_leader} class="active"{/if}>{$v4.code} - {$v4.name}</li>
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
									<option value="{$v4.code}"{if $v4.code == $user.code_sales_sup} selected{/if} >{$v4.code} - {$v4.name}</option>
								{/foreach}
								</select>
								<div class="selectbox onlyselectbox">
									<span class="display-value">
										<span>{if !$user.code_sales_sup}Chọn giám sát{else}{foreach from=$sup_list key=k4 item=v4 }{if $v4.code == $user.code_sales_sup}{$v4.code} - {$v4.name}{/if}{/foreach}{/if}</span>
										<ul>
											<li value=""{if !$user.code_sales_sup} class="active"{/if}>Chọn giám sát</li>
										{foreach from=$sup_list key=k4 item=v4 }
											<li value="{$v4.code}"{if $v4.code == $user.code_sales_sup} class="active"{/if}>{$v4.code} - {$v4.name}</li>
										{/foreach}
										</ul>
									</span>
								</div>
							</div>
							<div class="group-control">
								<label for="code_rsm">Quản lý vùng - {$user.code_rsm}</label>
								<select name="code_rsm">
									<option value="">Chọn quản lý vùng</option>
								{foreach from=$man_list key=k4 item=v4 }
									<option value="{$v4.code}"{if $v4.code == $user.code_rsm} selected{/if} >{$v4.code}-{$v4.name}</option>
								{/foreach}
								</select>
								<div class="selectbox onlyselectbox">
									<span class="display-value">
										<span>{if !$user.code_rsm}Chọn quản lí vùng{else}{foreach from=$man_list key=k4 item=v4 }{if $v4.code == $user.code_rsm}{$v4.code} - {$v4.name}{/if}{/foreach}{/if}</span>
										<ul>
											<li value="" class="active">Chọn quản lý vùng</li>
										{foreach from=$man_list key=k4 item=v4 }
											<li value="{$v4.code}"{if $v4.code == $user.code_rsm} class="active"{/if}>{$v4.code} - {$v4.name}</li>
										{/foreach}
										</ul>
									</span>
								</div>
							</div>
							<div class="group-control">
								<label for="note">Lưu ý</label>
								<textarea rows="7" name="note" id="note" type="text">{$user.note}</textarea>
							</div>
							<div class="group-control">
								<label for="status">Trạng thái</label>
								<select name="status">
									<option value="active"{if $user.status == 'active'} selected{/if}>Đang hoạt động</option> 
									<option value="maternity"{if $user.status == 'maternity'} selected{/if}>Thai sản</option> 
									<option value="inactive"{if $user.status == 'inactive'} selected{/if}>Đang tạm dừng</option>
									<option value="pregnant"{if $user.status == 'pregnant'} selected{/if}>Đang có thai</option>
									<option value="course"{if $user.status == 'course'} selected{/if}>Tham gia khóa học</option>
								</select>
								<div class="selectbox onlyselectbox">
									<span class="display-value">
										<span>{if $user.status == 'active'}Đang hoạt động{else}{if $user.status == 'maternity'}Thai sản{else}{if $user.status == 'inactive'}Đang tạm dừng{else}{if $user.status == 'pregnant'}Đang có thai{else}Tham gia khóa học{/if}{/if}{/if}{/if}</span>
										<ul>
											<li value="active"{if $user.status == 'active'} class="active"{/if}>Đang hoạt động</li> 
											<li value="maternity"{if $user.status == 'maternity'} class="active"{/if}>Thai sản</li> 
											<li value="inactive"{if $user.status == 'inactive'} class="active"{/if}>Đang tạm dừng</li>
											<li value="pregnant"{if $user.status == 'pregnant'} class="active"{/if}>Đang có thai</li>
											<li value="course"{if $user.status == 'course'} class="active"{/if}>Tham gia khóa học</li>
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