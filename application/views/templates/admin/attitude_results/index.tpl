<div class="pathway">
	<ul>
		<li>
			<i class="fa fa-home" aria-hidden="true"></i>
			<a href="{base_url()}admin">Trang chủ</a>
			<i class="fa fa-angle-right" aria-hidden="true"></i>
		</li>
		<li>
			<span>Kết quả đánh giá</span>
		</li>
	</ul>
</div>
<div class="body-content">
	<div class="body-content-header">
		<h1 class="content-title">Kết quả đánh giá</h1>
	</div>
	<div class="body-content-body">
		<h2 class="table-title">
			<span><i class="fa fa-folder-open" aria-hidden="true"></i> Danh sách đánh giá</span>
		</h2>
		<div class="table-content">
			<div class="table-control-heder">
				<div class="row-fluid">
					<div class="control-left">
						{if $session.title != 'ADM'}
						<a class="button" href="{base_url()}admin/attitude_results/add"><i class="fa fa-plus" aria-hidden="true"></i> Đánh giá ngoại lệ</a>
						{/if}
					</div>
					<div class="control-right">
						<div class="selectbox">
							<span>Hiển thị: </span>
							<span class="display-value limit" style="min-width: 75px;">
								<span>{$session['limit']}</span>
								<ul>
									<li>5</li>
									<li>10</li>
									<li>20</li>
									<li>50</li>
									<li>100</li>
								</ul>
							</span>
						</div>
						<script>
							esc(".display-value.limit > span").click(function(){
								esc(this).toggleClass("active");
								esc(this).parent().children("ul").slideToggle();
							});
							esc(".selectbox > .display-value.limit > ul > li").click(function(){
								var value = esc(this).text();
								$.get( "attitude_results?limit="+value , function( data ) {
									window.location.href="{base_url()}admin/attitude_results";
								});
							});
						</script>
					</div>
				</div>
				<div class="row-fluid">
					
				</div>
				<div class="search">
						<input type="text" id="keyword" name="keyword" placeholder="Nhập tên cần tìm!" />
						<div class="group-control" style="display: inline-block; text-align: left;">
							<select name="status" id="status">
								<option value="">-- Trạng thái --</option>
								<option value="waiting">Chờ duyệt</option>
								<option value="rejected">Đánh giá lại</option>
								<option value="confirmed">Đã duyệt</option>
							</select>
							<div class="selectbox onlyselectbox">
								<span class="display-value">
									<span>-- Trạng thái --</span>
									<ul>
										<li value="" class="active">-- Trạng thái --</li>
										<li value="waiting">Chờ duyệt</li>
										<li value="rejected">Đánh giá lại</li>
										<li value="confirmed">Đã duyệt</li>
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
			<form action="{base_url()}admin/attitude_results/confirmed" method="post">
				<table>
					<thead>
						<th class="col-checkbox"><input type="checkbox" name="checkall" id="checkall"/></th>
						<th>Nhân viên</th>
						<th class="col-min">Mã NV</th>
						<th class="col-min">Nhóm</th>
						{if $session.title != 'ADM'}
						<th class="col-min">Điểm</th>
						<th class="col-min">Xếp loại</th>
						{/if}
						<th class="col-status">Trạng thái</th>
					</thead>
					<tbody>
						{foreach from=$attitude_rs key=k item=v}
						<tr>
							<td class="col-checkbox"><input type="checkbox" name="check[]" id="check" value="{$v.user_id}"/></td>
							<td>{if ($v.attit < 2 || $v.attit > 2) && $session.title != 'ADM'}<a href="{base_url()}admin/attitude_results/view/{$v.user_id}">{$v.name}</a>{else}{$v.name}{/if}</td>
							<td class="col-min">{$v.code}</td>
							<td class="col-min">{$v.title}</td>
							{if $session.title != 'ADM'}
							<td class="col-min">{$v.score}</td>
							<td class="col-status">
							{if $v.attit == 1 || $v.attit == 2 || $v.score > 0 }
								<span class="status{if $v.score>=161} published{else}{if $v.score<160} unpublished{/if}{/if}">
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
							{/if}
							<td><span class="status {if $v.status}{if $v.status!='confirmed'}unpublished{else}published{/if}{else}unpublished{/if}">{if $v.status != ''}{$v.getstatus}{else}Chưa đánh giá{/if}</span></td>
						</tr>
						{/foreach}
					</tbody>
				</table>
				
				<div class="rejected-popup">
					<div class="rejected-popup-content">
						<div class="form-header">
							<h2 class="form-title">Lý do đánh giá lại</h2>
						</div>
						<div class="form-body">
							<div class="group-control">
								<textarea rows="7" name="why_rejected" id="why_rejected" placeholder="Lý do đánh giá lại"></textarea>
							</div>
							<div class="table-control-body">
								<div class="row-fluid">
									<div class="control-left">
										<a class="button disabled" id="rejected-ok" href="javascript:void(0);">Gửi</a>
									</div>
									<div class="control-right">
										<a class="button" id="rejected-cancel" href="javascript:void(0);">Hủy</a>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="rejected-popup-background" style="display: none"></div>
				</div>
				
				<div class="table-control-body">
					<div class="row-fluid">
						<div class="control-left">
							{if $session.title != 'ADM'}
							<span id="confirmed" class="button disabled"><i class="fa fa-check" aria-hidden="true"></i> Duyệt</span>
							<span id="rejected" class="button disabled"><i class="fa fa-check" aria-hidden="true"></i> Đánh giá lại</span>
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
							if(esc("#confirmed").hasClass("disabled")){
								esc("#confirmed").removeClass("disabled");
								esc("#rejected").removeClass("disabled");
							}
						}
						else {
							esc('.table-content tbody input[type="checkbox"]').each(function(){
								esc(this).prop('checked', false);
							});
							esc("#confirmed").addClass("disabled");
							esc("#rejected").addClass("disabled");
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
								esc("#rejected").removeClass("disabled");
							}
						}
						else{
							esc("#confirmed").addClass("disabled");
							esc("#rejected").addClass("disabled");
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
							esc(".table-content > form").attr("action","{base_url()}admin/attitude_results/confirmed");
							esc(".table-content > form").submit();
						}
					});
					esc('span#rejected').click(function(){
						if(!esc(this).hasClass("disabled")){
							esc(".table-content > form").attr("action","{base_url()}admin/attitude_results/rejected");
							var popup = esc(".rejected-popup .rejected-popup-content");
							var bgpopup = esc(".rejected-popup .rejected-popup-background");
							popup.show();
							var height = esc(window).height();
							var width = esc(window).width();
							var p_height = esc(popup).outerHeight();
							var p_width = esc(popup).outerWidth();
							popup.hide();
							if(height>p_height){
								esc(popup).css("top",(height-p_height)/2)
							}
							if(width>p_width){
								esc(popup).css("left",(width-p_width)/2)
							}
							bgpopup.show();
							popup.slideToggle();
							
						}
					});
					esc("#why_rejected").keyup(function(){
						if(esc(this).val()!=""){
							esc("#rejected-ok").removeAttr("disabled");
							esc("#rejected-ok").removeClass("disabled");
						}
						else{
							esc("#rejected-ok").attr('disabled','disabled');
							esc("#rejected-ok").addClass("disabled");
						}
					});
					esc('#rejected-ok').click(function(){
						if(!esc(this).hasClass("disabled")){
							esc(".table-content > form").submit();
						}
					});
					esc("#rejected-cancel").click(function(){
						var popup = esc(".rejected-popup .rejected-popup-content");
						var bgpopup = esc(".rejected-popup .rejected-popup-background");
						bgpopup.hide();
						popup.hide();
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
							isAddress = '{base_url()}admin/attitude_results/keyword/' + keyword + status;
							window.location.href = isAddress;
						}
					});
				</script>
			</form>
		</div>
	</div>
</div>