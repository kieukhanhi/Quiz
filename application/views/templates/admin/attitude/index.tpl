<div class="pathway">
	<ul>
		<li>
			<i class="fa fa-home" aria-hidden="true"></i>
			<a href="{base_url()}admin">Trang chủ</a>
			<i class="fa fa-angle-right" aria-hidden="true"></i>
		</li>
		<li>
			<span>Đánh giá</span>
		</li>
	</ul>
</div>
<div class="body-content">
	<div class="body-content-header">
		<h1 class="content-title">Đánh giá</h1>
	</div>
	<div class="body-content-body">
		<h2 class="table-title">
			<span><i class="fa fa-folder-open" aria-hidden="true"></i> Danh sách đánh giá</span>
		</h2>
		<div class="table-content">
			<div class="table-control-heder">
				<div class="row-fluid">
					<div class="control-left" style="display:none">
						{if $button_reset}
						<a class="button" href="{base_url()}admin/attitude/reset"><i class="fa fa-plus" aria-hidden="true"></i> Khởi tạo lại</a>
						{/if}
					</div>
					<div class="control-right">
						<div class="selectbox">
							<span>Hiển thị: </span>
							<span class="display-value" style="min-width: 75px;">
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
								esc(".display-value > span").click(function(){
									esc(this).toggleClass("active");
									esc(this).parent().children("ul").slideToggle();
								});
								esc(".selectbox > .display-value > ul > li").click(function(){
									var value = esc(this).text();
									$.get( "attitude?limit="+value , function( data ) {
										window.location.href="{base_url()}admin/attitude";
									});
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
			<form action="{base_url()}admin/attitude/delete" method="post">
				<table>
					<thead>
						<th class="col-checkbox"><input type="checkbox" name="checkall" id="checkall"/></th>
						<th>Nhân viên</th>
						<th class="col-min">Mã NV</th>
						<th class="col-min">Nhóm</th>
						<th class="col-min">Làm bài</th>
						<th class="col-min">Điểm Test</th>
						<th class="col-min">Điểm ĐG</th>
						<th class="col-min">Xếp loại</th>
						<th class="col-status">Trạng thái</th>
					</thead>
					<tbody>
						{foreach from=$attitude key=k item=v}

						<tr>
							<td class="col-checkbox"><input type="checkbox" name="check[]" id="check" value="{$v.user_id}"/></td>
							<td>{if $v.attit == 0 || $v.attit == 3}<a href="{base_url()}admin/attitude/view/{$v.user_id}">{$v.name}</a>{else}{$v.name}{/if}</td>
							<td class="col-min">{$v.code}</td>
							<td class="col-min">{$v.title}</td>
							<td class="col-min col-done{if $v.done == 1} active{/if}"><i class="fa fa-{if $v.done}check-circle{else}ban{/if}" aria-hidden="true"></i></td>
							<td class="col-min">{if $v.diem != '' }{$v.diem}/50{else}<i class="fa fa-spinner fa-pulse fa-fw"></i>{/if}</td>
							<td class="col-min">{if $v.attit == 1 || $v.attit == 2 }{$v.score}{else}<i class="fa fa-spinner fa-pulse fa-fw"></i>{/if}</td>
							<td class="col-status">
								{if $v.attit == 1 || $v.attit == 2 }<span class="status{if $v.score>=161} published{else}{if $v.score<160} unpublished{/if}{/if}">
									{if $v.score>=161}Luôn luôn
										{else}{if $v.score>=81}Thỉnh thoảng
											
												{else}Không bao giờ
											
										{/if}
									{/if}
								</span>
								{else}
								<i class="fa fa-spinner fa-pulse fa-fw"></i>
								{/if}
							</td>
							<td class="col-status"><span class="status {if $v.attit != 2 }un{/if}published">{if $v.attit == 0}Chưa đánh giá{else if $v.attit == 1}Chờ duyệt{else if $v.attit == 2}Đã duyệt{else if $v.attit == 3}Đánh giá lại{/if}</span></td>
						</tr>
						
						{/foreach}
					</tbody>
				</table>
				<div class="table-control-body">
					<div class="row-fluid">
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
					esc(".search button").click(function(){
						var isKeyword = "";
						var isSearch = "";
						isKeyword = document.getElementById('keyword').value;
						isSearch = document.getElementById('search').value;
						if(isKeyword != '' && isSearch == "search")
						{
							isAddress = '{base_url()}admin/attitude/keyword/' + isKeyword;
							window.location.href = isAddress;
						}
					});
				</script>
			</form>
		</div>
	</div>
</div>