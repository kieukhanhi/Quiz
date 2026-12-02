<?php
/* Smarty version 3.1.29, created on 2018-08-11 10:00:39
  from "/home/demoesc/domains/demo.esc.vn/public_html/danhgia1/application/views/templates/admin/user/index.tpl" */

if ($_smarty_tpl->smarty->ext->_validateCompiled->decodeProperties($_smarty_tpl, array (
  'has_nocache_code' => false,
  'version' => '3.1.29',
  'unifunc' => 'content_5b6e51578aea45_91028803',
  'file_dependency' => 
  array (
    '78a6fa22882740cc229143894bcf5b82ca1a738d' => 
    array (
      0 => '/home/demoesc/domains/demo.esc.vn/public_html/danhgia1/application/views/templates/admin/user/index.tpl',
      1 => 1533950575,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_5b6e51578aea45_91028803 ($_smarty_tpl) {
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
						<?php if ($_smarty_tpl->tpl_vars['session']->value['title'] == 'HR' || $_smarty_tpl->tpl_vars['session']->value['title'] == 'SC' || $_smarty_tpl->tpl_vars['session']->value['title'] == 'HO') {?>
						<a class="button" href="<?php echo base_url();?>
admin/user/add"><i class="fa fa-plus" aria-hidden="true"></i> Thêm nhân viên</a> |
						<a id="replay" class="button_orange" href="javascript:void(0);"><i class="fa fa-plus" aria-hidden="true"></i> Cho làm lại bài  <span class="loading" style="display:none;"><i class="fa fa-spinner fa-pulse fa-fw"></i></span></a> |
						<a id="replay-all" class="button_red" href="javascript:void(0);"><i class="fa fa-plus" aria-hidden="true"></i> Tất cả làm bài mới <span class="loading1" style="display:none;"><i class="fa fa-spinner fa-pulse fa-fw"></i></span></a>
						<?php }?>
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
admin/user";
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
admin/user/delete" method="post">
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
						<?php
$_from = $_smarty_tpl->tpl_vars['user']->value;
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
							<td class="col-checkbox"><input type="checkbox" name="check[]" id="check" value="<?php echo $_smarty_tpl->tpl_vars['v']->value['id'];?>
"/></td>
							<td><?php if ($_smarty_tpl->tpl_vars['session']->value['title'] != 'ADM') {?><a href="<?php echo base_url();?>
admin/user/view/<?php echo $_smarty_tpl->tpl_vars['v']->value['id'];?>
"><?php echo $_smarty_tpl->tpl_vars['v']->value['name'];?>
</a><?php } else {
echo $_smarty_tpl->tpl_vars['v']->value['name'];
}?></td>
							<td class="col-min"><?php echo $_smarty_tpl->tpl_vars['v']->value['code'];?>
</td>
							<td class="col-min"><?php echo $_smarty_tpl->tpl_vars['v']->value['title'];?>
</td>
							<td class="col-min"><?php echo $_smarty_tpl->tpl_vars['v']->value['location'];?>
</td>
							<td class="col-min col-done<?php if ($_smarty_tpl->tpl_vars['v']->value['done'] == 1) {?> active<?php }?>"><i class="fa fa-<?php if ($_smarty_tpl->tpl_vars['v']->value['done']) {?>check-circle<?php } else { ?>ban<?php }?>" aria-hidden="true"></i></td>
							<td class="col-min"><?php if ($_smarty_tpl->tpl_vars['v']->value['done'] == 1) {
echo $_smarty_tpl->tpl_vars['v']->value['starting_time'];
}?></td>
							<td class="col-min"><?php if ($_smarty_tpl->tpl_vars['v']->value['done'] == 1) {
echo $_smarty_tpl->tpl_vars['v']->value['time'];
}?></td>
							<td><span class="status <?php if ($_smarty_tpl->tpl_vars['v']->value['status']) {?>published<?php } else { ?>unpublished<?php }?>"><?php if ($_smarty_tpl->tpl_vars['v']->value['status'] == 'active') {?>Đang hoạt động<?php } else {
if ($_smarty_tpl->tpl_vars['v']->value['status'] == 'maternity') {?>Thai sản<?php } else {
if ($_smarty_tpl->tpl_vars['v']->value['status'] == 'inactive') {?>Đang tạm dừng<?php } else {
if ($_smarty_tpl->tpl_vars['v']->value['status'] == 'pregnant') {?>Đang có thai<?php } else { ?>Loading...<?php }
}
}
}?></span></td>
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
							<?php if ($_smarty_tpl->tpl_vars['session']->value['title'] != 'ADM') {?>
							<span id="confirmed" class="button disabled"><i class="fa fa-trash-o" aria-hidden="true"></i> Xóa</span>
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
							$.get( "<?php echo base_url();?>
admin/user/replay/"+ids+"/user", function( data ) {
								esc("span.loading").css("display","none");
								location.reload();
							});
						}
					});
					esc("#replay-all").click(function(){
						var r = confirm("Bạn đã chắc chắn cho tất cả nhân viên làm lại bài mới! Lưu ý: Vui lòng xem lại đợt đánh giá mới đã tạo chưa trước khi cho làm mới.");
						if (r == true) {
							esc("span.loading1").css("display","inline-block");
							$.get( "<?php echo base_url();?>
admin/user/replay/all", function( data ) {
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
							isAddress = '<?php echo base_url();?>
admin/user/keyword/' + keyword + status + done + keynhom;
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
