<div class="pathway">
	<ul>
		<li>
			<i class="fa fa-home" aria-hidden="true"></i>
			<a href="{base_url()}admin">Trang chủ</a>
			<i class="fa fa-angle-right" aria-hidden="true"></i>
		</li>
		<li>
			<a href="{base_url()}admin/quizzes_bank">Quản lý câu hỏi</a>
			<i class="fa fa-angle-right" aria-hidden="true"></i>
		</li>
		<li>
			<span>Tạo câu hỏi</span>
		</li>
	</ul>
</div>
<div class="body-content">
	<div class="body-content-header">
		<h1 class="content-title">Tạo câu hỏi</h1>
	</div>
	<div class="body-content-body">
		<form method="post" enctype="multipart/form-data">
			<div class="form-top-control">
				<div class="row-fluid">
					<div class="control-right">
						<button type="submit" class="button green" name="submit" value="submit"><i class="fa fa-floppy-o" aria-hidden="true"></i> Lưu</button>
						<a href="{base_url()}admin/quizzes_bank" class="button default"><i class="fa fa-sign-out" aria-hidden="true"></i> Thoát</a>
					</div>
				</div>
			</div>
			<div class="form-content">
				<div class="item-body">
					<div class="row-fluid">
						<div class="span6">
							<div class="group-control">
								<label>Chọn chủ đề</label>
								<select name="quiz_cid" class="form-control">
									{foreach from=$quizzes_cate key=k item=v}
									<option value="{$v.cid}">{$v.category_name}</option>
									{/foreach}
								</select>
								<div class="selectbox onlyselectbox">
									<span class="display-value">
										<span>{$quizzes_cate[0].category_name}</span>
										<ul>
											{foreach from=$quizzes_cate key=k item=v}
											<li value="{$v.cid}"{if !$k} class="active"{/if}>{$v.category_name}</li>
											{/foreach}
										</ul>
									</span>
								</div>
							</div>
							<div class="group-control">
								<label>Mức độ</label>
								<select name="level" class="form-control">
									<option value="0" selected="">Dễ</option>
									<option value="1">Khó</option>
								</select>
								<div class="selectbox onlyselectbox">
									<span class="display-value">
										<span>Dễ</span>
										<ul>
											<li value="0" class="active">Dễ</li>
											<li value="1">Khó</li>
										</ul>
									</span>
								</div>
							</div>
							<div class="group-control">
								<label>Câu hỏi</label>
								<textarea rows="6" class="form-control" name="question" placeholder="Nội dung câu hỏi"></textarea>
								<input type="file" class="form-control" name="question_images" id="question_images" multiple>
							</div>
							<div class="group-control">
								<label>Trạng thái</label>
								<select name="status" class="form-control">
									<option value="1">Hoạt động</option>
									<option value="0">Tạm dừng</option>
								</select>
								<div class="selectbox onlyselectbox">
									<span class="display-value">
										<span>Hoạt động</span>
										<ul>
											<li value="1" class="active">Hoạt động</li>
											<li value="0">Tạm dừng</li>
										</ul>
									</span>
								</div>
							</div>
						</div>
						<div class="span6">
							<div class="group-control">
								<span>Các lựa chọn! (Đánh dấu vào câu trả lời đúng)</span>
							</div>
							<div class="group-control">
								<label><input id="radiobtn" value="1" name="answers" type="radio"> Đáp án 1</label>
								<input type="text" name="q_value[]" placeholder="Nội dung dáp án thứ 1" />
								<input type="file" class="form-control" name="image_1" id="image_1" multiple>
							</div>
							<div class="group-control">
								<label><input id="radiobtn" value="2" name="answers" type="radio"> Đáp án 2</label>
								<input type="text" name="q_value[]" placeholder="Nội dung dáp án thứ 2" />
								<input type="file" class="form-control" name="image_2" id="image_2" multiple>
							</div>
							<div class="group-control">
								<label><input id="radiobtn" value="3" name="answers" type="radio"> Đáp án 3</label>
								<input type="text" name="q_value[]" placeholder="Nội dung dáp án thứ 3" />
								<input type="file" class="form-control" name="image_3" id="image_3" multiple>
							</div>
							<div class="group-control">
								<label><input id="radiobtn" value="4" name="answers" type="radio"> Đáp án 4</label>
								<input type="text" name="q_value[]" placeholder="Nội dung dáp án thứ 4" />
								<input type="file" class="form-control" name="image_4" id="image_4" multiple>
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