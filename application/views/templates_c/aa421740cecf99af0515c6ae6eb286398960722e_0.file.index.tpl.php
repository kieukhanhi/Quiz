<?php
/* Smarty version 3.1.29, created on 2017-05-16 09:33:06
  from "/home/danhgia/domains/joblinks.idn.vn/public_html/demo/application/views/templates/admin/help/index.tpl" */

if ($_smarty_tpl->smarty->ext->_validateCompiled->decodeProperties($_smarty_tpl, array (
  'has_nocache_code' => false,
  'version' => '3.1.29',
  'unifunc' => 'content_591a64e2552e61_39735875',
  'file_dependency' => 
  array (
    'aa421740cecf99af0515c6ae6eb286398960722e' => 
    array (
      0 => '/home/danhgia/domains/joblinks.idn.vn/public_html/demo/application/views/templates/admin/help/index.tpl',
      1 => 1494901985,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_591a64e2552e61_39735875 ($_smarty_tpl) {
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
						<?php if ($_smarty_tpl->tpl_vars['session']->value['title'] == 'HR' || $_smarty_tpl->tpl_vars['session']->value['title'] == 'SC' || $_smarty_tpl->tpl_vars['session']->value['title'] == 'HO') {?>
						<a class="button" href="<?php echo base_url();?>
admin/help/add"><i class="fa fa-plus" aria-hidden="true"></i> Thêm hướng dẫn</a>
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
admin/attitude_results?limit="+value , function( data ) {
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
						<button type="submit" id="search" name="search" value="search" class="button" >Search</button>
				</div>
			</div>
			<form action="<?php echo base_url();?>
admin/help/delete" method="post">
				<table>
					<thead>
						<th class="col-checkbox"><input type="checkbox" name="checkall" id="checkall"/></th>
						<th class="col-min">Video</th>
						<th>Tiêu đề</th>
						<th>Miêu tả</th>
						<th class="col-min">Nhóm</th>
					</thead>
					<tbody>
						<?php
$_from = $_smarty_tpl->tpl_vars['help']->value;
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
							<td><a href="/video/<?php echo $_smarty_tpl->tpl_vars['v']->value['video'];?>
" target="_blank"><i class="fa fa-video-camera" aria-hidden="true"></i>
 Xem video</a></td>
							<td><?php if ($_smarty_tpl->tpl_vars['session']->value['title'] == 'HR' || $_smarty_tpl->tpl_vars['session']->value['title'] == 'SC' || $_smarty_tpl->tpl_vars['session']->value['title'] == 'HO') {?><a href="<?php echo base_url();?>
admin/help/add/<?php echo $_smarty_tpl->tpl_vars['v']->value['id'];?>
"><?php echo $_smarty_tpl->tpl_vars['v']->value['title'];?>
</a><?php } else {
echo $_smarty_tpl->tpl_vars['v']->value['title'];
}?></td>
							<td><?php echo $_smarty_tpl->tpl_vars['v']->value['note'];?>
</td>
							<td class="col-min"><?php if ($_smarty_tpl->tpl_vars['v']->value['gid'] == 3) {?>Admin<?php } else {
if ($_smarty_tpl->tpl_vars['v']->value['gid'] == 2) {?>Quản lý<?php } else {
if ($_smarty_tpl->tpl_vars['v']->value['gid'] == 1) {?>Giám sát<?php } else { ?>Nhân viên<?php }
}
}?></td>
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
							<?php if ($_smarty_tpl->tpl_vars['session']->value['title'] == 'HR' || $_smarty_tpl->tpl_vars['session']->value['title'] == 'SC') {?>
							<span id="del" class="button disabled"><i class="fa fa-trash-o" aria-hidden="true"></i> Xóa</span>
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
				<?php echo '</script'; ?>
>
			</form>
		</div>
	</div>
</div><?php }
}
