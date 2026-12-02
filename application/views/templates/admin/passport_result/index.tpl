<div class="pathway">
	<ul>
		<li>
			<i class="fa fa-home" aria-hidden="true"></i>
			<a href="{base_url()}admin">Trang chủ</a>
			<i class="fa fa-angle-right" aria-hidden="true"></i>
		</li>
		<li>
			<span>Kết quả H&S Passport</span>
		</li>
	</ul>
</div>
<div class="body-content">
	<div class="body-content-header">
		<h1 class="content-title">Kết quả H&S Passport</h1>
	</div>
	<div class="body-content-body">
		<h2 class="table-title">
			<span><i class="fa fa-folder-open" aria-hidden="true"></i> Danh sách H&S Passport</span>
		</h2>
		<div class="table-content">
			<div class="table-control-heder">
				<div class="row-fluid">
					<div class="control-left">
						<a class="button" href="{$export}">Xuất Excel</a>
						<a class="button" href="{base_url()}admin/passport_result/subexport">Xuất Excel Mục 3</a>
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
								$.get( "{base_url()}admin/passport_result?limit="+value , function( data ) {
									window.location.href="{base_url()}admin/passport_result";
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
							<select name="time1" id="time1">
								<option value="">Lần 1</option>
								<option value="passed">Đạt</option>
								<option value="failed">Chưa đạt</option>
							</select>
							<div class="selectbox onlyselectbox">
								<span class="display-value">
									<span>Lần 1</span>
									<ul>
										<li value="" class="active">Lần 1</li>
										<li value="passed">Đạt</li>
										<li value="failed">Chưa đạt</li>
									</ul>
								</span>
							</div>
						</div>
						<div class="group-control" style="display: inline-block; text-align: left;">
							<select name="time2" id="time2">
								<option value="">Lần 2</option>
								<option value="passed">Đạt</option>
								<option value="failed">Chưa đạt</option>
							</select>
							<div class="selectbox onlyselectbox">
								<span class="display-value">
									<span>Lần 2</span>
									<ul>
										<li value="" class="active">Lần 2</li>
										<li value="passed">Đạt</li>
										<li value="failed">Chưa đạt</li>
									</ul>
								</span>
							</div>
						</div>
						<div class="group-control" style="display: inline-block; text-align: left;">
							<select name="feedback" id="feedback">
								<option value="">Trao đổi</option>
								<option value="true">Có</option>
								<option value="false">Không</option>
							</select>
							<div class="selectbox onlyselectbox">
								<span class="display-value">
									<span>Trao đổi</span>
									<ul>
										<li value="" class="active">Trao đổi</li>
										<li value="true">Có</li>
										<li value="false">Không</li>
									</ul>
								</span>
							</div>
						</div>
						<div class="group-control" style="display: inline-block; text-align: left;">
							<select name="year" id="year">
								{foreach from=$years key=$k item=$v}
								<option value="{$v}">{$v}</option>
								{/foreach}
							</select>
							<div class="selectbox onlyselectbox">
								<span class="display-value">
									<span>{$years[0]}</span>
									<ul>
										{foreach from=$years key=$k item=$v}
										<li value="{$v}"{if !$k} class="active"{/if}>{$v}</li>
										{/foreach}
									</ul>
								</span>
							</div>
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
						<button type="submit" id="search" name="search" value="search" class="button" >Search</button>
				</div>
			</div>
			<form action="{base_url()}admin/passport_result/confirmed" method="post">
				<table>
					<thead>
						<th class="col-checkbox"><input type="checkbox" name="checkall" id="checkall"/></th>
						<th>Nhân viên</th>
						<th class="col-min">Mã NV</th>
						<th class="col-min">Nhóm</th>
						<th class="col-min">Lần 1</th>
						<th class="col-min">Lần 2</th>
						<th class="col-min">Trao đổi</th>
					</thead>
					<tbody>
						{foreach from=$user key=k item=v}
						<tr>
							<td class="col-checkbox"><input type="checkbox" name="check[]" id="check" value="{$v.user_id}"/></td>
							<td><a href="{base_url()}admin/passport_result/view/{$v.user_id}/{$year}">{$v.name}</a></td>
							<td class="col-min">{$v.code}</td>
							<td class="col-min">{$v.title}</td>
							<td class="col-min">{if $v.time1_status}<span style="color: #62bd18; font-size: 19px; vertical-align: middle"><i class="fa fa-check-circle" aria-hidden="true"></i></span>{else}<span style="color: #ff0000; font-size: 19px; vertical-align: middle"><i class="fa fa-ban" aria-hidden="true"></i></span>{/if}{if $v.time1_failed}<span style="vertical-align: middle"> - </span><span style="color: #ff0000; vertical-align: middle">({$v.time1_failed})</span>{/if}</td>
							<td class="col-min">{if isset($v.time2_status) && $v.time2_status}<span style="color: #62bd18; font-size: 19px; vertical-align: middle"><i class="fa fa-check-circle" aria-hidden="true"></i></span>{else}<span style="color: #ff0000; font-size: 19px; vertical-align: middle"><i class="fa fa-ban" aria-hidden="true"></i></span>{/if}{if isset($v.time2_failed) && $v.time2_failed}<span style="vertical-align: middle"> - </span><span style="color: #ff0000; vertical-align: middle">({$v.time2_failed}){/if}</td>
							<td class="col-min">{if $v.feedback}<span style="color: #8a6d3b; font-size: 19px; vertical-align: middle"><i class="fa fa-exclamation-circle" aria-hidden="true"></i></span>{else}<span style="color: #62bd18; font-size: 19px; vertical-align: middle"><i class="fa fa-check-circle" aria-hidden="true"></i></span>{/if}</td>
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
					esc(".search button").click(function(){
						var isKeyword = "";
						var isSearch = "";
						isKeyword = document.getElementById('keyword').value;
						isSearch = document.getElementById('search').value;
						isYear = document.getElementById('year').value;
						isTime1 = document.getElementById('time1').value;
						isTime2 = document.getElementById('time2').value;
						isFeedback = document.getElementById('feedback').value;
						if(isYear != ''){
							var year = '/year/'+isYear;
						}else{
							var year = '';
						}
						if(isTime1 != ''){
							var time1 = '/time1/'+isTime1;
						}else{
							var time1 = '';
						}
						if(isTime2 != ''){
							var time2 = '/time2/'+isTime2;
						}else{
							var time2 = '';
						}
						if(isFeedback != ''){
							var feedback = '/feedback/'+isFeedback;
						}else{
							var feedback = '';
						}
						if(isKeyword != ''){
							var keyword = isKeyword;
						}else{
							var keyword = 'all';
						}
						if(isSearch == "search")
						{
							isAddress = '{base_url()}admin/passport_result/keyword/' + keyword + year + time1 + time2 + feedback + '/page';
							window.location.href = isAddress;
						}
					});
				</script>
			</form>
		</div>
	</div>
</div>