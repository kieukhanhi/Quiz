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
			<span>Kết quả đánh giá</span>
		</li>
	</ul>
</div>
<div class="body-content">
	<div class="body-content-header">
		<h1 class="content-title">Kết quả đánh giá</h1>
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
							<!--<th>Needs Improvement</th>-->
							<th class="th-textarea">Ghi chú</th>
						</tr>
					</thead>
					<tbody>
						{foreach from=$attitude_criterias key=k item=v}
						{assign var=var value=$k+1}
						<tr>
							<td align="center"><input type="hidden" name="question_{$k}" value="{$v.question}" />{$v.question}</td>
							<td align="center"><input type="hidden" name="detail_{$k}" value="{$v.detail}" />{$v.detail}</td>
							<td align="center"><input type="radio" name="q_value_{$k}" value="{$att_criterias.1}" {if isset($att_results) AND $att_criterias.1 == $att_results.$var.asw}checked{/if}  /></td>
							<td align="center"><input type="radio" name="q_value_{$k}" value="{$att_criterias.2}" {if isset($att_results) AND $att_criterias.2 == $att_results.$var.asw}checked{/if} /></td>
							<td align="center"><input type="radio" name="q_value_{$k}" value="{$att_criterias.3}" {if isset($att_results) AND $att_criterias.3 == $att_results.$var.asw}checked{/if} /></td>
							<!--<td align="center"><input type="radio" name="q_value_{$k}" value="{$att_criterias.4}" {if isset($att_results) AND $att_criterias.4 == $att_results.$var.asw}checked{/if} /></td>-->
							<td align="center"><textarea name="ss_comment_{$k}">{if isset($att_results)}{$att_results.$var.comment}{/if}</textarea></td>
						</tr>
						{/foreach}
					</tbody>
				</table>
				<div class="table-information">
					<h2 class="table-title">
						<span><i class="fa fa-user" aria-hidden="true"></i> Đánh giá lại</span>
					</h2>
					<div class="table-content">
						<div class="group-control">
							<label for="why_rejected">Lý do</label>
							<textarea rows="3" name="why_rejected" id="why_rejected"></textarea>
						</div>
					</div>
				</div>
				<div class="form-bottom-control">
					<div class="row-fluid">
						<div class="control-right">
							<button type="submit" id="rejected" class="button blue disabled" disabled name="submit" value="rejected"><i class="fa fa-reply" aria-hidden="true"></i> Rejected</button>
							<button type="submit" class="button green" name="submit" value="confirmed"><i class="fa fa-floppy-o" aria-hidden="true"></i> Duyệt</button>
							<a href="{base_url()}admin/attitude_results" class="button default"><i class="fa fa-sign-out" aria-hidden="true"></i> Thoát</a>
						</div>
					</div>
				</div>
				<script>
					esc("#why_rejected").keyup(function(){
						if(esc(this).val()!=""){
							esc("#rejected").removeAttr("disabled");
							esc("#rejected").removeClass("disabled");
						}
						else{
							esc("#rejected").attr('disabled','disabled');
							esc("#rejected").addClass("disabled");
						}
					});
				</script>
				</form>
			</div>
		</div>
	</div>
</div>