<div class="pathway">
	<ul>
		<li>
			<i class="fa fa-home" aria-hidden="true"></i>
			<a href="{base_url()}admin">Trang chủ</a>
			<i class="fa fa-angle-right" aria-hidden="true"></i>
		</li>
		<li>
			<span>Báo cáo</span>
		</li>
	</ul>
</div>
<div class="body-content">
	<div class="body-content-header">
		<h1 class="content-title">Báo cáo</h1>
	</div>
	<div class="body-content-body">
		<h2 class="table-title">
			<span><i class="fa fa-folder-open" aria-hidden="true"></i> Báo cáo</span>
		</h2>
		<div class="table-content">
			<div class="table-control-heder">
				<div class="row-fluid">
					<div class="control-left">
						<div class="group-control">
							<label for="eval" style="display: inline-block;">Đợt đánh giá: </label>
							<select name="eval">
							{foreach from=$eval key=k1 item=v1}
								<option value="{$v1.eid}"{if $v1.eid == $eval_now.eid} selected{/if} >{$v1.evaluation_name}</option>
							{/foreach}
							</select>
							<div class="selectbox onlyselectbox" style="display: inline-block;">
								<span class="display-value">
									<span>{if $eval_now.evaluation_name}{$eval_now.evaluation_name}{else}{$eval[0].evaluation_name}{/if}</span>
									<ul>
									{foreach from=$eval key=k1 item=v1 }
										<li value="{$v1.eid}"{if $eval_now.evaluation_name}{if $v1.eid == $eval_now.eid} class="active"{/if}{else}{if !$k1} class="active"{/if}{/if}>{$v1.evaluation_name}</li>
									{/foreach}
									</ul>
								</span>
							</div>
							<span>
								<a id="loading" class="button" href="{base_url()}admin/report/exportExcel/{$eval_now.eid}"><i class="fa fa-file-excel-o" aria-hidden="true"></i> Xuất báo cáo <span class="loading" style="display:none;"><i class="fa fa-spinner fa-pulse fa-fw"></i></span></a>
							</span>
						</div>
					</div>
					<div class="control-right">
						<div class="selectbox">
							<span>Hiển thị: </span>
							<span class="display-value1" style="min-width: 75px;">
								<span>{$session['limit']}</span>
								<ul>
									<li>5</li>
									<li>10</li>
									<li>20</li>
									<li>50</li>
									<li>100</li>
								</ul>
							</span>
							<script>
								esc(".display-value1 > span").click(function(){
									esc(this).toggleClass("active");
									esc(this).parent().children("ul").slideToggle();
								});
								esc(".selectbox > .display-value1 > ul > li").click(function(){
									var value = esc(this).text();
									$.get( "report?limit="+value , function( data ) {
										window.location.href="{base_url()}admin/report";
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
									esc("#loading").attr("href", "{base_url()}admin/report/exportExcel/"+value);
								});
							</script>
						</div>
					</div>
				</div>
				<div class="search">
						<input type="text" id="keyword" name="keyword" placeholder="Nhập tên nhân viên" />
						<button type="submit" id="search" name="search" value="search" class="button" >Search</button>
				</div>
			</div>
			<form action="{base_url()}admin/report/delete" method="post">
				<table>
					<thead>
						<th class="col-">Mã NV</th>
						<th>name</th>
						<th>title</th>
						<th class="col-min">Đánh giá</th>
						<th class="col-min">Trắc nghiệm</th>
						<th class="col-min">Kinh doanh</th>
						<th class="col-min">KQĐG công việc</th>
						<th class="col-min">KQ cuối cùng</th>
						<th class="col-min">Trạng thái</th>
					</thead>
					<tbody>
						{foreach from=$report key=k item=v}
						<tr>
							<td class="col-min">{$v.ucode}</td>
							<td align="left"><a href="{base_url()}admin/report/view/{$v.user_id}">{$v.name}</a></td>
							<td align="center">{$v.title}</td>
							<td align="center">
							{if $v.ascore}
								<span class="status none-action{if $v.ascore>=161} published{else}{if $v.ascore<80} unpublished{/if}{/if}">
									{if $v.ascore>=161}
										Luôn luôn
									{else}{if $v.ascore>=80 && $v.ascore<160 }
										Thỉnh thoảng
									{else}
										Không bao giờ
									{/if}
									{/if}
								</span>
							{/if}
							</td>
							<td align="center">{$v.rscore}%</td>
							<td align="center">{$v.pscore}%</td>
							<td align="center">
								<span class="status none-action{if $v.firstScore=="Need Improvement"} unpublished{else}{if $v.firstScore=="Progressing"} published{else}{if $v.firstScore=="Strong Contribution"} HE-status{else}{if $v.firstScore=="Differentiated Impact"} EX-status{/if}{/if}{/if}{/if}">
									{$v.firstScore}
								</span>
							</td>
							<td align="center">
								<span class="status none-action{if $v.result=="Need Improvement"} unpublished{else}{if $v.result=="Progressing"} published{else}{if $v.result=="Strong Contribution"} HE-status{else}{if $v.result=="Differentiated Impact"} EX-status{/if}{/if}{/if}{/if}">
									{$v.result}
								</span>
							</td>
							<td class="col-min"><span class="status {if $v.status}published{else}unpublished{/if}">{if $v.status == 'active'}Hoạt động{else}{if $v.status == 'maternity'}Thai sản{else}{if $v.status == 'inactive'}Tạm dừng{else}{if $v.status == 'pregnant'}Có thai{else}Loading...{/if}{/if}{/if}{/if}</span></td>
						</tr>
						{/foreach}
					</tbody>
				</table>
				<div class="table-control-body">
					<div class="row-fluid">
						<div class="control-left">
							<!--<span id="delete" class="button disabled"><i class="fa fa-trash-o" aria-hidden="true"></i> Xóa</span>-->
						</div>
						<div class="control-right">
							<div class="pagination">
								{$linkPage}
							</div>
						</div>
					</div>
				</div>
				<script>
					esc("input#checkall").click(function(){
						if(esc(this).is(":checked")){
							esc('.table-content tbody input[type="checkbox"]').each(function(){
								esc(this).prop('checked', true);
							});
							if(esc("#delete").hasClass("disabled")){
								esc("#delete").removeClass("disabled");
							}
						}
						else {
							esc('.table-content tbody input[type="checkbox"]').each(function(){
								esc(this).prop('checked', false);
							});
							esc("#delete").addClass("disabled");
						}
					});
					esc('.table-content tbody input[type="checkbox"]').click(function(){
						var kt=false;
						var ktc = true;
						esc('.table-content tbody input[type="checkbox"]').each(function(){
							if(esc(this).is(":checked")){
								kt=true;
							}
							else {
								ktc = false;
							}
						});
						if(kt){
							if(esc("#delete").hasClass("disabled")){
								esc("#delete").removeClass("disabled");
							}
						}
						else{
							esc("#delete").addClass("disabled");
						}
						if(ktc){
							esc("input#checkall").prop('checked', true);
						}
						else {
							esc("input#checkall").prop('checked', false);
						}
					});
					esc('span#delete').click(function(){
						if(!esc(this).hasClass("disabled")){
							esc(".table-content > form").submit();
						}
					});
					esc("span.status").click(function(){
						var id = esc(this).parent().parent().children(".col-checkbox").children('input[type="checkbox"]').attr("value");
						$.post( "{base_url()}admin/report/publish/"+id, function( data ) {
							location.reload();
						});
					});
					esc("a#loading").click(function(){
						esc("span.loading").css("display","inline-block");
						setTimeout(function(){
							esc("span.loading").css("display","none");
						}, 4000);
					});
					esc(".search button").click(function(){
						var isKeyword = "";
						var isSearch = "";
						isKeyword = document.getElementById('keyword').value;
						isSearch = document.getElementById('search').value;
						//dòng này bị sai/ if(isKeyword != '' && isSearch == "search")
						if(isSearch == "search")
						{
							isAddress = '{base_url()}admin/report/keyword/' + isKeyword;
							window.location.href = isAddress;
						}
					});
				</script>
			</form>
		</div>
	</div>
</div>