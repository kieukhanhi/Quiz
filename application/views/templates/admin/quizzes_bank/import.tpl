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
			<span>Import câu hỏi</span>
		</li>
	</ul>
</div>
<div class="body-content">
	<div class="body-content-header">
		<h1 class="content-title">Import câu hỏi</h1>
	</div>
	<div class="body-content-body">
		<form id="quiz-import-form" role="form" action="#" method="post" enctype="multipart/form-data">
			<div class="group-control">
				<select name="question_category">
					{foreach from=$question_category key=k item=v}
						<option value="{$v.cid}">{$v.category_name}</option>
					{/foreach}
				</select>
				<div class="selectbox">
					<span>Chủ đề:</span>
					<span class="display-value" style="width: 175px;">
						<span>{$question_category[0].category_name}</span>
						<ul>
						{foreach from=$question_category key=k item=v}
							<li value="{$v.cid}">{$v.category_name}</li>
						{/foreach}
						</ul>
					</span>
				</div>
			</div>
			<div class="group-control">
				<select name="level">
					<option value="0">Dễ</option>
					<option value="1">Khó</option>
				</select>
				<div class="selectbox">
					<span>Mức độ:</span>
					<span class="display-value" style="width: 175px;">
						<span>Dễ</span>
						<ul>
							<li value="0">Dễ</li>
							<li value="1">Khó</li>
						</ul>
					</span>
				</div>
			</div>
			<div class="group-control">
				<label for="myfile">File Upload: <input type="file" class="form-control" name="myfile" id="myfile" accept=".csv,text/csv" required></label>
			</div>    
			<input type="submit" name="submit" class="button" value="Bắt đầu import" />
		</form>
        <p id="quiz-import-loading" style="display:none" role="status" aria-live="polite">Đang import câu hỏi, vui lòng không gửi lại...</p>
		<script>
            esc("#quiz-import-form").on("submit", function(){
                esc("#quiz-import-loading").show();
                esc(this).find('input[type="submit"]').prop("disabled", true).val("Đang import...");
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
		</script>
	</div>
</div>

