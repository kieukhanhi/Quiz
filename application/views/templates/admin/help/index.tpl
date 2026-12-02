<div class="pathway">
	<ul>
		<li>
			<i class="fa fa-home" aria-hidden="true"></i>
			<a href="{base_url()}admin">Trang chủ</a>
			<i class="fa fa-angle-right" aria-hidden="true"></i>
		</li>
		<li>
			<span>Hướng dẫn</span>
		</li>
	</ul>
</div>
<div class="body-content">
	<div class="body-content-header">
		<h1 class="content-title">Hướng dẫn</h1>
	</div>
	<div class="body-content-body">
		<h2 class="table-title">
			<span><i class="fa fa-folder-open" aria-hidden="true"></i> Hướng dẫn</span>
		</h2>
		<div class="table-content">
			<div class="table-control-heder">
				<div class="row-fluid">
					<div class="control-left">
						{if $session['title'] == 'HR' OR $session['title'] == 'SC' OR $session['title'] == 'HO'}
						<a class="button" href="{base_url()}admin/help/add"><i class="fa fa-plus" aria-hidden="true"></i> Thêm hướng dẫn</a>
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
									$.get( "{base_url()}admin/attitude_results?limit="+value , function( data ) {
										window.location.href="{base_url()}admin/user";
									});
								});
							</script>
						</div>
					</div>
				</div>
				<div class="row-fluid">
					
				</div>
				<div class="search">
						<input type="text" id="keyword" name="keyword" placeholder="Nhập tên cần tìm!" />
						<button type="submit" id="search" name="search" value="search" class="button" >Search</button>
				</div>
			</div>
			<form action="{base_url()}admin/help/delete" method="post">
				<table>
					<thead>
						<th class="col-checkbox"><input type="checkbox" name="checkall" id="checkall"/></th>
						<th class="col-min">Video</th>
						<th>Tiêu đề</th>
						<th>Miêu tả</th>
						<th class="col-min">Nhóm</th>
					</thead>
					<tbody>
						{foreach from=$help key=k item=v}
						<tr>
							<td class="col-checkbox"><input type="checkbox" name="check[]" id="check" value="{$v.id}"/></td>
							<td><a href="/video/{$v.video}" target="_blank"><i class="fa fa-video-camera" aria-hidden="true"></i>
 Xem video</a></td>
							<td>{if $session['title'] == 'HR' OR $session['title'] == 'SC' OR $session['title'] == 'HO'}<a href="{base_url()}admin/help/add/{$v.id}">{$v.title}</a>{else}{$v.title}{/if}</td>
							<td>{$v.note}</td>
							<td class="col-min">{if $v.gid == 3}Admin{else}{if $v.gid == 2}Quản lý{else}{if $v.gid == 1}Giám sát{else}Nhân viên{/if}{/if}{/if}</td>
						</tr>
						{/foreach}
					</tbody>
				</table>
				<div class="table-control-body">
					<div class="row-fluid">
						<div class="control-left">
							{if $session['title'] == 'HR' OR $session['title'] == 'SC'}
							<span id="del" class="button disabled"><i class="fa fa-trash-o" aria-hidden="true"></i> Xóa</span>
							{/if}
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
							if(esc("#del").hasClass("disabled")){
								esc("#del").removeClass("disabled");
							}
						}
						else {
							esc('.table-content tbody input[type="checkbox"]').each(function(){
								esc(this).prop('checked', false);
							});
							esc("#del").addClass("disabled");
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
							if(esc("#del").hasClass("disabled")){
								esc("#del").removeClass("disabled");
							}
						}
						else{
							esc("#del").addClass("disabled");
						}
						if(ktc){
							esc("input#checkall").prop('checked', true);
						}
						else {
							esc("input#checkall").prop('checked', false);
						}
					});
					esc('span#del').click(function(){
						if(!esc(this).hasClass("disabled")){
							esc(".table-content > form").submit();
						}
					});
				</script>
			</form>
		</div>
	</div>
</div>