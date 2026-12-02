<?php
/* Smarty version 3.1.29, created on 2017-03-01 15:30:00
  from "/home/danhgia/domains/joblinks.idn.vn/public_html/demo/application/views/templates/admin/email/index.tpl" */

if ($_smarty_tpl->smarty->ext->_validateCompiled->decodeProperties($_smarty_tpl, array (
  'has_nocache_code' => false,
  'version' => '3.1.29',
  'unifunc' => 'content_58b68688dc25a2_08889842',
  'file_dependency' => 
  array (
    '0ceed73fadc67f7bb9a0557fbf74f2bfcda93f3e' => 
    array (
      0 => '/home/danhgia/domains/joblinks.idn.vn/public_html/demo/application/views/templates/admin/email/index.tpl',
      1 => 1487999010,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_58b68688dc25a2_08889842 ($_smarty_tpl) {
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
									$.get( "quizzes_cate?limit="+value , function( data ) {
										window.location.href="<?php echo base_url();?>
admin/email";
									});
								});
							<?php echo '</script'; ?>
>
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
admin/email/send" id="form_email" method="post">
				<table>
					<thead>
						<th class="col-status">Mã nhân viên</th>
						<th>Họ tên</th>
						<th class="col-min">Title</th>
						<th>Gửi email</th>
						<th>Đã nhận</th>
					</thead>
					<tbody>
						<?php
$_from = $_smarty_tpl->tpl_vars['email']->value;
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
							<td align="center"><?php echo $_smarty_tpl->tpl_vars['v']->value['code'];?>
</td>
							<td align="left"><a href="<?php echo base_url();?>
admin/email/view/<?php echo $_smarty_tpl->tpl_vars['v']->value['id'];?>
"><?php echo $_smarty_tpl->tpl_vars['v']->value['name'];?>
</a></td>
							<td align="center"><?php echo $_smarty_tpl->tpl_vars['v']->value['title'];?>
</td>
							<td class="col-min col-done<?php if ($_smarty_tpl->tpl_vars['v']->value['send_email'] == 1) {?> active<?php }?>"><i class="fa fa-<?php if ($_smarty_tpl->tpl_vars['v']->value['send_email']) {?>check-circle<?php } else { ?>ban<?php }?>" aria-hidden="true"></i></td>
							<td class="col-min col-done<?php if ($_smarty_tpl->tpl_vars['v']->value['received'] == 1) {?> active<?php }?>"><i class="fa fa-<?php if ($_smarty_tpl->tpl_vars['v']->value['received']) {?>check-circle<?php } else { ?>...<?php }?>" aria-hidden="true"></i></td>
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
				<div class="rejected-popup">
					<div class="rejected-popup-content">
						<div class="form-header">
							<h2 class="form-title">Gửi email</h2>
						</div>
						<div class="form-body">
							<div class="group-control">
								<label for="level">Nhóm</label>
								<select name="level">
									<?php
$_from = $_smarty_tpl->tpl_vars['group']->value;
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
									<option value="<?php echo $_smarty_tpl->tpl_vars['v']->value['gid'];?>
"><?php echo $_smarty_tpl->tpl_vars['v']->value['code'];?>
</option>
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
								</select>
								<div class="selectbox onlyselectbox">
									<span class="display-value">
										<span><?php echo $_smarty_tpl->tpl_vars['group']->value[0]['code'];?>
</span>
										<ul>
											<?php
$_from = $_smarty_tpl->tpl_vars['group']->value;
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
											<li value="<?php echo $_smarty_tpl->tpl_vars['v']->value['gid'];?>
"><?php echo $_smarty_tpl->tpl_vars['v']->value['code'];?>
</li>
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
				<?php echo '<script'; ?>
>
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
							isAddress = '<?php echo base_url();?>
admin/email/keyword/' + keyword + status;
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
