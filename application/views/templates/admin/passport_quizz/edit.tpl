<div class="pathway">
	<ul>
		<li>
			<i class="fa fa-home" aria-hidden="true"></i>
			<a href="{base_url()}admin">Trang chủ</a>
			<i class="fa fa-angle-right" aria-hidden="true"></i>
		</li>
		<li>
			<a href="{base_url()}admin/passport_quizzz">Hệ thống câu hỏi</a>
			<i class="fa fa-angle-right" aria-hidden="true"></i>
		</li>
		<li>
			<span>Chỉnh sửa câu hỏi</span>
		</li>
	</ul>
</div>
<div class="body-content">
	<div class="body-content-header">
		<h1 class="content-title">Chỉnh sửa câu hỏi</h1>
	</div>
	<div class="body-content-body">
		<form method="post" enctype="multipart/form-data">
			<div class="form-top-control">
				<div class="row-fluid">
					<div class="control-right">
						<button type="submit" class="button green" name="submit" value="submit"><i class="fa fa-floppy-o" aria-hidden="true"></i> Lưu</button>
						<a href="{base_url()}admin/passport_quizz" class="button default"><i class="fa fa-sign-out" aria-hidden="true"></i> Thoát</a>
					</div>
				</div>
			</div>
			<div class="form-content">
				<div class="item-body">
					<div class="row-fluid">
						<div class="span6">
							<div class="group-control">
								<label>Câu hỏi</label>
								<input class="form-control" name="name" placeholder="Câu hỏi" value="{$quizz['name']}">
							</div>
							<div class="group-control">
								<label>Mô tả</label>
								<textarea rows="5" class="form-control" name="description" placeholder="Mô tả">{$quizz['description']}</textarea>
							</div>
							<div class="group-control">
								<label>Lưu ý</label>
								<textarea rows="4" class="form-control" name="note" placeholder="Lưu ý">{$quizz['note']}</textarea>
							</div>
							<div class="group-control">
								<label>Trao đổi</label>
								<select name="feedback" class="form-control">
									<option value="0"{if $quizz['feedback']==0} selected{/if}>Không</option>
									<option value="1"{if $quizz['feedback']==1} selected{/if}>Có</option>
								</select>
								<div class="selectbox onlyselectbox">
									<span class="display-value">
										<span>{if $quizz['feedback']==1}Có{else}Không{/if}</span>
										<ul>
											<li value="0"{if $quizz['feedback']==0} class="active"{/if}>Không</li>
											<li value="1"{if $quizz['feedback']==1} class="active"{/if}>Có</li>
										</ul>
									</span>
								</div>
							</div>
						</div>
						<div class="span6">
							{if $admin}
							<div class="group-control">
								<label>Người nhận mail</label>
								<select name="admin_id" class="form-control">
									{foreach from=$admin key=$k item=$v}
									<option value="{$v.id}"{if $quizz['admin_id']==$v.id} selected{/if}>{$v.code} - {$v.name}</option>
									{/foreach}
								</select>
								<div class="selectbox onlyselectbox">
									<span class="display-value">
										<span>{foreach from=$admin key=$k item=$v}{if $quizz['admin_id']==$v.id}{$v.code} - {$v.name}{/if}{/foreach}</span>
										<ul>
											{foreach from=$admin key=$k item=$v}
											<li value="{$v.id}"{if $quizz['admin_id']==$v.id} class="active"{/if}>{$v.code} - {$v.name}</li>
											{/foreach}
										</ul>
									</span>
								</div>
							</div>
							{/if}
							<div class="group-control">
								<label>Nhóm làm bài</label>
								<div class="checkbox">
									{foreach from=$gid key=k item=v}
									<label><input name="gid[]" value="{$v.gid}" type="checkbox"{foreach from=$quizz['gid'] key=i item=g}{if $g==$v.gid} checked{$quizz['gid'][$i]=null}{/if}{/foreach}>{$v.group_name}</label>
									{/foreach}
								</div>
							</div>
							<div class="group-control">
								<label>Trạng thái</label>
								<select name="status" class="form-control">
									<option value="1"{if $quizz['status']==1} selected{/if}>Hoạt động</option>
									<option value="0"{if $quizz['status']==0} selected{/if}>Tạm dừng</option>
								</select>
								<div class="selectbox onlyselectbox">
									<span class="display-value">
										<span>{if $quizz['status']==1}Hoạt động{else}Tạm dừng{/if}</span>
										<ul>
											<li value="1"{if $quizz['status']==1} class="active"{/if}>Hoạt động</li>
											<li value="0"{if $quizz['status']==0} class="active"{/if}>Tạm dừng</li>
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