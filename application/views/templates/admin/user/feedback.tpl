<div class="pathway">
	<ul>
		<li>
			<i class="fa fa-home" aria-hidden="true"></i>
			<a href="{base_url()}admin">Trang chủ</a>
			<i class="fa fa-angle-right" aria-hidden="true"></i>
		</li>
		<li>
			<span>Danh sách phản hồi</span>
		</li>
	</ul>
</div>
<div class="body-content">
	<div class="body-content-header">
		<h1 class="content-title">Danh sách phản hồi</h1>
	</div>
	<div class="body-content-body">
		<h2 class="table-title">
			<span><i class="fa fa-folder-open" aria-hidden="true"></i> Danh sách phản hồi</span>
		</h2>
		<div class="table-content">
			<div class="table-control-heder">
				<div class="row-fluid">
					<div class="control-left">
						<span id="replay" class="button_orange"><i class="fa fa-plus" aria-hidden="true"></i> Cho làm bài lại</span>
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
									$.get( "{base_url()}admin/quizzes_cate?limit="+value , function( data ) {
										window.location.href="{base_url()}admin/user/feedback";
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
						<div class="group-control" style="display: inline-block; text-align: left;">
							<select name="status" id="status">
								<option value="">-- Trạng thái --</option>
								<option value="0">Chưa xem</option> 
								<option value="1">Đã xem</option>
							</select>
							<div class="selectbox onlyselectbox">
								<span class="display-value">
									<span>-- Trạng thái --</span>
									<ul>
										<li value="" class="active">-- Trạng thái --</li>
										<li value="0">Chưa xem</li> 
										<li value="1">Đã xem</li> 
									</ul>
								</span>
							</div>
							<script>
								esc(".search .display-value > span").click(function(){
									esc(this).toggleClass("active");
									esc(this).parent().children("ul").slideToggle();
								});
								esc(".search .selectbox > .display-value > ul > li").click(function(){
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
						<button type="submit" id="search" name="search" value="search" class="button" >Search</button>
				</div>
			</div>
			<form method="post">
				<table>
					<thead>
						<th class="col-checkbox"><input type="checkbox" name="checkall" id="checkall"/></th>
						<th>Nhân viên</th>
						<th class="col-min">mã nhân viên</th>
						<th class="col-min">Nhóm</th>
						<th class="col-min">Phone</th>
						<th class="col-min">Email</th>
						<th class="col-min">Ngày gửi</th>
						<th class="col-status">Trạng thái</th>
					</thead>
					<tbody>
						{foreach from=$feedback key=k item=v}
						<tr>
							<td class="col-checkbox"><input type="checkbox" name="check[]" id="check" value="{$v.fbid}"/></td>
							<td><a href="{base_url()}admin/user/viewfeed/{$v.fbid}">{$v.name}</a></td>
							<td class="col-min">{$v.code}</td>
							<td class="col-min">{$v.gid}</td>
							<td class="col-min">{$v.phone}</td>
							<td class="col-min">{$v.email}</td>
							<td class="col-min">{$v.fbdate}</td>
							<td><span class="status {if $v.fbstatus}published{else}unpublished{/if}">{if $v.fbstatus}Đã xem{else}Chưa xem{/if}</span></td>
						</tr>
						{/foreach}
					</tbody>
				</table>
				<div class="table-control-body">
					<div class="row-fluid">
						<div class="control-left">
							<span id="confirmed" class="button disabled"><i class="fa fa-trash-o" aria-hidden="true"></i> Xóa</span>
						</div>
						<div class="control-right">
							<div class="pagination">
								{$linkPage}
							</div>
						</div>
					</div>
				</div>
				<script>
					esc("#replay").click(function(){
						var ids = "";$count = 0;
						esc('.table-content tbody input[type="checkbox"]').each(function(){
							if(esc(this).is(":checked")){
								if($count==0){
									ids = esc(this).val();
								}
								else {
									ids += "-"+esc(this).val();
								}
								$count++;
							}
						});
						if(ids != ""){
							$.get( "{base_url()}admin/user/replay/"+ids+"/feedback", function( data ) {
								location.reload();
							});
						}
					});
					esc("input#checkall").click(function(){
						if(esc(this).is(":checked")){
							esc('.table-content tbody input[type="checkbox"]').each(function(){
								esc(this).prop('checked', true);
							});
							if(esc("#confirmed").hasClass("disabled")){
								esc("#confirmed").removeClass("disabled");
							}
						}
						else {
							esc('.table-content tbody input[type="checkbox"]').each(function(){
								esc(this).prop('checked', false);
							});
							esc("#confirmed").addClass("disabled");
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
							if(esc("#confirmed").hasClass("disabled")){
								esc("#confirmed").removeClass("disabled");
							}
						}
						else{
							esc("#confirmed").addClass("disabled");
						}
						if(ktc){
							esc("input#checkall").prop('checked', true);
						}
						else {
							esc("input#checkall").prop('checked', false);
						}
					});
					esc('span#confirmed').click(function(){
						if(!esc(this).hasClass("disabled")){
							esc(".table-content > form").submit();
						}
					});
					esc("span.status").click(function(){
						var id = esc(this).parent().parent().children(".col-checkbox").children('input[type="checkbox"]').attr("value");
						$.post( "{base_url()}admin/attitude_results/publish/"+id, function( data ) {
							location.reload();
						});
					});
					esc(".search button").click(function(){
						var isKeyword = "";
						var isSearch = "";
						isKeyword = document.getElementById('keyword').value;
						isSearch = document.getElementById('search').value;
						isStatus = document.getElementById('status').value;
						if(isStatus != ''){
							var status = '/status/'+isStatus;
						}else{
							var status = '';
						}
						if(isKeyword != ''){
							var keyword = isKeyword;
						}else{
							var keyword = 'all';
						}
						if(isSearch == "search")
						{
							isAddress = '{base_url()}admin/user/feedback/keyword/' + keyword + status;
							window.location.href = isAddress;
						}
					});
				</script>
			</form>
		</div>
	</div>
</div>