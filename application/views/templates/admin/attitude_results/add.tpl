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
			<span>Đánh giá ngoại lệ</span>
		</li>
	</ul>
</div>
<div class="body-content">
	<div class="body-content-header">
		<h1 class="content-title">Đánh giá ngoại lệ</h1>
	</div>
	<div class="body-content-body">
		<div class="table-information">
			<h2 class="table-title">
				<span><i class="fa fa-user" aria-hidden="true"></i> Thông tin nhân viên</span>
				<div class="control-right">
					<form method="POST">
						<input type="text" name="code" placeholder="Nhập mã nhân viên cần tìm!" />
						<button type="submit" name="getuser" value="Tìm" />Tìm</button>
					</form>
				</div>
			</h2>
			<div class="table-content">
				<div class="row-fluid">
					{if $user}
					<div class="span6">
						<div><span>Nhân viên: {$user.name}</span></div>
						<div><span>Mã nhân viên: {$user.code}</span></div>
						<div><span>Vị trí: {$user.title}</span></div>
						<div><span>Location: {$user.location}</span></div>
						<div><span>Trắc nghiệm: {if $user.done == 0}Chưa làm bài{else}Đã làm bài{/if}</span></div>
					</div>
					<div class="span6">
						<div><span>Trưởng nhóm: {$user.code_team_leader}</span></div>
						<div><span>Giám sát: {$user.code_sales_sup}</span></div>
						<div><span>Quản lý vùng: {$user.code_rsm}</span></div>
					</div>
					{/if}
				</div>
			</div>
		</div>
		<div class="table-attitude">
			<h2 class="table-title">
				<span><i class="fa fa-pencil-square-o" aria-hidden="true"></i> Đánh giá</span>
			</h2>
			<div class="table-content">
				{if $user}
					<form name="add_atti" method="POST" style="display: inline-block;">
					<table>
						<tr>
							<th>Câu hỏi</th>
							<th>Vượt trội</th>
							<th>Thể hiện tốt</th>
							<th>Có thể hiện</th>
							<th>Cần cải thiện</th>
							<th>Ghi chú</th>
						</tr>
						{foreach from=$attitude_criterias key=k item=v}
						{assign var=var value=$k+1}
						<tr>
							<td><input type="hidden" name="question_{$k}" value="{$v.question}" />{$v.question}</td>
							<td><input type="radio" name="q_value_{$k}" value="{$att_criterias.1}" {if $att_criterias.1 == $att_results.$var.asw}checked{/if} /></td>
							<td><input type="radio" name="q_value_{$k}" value="{$att_criterias.2}" {if $att_criterias.2 == $att_results.$var.asw}checked{/if} /></td>
							<td><input type="radio" name="q_value_{$k}" value="{$att_criterias.3}" {if $att_criterias.3 == $att_results.$var.asw}checked{/if} /></td>
							<!--<td><input type="radio" name="q_value_{$k}" value="{$att_criterias.4}" {if $att_criterias.4 == $att_results.$var.asw}checked{/if} /></td>-->
							<td><textarea name="rsm_comment_{$k}">{$att_results.$var.comment}</textarea></td>
						</tr>
						{/foreach}
						<tr>
							<td id="test_rej">Lý do đánh giá lại</td>
							<td colspan="5">
								<textarea id="text_rej" name="why_rejected" style="width: 623px; height: 75px;"></textarea>
							</td>
						</tr>
					</table>
					<div class="control-right">
						<input type="hidden" name="code" value="{$user.code}" />
						<button type="submit" id="rejected" class="button red" name="submit" value="rejected" onClick="return validateForm()" ><i class="fa fa-floppy-o" aria-hidden="true"></i> Rejected</button>
						<button type="submit" class="button green" name="submit" value="confirmed"><i class="fa fa-floppy-o" aria-hidden="true"></i> Duyệt</button>
						<a href="{base_url()}admin/attitude_results" class="button default"><i class="fa fa-sign-out" aria-hidden="true"></i> Thoát</a>
					</div>
					</form>
				{/if}
			</div>
		</div>
	</div>
</div>
<script>
function validateForm() {
	
    var x = document.forms["add_atti"]["why_rejected"].value;
    if (x == null || x == "") {
        alert("Vui lòng nhập lý do!");
		$("#test_rej").css("font-weight", "bold"); 
		$("#test_rej").css("color", "red"); 
		$("#text_rej").css("border", "1px solid red"); 
        return false;
    }
}
</script>