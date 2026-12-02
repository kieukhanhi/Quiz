<?php
/* Smarty version 3.1.29, created on 2018-08-13 10:17:39
  from "/home/demoesc/domains/demo.esc.vn/public_html/danhgia1/application/views/templates/admin/quizzes_bank/index.tpl" */

if ($_smarty_tpl->smarty->ext->_validateCompiled->decodeProperties($_smarty_tpl, array (
  'has_nocache_code' => false,
  'version' => '3.1.29',
  'unifunc' => 'content_5b70f85361bb14_89487344',
  'file_dependency' => 
  array (
    '30cb14503f22f988d30d8df6ba4349cb23b9e752' => 
    array (
      0 => '/home/demoesc/domains/demo.esc.vn/public_html/danhgia1/application/views/templates/admin/quizzes_bank/index.tpl',
      1 => 1533950573,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_5b70f85361bb14_89487344 ($_smarty_tpl) {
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
			<span>Quản lý câu hỏi</span>
		</li>
	</ul>
</div>
<div class="body-content">
	<div class="body-content-header">
		<h1 class="content-title">Câu hỏi</h1>
	</div>
	<div class="body-content-body">
		<h2 class="table-title">
			<span><i class="fa fa-folder-open" aria-hidden="true"></i> Danh sách câu hỏi</span>
		</h2>
		<div class="table-content">
			<div class="table-control-heder">
				<div class="row-fluid">
					<div class="control-left">
						<a class="button" href="<?php echo base_url();?>
admin/quizzes_bank/add"><i class="fa fa-plus" aria-hidden="true"></i> Tạo câu hỏi</a>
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
									$.get( "quizzes_bank?limit="+value , function( data ) {
										window.location.href="<?php echo base_url();?>
admin/quizzes_bank";
									});
								});
							<?php echo '</script'; ?>
>
						</div>
					</div>
				</div>
				<div class="search">
						<input type="text" id="keyword" name="keyword" placeholder="Nhập tên câu hỏi" />
						<button type="submit" id="search" name="search" value="search" class="button" >Search</button>
				</div>
			</div>
			<form action="<?php echo base_url();?>
admin/quizzes_bank/delete" method="post">
				<table>
					<thead>
						<th class="col-checkbox"><input type="checkbox" name="checkall" id="checkall"/></th>
						<th>Câu hỏi</th>
						<th>Chủ đề</th>
						<th>Mức độ</th>
						<th class="col-status">Trạng thái</th>
					</thead>
					<tbody>
						<?php
$_from = $_smarty_tpl->tpl_vars['quizzes_bank']->value;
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
							<td><a href="<?php echo base_url();?>
admin/quizzes_bank/view/<?php echo $_smarty_tpl->tpl_vars['v']->value['id'];?>
"><?php echo $_smarty_tpl->tpl_vars['v']->value['question'];?>
</a></td>
							<td><?php
$_from = $_smarty_tpl->tpl_vars['quizzes_cate']->value;
if (!is_array($_from) && !is_object($_from)) {
settype($_from, 'array');
}
$__foreach_c_1_saved_item = isset($_smarty_tpl->tpl_vars['c']) ? $_smarty_tpl->tpl_vars['c'] : false;
$_smarty_tpl->tpl_vars['c'] = new Smarty_Variable();
$_smarty_tpl->tpl_vars['c']->_loop = false;
foreach ($_from as $_smarty_tpl->tpl_vars['c']->value) {
$_smarty_tpl->tpl_vars['c']->_loop = true;
$__foreach_c_1_saved_local_item = $_smarty_tpl->tpl_vars['c'];
if ($_smarty_tpl->tpl_vars['c']->value['cid'] == $_smarty_tpl->tpl_vars['v']->value['quiz_cid']) {
echo $_smarty_tpl->tpl_vars['c']->value['category_name'];
}
$_smarty_tpl->tpl_vars['c'] = $__foreach_c_1_saved_local_item;
}
if ($__foreach_c_1_saved_item) {
$_smarty_tpl->tpl_vars['c'] = $__foreach_c_1_saved_item;
}
?></td>
							<td><?php if (!$_smarty_tpl->tpl_vars['v']->value['level']) {?>Dễ<?php } else { ?>Khó<?php }?></td>
							<td class="col-status"><span class="status <?php if ($_smarty_tpl->tpl_vars['v']->value['status']) {?>published<?php } else { ?>unpublished<?php }?>"><?php if ($_smarty_tpl->tpl_vars['v']->value['status']) {?>Hoạt động<?php } else { ?>Tạm dừng<?php }?></span></td>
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
							<span id="delete" class="button disabled"><i class="fa fa-trash-o" aria-hidden="true"></i> Xóa</span>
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
					esc("span.status").click(function(){
						var id = esc(this).parent().parent().children(".col-checkbox").children('input[type="checkbox"]').attr("value");
						$.post( "<?php echo base_url();?>
admin/quizzes_bank/publish/"+id, function( data ) {
							location.reload();
						});
					});
					esc(".search button").click(function(){
						var isKeyword = "";
						var isSearch = "";
						isKeyword = document.getElementById('keyword').value;
						isSearch = document.getElementById('search').value;
						if(isKeyword != '' && isSearch == "search")
						{
							isAddress = '<?php echo base_url();?>
admin/quizzes_bank/keyword/' + isKeyword;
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
