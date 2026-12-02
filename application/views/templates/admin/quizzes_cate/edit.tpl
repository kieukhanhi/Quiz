<div class="pathway">
	<ul>
		<li>
			<i class="fa fa-home" aria-hidden="true"></i>
			<a href="{base_url()}admin">Trang chủ</a>
			<i class="fa fa-angle-right" aria-hidden="true"></i>
		</li>
		<li>
			<a href="{base_url()}admin/quizzes_cate">Chủ đề</a>
			<i class="fa fa-angle-right" aria-hidden="true"></i>
		</li>
		<li>
			<span>Chỉnh sửa chủ đề</span>
		</li>
	</ul>
</div>
<div class="body-content">
	<div class="body-content-header">
		<h1 class="content-title">Chỉnh sửa chủ đề</h1>
	</div>
	<div class="body-content-body">
		<form action="" method="POST">
			<div class="form-top-control">
				<div class="row-fluid">
					<div class="control-left">
						<button type="submit" class="button green" name="submit" value="submit"><i class="fa fa-floppy-o" aria-hidden="true"></i> Lưu</button>
						<a href="{base_url()}admin/quizzes_cate" class="button default"><i class="fa fa-sign-out" aria-hidden="true"></i> Thoát</a>
					</div>
				</div>
			</div>
			<div class="form-content">
				<div class="row">
					<div class="row-fluid">
						<div class="span6">
							<div class="group-control">
								<input type="text" name="category_name" value="{$quizzes_cate.category_name}" placeholder="Tên chủ đề"/>
							</div>
							<div class="group-control">
								<select name="category_status">
									<option value="1" {if $quizzes_cate.status}selected{/if}>Hoạt động</option>
									<option value="0" {if !$quizzes_cate.status}selected{/if}>Tạm dừng</option>
								</select>
								<div class="selectbox onlyselectbox">
									<span class="display-value">
										<span>{if $quizzes_cate.status}Hoạt động{else}Tạm dừng{/if}</span>
										<ul>
											<li {if $quizzes_cate.status}class="active"{/if} value="1">Hoạt động</li>
											<li {if !$quizzes_cate.status}class="active"{/if}value="0">Tạm dừng</li>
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