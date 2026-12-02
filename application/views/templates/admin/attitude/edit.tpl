<div class="pathway">
	<ul>
		<li>
			<i class="fa fa-home" aria-hidden="true"></i>
			<a href="{base_url()}admin">Trang chủ</a>
			<i class="fa fa-angle-right" aria-hidden="true"></i>
		</li>
		<li>
			<a href="{base_url()}admin/attitude">Đánh giá</a>
			<i class="fa fa-angle-right" aria-hidden="true"></i>
		</li>
		<li>
			<span>Chi tiết đánh giá</span>
		</li>
	</ul>
</div>
<div class="body-content">
	<div class="body-content-header">
		<h1 class="content-title">Chi tiết đánh giá</h1>
	</div>
	<div class="body-content-body">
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
		<div class="table-attitude">
			<h2 class="table-title">
				<span><i class="fa fa-pencil-square-o" aria-hidden="true"></i> Đánh giá</span>
			</h2>
			<div class="table-content">
				<form method="POST">
				<table>
					<thead>
						<tr>
							<th>Câu hỏi</th>
							<th>Chi tiết</th>
							<th>Luôn luôn</th>
							<th>Thỉnh thoảng</th>
							<th>Không bao giờ</th>
							<!--<th>NEEDS IMPROVEMENT</th>-->
							<th class="th-textarea">Ghi chú</th>
						</tr>
					</thead>
					<tbody>
						{foreach from=$attitude_criterias key=k item=v}
						<tr>
							<td align="center"><input type="hidden" name="question_{$k}" value="{$v.question}" />{$v.question}</td>
							<td align="center"><input type="hidden" name="detail_{$k}" value="{$v.detail}" />{$v.detail}</td>
							<td align="center"><input type="radio" name="q_value_{$k}" value="{$att_criterias.1}" /></td>
							<td align="center"><input type="radio" name="q_value_{$k}" value="{$att_criterias.2}" /></td>
							<td align="center"><input type="radio" name="q_value_{$k}" value="{$att_criterias.3}" /></td>
							<!--<td align="center"><input type="radio" name="q_value_{$k}" value="{$att_criterias.4}" /></td>-->
							<td align="center"><textarea name="ss_comment_{$k}"></textarea></td>
						</tr>
						{/foreach}
					</tbody>
				</table>
				<div class="form-bottom-control">
					<div class="row-fluid">
						<div class="control-right">
							<button type="submit" class="button green" name="submit" value="submit"><i class="fa fa-floppy-o" aria-hidden="true"></i> Lưu</button>
							<a href="{base_url()}admin/attitude" class="button default"><i class="fa fa-sign-out" aria-hidden="true"></i> Thoát</a>
						</div>
					</div>
				</div>
				</form>
			</div>
		</div>
	</div>
</div>