<div class="pathway">
	<ul>
		<li>
			<i class="fa fa-home" aria-hidden="true"></i>
			<a href="{base_url()}admin">Trang chủ</a>
			<i class="fa fa-angle-right" aria-hidden="true"></i>
		</li>
		<li>
			<span>Quản lý email</span>
		</li>
	</ul>
</div>
<div class="body-content">
	<div class="body-content-header">
		<h1 class="content-title">Gửi email nhân viên</h1>
	</div>
	<div class="body-content-body">
		<h2 class="table-title">
			<span><i class="fa fa-folder-open" aria-hidden="true"></i> Gửi email nhân viên</span>
		</h2>
		<div class="table-content">
			<div class="table-control-heder">
				<div class="row-fluid">
					<div class="control-left">
						<a id="show_load" class="button" href="javascript:void(0);"><i class="fa fa-paper-plane" aria-hidden="true"></i> Gửi email</a>
						<span class="loading" style="display:none;"><i class="fa fa-spinner fa-pulse fa-fw"></i></span>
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
									$.get( "quizzes_cate?limit="+value , function( data ) {
										window.location.href="{base_url()}admin/email";
									});
								});
							</script>
						</div>
					</div>
				</div>
				<div class="search">
						<input type="text" id="keyword" name="keyword" placeholder="Nhập tên" />
						<div class="group-control" style="display: inline-block; text-align: left;">
							<select name="status" id="status">
								<option value="">-- Chọn --</option>
								<option value="1">Chưa gửi email</option> 
								<option value="2">Đã gửi email</option> 
								<option value="3">Chưa nhận email</option>
								<option value="4">Đã nhận email</option>
							</select>
							<div class="selectbox onlyselectbox">
								<span class="display-value">
									<span>-- Chọn --</span>
									<ul>
										<li value="" class="active">-- Chọn --</li>
										<li value="1">Chưa gửi email</li> 
										<li value="2">Đã gửi email</li> 
										<li value="3">Chưa nhận email</li>
										<li value="4">Đã nhận email</li>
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
			<form action="{base_url()}admin/email/send" id="form_email" method="post">
				<table>
					<thead>
						<th class="col-status">Mã nhân viên</th>
						<th>Họ tên</th>
						<th class="col-min">Title</th>
						<th>Gửi email</th>
						<th>Đã nhận</th>
					</thead>
					<tbody>
						{foreach from=$email key=k item=v}
						<tr>
							<td align="center">{$v.code}</td>
							<td align="left"><a href="{base_url()}admin/email/view/{$v.id}">{$v.name}</a></td>
							<td align="center">{$v.title}</td>
							<td class="col-min col-done{if $v.send_email == 1} active{/if}"><i class="fa fa-{if $v.send_email}check-circle{else}ban{/if}" aria-hidden="true"></i></td>
							<td class="col-min col-done{if $v.received == 1} active{/if}"><i class="fa fa-{if $v.received}check-circle{else}...{/if}" aria-hidden="true"></i></td>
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
				<div class="rejected-popup">
					<div class="rejected-popup-content">
						<div class="form-header">
							<h2 class="form-title">Gửi email</h2>
						</div>
						<div class="form-body">
							<div class="group-control">
								<label for="level">Nhóm</label>
								<select name="level">
									{foreach from=$group key=k item=v}
									<option value="{$v.gid}">{$v.code}</option>
									{/foreach}
								</select>
								<div class="selectbox onlyselectbox">
									<span class="display-value">
										<span>{$group[0].code}</span>
										<ul>
											{foreach from=$group key=k item=v}
											<li value="{$v.gid}">{$v.code}</li>
											{/foreach}
										</ul>
									</span>
								</div>
							</div>
							<div class="group-control input-content">
								<label for="email_quantity">Số lượng <i style="font-size:12px">(* Tối đa gửi đi 100 email.)</i></label>
								<input max="100" min="0" type="number" name="email_quantity" id="email_quantity"/>
							</div>
							<div class="group-control input-content">
								<label for="email_subject">Tiêu đề</label>
								<input name="email_subject" id="email_subject"/>
							</div>
							<div class="group-control input-content">
								<label for="email_body">Nội dung</label>
								<textarea rows="3" name="email_body" id="email_body"></textarea>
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
				<script>
					esc("#email_quantity").change(function(){
						var value = esc(this).val();
						var max = esc(this).attr("max");
						var min = esc(this).attr("min");
						if(value > max){
							esc(this).val(max);
						}
						else{
							if(value < min){
								esc(this).val(min);
							}
						}
					});
					esc(".rejected-popup .display-value > span").click(function(){
						esc(this).toggleClass("active");
						esc(this).parent().children("ul").slideToggle();
					});
					esc(".rejected-popup .selectbox > .display-value > ul > li").click(function(){
						esc(this).parent().children("li").removeClass("active");
						esc(this).addClass("active");
						var value = esc(this).attr("value");
						var text = esc(this).text();
						esc(this).parent().parent().children("span").text(text);
						esc(this).parent().parent().parent().parent().children("select").val(value);
						esc(this).parent().slideToggle();
					});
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
					esc('a#show_load').click(function(){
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
					});
					esc(".rejected-popup-content > .form-body > .group-control.input-content > *:last-child").keyup(function(){
						var kt = true;
						esc(".rejected-popup-content > .form-body > .group-control.input-content > *:last-child").each(function(){
							if(!esc(this).val()){
								kt=false;
							}
						});
						if(kt){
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
							esc("#form_email").submit();
						}
					});
					esc("#rejected-cancel").click(function(){
						var popup = esc(".rejected-popup .rejected-popup-content");
						var bgpopup = esc(".rejected-popup .rejected-popup-background");
						bgpopup.hide();
						popup.hide();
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
							isAddress = '{base_url()}admin/email/keyword/' + keyword + status;
							window.location.href = isAddress;
						}
					});
				</script>
			</form>
		</div>
	</div>
</div>