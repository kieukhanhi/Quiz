<div class="container">
	<h1 class="title">Đánh giá Sức khỏe & An toàn lao động <span style="color: #ff0000">Lần {$time} {$year}</span></h1>
	<div class="passport-comment">
		<h2 class="passport-comment-header">{$question}. {$quizz.name}</h2>
		<div class="passport-comment-body">
			<div class="passport-comment-description">{$quizz.description}</div>
			<form class="passport-comment-form" action="" method="POST">
				<div class="row-fluid">
					<div class="span7">
						<table>
							<tr>
								<td><label for="date">Ngày hoàn thành<span style="color: #ff0000">*</span></label></td>
								<td><input type="text" name="date" id="date"{if isset($comment.datecomplete)}  value="{$comment.datecomplete}"{/if} class="datepicker"></td>
							</tr>
							<tr>
								<td><label for="taskname">Nội dung<span style="color: #ff0000">*</span></label></td>
								<td><input type="text" name="taskname" id="taskname"{if isset($comment.taskname)}  value="{$comment.taskname}"{/if} required></td>
							</tr>
							<tr>
								<td><label for="comment">Diễn giải</label></td>
								<td><textarea name="comment" id="comment" rows="6">{if isset($comment.comment)}{$comment.comment}{/if}</textarea></td>
							</tr>
						</table>
					</div>
					{if $feedback}
					<div class="span5 feedback-form">
						<div>
							<label for="feedback">Trao đổi</label><br>
							<input type="text" name="feedback" id="feedback">
						</div>
						<div>
							<div>Nội dung trao đổi</div>
							<div class="feedback-content">
								{if isset($feedback_content)}
								{foreach from=$feedback_content key=$k item=$v}
								<div class="feedback-item{if isset($v.admin_id) && $v.admin_id!=0} feedback_admin{/if}"><span>{$v.feedback}</span></div>
								{/foreach}
								{/if}
							</div>
						</div>
					</div>
					{/if}
				</div>
				<div style="text-align: center; margin-top: 10px;">
					{if $save || $feedback}<button type="submit" name="submit" value="submit" class="button">Lưu</button>{/if}
					<a href="{base_url()}passport" class="button">Thoát</a>
				</div>				
				<script type="text/javascript">
					esc(document).ready(function(){
						esc(".feedback-content").scrollTop(999999999);
					});
					$("#feedback").keypress(function(e) {
					    if(e.which == 13) {}
					});
				</script>
			</form>
		</div>
	</div>
</div>