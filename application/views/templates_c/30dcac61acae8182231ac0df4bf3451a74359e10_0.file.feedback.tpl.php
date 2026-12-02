<?php
/* Smarty version 3.1.29, created on 2017-02-25 11:53:46
  from "/home/danhgia/domains/joblinks.idn.vn/public_html/demo/application/views/templates/admin/user/feedback.tpl" */

if ($_smarty_tpl->smarty->ext->_validateCompiled->decodeProperties($_smarty_tpl, array (
  'has_nocache_code' => false,
  'version' => '3.1.29',
  'unifunc' => 'content_58b10dda647bc1_76834527',
  'file_dependency' => 
  array (
    '30dcac61acae8182231ac0df4bf3451a74359e10' => 
    array (
      0 => '/home/danhgia/domains/joblinks.idn.vn/public_html/demo/application/views/templates/admin/user/feedback.tpl',
      1 => 1487998131,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_58b10dda647bc1_76834527 ($_smarty_tpl) {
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
							<?php echo '<script'; ?>
>
								esc(".display-value > span").click(function(){
									esc(this).toggleClass("active");
									esc(this).parent().children("ul").slideToggle();
								});
								esc(".selectbox > .display-value > ul > li").click(function(){
									var value = esc(this).text();
									$.get( "<?php echo base_url();?>
admin/quizzes_cate?limit="+value , function( data ) {
										window.location.href="<?php echo base_url();?>
admin/user/feedback";
									});
								});
							<?php echo '</script'; ?>
>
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
						<?php
$_from = $_smarty_tpl->tpl_vars['feedback']->value;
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
							<td class="col-checkbox"><input type="checkbox" name="check[]" id="check" value="<?php echo $_smarty_tpl->tpl_vars['v']->value['fbid'];?>
"/></td>
							<td><a href="<?php echo base_url();?>
admin/user/viewfeed/<?php echo $_smarty_tpl->tpl_vars['v']->value['fbid'];?>
"><?php echo $_smarty_tpl->tpl_vars['v']->value['name'];?>
</a></td>
							<td class="col-min"><?php echo $_smarty_tpl->tpl_vars['v']->value['code'];?>
</td>
							<td class="col-min"><?php echo $_smarty_tpl->tpl_vars['v']->value['gid'];?>
</td>
							<td class="col-min"><?php echo $_smarty_tpl->tpl_vars['v']->value['phone'];?>
</td>
							<td class="col-min"><?php echo $_smarty_tpl->tpl_vars['v']->value['email'];?>
</td>
							<td class="col-min"><?php echo $_smarty_tpl->tpl_vars['v']->value['fbdate'];?>
</td>
							<td><span class="status <?php if ($_smarty_tpl->tpl_vars['v']->value['fbstatus']) {?>published<?php } else { ?>unpublished<?php }?>"><?php if ($_smarty_tpl->tpl_vars['v']->value['fbstatus']) {?>Đã xem<?php } else { ?>Chưa xem<?php }?></span></td>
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
				<div class="table-control-body">
					<div class="row-fluid">
						<div class="control-left">
							<span id="confirmed" class="button disabled"><i class="fa fa-trash-o" aria-hidden="true"></i> Xóa</span>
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
							$.get( "<?php echo base_url();?>
admin/user/replay/"+ids+"/feedback", function( data ) {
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
						$.post( "<?php echo base_url();?>
admin/attitude_results/publish/"+id, function( data ) {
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
							isAddress = '<?php echo base_url();?>
admin/user/feedback/keyword/' + keyword + status;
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
