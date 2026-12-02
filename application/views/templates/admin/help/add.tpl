<div class="pathway">
	<ul>
		<li>
			<i class="fa fa-home" aria-hidden="true"></i>
			<a href="{base_url()}admin">Trang chủ</a>
			<i class="fa fa-angle-right" aria-hidden="true"></i>
		</li>
		<li>
			<a href="{base_url()}admin/help">Hướng dẫn</a>
			<i class="fa fa-angle-right" aria-hidden="true"></i>
		</li>
		<li>
			<span>Thêm hướng dẫn</span>
		</li>
	</ul>
</div>
<div class="body-content">
	<div class="body-content-header">
		<h1 class="content-title">Thêm hướng dẫn</h1>
	</div>
	<div class="body-content-body">
		<form method="POST" enctype="multipart/form-data">
			<div class="form-top-control">
				<div class="row-fluid">
					<div class="control-right">
						<button type="submit" class="button green" name="submit" value="submit"><i class="fa fa-floppy-o" aria-hidden="true"></i> Lưu</button>
						<a href="{base_url()}admin/help" class="button default"><i class="fa fa-sign-out" aria-hidden="true"></i> Thoát</a>
					</div>
				</div>
			</div>
			<div class="form-content">
				<div class="item-body">
					<div class="row-fluid">
						<div class="span6">
							<div class="group-control">
								<label for="title">Tiêu đề</label>
								<input name="title" id="title" value="{$help.title}" type="text" />
							</div>
							<div class="group-control">
								<label for="group">Nhóm được xem</label>
								<select name="group">
									<option value="0"{if $help.gid == 0} selected{/if}>Nhân viên</option>
									<option value="1"{if $help.gid == 1} selected{/if}>Giám sát</option>
									<option value="2"{if $help.gid == 2} selected{/if}>Quản lý</option>
									<option value="3"{if $help.gid == 3} selected{/if}>Admin</option>
								</select>
								<div class="selectbox onlyselectbox">
									<span class="display-value">
										<span>{if $help.gid == 3}Admin{else}{if $help.gid == 2}Quản lý{else}{if $help.gid == 1}Giám sát{else}Nhân viên{/if}{/if}{/if}</span>
										<ul>
											<li value="0"{if $help.gid == 0} class="active"{/if}>Nhân viên</li>
											<li value="1"{if $help.gid == 1} class="active"{/if}>Giám sát</li>
											<li value="2"{if $help.gid == 2} class="active"{/if}>Quản lý</li>
											<li value="3"{if $help.gid == 3} class="active"{/if}>Admin</li>
										</ul>
									</span>
								</div>
							</div>
							<div class="group-control">
								<label for="note">Miêu tả</label>
								<textarea name="note">{$help.note}</textarea>
							</div>
							<div class="group-control">
								<label for="video">Video</label>
								<input name="video" id="video" value="" type="file" multiple>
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