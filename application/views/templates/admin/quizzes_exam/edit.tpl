<div class="pathway">
	<ul>
		<li>
			<i class="fa fa-home" aria-hidden="true"></i>
			<a href="{base_url()}admin">Trang chủ</a>
			<i class="fa fa-angle-right" aria-hidden="true"></i>
		</li>
		<li>
			<a href="{base_url()}admin/quizzes_exam">Quản lý bộ đề</a>
			<i class="fa fa-angle-right" aria-hidden="true"></i>
		</li>
		<li>
			<span>Chỉnh sửa bộ đề</span>
		</li>
	</ul>
</div>
<div class="body-content">
	<div class="body-content-header">
		<h1 class="content-title">Chỉnh sửa bộ đề</h1>
	</div>
	<div class="body-content-body">
		<form action="" method="POST">
			<div class="form-top-control">
				<div class="row-fluid">
					<div class="control-right">
						<button type="submit" class="button green" name="submit" value="submit"><i class="fa fa-floppy-o" aria-hidden="true"></i> Lưu</button>
						<a href="{base_url()}admin/quizzes_exam" class="button default"><i class="fa fa-sign-out" aria-hidden="true"></i> Thoát</a>
					</div>
				</div>
			</div>
			<div class="form-content">
				<div class="item-body">
					<div class="row-fluid">
						<div class="span6">
							<div class="group-control">
								<label for="quizze_name">Tên bộ đề: </label>
								<input type="text" name="quizze_name" id="quizze_name" value="{$quizzes_exam.quizze_name}" placeholder="Tên bộ đề" />
							</div>
							<div class="group-control">
								<label for="description">Miêu tả: </label>
								<textarea rows="8" name="description" placeholder="Miêu tả">{$quizzes_exam.description}</textarea>
							</div>
							<div class="group-control">
								<label for="quizze_time">Thời gian làm bài (phút): </label>
								<input type="number" name="quizze_time" id="quizze_time" value="{$quizzes_exam.quizze_time}" />
							</div>
							<div class="group-control">
								<label for="start_day">Ngày bắt đầu: </label>
								<input class="date" type="text" name="start_day" id="start_day" value="{$quizzes_exam.start_day}" placeholder="dd/mm/yyyy" readonly />
							</div>
							
							<div class="group-control">
								<label for="end_day">Ngày kết thúc: </label>
								<input class="date" type="text" name="end_day" id="end_day" value="{$quizzes_exam.end_day}" placeholder="dd/mm/yyyy" readonly />
							</div>
							<div class="group-control">
								<label for="status">Trạng thái: </label>
								<select name="status">
									<option value="1" {if $quizzes_exam.status}selected{/if}>Hoạt động</option>
									<option value="0" {if !$quizzes_exam.status}selected{/if}>Tạm dừng</option>
								</select>
								<div class="selectbox onlyselectbox">
									<span class="display-value">
										<span>{if $quizzes_exam.status}Hoạt động{else}Tạm dừng{/if}</span>
										<ul>
											<li {if $quizzes_exam.status}class="active"{/if} value="1">Hoạt động</li>
											<li {if !$quizzes_exam.status}class="active"{/if}value="0">Tạm dừng</li>
										</ul>
									</span>
								</div>
							</div>
						</div>
						<div class="span6">
							<div class="group-control">
								<label for="status">Đợt đánh giá: </label>
								<select name="eid" id="status">
									{foreach from=$evaluations key=k item=v}
									<option value="{$v.eid}"{if $quizzes_exam.eid==$v.eid} selected{/if}>{$v.evaluation_name}</option>
									{/foreach}
								</select>
								<div class="selectbox onlyselectbox">
									<span class="display-value">
										<span>{foreach from=$evaluations key=k item=v}{if $v.eid==$quizzes_exam.eid}{$v.evaluation_name}{/if}{/foreach}</span>
										<ul>
											{foreach from=$evaluations key=k item=v}
											<li value="{$v.eid}"{if $quizzes_exam.eid==$v.eid} class="active"{/if}>{$v.evaluation_name}</li>
											{/foreach}
										</ul>
									</span>
								</div>
							</div>
							<div class="group-control">
								<label>Nhóm làm bài</label>
								<div class="checkbox">
									{foreach from=$gid key=k item=v}
									<label><input name="gid[]" value="{$v.gid}" type="checkbox"{if $v.check} checked="true"{/if} />{$v.group_name}</label>
									{/foreach}
								</div>
							</div>
							<div class="group-control">
								<label>Soạn câu hỏi</label>
								<div class="content-exam">
									{foreach from=$quizzes_exam.quizze_cate key=i item=e}
									<div class="row">
										<div class="group-control">
											<div class="group-inline">
												<select class="form-control normal-width display-inline" name="cid[]">
													<option value="">Chọn chủ đề</option>
													{foreach from=$quizzes_cate key=k item=v}
													<option value="{$v.cid}"{if $v.cid == $e.chude} selected{/if}>{$v.category_name}</option>
													{/foreach}
												</select>
												<div class="selectbox">
													<span>Chủ đề:</span>
													<span class="display-value">
														<span>{foreach from=$quizzes_cate key=k item=v}{if $v.cid == $e.chude}{$v.category_name}{/if}{/foreach}</span>
														<ul>
															<li value="">Chọn chủ đề</li>
															{foreach from=$quizzes_cate key=k item=v}
																<li value="{$v.cid}"{if $v.cid == $e.chude} class="active"{/if}>{$v.category_name}</li>
															{/foreach}
														</ul>
													</span>
												</div>
											</div>
											<div class="group-inline">
												<select class="form-control normal-width display-inline" name="did[]">
													<option value="">Chọn mức độ</option>
													<option value="0"{if $e.level==0} selected{/if}>Dễ</option>
													<option value="1"{if $e.level==1} selected{/if}>Khó</option>
												</select>
												<div class="selectbox">
													<span>Mức độ:</span>
													<span class="display-value" style="min-width: 125px;">
														<span>{if $e.level==0}Dễ{else}Khó{/if}</span>
														<ul>
															<li value="">Chọn mức độ</li>
															<li value="0"{if $e.level==0} class="active"{/if}>Dễ</li>
															<li value="1"{if $e.level==1} class="active"{/if}>Khó</li>
														</ul>
													</span>
												</div>
											</div>
											<div class="group-inline">
												<span>Số câu:</span>
												<input class="inline" type="number" name="number[]" value="{$e.question}" />
											</div>
											<div class="group-inline">
												<span class="delete-row disabled"><i class="fa fa-trash-o" aria-hidden="true"></i></span>
											</div>
										</div>
									</div>
									{/foreach}
								</div>
								<div class="add-row">
									<span class="button"><i class="fa fa-plus" aria-hidden="true"></i> Thêm chủ đề</span>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</form>
		<script>
			esc(function() {
				esc("#end_day").datepicker({
					numberOfMonths: 1,
					showButtonPanel: true,
					onClose: function( selectedDate ) {
						$( "#start_day" ).datepicker( "option", "maxDate", selectedDate );
					}
				});
				esc("#start_day").datepicker({
					numberOfMonths: 1,
					showButtonPanel: true,
					onClose: function( selectedDate ) {
						$( "#end_day" ).datepicker( "option", "minDate", selectedDate );
					}
				});
			});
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
			esc(".delete-row").click(function(){
				if(!esc(this).hasClass("disabled")){
					var object = esc(this).parent().parent().parent();
					object.remove();
					object = esc(".content-exam");
					var count = esc(object).children("div").length;
					if(count==1) {
						esc(object).children("div").find(".delete-row").addClass("disabled");
					}
				}
			});
			esc(".add-row > span").click(function(){
				esc(".content-exam").children("div").find(".delete-row").removeClass("disabled");
				var object = esc(this).parent().parent().children(".content-exam");
				var html = '<div class="row">'+object.last().children("div").html()+"</div>";
				object.append(html);
				var select1 = object.find(".row").last().find(".group-inline").first().find(".display-value");
				var text = select1.children("ul").children("li").first().text();
				select1.children("ul").children("li").removeClass("active");
				select1.children("ul").children("li").first().addClass("active");
				select1.children("span").text(text);
				var select2 = object.find(".row").last().find(".group-inline").first().next().find(".display-value");
				var text = select2.children("ul").children("li").first().text();
				select2.children("ul").children("li").removeClass("active");
				select2.children("ul").children("li").first().addClass("active");
				select2.children("span").text(text);
				esc(".delete-row").off("click");
				esc(".delete-row").click(function(){
					if(!esc(this).hasClass("disabled")){
						var object = esc(this).parent().parent().parent();
						object.remove();
						object = esc(".content-exam");
						var count = esc(object).children("div").length;
						if(count==1) {
							esc(object).children("div").find(".delete-row").addClass("disabled");
						}
					}
				});
				esc(".display-value > span").off("click");
				esc(".display-value > span").click(function(){
					esc(this).toggleClass("active");
					esc(this).parent().children("ul").slideToggle();
				});
				esc(".selectbox > .display-value > ul > li").off("click");
				esc(".selectbox > .display-value > ul > li").click(function(){
					esc(this).parent().children("li").removeClass("active");
					esc(this).addClass("active");
					var value = esc(this).attr("value");
					var text = esc(this).text();
					esc(this).parent().parent().children("span").text(text);
					esc(this).parent().parent().parent().parent().children("select").val(value);
					esc(this).parent().slideToggle();
				});
			});
		</script>
	</div>
</div>