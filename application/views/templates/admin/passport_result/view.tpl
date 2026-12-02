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
			<span>Kết quả tổng quát</span>
		</li>
	</ul>
</div>
<div class="body-content">
	<div class="body-content-header">
		<h1 class="content-title">Kết quả tổng quát</h1>
	</div>
	<div class="body-content-body">
		<form method="post" enctype="multipart/form-data">
			<div class="form-top-control">
				<div class="row-fluid">
					<div class="control-right">
						<a href="{base_url()}admin/passport_result/" class="button default"><i class="fa fa-sign-out" aria-hidden="true"></i> Thoát</a>
					</div>
				</div>
			</div>
			<div class="form-content">
				<div class="item-body">
					<div class="row-fluid">
						<table class="passport-table">
							{foreach from=$quizzes key=$k item=$v}
							<tr>
								<td><strong>{$k+1}. {$v.name}</strong><br>{$v.description}</td>
								<td class="{if $v.time1.done}{if $v.time1.feedback}feedback{else}active{/if}{else}fail{/if}"><a href="{base_url()}admin/passport_result/detail/{$id}/{$v.id}/{$k+1}/1/{$year}">{if $v.time1.done}{$v.time1.taskname}<br>{$v.time1.datecomplete}{else}Chưa hoàn thành{/if}</a></td>
								{if $v.time2.done>=0}
								<td class="{if $v.time2.done}{if $v.time2.feedback}feedback{else}active{/if}{else}fail{/if}"><a href="{base_url()}admin/passport_result/detail/{$id}/{$v.id}/{$k+1}/2/{$year}">{if $v.time2.done}{$v.time2.taskname}<br>{$v.time2.datecomplete}{else}Chưa hoàn thành{/if}</a></td>
								{else}
								<td></td>
								{/if}
							</tr>
							{/foreach}
						</table>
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