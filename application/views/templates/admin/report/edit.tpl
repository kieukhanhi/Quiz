<div class="pathway">
	<ul>
		<li>
			<i class="fa fa-home" aria-hidden="true"></i>
			<a href="{base_url()}admin">Trang chủ</a>
			<i class="fa fa-angle-right" aria-hidden="true"></i>
		</li>
		<li>
			<a href="{base_url()}admin/report">Báo cáo</a>
			<i class="fa fa-angle-right" aria-hidden="true"></i>
		</li>
		<li>
			<span>Thông tin nhân viên</span>
		</li>
	</ul>
</div>
<div class="body-content">
	<div class="body-content-header">
		<h1 class="content-title">Thông tin nhân viên</h1>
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
				<span><i class="fa fa-pencil-square-o" aria-hidden="true"></i> Điểm số</span>
			</h2>
			<div class="table-content">
				<form method="POST">
				<table>
					<thead>
						<tr>
							<th>Kết quả trắc nghiệm</th>
							<th>Sales Performance</th>
							<th>Kết quả đánh giá thái độ</th>
							<th>Kết quả ban đầu</th>
							<th>Kết quả cuối cùng</th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<td align="center">{$percentage}%</td>
							<td align="center">{$performances}%</td>
							<td align="center">
							{if $score_att}
								<span class="status none-action{if $score_att>=180} published{else}{if $score_att<120} unpublished{/if}{/if}">
									{if $score_att>=160}Luôn luôn
										{else}{if $score_att>=80 && $score_att<160 }Thỉnh thoảng
											
												{else}Không bao giờ
											
										{/if}
									{/if}
								</span>
							{/if}
							</td>
							<td align="center">
								<span class="status none-action{if $firstScore=="Need Improvement"} unpublished{else}{if $firstScore=="Progressing"} published{else}{if $firstScore=="Strong Contribution"} HE-status{else}{if $firstScore=="Differentiated Impact"} EX-status{/if}{/if}{/if}{/if}">
									{$firstScore}
								</span>
							</td>
							<td align="center">
								<span class="status none-action{if $result=="Need Improvement"} unpublished{else}{if $result=="Progressing"} published{else}{if $result=="Strong Contribution"} HE-status{else}{if $result=="Differentiated Impact"} EX-status{/if}{/if}{/if}{/if}">
									{$result}
								</span>
							</td>
						</tr>
					</tbody>
				</table>
				<div class="form-bottom-control">
					<div class="row-fluid">
						<div class="control-right">
							<a href="{base_url()}admin/report" class="button default"><i class="fa fa-sign-out" aria-hidden="true"></i> Thoát</a>
						</div>
					</div>
				</div>
				</form>
			</div>
		</div>
	</div>
</div>