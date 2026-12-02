<div class="pathway">
	<ul>
		<li>
			<i class="fa fa-home" aria-hidden="true"></i>
			<a href="{base_url()}admin">Trang chủ</a>
			<i class="fa fa-angle-right" aria-hidden="true"></i>
		</li>
		<li>
			<a href="{base_url()}admin/user/feedback">Danh sách phản hồi</a>
			<i class="fa fa-angle-right" aria-hidden="true"></i>
		</li>
		<li>
			<span>Thông tin phản hồi</span>
		</li>
	</ul>
</div>
<div class="body-content">
	<div class="body-content-header">
		<h1 class="content-title">Thông tin phản hồi</h1>
	</div>
	<div class="body-content-body">
		<div class="form-top-control">
			<div class="row-fluid">
				<div class="control-right">
					<a href="{base_url()}admin/user/feedback" class="button default"><i class="fa fa-sign-out" aria-hidden="true"></i> Thoát</a>
				</div>
			</div>
		</div>
		<div class="table-information">
			<h2 class="table-title">
				<span><i class="fa fa-user" aria-hidden="true"></i> Thông tin nhân viên</span>
			</h2>
			<div class="table-content">
				<div class="row-fluid">
					<div class="span6">
						<div><span>Nhân viên: {$user.name}</span></div>
						<div><span>Mã nhân viên: {$user.code}</span></div>
						<div><span>Vị trí: {$user.title}</span></div>
					</div>
					<div class="span6">
						<div><span>Trưởng nhóm: {$leader}</span></div>
						<div><span>Giám sát: {$supervisor}</span></div>
						<div><span>Quản lý vùng: {$manager}</span></div>
					</div>
				</div>
			</div>
		</div>
		<div class="table-information">
			<h2 class="table-title">
				<span><i class="fa fa-commenting-o" aria-hidden="true"></i> Chi tiết phản hồi</span>
			</h2>
			<div class="table-content">
				<div class="row-fluid">
					<div><span>Ngày phản hồi: {$feedback.fbdate}</span></div>
					<div><span>Nội dung phản hồi: {$feedback.fbnote}</span></div>
				</div>
			</div>
		</div>
		<div class="table-information">
			<h2 class="table-title">
				<span><i class="fa fa-info" aria-hidden="true"></i> Quá trình làm bài</span>
			</h2>
			<div class="table-content">
				<div class="row-fluid">
					<div class="span6">
						<div>
							<span>
								Số câu đã làm: 
								{assign var=var value=0}
								{foreach from=$answers key=k item=v}
									{if $v != ''}
										{assign var=var value=$var+1}
									{/if}
								{/foreach}
								{$var}
							</span>
						</div>
						<div><span>Thời gian bắt đầu: {$quiz_res.starting_time}</span></div>
						<div><span>Thời gian nhận dữ liệu lần cuối: {$quiz_res.last_response_time}</span></div>
					</div>
					<div class="span6">
						<div><span>Trình duyệt sử dụng: {$quiz_res.browser}</span></div>
						<div><span>IP: {$quiz_res.ip_address}</span></div>
				</div>
				</div>
			</div>
		</div>
	</div>
</div>