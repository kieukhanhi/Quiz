<div class="pathway">
	<ul>
		<li>
			<i class="fa fa-home" aria-hidden="true"></i>
			<a href="{base_url()}admin">Trang chủ</a>
			<i class="fa fa-angle-right" aria-hidden="true"></i>
		</li>
		<li>
			<a href="{base_url()}admin/passport_result">Kết quả H&S Passport</a>
			<i class="fa fa-angle-right" aria-hidden="true"></i>
		</li>
		<li>
			<a href="{base_url()}admin/passport_result/view/{$uid}/{$year}">Kết quả tổng quát</a>
			<i class="fa fa-angle-right" aria-hidden="true"></i>
		</li>
		<li>
			<span>Kết quả chi tiết</span>
		</li>
	</ul>
</div>
<div class="body-content">
	<div class="body-content-header">
		<h1 class="content-title">Kết quả chi tiết</h1>
	</div>
	<div class="body-content-body">
		<form method="post" enctype="multipart/form-data">
			<div class="form-top-control">
				<div class="row-fluid">
					<div class="control-right">
						<a href="{base_url()}admin/passport_result/view/{$uid}/{$year}" class="button default"><i class="fa fa-sign-out" aria-hidden="true"></i> Thoát</a>
					</div>
				</div>
			</div>
			<div class="form-content">
				<h2 class="item-header" style="text-align: left">{$question}. {$passport['name']}</h2>
				<div class="item-body">
					<div class="row-fluid">
						<div class="passport-detail-description">{$passport['description']}</div>
						<div class="passport-detail" method="POST">
							<div class="row-fluid">
								<div class="span7">
									<table>
										<tr>
											<td><label for="date">Ngày hoàn thành: </label></td>
											<td><input type="text" name="date" id="date" value="{$passport['datecomplete']}" readonly></td>
										</tr>
										<tr>
											<td><label for="taskname">Nội dung: </label></td>
											<td><input type="text" name="taskname" id="taskname" value="{$passport['taskname']}" readonly></td>
										</tr>
										<tr>
											<td><label for="comment">Diễn giải: </label></td>
											<td><textarea name="comment" id="comment" rows="4" disabled>{$passport['comment']}</textarea></td>
										</tr>
										<tr>
											<td><label for="date">Quản lý nhận email </label></td>
											<td><input type="text" name="date" id="date" value="{$manager['code']} - {$manager['name']}" readonly></td>
										</tr>
										<tr>
											<td><label for="date">Admin nhận email: </label></td>
											<td><input type="text" name="date" id="date" value="{$admin['code']} - {$admin['name']}" readonly></td>
										</tr>
									</table>
								</div>
								{if $passport['feedback']}
								<div class="span5 feedback-form">
									<div>
										<label for="feedback">Trao đổi</label><br>
										<input type="text" name="feedback" id="feedback">
									</div>
									<div>
										<div>Nội dung trao đổi</div>
										<div class="feedback-content">
											{if $feedback_contents}
											{foreach from=$feedback_contents key=$k item=$v}
											<div class="feedback-item{if !$v.admin_id} feedback_admin{/if}"><span>{$v.feedback}</span></div>
											{/foreach}
											{/if}
										</div>
									</div>
									<div style="text-align: center">
										<button type="submit" class="button green" name="submit" value="submit"><i class="fa fa-paper-plane" aria-hidden="true"></i> Gửi</button>
									</div>
								</div>
								{/if}
							</div>
						</div>
					</div>
				</div>
			</div>
		</form>
		<script>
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
			esc(document).ready(function(){
				esc(".feedback-content").scrollTop(999999999);
			});
			$("#feedback").keypress(function(e) {
			    if(e.which == 13) {}
			});
		</script>
	</div>
</div>