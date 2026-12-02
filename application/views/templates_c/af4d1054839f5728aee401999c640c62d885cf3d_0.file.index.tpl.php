<?php
/* Smarty version 3.1.29, created on 2017-02-25 11:55:39
  from "/home/danhgia/domains/joblinks.idn.vn/public_html/demo/application/views/templates/admin/report/index.tpl" */

if ($_smarty_tpl->smarty->ext->_validateCompiled->decodeProperties($_smarty_tpl, array (
  'has_nocache_code' => false,
  'version' => '3.1.29',
  'unifunc' => 'content_58b10e4b311893_68269244',
  'file_dependency' => 
  array (
    'af4d1054839f5728aee401999c640c62d885cf3d' => 
    array (
      0 => '/home/danhgia/domains/joblinks.idn.vn/public_html/demo/application/views/templates/admin/report/index.tpl',
      1 => 1487998514,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_58b10e4b311893_68269244 ($_smarty_tpl) {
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
			<span>Báo cáo</span>
		</li>
	</ul>
</div>
<div class="body-content">
	<div class="body-content-header">
		<h1 class="content-title">Báo cáo</h1>
	</div>
	<div class="body-content-body">
		<h2 class="table-title">
			<span><i class="fa fa-folder-open" aria-hidden="true"></i> Báo cáo</span>
		</h2>
		<div class="table-content">
			<div class="table-control-heder">
				<div class="row-fluid">
					<div class="control-left">
						<div class="group-control">
							<label for="eval" style="display: inline-block;">Đợt đánh giá: </label>
							<select name="eval">
							<?php
$_from = $_smarty_tpl->tpl_vars['eval']->value;
if (!is_array($_from) && !is_object($_from)) {
settype($_from, 'array');
}
$__foreach_v1_0_saved_item = isset($_smarty_tpl->tpl_vars['v1']) ? $_smarty_tpl->tpl_vars['v1'] : false;
$__foreach_v1_0_saved_key = isset($_smarty_tpl->tpl_vars['k1']) ? $_smarty_tpl->tpl_vars['k1'] : false;
$_smarty_tpl->tpl_vars['v1'] = new Smarty_Variable();
$_smarty_tpl->tpl_vars['k1'] = new Smarty_Variable();
$_smarty_tpl->tpl_vars['v1']->_loop = false;
foreach ($_from as $_smarty_tpl->tpl_vars['k1']->value => $_smarty_tpl->tpl_vars['v1']->value) {
$_smarty_tpl->tpl_vars['v1']->_loop = true;
$__foreach_v1_0_saved_local_item = $_smarty_tpl->tpl_vars['v1'];
?>
								<option value="<?php echo $_smarty_tpl->tpl_vars['v1']->value['eid'];?>
"<?php if ($_smarty_tpl->tpl_vars['v1']->value['eid'] == $_smarty_tpl->tpl_vars['eval_now']->value['eid']) {?> selected<?php }?> ><?php echo $_smarty_tpl->tpl_vars['v1']->value['evaluation_name'];?>
</option>
							<?php
$_smarty_tpl->tpl_vars['v1'] = $__foreach_v1_0_saved_local_item;
}
if ($__foreach_v1_0_saved_item) {
$_smarty_tpl->tpl_vars['v1'] = $__foreach_v1_0_saved_item;
}
if ($__foreach_v1_0_saved_key) {
$_smarty_tpl->tpl_vars['k1'] = $__foreach_v1_0_saved_key;
}
?>
							</select>
							<div class="selectbox onlyselectbox" style="display: inline-block;">
								<span class="display-value">
									<span><?php if ($_smarty_tpl->tpl_vars['eval_now']->value['evaluation_name']) {
echo $_smarty_tpl->tpl_vars['eval_now']->value['evaluation_name'];
} else {
echo $_smarty_tpl->tpl_vars['eval']->value[0]['evaluation_name'];
}?></span>
									<ul>
									<?php
$_from = $_smarty_tpl->tpl_vars['eval']->value;
if (!is_array($_from) && !is_object($_from)) {
settype($_from, 'array');
}
$__foreach_v1_1_saved_item = isset($_smarty_tpl->tpl_vars['v1']) ? $_smarty_tpl->tpl_vars['v1'] : false;
$__foreach_v1_1_saved_key = isset($_smarty_tpl->tpl_vars['k1']) ? $_smarty_tpl->tpl_vars['k1'] : false;
$_smarty_tpl->tpl_vars['v1'] = new Smarty_Variable();
$_smarty_tpl->tpl_vars['k1'] = new Smarty_Variable();
$_smarty_tpl->tpl_vars['v1']->_loop = false;
foreach ($_from as $_smarty_tpl->tpl_vars['k1']->value => $_smarty_tpl->tpl_vars['v1']->value) {
$_smarty_tpl->tpl_vars['v1']->_loop = true;
$__foreach_v1_1_saved_local_item = $_smarty_tpl->tpl_vars['v1'];
?>
										<li value="<?php echo $_smarty_tpl->tpl_vars['v1']->value['eid'];?>
"<?php if ($_smarty_tpl->tpl_vars['eval_now']->value['evaluation_name']) {
if ($_smarty_tpl->tpl_vars['v1']->value['eid'] == $_smarty_tpl->tpl_vars['eval_now']->value['eid']) {?> class="active"<?php }
} else {
if (!$_smarty_tpl->tpl_vars['k1']->value) {?> class="active"<?php }
}?>><?php echo $_smarty_tpl->tpl_vars['v1']->value['evaluation_name'];?>
</li>
									<?php
$_smarty_tpl->tpl_vars['v1'] = $__foreach_v1_1_saved_local_item;
}
if ($__foreach_v1_1_saved_item) {
$_smarty_tpl->tpl_vars['v1'] = $__foreach_v1_1_saved_item;
}
if ($__foreach_v1_1_saved_key) {
$_smarty_tpl->tpl_vars['k1'] = $__foreach_v1_1_saved_key;
}
?>
									</ul>
								</span>
							</div>
							<span>
								<a id="loading" class="button" href="<?php echo base_url();?>
admin/report/exportExcel/<?php echo $_smarty_tpl->tpl_vars['eval_now']->value['eid'];?>
"><i class="fa fa-file-excel-o" aria-hidden="true"></i> Xuất báo cáo <span class="loading" style="display:none;"><i class="fa fa-spinner fa-pulse fa-fw"></i></span></a>
							</span>
						</div>
					</div>
					<div class="control-right">
						<div class="selectbox">
							<span>Hiển thị: </span>
							<span class="display-value1" style="min-width: 75px;">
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
								esc(".display-value1 > span").click(function(){
									esc(this).toggleClass("active");
									esc(this).parent().children("ul").slideToggle();
								});
								esc(".selectbox > .display-value1 > ul > li").click(function(){
									var value = esc(this).text();
									$.get( "report?limit="+value , function( data ) {
										window.location.href="<?php echo base_url();?>
admin/report";
									});
								});
								esc(".display-value > span").click(function(){
									esc(this).toggleClass("active");
									esc(this).parent().children("ul").slideToggle();
								});
								esc(".selectbox > .display-value > ul > li").click(function(){
									esc(this).parent().children("li").removeClass("active");
									esc(this).addClass("active");
									var value = esc(this).attr("value");
									var text = esc(this).text();
									esc(this).parent().parent().children("span").text(text);
									esc(this).parent().parent().parent().parent().children("select").val(value);
									esc(this).parent().slideToggle();
									esc("#loading").attr("href", "<?php echo base_url();?>
admin/report/exportExcel/"+value);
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
admin/report/delete" method="post">
				<table>
					<thead>
						<th class="col-">Mã NV</th>
						<th>name</th>
						<th>title</th>
						<th class="col-min">Đánh giá</th>
						<th class="col-min">Trắc nghiệm</th>
						<th class="col-min">Kinh doanh</th>
						<th class="col-min">KQ ban đầu</th>
						<th class="col-min">KQ cuối cùng</th>
						<th class="col-min">Trạng thái</th>
					</thead>
					<tbody>
						<?php
$_from = $_smarty_tpl->tpl_vars['report']->value;
if (!is_array($_from) && !is_object($_from)) {
settype($_from, 'array');
}
$__foreach_v_2_saved_item = isset($_smarty_tpl->tpl_vars['v']) ? $_smarty_tpl->tpl_vars['v'] : false;
$__foreach_v_2_saved_key = isset($_smarty_tpl->tpl_vars['k']) ? $_smarty_tpl->tpl_vars['k'] : false;
$_smarty_tpl->tpl_vars['v'] = new Smarty_Variable();
$_smarty_tpl->tpl_vars['k'] = new Smarty_Variable();
$_smarty_tpl->tpl_vars['v']->_loop = false;
foreach ($_from as $_smarty_tpl->tpl_vars['k']->value => $_smarty_tpl->tpl_vars['v']->value) {
$_smarty_tpl->tpl_vars['v']->_loop = true;
$__foreach_v_2_saved_local_item = $_smarty_tpl->tpl_vars['v'];
?>
						<tr>
							<td class="col-min"><?php echo $_smarty_tpl->tpl_vars['v']->value['ucode'];?>
</td>
							<td align="left"><a href="<?php echo base_url();?>
admin/report/view/<?php echo $_smarty_tpl->tpl_vars['v']->value['user_id'];?>
"><?php echo $_smarty_tpl->tpl_vars['v']->value['name'];?>
</a></td>
							<td align="center"><?php echo $_smarty_tpl->tpl_vars['v']->value['title'];?>
</td>
							<td align="center">
							<?php if ($_smarty_tpl->tpl_vars['v']->value['ascore']) {?>
								<span class="status none-action<?php if ($_smarty_tpl->tpl_vars['v']->value['ascore'] >= 180) {?> published<?php } else {
if ($_smarty_tpl->tpl_vars['v']->value['ascore'] < 120) {?> unpublished<?php }
}?>">
									<?php if ($_smarty_tpl->tpl_vars['v']->value['ascore'] >= 280) {?>
										Thể hiện vượt trội
									<?php } else {
if ($_smarty_tpl->tpl_vars['v']->value['ascore'] >= 180 && $_smarty_tpl->tpl_vars['v']->value['ascore'] < 280) {?>
										Thể hiện tốt
									<?php } else {
if ($_smarty_tpl->tpl_vars['v']->value['ascore'] >= 120 && $_smarty_tpl->tpl_vars['v']->value['ascore'] < 180) {?>
										Có thể hiện
									<?php } else { ?>
										Cần cải thiện
									<?php }?>
									<?php }?>
									<?php }?>
								</span>
							<?php }?>
							</td>
							<td align="center"><?php echo $_smarty_tpl->tpl_vars['v']->value['rscore'];?>
%</td>
							<td align="center"><?php echo $_smarty_tpl->tpl_vars['v']->value['pscore'];?>
%</td>
							<td align="center">
								<span class="status none-action<?php if ($_smarty_tpl->tpl_vars['v']->value['firstScore'] == "Need Improvement") {?> unpublished<?php } else {
if ($_smarty_tpl->tpl_vars['v']->value['firstScore'] == "Effective") {?> published<?php } else {
if ($_smarty_tpl->tpl_vars['v']->value['firstScore'] == "Highly Effective") {?> HE-status<?php } else {
if ($_smarty_tpl->tpl_vars['v']->value['firstScore'] == "Exceptional") {?> EX-status<?php }
}
}
}?>">
									<?php echo $_smarty_tpl->tpl_vars['v']->value['firstScore'];?>

								</span>
							</td>
							<td align="center">
								<span class="status none-action<?php if ($_smarty_tpl->tpl_vars['v']->value['result'] == "Need Improvement") {?> unpublished<?php } else {
if ($_smarty_tpl->tpl_vars['v']->value['result'] == "Effective") {?> published<?php } else {
if ($_smarty_tpl->tpl_vars['v']->value['result'] == "Highly Effective") {?> HE-status<?php } else {
if ($_smarty_tpl->tpl_vars['v']->value['result'] == "Exceptional") {?> EX-status<?php }
}
}
}?>">
									<?php echo $_smarty_tpl->tpl_vars['v']->value['result'];?>

								</span>
							</td>
							<td class="col-min"><span class="status <?php if ($_smarty_tpl->tpl_vars['v']->value['status']) {?>published<?php } else { ?>unpublished<?php }?>"><?php if ($_smarty_tpl->tpl_vars['v']->value['status'] == 'active') {?>Hoạt động<?php } else {
if ($_smarty_tpl->tpl_vars['v']->value['status'] == 'maternity') {?>Thai sản<?php } else {
if ($_smarty_tpl->tpl_vars['v']->value['status'] == 'inactive') {?>Tạm dừng<?php } else {
if ($_smarty_tpl->tpl_vars['v']->value['status'] == 'pregnant') {?>Có thai<?php } else { ?>Loading...<?php }
}
}
}?></span></td>
						</tr>
						<?php
$_smarty_tpl->tpl_vars['v'] = $__foreach_v_2_saved_local_item;
}
if ($__foreach_v_2_saved_item) {
$_smarty_tpl->tpl_vars['v'] = $__foreach_v_2_saved_item;
}
if ($__foreach_v_2_saved_key) {
$_smarty_tpl->tpl_vars['k'] = $__foreach_v_2_saved_key;
}
?>
					</tbody>
				</table>
				<div class="table-control-body">
					<div class="row-fluid">
						<div class="control-left">
							<!--<span id="delete" class="button disabled"><i class="fa fa-trash-o" aria-hidden="true"></i> Xóa</span>-->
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
admin/report/publish/"+id, function( data ) {
							location.reload();
						});
					});
					esc("a#loading").click(function(){
						esc("span.loading").css("display","inline-block");
						setTimeout(function(){
							esc("span.loading").css("display","none");
						}, 4000);
					});
					esc(".search button").click(function(){
						var isKeyword = "";
						var isSearch = "";
						isKeyword = document.getElementById('keyword').value;
						isSearch = document.getElementById('search').value;
						if(isKeyword != '' && isSearch == "search")
						{
							isAddress = '<?php echo base_url();?>
admin/report/keyword/' + isKeyword;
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
