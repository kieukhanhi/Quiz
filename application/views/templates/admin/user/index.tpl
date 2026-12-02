<div class="pathway">
	<ul>
		<li>
			<i class="fa fa-home" aria-hidden="true"></i>
			<a href="{base_url()}admin">Trang chủ</a>
			<i class="fa fa-angle-right" aria-hidden="true"></i>
		</li>
		<li>
			<span>Danh sách nhân viên</span>
		</li>
	</ul>
</div>
<div class="body-content">
	<div class="body-content-header">
		<h1 class="content-title">Danh sách nhân viên</h1>
	</div>
	<div class="body-content-body">
		<h2 class="table-title">
			<span><i class="fa fa-folder-open" aria-hidden="true"></i> Danh sách nhân viên</span>
		</h2>
		<div class="table-content">
			<div class="table-control-heder">
				<div class="row-fluid">
					<div class="control-left">
						{if $session.title == 'HR' || $session.title == 'SC'|| $session.title == 'HO'}
						<a class="button" href="{base_url()}admin/user/add"><i class="fa fa-plus" aria-hidden="true"></i> Thêm nhân viên</a> |
						<a id="replay" class="button_orange" href="javascript:void(0);"><i class="fa fa-plus" aria-hidden="true"></i> Cho làm lại bài  <span class="loading" style="display:none;"><i class="fa fa-spinner fa-pulse fa-fw"></i></span></a> |
						<a id="replay-all" class="button_red" href="javascript:void(0);"><i class="fa fa-plus" aria-hidden="true"></i> Tất cả làm bài mới <span class="loading1" style="display:none;"><i class="fa fa-spinner fa-pulse fa-fw"></i></span></a>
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
									$.get( "{base_url()}admin/quizzes_cate?limit="+value , function( data ) {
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
						<input type="text" id="keynhom" name="keynhom" placeholder="Nhập nhóm cần tìm!" />
						<div class="group-control" style="display: inline-block; text-align: left;">
							<select name="done" id="done">
								<option value="">-- Trắc nghiệm --</option>
								<option value="1">Chưa làm bài</option>
								<option value="0">Đã làm bài</option>
							</select>
							<div class="selectbox onlyselectbox">
								<span class="display-value">
									<span>-- Trắc nghiệm --</span>
									<ul>
										<li value="0">Chưa làm bài</li>
										<li value="1">Đã làm bài</li>
									</ul>
								</span>
							</div>
						</div>
						<div class="group-control" style="display: inline-block; text-align: left;">
							<select name="status" id="status">
								<option value="">-- Trạng thái --</option>
								<option value="active">Đang hoạt động</option> 
								<option value="maternity">Thai sản</option> 
								<option value="inactive">Đang tạm dừng</option>
								<option value="pregnant">Đang có thai</option>
								<option value="course">Tham gia khóa học</option>
							</select>
							<div class="selectbox onlyselectbox">
								<span class="display-value">
									<span>-- Trạng thái --</span>
									<ul>
										<li value="" class="active">-- Trạng thái --</li>
										<li value="active">Đang hoạt động</li> 
										<li value="maternity">Thai sản</li> 
										<li value="inactive">Đang tạm dừng</li>
										<li value="pregnant">Đang có thai</li>
										<li value="course">Tham gia khóa học</li>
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
			<form action="{base_url()}admin/user/delete" method="post">
				<table>
					<thead>
						<th class="col-checkbox"><input type="checkbox" name="checkall" id="checkall"/></th>
						<th>Nhân viên</th>
						<th class="col-min">mã nhân viên</th>
						<th class="col-min">Nhóm</th>
						<th>Khu vực</th>
						<th class="col-min">Đã làm bài</th>
						<th class="col-min">Ngày làm bài</th>
						<th class="col-min">TG làm bài</th>
						<th class="col-status">Trạng thái</th>
					</thead>
					<tbody>
						{foreach from=$user key=k item=v}
						<tr>
							<td class="col-checkbox"><input type="checkbox" name="check[]" id="check" value="{$v.id}"/></td>
							<td>{if $session.title != 'ADM'}<a href="{base_url()}admin/user/view/{$v.id}">{$v.name}</a>{else}{$v.name}{/if}</td>
							<td class="col-min">{$v.code}</td>
							<td class="col-min">{$v.title}</td>
							<td class="col-min">{$v.location}</td>
							<td class="col-min col-done{if $v.done == 1} active{/if}"><i class="fa fa-{if $v.done}check-circle{else}ban{/if}" aria-hidden="true"></i></td>
							<td class="col-min">{if $v.done == 1}{$v.starting_time}{/if}</td>
							<td class="col-min">{if $v.done == 1}{$v.time}{/if}</td>
							<td><span class="status {if $v.status}published{else}unpublished{/if}">{if $v.status == 'active'}Đang hoạt động{else}{if $v.status == 'maternity'}Thai sản{else}{if $v.status == 'inactive'}Đang tạm dừng{else}{if $v.status == 'pregnant'}Đang có thai{else}Loading...{/if}{/if}{/if}{/if}</span></td>
						</tr>
						{/foreach}
					</tbody>
				</table>
				<div class="table-control-body">
					<div class="row-fluid">
						<div class="control-left">
							{if $session.title != 'ADM'}
							<span id="confirmed" class="button disabled"><i class="fa fa-trash-o" aria-hidden="true"></i> Xóa</span>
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
					esc("#replay").click(function(){
						esc("span.loading").css("display","inline-block");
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
							$.get( "{base_url()}admin/user/replay/"+ids+"/user", function( data ) {
								esc("span.loading").css("display","none");
								location.reload();
							});
						}
					});
					esc("#replay-all").click(function(){
						var r = confirm("Bạn đã chắc chắn cho tất cả nhân viên làm lại bài mới! Lưu ý: Vui lòng xem lại đợt đánh giá mới đã tạo chưa trước khi cho làm mới.");
						if (r == true) {
							esc("span.loading1").css("display","inline-block");
							$.get( "{base_url()}admin/user/replay/all", function( data ) {
								esc("a#loading").click(function(){
									esc("span.loading1").css("display","none");
								});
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
					{if $session.title != 'ADM'}
					esc("span.status").click(function(){
						var id = esc(this).parent().parent().children(".col-checkbox").children('input[type="checkbox"]').attr("value");
						$.post( "{base_url()}admin/attitude_results/publish/"+id, function( data ) {
							location.reload();
						});
					});
					{/if}
					esc(".search button").click(function(){
						var isKeyword = "";
						var isSearch = "";
						isKeyword = document.getElementById('keyword').value;
						isSearch = document.getElementById('search').value;
						isStatus = document.getElementById('status').value;
						isDone = document.getElementById('done').value;
						isNhom = document.getElementById('keynhom').value;
						if(isStatus != ''){
							var status = '/status/'+isStatus;
						}else{
							var status = '';
						}
						
						if(isDone != ''){
							var done = '/done/'+isDone;
						}else{
							var done = '';
						}
						
						if(isNhom != ''){
							var keynhom = '/keynhom/'+isNhom;
						}else{
							var keynhom = '';
						}
						
						if(isKeyword != ''){
							var keyword = isKeyword;
						}else{
							var keyword = 'all';
						}
						
						if(isSearch == "search")
						{
							isAddress = '{base_url()}admin/user/keyword/' + keyword + status + done + keynhom;
							window.location.href = isAddress;
						}
					});
					
				</script>
			</form>
		</div>
	</div>
</div>