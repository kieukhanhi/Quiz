<?php
/* Smarty version 3.1.29, created on 2017-03-31 10:54:16
  from "/home/danhgia/domains/joblinks.idn.vn/public_html/demo/application/views/templates/admin/attitude_results/index.tpl" */

if ($_smarty_tpl->smarty->ext->_validateCompiled->decodeProperties($_smarty_tpl, array (
  'has_nocache_code' => false,
  'version' => '3.1.29',
  'unifunc' => 'content_58ddd2e805e378_13813551',
  'file_dependency' => 
  array (
    'e466433f2bb63249e72ba6e9665af319a5bdc76c' => 
    array (
      0 => '/home/danhgia/domains/joblinks.idn.vn/public_html/demo/application/views/templates/admin/attitude_results/index.tpl',
      1 => 1487999113,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_58ddd2e805e378_13813551 ($_smarty_tpl) {
?>
<div class="pathway">
	<ul>
		<li>
			<i class="fa fa-home" aria-hidden="true"></i>
			<a href="<?php echo base_url();?>
admin">Trang chủ</a>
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
						<?php if ($_smarty_tpl->tpl_vars['session']->value['title'] != 'ADM') {?>
						<a class="button" href="<?php echo base_url();?>
admin/attitude_results/add"><i class="fa fa-plus" aria-hidden="true"></i> Đánh giá ngoại lệ</a>
						<?php }?>
					</div>
					<div class="control-right">
						<div class="selectbox">
							<span>Hiển thị: </span>
							<span class="display-value limit" style="min-width: 75px;">
								<span><?php echo $_smarty_tpl->tpl_vars['session']->value['limit'];?>
</span>
								<ul>
									<li>5</li>
									<li>10</li>
									<li>20</li>
									<li>50</li>
									<li>100</li>
								</ul>
							</span>
						</div>
						<?php echo '<script'; ?>
>
							esc(".display-value.limit > span").click(function(){
								esc(this).toggleClass("active");
								esc(this).parent().children("ul").slideToggle();
							});
							esc(".selectbox > .display-value.limit > ul > li").click(function(){
								var value = esc(this).text();
								$.get( "attitude_results?limit="+value , function( data ) {
									window.location.href="<?php echo base_url();?>
admin/attitude_results";
								});
							});
						<?php echo '</script'; ?>
>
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
							<?php echo '<script'; ?>
>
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
							<?php echo '</script'; ?>
>
						</div>
						<button type="submit" id="search" name="search" value="search" class="button" >Search</button>
				</div>
			</div>
			<form action="<?php echo base_url();?>
admin/attitude_results/confirmed" method="post">
				<table>
					<thead>
						<th class="col-checkbox"><input type="checkbox" name="checkall" id="checkall"/></th>
						<th>Nhân viên</th>
						<th class="col-min">Mã NV</th>
						<th class="col-min">Nhóm</th>
						<?php if ($_smarty_tpl->tpl_vars['session']->value['title'] != 'ADM') {?>
						<th class="col-min">Điểm</th>
						<th class="col-min">Xếp loại</th>
						<?php }?>
						<th class="col-status">Trạng thái</th>
					</thead>
					<tbody>
						<?php
$_from = $_smarty_tpl->tpl_vars['attitude_rs']->value;
if (!is_array($_from) && !is_object($_from)) {
settype($_from, 'array');
}
$__foreach_v_0_saved_item = isset($_smarty_tpl->tpl_vars['v']) ? $_smarty_tpl->tpl_vars['v'] : false;
$__foreach_v_0_saved_key = isset($_smarty_tpl->tpl_vars['k']) ? $_smarty_tpl->tpl_vars['k'] : false;
$_smarty_tpl->tpl_vars['v'] = new Smarty_Variable();
$_smarty_tpl->tpl_vars['k'] = new Smarty_Variable();
$_smarty_tpl->tpl_vars['v']->_loop = false;
foreach ($_from as $_smarty_tpl->tpl_vars['k']->value => $_smarty_tpl->tpl_vars['v']->value) {
$_smarty_tpl->tpl_vars['v']->_loop = true;
$__foreach_v_0_saved_local_item = $_smarty_tpl->tpl_vars['v'];
?>
						<tr>
							<td class="col-checkbox"><input type="checkbox" name="check[]" id="check" value="<?php echo $_smarty_tpl->tpl_vars['v']->value['user_id'];?>
"/></td>
							<td><?php if (($_smarty_tpl->tpl_vars['v']->value['attit'] < 2 || $_smarty_tpl->tpl_vars['v']->value['attit'] > 2) && $_smarty_tpl->tpl_vars['session']->value['title'] != 'ADM') {?><a href="<?php echo base_url();?>
admin/attitude_results/view/<?php echo $_smarty_tpl->tpl_vars['v']->value['user_id'];?>
"><?php echo $_smarty_tpl->tpl_vars['v']->value['name'];?>
</a><?php } else {
echo $_smarty_tpl->tpl_vars['v']->value['name'];
}?></td>
							<td class="col-min"><?php echo $_smarty_tpl->tpl_vars['v']->value['code'];?>
</td>
							<td class="col-min"><?php echo $_smarty_tpl->tpl_vars['v']->value['title'];?>
</td>
							<?php if ($_smarty_tpl->tpl_vars['session']->value['title'] != 'ADM') {?>
							<td class="col-min"><?php echo $_smarty_tpl->tpl_vars['v']->value['score'];?>
</td>
							<td class="col-status">
							<?php if ($_smarty_tpl->tpl_vars['v']->value['attit'] == 1 || $_smarty_tpl->tpl_vars['v']->value['attit'] == 2 || $_smarty_tpl->tpl_vars['v']->value['score'] > 0) {?>
								<span class="status<?php if ($_smarty_tpl->tpl_vars['v']->value['score'] >= 180) {?> published<?php } else {
if ($_smarty_tpl->tpl_vars['v']->value['score'] < 120) {?> unpublished<?php }
}?>">
									<?php if ($_smarty_tpl->tpl_vars['v']->value['score'] >= 280) {?>Thể hiện vượt trội
										<?php } else {
if ($_smarty_tpl->tpl_vars['v']->value['score'] >= 180) {?>Thể hiện tốt
											<?php } else {
if ($_smarty_tpl->tpl_vars['v']->value['score'] >= 120) {?>Có thể hiện
												<?php } else { ?>Cần cải thiện
											<?php }?>
										<?php }?>
									<?php }?>
								</span>
							<?php } else { ?>
								<i class="fa fa-spinner fa-pulse fa-fw"></i>
							<?php }?>
							</td>
							<?php }?>
							<td><span class="status <?php if ($_smarty_tpl->tpl_vars['v']->value['status']) {
if ($_smarty_tpl->tpl_vars['v']->value['status'] != 'confirmed') {?>unpublished<?php } else { ?>published<?php }
} else { ?>unpublished<?php }?>"><?php if ($_smarty_tpl->tpl_vars['v']->value['status'] != '') {
echo $_smarty_tpl->tpl_vars['v']->value['getstatus'];
} else { ?>Chưa đánh giá<?php }?></span></td>
						</tr>
						<?php
$_smarty_tpl->tpl_vars['v'] = $__foreach_v_0_saved_local_item;
}
if ($__foreach_v_0_saved_item) {
$_smarty_tpl->tpl_vars['v'] = $__foreach_v_0_saved_item;
}
if ($__foreach_v_0_saved_key) {
$_smarty_tpl->tpl_vars['k'] = $__foreach_v_0_saved_key;
}
?>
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
							<?php if ($_smarty_tpl->tpl_vars['session']->value['title'] != 'ADM') {?>
							<span id="confirmed" class="button disabled"><i class="fa fa-check" aria-hidden="true"></i> Duyệt</span>
							<span id="rejected" class="button disabled"><i class="fa fa-check" aria-hidden="true"></i> Đánh giá lại</span>
							<?php }?>
						</div>
						<div class="control-right">
							<div class="pagination">
								<?php echo $_smarty_tpl->tpl_vars['linkPage']->value;?>

							</div>
						</div>
					</div>
				</div>
				<?php echo '<script'; ?>
>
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
							esc(".table-content > form").attr("action","<?php echo base_url();?>
admin/attitude_results/confirmed");
							esc(".table-content > form").submit();
						}
					});
					esc('span#rejected').click(function(){
						if(!esc(this).hasClass("disabled")){
							esc(".table-content > form").attr("action","<?php echo base_url();?>
admin/attitude_results/rejected");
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
					<?php if ($_smarty_tpl->tpl_vars['session']->value['title'] != 'ADM') {?>
					esc("span.status").click(function(){
						var id = esc(this).parent().parent().children(".col-checkbox").children('input[type="checkbox"]').attr("value");
						$.post( "<?php echo base_url();?>
admin/attitude_results/publish/"+id, function( data ) {
							location.reload();
						});
					});
					<?php }?>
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
							isAddress = '<?php echo base_url();?>
admin/attitude_results/keyword/' + keyword + status;
							window.location.href = isAddress;
						}
					});
				<?php echo '</script'; ?>
>
			</form>
		</div>
	</div>
</div><?php }
}
