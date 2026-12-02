<?php
/* Smarty version 3.1.29, created on 2017-04-03 11:02:11
  from "/home/danhgia/domains/joblinks.idn.vn/public_html/demo/application/views/templates/admin/passport_result/index.tpl" */

if ($_smarty_tpl->smarty->ext->_validateCompiled->decodeProperties($_smarty_tpl, array (
  'has_nocache_code' => false,
  'version' => '3.1.29',
  'unifunc' => 'content_58e1c94393c0f5_26602245',
  'file_dependency' => 
  array (
    '6c66410e17b03f0431bafe0154a5afab127badfe' => 
    array (
      0 => '/home/danhgia/domains/joblinks.idn.vn/public_html/demo/application/views/templates/admin/passport_result/index.tpl',
      1 => 1491192129,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_58e1c94393c0f5_26602245 ($_smarty_tpl) {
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
						<a class="button" href="<?php echo $_smarty_tpl->tpl_vars['export']->value;?>
">Xuất Excel</a>
						<a class="button" href="<?php echo base_url();?>
admin/passport_result/subexport">Xuất Excel Mục 3</a>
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
								$.get( "<?php echo base_url();?>
admin/passport_result?limit="+value , function( data ) {
									window.location.href="<?php echo base_url();?>
admin/passport_result";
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
								<?php
$_from = $_smarty_tpl->tpl_vars['years']->value;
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
								<option value="<?php echo $_smarty_tpl->tpl_vars['v']->value;?>
"><?php echo $_smarty_tpl->tpl_vars['v']->value;?>
</option>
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
							</select>
							<div class="selectbox onlyselectbox">
								<span class="display-value">
									<span><?php echo $_smarty_tpl->tpl_vars['years']->value[0];?>
</span>
									<ul>
										<?php
$_from = $_smarty_tpl->tpl_vars['years']->value;
if (!is_array($_from) && !is_object($_from)) {
settype($_from, 'array');
}
$__foreach_v_1_saved_item = isset($_smarty_tpl->tpl_vars['v']) ? $_smarty_tpl->tpl_vars['v'] : false;
$__foreach_v_1_saved_key = isset($_smarty_tpl->tpl_vars['k']) ? $_smarty_tpl->tpl_vars['k'] : false;
$_smarty_tpl->tpl_vars['v'] = new Smarty_Variable();
$_smarty_tpl->tpl_vars['k'] = new Smarty_Variable();
$_smarty_tpl->tpl_vars['v']->_loop = false;
foreach ($_from as $_smarty_tpl->tpl_vars['k']->value => $_smarty_tpl->tpl_vars['v']->value) {
$_smarty_tpl->tpl_vars['v']->_loop = true;
$__foreach_v_1_saved_local_item = $_smarty_tpl->tpl_vars['v'];
?>
										<li value="<?php echo $_smarty_tpl->tpl_vars['v']->value;?>
"<?php if (!$_smarty_tpl->tpl_vars['k']->value) {?> class="active"<?php }?>><?php echo $_smarty_tpl->tpl_vars['v']->value;?>
</li>
										<?php
$_smarty_tpl->tpl_vars['v'] = $__foreach_v_1_saved_local_item;
}
if ($__foreach_v_1_saved_item) {
$_smarty_tpl->tpl_vars['v'] = $__foreach_v_1_saved_item;
}
if ($__foreach_v_1_saved_key) {
$_smarty_tpl->tpl_vars['k'] = $__foreach_v_1_saved_key;
}
?>
									</ul>
								</span>
							</div>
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
						<button type="submit" id="search" name="search" value="search" class="button" >Search</button>
				</div>
			</div>
			<form action="<?php echo base_url();?>
admin/passport_result/confirmed" method="post">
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
						<?php
$_from = $_smarty_tpl->tpl_vars['user']->value;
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
							<td class="col-checkbox"><input type="checkbox" name="check[]" id="check" value="<?php echo $_smarty_tpl->tpl_vars['v']->value['user_id'];?>
"/></td>
							<td><a href="<?php echo base_url();?>
admin/passport_result/view/<?php echo $_smarty_tpl->tpl_vars['v']->value['user_id'];?>
/<?php echo $_smarty_tpl->tpl_vars['year']->value;?>
"><?php echo $_smarty_tpl->tpl_vars['v']->value['name'];?>
</a></td>
							<td class="col-min"><?php echo $_smarty_tpl->tpl_vars['v']->value['code'];?>
</td>
							<td class="col-min"><?php echo $_smarty_tpl->tpl_vars['v']->value['title'];?>
</td>
							<td class="col-min"><?php if ($_smarty_tpl->tpl_vars['v']->value['time1_status']) {?><span style="color: #62bd18; font-size: 19px; vertical-align: middle"><i class="fa fa-check-circle" aria-hidden="true"></i></span><?php } else { ?><span style="color: #ff0000; font-size: 19px; vertical-align: middle"><i class="fa fa-ban" aria-hidden="true"></i></span><?php }
if ($_smarty_tpl->tpl_vars['v']->value['time1_failed']) {?><span style="vertical-align: middle"> - </span><span style="color: #ff0000; vertical-align: middle">(<?php echo $_smarty_tpl->tpl_vars['v']->value['time1_failed'];?>
)</span><?php }?></td>
							<td class="col-min"><?php if (isset($_smarty_tpl->tpl_vars['v']->value['time2_status']) && $_smarty_tpl->tpl_vars['v']->value['time2_status']) {?><span style="color: #62bd18; font-size: 19px; vertical-align: middle"><i class="fa fa-check-circle" aria-hidden="true"></i></span><?php } else { ?><span style="color: #ff0000; font-size: 19px; vertical-align: middle"><i class="fa fa-ban" aria-hidden="true"></i></span><?php }
if (isset($_smarty_tpl->tpl_vars['v']->value['time2_failed']) && $_smarty_tpl->tpl_vars['v']->value['time2_failed']) {?><span style="vertical-align: middle"> - </span><span style="color: #ff0000; vertical-align: middle">(<?php echo $_smarty_tpl->tpl_vars['v']->value['time2_failed'];?>
)<?php }?></td>
							<td class="col-min"><?php if ($_smarty_tpl->tpl_vars['v']->value['feedback']) {?><span style="color: #8a6d3b; font-size: 19px; vertical-align: middle"><i class="fa fa-exclamation-circle" aria-hidden="true"></i></span><?php } else { ?><span style="color: #62bd18; font-size: 19px; vertical-align: middle"><i class="fa fa-check-circle" aria-hidden="true"></i></span><?php }?></td>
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
						<div class="control-right">
							<div class="pagination">
								<?php echo $_smarty_tpl->tpl_vars['linkPage']->value;?>

							</div>
						</div>
					</div>
				</div>
				<?php echo '<script'; ?>
>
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
							isAddress = '<?php echo base_url();?>
admin/passport_result/keyword/' + keyword + year + time1 + time2 + feedback + '/page';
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
