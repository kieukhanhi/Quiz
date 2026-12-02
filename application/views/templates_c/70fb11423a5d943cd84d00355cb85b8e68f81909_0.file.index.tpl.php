<?php
/* Smarty version 3.1.29, created on 2017-03-21 14:22:00
  from "/home/danhgia/domains/joblinks.idn.vn/public_html/demo/application/views/templates/admin/attitude/index.tpl" */

if ($_smarty_tpl->smarty->ext->_validateCompiled->decodeProperties($_smarty_tpl, array (
  'has_nocache_code' => false,
  'version' => '3.1.29',
  'unifunc' => 'content_58d0d498e39975_14634870',
  'file_dependency' => 
  array (
    '70fb11423a5d943cd84d00355cb85b8e68f81909' => 
    array (
      0 => '/home/danhgia/domains/joblinks.idn.vn/public_html/demo/application/views/templates/admin/attitude/index.tpl',
      1 => 1487999171,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_58d0d498e39975_14634870 ($_smarty_tpl) {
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
						<?php if ($_smarty_tpl->tpl_vars['button_reset']->value) {?>
						<a class="button" href="<?php echo base_url();?>
admin/attitude/reset"><i class="fa fa-plus" aria-hidden="true"></i> Khởi tạo lại</a>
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
									$.get( "attitude?limit="+value , function( data ) {
										window.location.href="<?php echo base_url();?>
admin/attitude";
									});
								});
							<?php echo '</script'; ?>
>
						</div>
					</div>
				</div>
				<div class="search">
					<input type="text" id="keyword" name="keyword" placeholder="Nhập tên nhân viên" />
					<button type="submit" id="search" name="search" value="search" class="button" >Search</button>
				</div>
			</div>
			<form action="<?php echo base_url();?>
admin/attitude/delete" method="post">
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
						<?php
$_from = $_smarty_tpl->tpl_vars['attitude']->value;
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
							<td><?php if ($_smarty_tpl->tpl_vars['v']->value['attit'] == 0 || $_smarty_tpl->tpl_vars['v']->value['attit'] == 3) {?><a href="<?php echo base_url();?>
admin/attitude/view/<?php echo $_smarty_tpl->tpl_vars['v']->value['user_id'];?>
"><?php echo $_smarty_tpl->tpl_vars['v']->value['name'];?>
</a><?php } else {
echo $_smarty_tpl->tpl_vars['v']->value['name'];
}?></td>
							<td class="col-min"><?php echo $_smarty_tpl->tpl_vars['v']->value['code'];?>
</td>
							<td class="col-min"><?php echo $_smarty_tpl->tpl_vars['v']->value['title'];?>
</td>
							<td class="col-min col-done<?php if ($_smarty_tpl->tpl_vars['v']->value['done'] == 1) {?> active<?php }?>"><i class="fa fa-<?php if ($_smarty_tpl->tpl_vars['v']->value['done']) {?>check-circle<?php } else { ?>ban<?php }?>" aria-hidden="true"></i></td>
							<td class="col-min"><?php if ($_smarty_tpl->tpl_vars['v']->value['diem'] != '') {
echo $_smarty_tpl->tpl_vars['v']->value['diem'];?>
/50<?php } else { ?><i class="fa fa-spinner fa-pulse fa-fw"></i><?php }?></td>
							<td class="col-min"><?php if ($_smarty_tpl->tpl_vars['v']->value['attit'] == 1 || $_smarty_tpl->tpl_vars['v']->value['attit'] == 2) {
echo $_smarty_tpl->tpl_vars['v']->value['score'];
} else { ?><i class="fa fa-spinner fa-pulse fa-fw"></i><?php }?></td>
							<td class="col-status">
								<?php if ($_smarty_tpl->tpl_vars['v']->value['attit'] == 1 || $_smarty_tpl->tpl_vars['v']->value['attit'] == 2) {?><span class="status<?php if ($_smarty_tpl->tpl_vars['v']->value['score'] >= 180) {?> published<?php } else {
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
							<td class="col-status"><span class="status <?php if ($_smarty_tpl->tpl_vars['v']->value['attit'] != 2) {?>un<?php }?>published"><?php if ($_smarty_tpl->tpl_vars['v']->value['attit'] == 0) {?>Chưa đánh giá<?php } elseif ($_smarty_tpl->tpl_vars['v']->value['attit'] == 1) {?>Chờ duyệt<?php } elseif ($_smarty_tpl->tpl_vars['v']->value['attit'] == 2) {?>Đã duyệt<?php } elseif ($_smarty_tpl->tpl_vars['v']->value['attit'] == 3) {?>Đánh giá lại<?php }?></span></td>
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
							isAddress = '<?php echo base_url();?>
admin/attitude/keyword/' + isKeyword;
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
