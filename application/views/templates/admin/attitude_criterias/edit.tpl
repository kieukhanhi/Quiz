<div class="pathway">
	<ul>
		<li>
			<i class="fa fa-home" aria-hidden="true"></i>
			<a href="{base_url()}admin">Trang chủ</a>
			<i class="fa fa-angle-right" aria-hidden="true"></i>
		</li>
		<li>
			<a href="{base_url()}admin/attitude_criterias">Tiêu chí</a>
			<i class="fa fa-angle-right" aria-hidden="true"></i>
		</li>
		<li>
			<span>Chỉnh sửa tiêu chí</span>
		</li>
	</ul>
</div>
<div class="body-content">
	<div class="body-content-header">
		<h1 class="content-title">Chỉnh sửa tiêu chí</h1>
	</div>
	<div class="body-content-body">
		<form method="POST">
			<div class="form-top-control">
				<div class="row-fluid">
					<div class="control-right">
						<button type="submit" class="button green" name="submit" value="submit"><i class="fa fa-floppy-o" aria-hidden="true"></i> Lưu</button>
						<a href="{base_url()}admin/attitude_criterias" class="button default"><i class="fa fa-sign-out" aria-hidden="true"></i> Thoát</a>
					</div>
				</div>
			</div>
			<div class="form-content">
				<div class="item-body">
					<div class="row-fluid">
						<div class="span6">
							<div class="group-control">
								<label for="question">Tên tiêu chí</label>
								<input name="question" id="question" value="{$criterias.question}" type="text">
							</div>
								<div class="group-control">
								<label for="detail">Chi tiết</label>
								<input name="detail" id="detail" value="{$criterias.detail}" type="text">
							</div>
							<div class="group-control">
								<label>Luôn luôn</label>
								<input name="q_value[]" class="form-control" value="{$arr_q_value.1}" type="number">
							</div>
							<div class="group-control">
								<label>Thỉnh thoảng</label>
								<input name="q_value[]" class="form-control" value="{$arr_q_value.2}" type="number">
							</div>
						</div>
						<div class="span6">
							<div class="group-control">
								<label>Không bao giờ</label>
								<input name="q_value[]" class="form-control" value="{$arr_q_value.3}" type="number">
							</div>
							<!--<div class="group-control">
								<label>Needs Improvement</label>
								<input name="q_value[]" class="form-control" value="{$arr_q_value.4}" type="number">
							</div>-->
							<div class="group-control">
								<label for="question">Trạng thái</label>
								<select name="status">
									<option value="1" {if $criterias.status == 1}selected{/if}>Hoạt động</option>
									<option value="0" {if $criterias.status == 0}selected{/if}>Tạm dừng</option>
								</select>
								<div class="selectbox onlyselectbox">
									<span class="display-value">
										<span>Hoạt động</span>
										<ul>
											<li class="active" value="1">Hoạt động</li>
											<li value="0">Tạm dừng</li>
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