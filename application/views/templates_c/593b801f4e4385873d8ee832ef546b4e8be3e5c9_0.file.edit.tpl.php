<?php
/* Smarty version 3.1.29, created on 2018-08-13 10:20:56
  from "/home/demoesc/domains/demo.esc.vn/public_html/danhgia1/application/views/templates/admin/quizzes_exam/edit.tpl" */

if ($_smarty_tpl->smarty->ext->_validateCompiled->decodeProperties($_smarty_tpl, array (
  'has_nocache_code' => false,
  'version' => '3.1.29',
  'unifunc' => 'content_5b70f9181a4264_15153922',
  'file_dependency' => 
  array (
    '593b801f4e4385873d8ee832ef546b4e8be3e5c9' => 
    array (
      0 => '/home/demoesc/domains/demo.esc.vn/public_html/danhgia1/application/views/templates/admin/quizzes_exam/edit.tpl',
      1 => 1533950574,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_5b70f9181a4264_15153922 ($_smarty_tpl) {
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
			<a href="<?php echo base_url();?>
admin/quizzes_exam">Quản lý bộ đề</a>
			<i class="fa fa-angle-right" aria-hidden="true"></i>
		</li>
		<li>
			<span>Chỉnh sửa bộ đề</span>
		</li>
	</ul>
</div>
<div class="body-content">
	<div class="body-content-header">
		<h1 class="content-title">Chỉnh sửa bộ đề</h1>
	</div>
	<div class="body-content-body">
		<form action="" method="POST">
			<div class="form-top-control">
				<div class="row-fluid">
					<div class="control-right">
						<button type="submit" class="button green" name="submit" value="submit"><i class="fa fa-floppy-o" aria-hidden="true"></i> Lưu</button>
						<a href="<?php echo base_url();?>
admin/quizzes_exam" class="button default"><i class="fa fa-sign-out" aria-hidden="true"></i> Thoát</a>
					</div>
				</div>
			</div>
			<div class="form-content">
				<div class="item-body">
					<div class="row-fluid">
						<div class="span6">
							<div class="group-control">
								<label for="quizze_name">Tên bộ đề: </label>
								<input type="text" name="quizze_name" id="quizze_name" value="<?php echo $_smarty_tpl->tpl_vars['quizzes_exam']->value['quizze_name'];?>
" placeholder="Tên bộ đề" />
							</div>
							<div class="group-control">
								<label for="description">Miêu tả: </label>
								<textarea rows="8" name="description" placeholder="Miêu tả"><?php echo $_smarty_tpl->tpl_vars['quizzes_exam']->value['description'];?>
</textarea>
							</div>
							<div class="group-control">
								<label for="quizze_time">Thời gian làm bài (phút): </label>
								<input type="number" name="quizze_time" id="quizze_time" value="<?php echo $_smarty_tpl->tpl_vars['quizzes_exam']->value['quizze_time'];?>
" />
							</div>
							<div class="group-control">
								<label for="start_day">Ngày bắt đầu: </label>
								<input class="date" type="text" name="start_day" id="start_day" value="<?php echo $_smarty_tpl->tpl_vars['quizzes_exam']->value['start_day'];?>
" placeholder="dd/mm/yyyy" readonly />
							</div>
							
							<div class="group-control">
								<label for="end_day">Ngày kết thúc: </label>
								<input class="date" type="text" name="end_day" id="end_day" value="<?php echo $_smarty_tpl->tpl_vars['quizzes_exam']->value['end_day'];?>
" placeholder="dd/mm/yyyy" readonly />
							</div>
							<div class="group-control">
								<label for="status">Trạng thái: </label>
								<select name="status">
									<option value="1" <?php if ($_smarty_tpl->tpl_vars['quizzes_exam']->value['status']) {?>selected<?php }?>>Hoạt động</option>
									<option value="0" <?php if (!$_smarty_tpl->tpl_vars['quizzes_exam']->value['status']) {?>selected<?php }?>>Tạm dừng</option>
								</select>
								<div class="selectbox onlyselectbox">
									<span class="display-value">
										<span><?php if ($_smarty_tpl->tpl_vars['quizzes_exam']->value['status']) {?>Hoạt động<?php } else { ?>Tạm dừng<?php }?></span>
										<ul>
											<li <?php if ($_smarty_tpl->tpl_vars['quizzes_exam']->value['status']) {?>class="active"<?php }?> value="1">Hoạt động</li>
											<li <?php if (!$_smarty_tpl->tpl_vars['quizzes_exam']->value['status']) {?>class="active"<?php }?>value="0">Tạm dừng</li>
										</ul>
									</span>
								</div>
							</div>
						</div>
						<div class="span6">
							<div class="group-control">
								<label for="status">Đợt đánh giá: </label>
								<select name="eid" id="status">
									<?php
$_from = $_smarty_tpl->tpl_vars['evaluations']->value;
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
									<option value="<?php echo $_smarty_tpl->tpl_vars['v']->value['eid'];?>
"<?php if ($_smarty_tpl->tpl_vars['quizzes_exam']->value['eid'] == $_smarty_tpl->tpl_vars['v']->value['eid']) {?> selected<?php }?>><?php echo $_smarty_tpl->tpl_vars['v']->value['evaluation_name'];?>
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
										<span><?php
$_from = $_smarty_tpl->tpl_vars['evaluations']->value;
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
if ($_smarty_tpl->tpl_vars['v']->value['eid'] == $_smarty_tpl->tpl_vars['quizzes_exam']->value['eid']) {
echo $_smarty_tpl->tpl_vars['v']->value['evaluation_name'];
}
$_smarty_tpl->tpl_vars['v'] = $__foreach_v_1_saved_local_item;
}
if ($__foreach_v_1_saved_item) {
$_smarty_tpl->tpl_vars['v'] = $__foreach_v_1_saved_item;
}
if ($__foreach_v_1_saved_key) {
$_smarty_tpl->tpl_vars['k'] = $__foreach_v_1_saved_key;
}
?></span>
										<ul>
											<?php
$_from = $_smarty_tpl->tpl_vars['evaluations']->value;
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
											<li value="<?php echo $_smarty_tpl->tpl_vars['v']->value['eid'];?>
"<?php if ($_smarty_tpl->tpl_vars['quizzes_exam']->value['eid'] == $_smarty_tpl->tpl_vars['v']->value['eid']) {?> class="active"<?php }?>><?php echo $_smarty_tpl->tpl_vars['v']->value['evaluation_name'];?>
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
							<div class="group-control">
								<label>Nhóm làm bài</label>
								<div class="checkbox">
									<?php
$_from = $_smarty_tpl->tpl_vars['gid']->value;
if (!is_array($_from) && !is_object($_from)) {
settype($_from, 'array');
}
$__foreach_v_3_saved_item = isset($_smarty_tpl->tpl_vars['v']) ? $_smarty_tpl->tpl_vars['v'] : false;
$__foreach_v_3_saved_key = isset($_smarty_tpl->tpl_vars['k']) ? $_smarty_tpl->tpl_vars['k'] : false;
$_smarty_tpl->tpl_vars['v'] = new Smarty_Variable();
$_smarty_tpl->tpl_vars['k'] = new Smarty_Variable();
$_smarty_tpl->tpl_vars['v']->_loop = false;
foreach ($_from as $_smarty_tpl->tpl_vars['k']->value => $_smarty_tpl->tpl_vars['v']->value) {
$_smarty_tpl->tpl_vars['v']->_loop = true;
$__foreach_v_3_saved_local_item = $_smarty_tpl->tpl_vars['v'];
?>
									<label><input name="gid[]" value="<?php echo $_smarty_tpl->tpl_vars['v']->value['gid'];?>
" type="checkbox"<?php if ($_smarty_tpl->tpl_vars['v']->value['check']) {?> checked="true"<?php }?> /><?php echo $_smarty_tpl->tpl_vars['v']->value['group_name'];?>
</label>
									<?php
$_smarty_tpl->tpl_vars['v'] = $__foreach_v_3_saved_local_item;
}
if ($__foreach_v_3_saved_item) {
$_smarty_tpl->tpl_vars['v'] = $__foreach_v_3_saved_item;
}
if ($__foreach_v_3_saved_key) {
$_smarty_tpl->tpl_vars['k'] = $__foreach_v_3_saved_key;
}
?>
								</div>
							</div>
							<div class="group-control">
								<label>Soạn câu hỏi</label>
								<div class="content-exam">
									<?php
$_from = $_smarty_tpl->tpl_vars['quizzes_exam']->value['quizze_cate'];
if (!is_array($_from) && !is_object($_from)) {
settype($_from, 'array');
}
$__foreach_e_4_saved_item = isset($_smarty_tpl->tpl_vars['e']) ? $_smarty_tpl->tpl_vars['e'] : false;
$__foreach_e_4_saved_key = isset($_smarty_tpl->tpl_vars['i']) ? $_smarty_tpl->tpl_vars['i'] : false;
$_smarty_tpl->tpl_vars['e'] = new Smarty_Variable();
$_smarty_tpl->tpl_vars['i'] = new Smarty_Variable();
$_smarty_tpl->tpl_vars['e']->_loop = false;
foreach ($_from as $_smarty_tpl->tpl_vars['i']->value => $_smarty_tpl->tpl_vars['e']->value) {
$_smarty_tpl->tpl_vars['e']->_loop = true;
$__foreach_e_4_saved_local_item = $_smarty_tpl->tpl_vars['e'];
?>
									<div class="row">
										<div class="group-control">
											<div class="group-inline">
												<select class="form-control normal-width display-inline" name="cid[]">
													<option value="">Chọn chủ đề</option>
													<?php
$_from = $_smarty_tpl->tpl_vars['quizzes_cate']->value;
if (!is_array($_from) && !is_object($_from)) {
settype($_from, 'array');
}
$__foreach_v_5_saved_item = isset($_smarty_tpl->tpl_vars['v']) ? $_smarty_tpl->tpl_vars['v'] : false;
$__foreach_v_5_saved_key = isset($_smarty_tpl->tpl_vars['k']) ? $_smarty_tpl->tpl_vars['k'] : false;
$_smarty_tpl->tpl_vars['v'] = new Smarty_Variable();
$_smarty_tpl->tpl_vars['k'] = new Smarty_Variable();
$_smarty_tpl->tpl_vars['v']->_loop = false;
foreach ($_from as $_smarty_tpl->tpl_vars['k']->value => $_smarty_tpl->tpl_vars['v']->value) {
$_smarty_tpl->tpl_vars['v']->_loop = true;
$__foreach_v_5_saved_local_item = $_smarty_tpl->tpl_vars['v'];
?>
													<option value="<?php echo $_smarty_tpl->tpl_vars['v']->value['cid'];?>
"<?php if ($_smarty_tpl->tpl_vars['v']->value['cid'] == $_smarty_tpl->tpl_vars['e']->value['chude']) {?> selected<?php }?>><?php echo $_smarty_tpl->tpl_vars['v']->value['category_name'];?>
</option>
													<?php
$_smarty_tpl->tpl_vars['v'] = $__foreach_v_5_saved_local_item;
}
if ($__foreach_v_5_saved_item) {
$_smarty_tpl->tpl_vars['v'] = $__foreach_v_5_saved_item;
}
if ($__foreach_v_5_saved_key) {
$_smarty_tpl->tpl_vars['k'] = $__foreach_v_5_saved_key;
}
?>
												</select>
												<div class="selectbox">
													<span>Chủ đề:</span>
													<span class="display-value">
														<span><?php
$_from = $_smarty_tpl->tpl_vars['quizzes_cate']->value;
if (!is_array($_from) && !is_object($_from)) {
settype($_from, 'array');
}
$__foreach_v_6_saved_item = isset($_smarty_tpl->tpl_vars['v']) ? $_smarty_tpl->tpl_vars['v'] : false;
$__foreach_v_6_saved_key = isset($_smarty_tpl->tpl_vars['k']) ? $_smarty_tpl->tpl_vars['k'] : false;
$_smarty_tpl->tpl_vars['v'] = new Smarty_Variable();
$_smarty_tpl->tpl_vars['k'] = new Smarty_Variable();
$_smarty_tpl->tpl_vars['v']->_loop = false;
foreach ($_from as $_smarty_tpl->tpl_vars['k']->value => $_smarty_tpl->tpl_vars['v']->value) {
$_smarty_tpl->tpl_vars['v']->_loop = true;
$__foreach_v_6_saved_local_item = $_smarty_tpl->tpl_vars['v'];
if ($_smarty_tpl->tpl_vars['v']->value['cid'] == $_smarty_tpl->tpl_vars['e']->value['chude']) {
echo $_smarty_tpl->tpl_vars['v']->value['category_name'];
}
$_smarty_tpl->tpl_vars['v'] = $__foreach_v_6_saved_local_item;
}
if ($__foreach_v_6_saved_item) {
$_smarty_tpl->tpl_vars['v'] = $__foreach_v_6_saved_item;
}
if ($__foreach_v_6_saved_key) {
$_smarty_tpl->tpl_vars['k'] = $__foreach_v_6_saved_key;
}
?></span>
														<ul>
															<li value="">Chọn chủ đề</li>
															<?php
$_from = $_smarty_tpl->tpl_vars['quizzes_cate']->value;
if (!is_array($_from) && !is_object($_from)) {
settype($_from, 'array');
}
$__foreach_v_7_saved_item = isset($_smarty_tpl->tpl_vars['v']) ? $_smarty_tpl->tpl_vars['v'] : false;
$__foreach_v_7_saved_key = isset($_smarty_tpl->tpl_vars['k']) ? $_smarty_tpl->tpl_vars['k'] : false;
$_smarty_tpl->tpl_vars['v'] = new Smarty_Variable();
$_smarty_tpl->tpl_vars['k'] = new Smarty_Variable();
$_smarty_tpl->tpl_vars['v']->_loop = false;
foreach ($_from as $_smarty_tpl->tpl_vars['k']->value => $_smarty_tpl->tpl_vars['v']->value) {
$_smarty_tpl->tpl_vars['v']->_loop = true;
$__foreach_v_7_saved_local_item = $_smarty_tpl->tpl_vars['v'];
?>
																<li value="<?php echo $_smarty_tpl->tpl_vars['v']->value['cid'];?>
"<?php if ($_smarty_tpl->tpl_vars['v']->value['cid'] == $_smarty_tpl->tpl_vars['e']->value['chude']) {?> class="active"<?php }?>><?php echo $_smarty_tpl->tpl_vars['v']->value['category_name'];?>
</li>
															<?php
$_smarty_tpl->tpl_vars['v'] = $__foreach_v_7_saved_local_item;
}
if ($__foreach_v_7_saved_item) {
$_smarty_tpl->tpl_vars['v'] = $__foreach_v_7_saved_item;
}
if ($__foreach_v_7_saved_key) {
$_smarty_tpl->tpl_vars['k'] = $__foreach_v_7_saved_key;
}
?>
														</ul>
													</span>
												</div>
											</div>
											<div class="group-inline">
												<select class="form-control normal-width display-inline" name="did[]">
													<option value="">Chọn mức độ</option>
													<option value="0"<?php if ($_smarty_tpl->tpl_vars['e']->value['level'] == 0) {?> selected<?php }?>>Dễ</option>
													<option value="1"<?php if ($_smarty_tpl->tpl_vars['e']->value['level'] == 1) {?> selected<?php }?>>Khó</option>
												</select>
												<div class="selectbox">
													<span>Mức độ:</span>
													<span class="display-value" style="min-width: 125px;">
														<span><?php if ($_smarty_tpl->tpl_vars['e']->value['level'] == 0) {?>Dễ<?php } else { ?>Khó<?php }?></span>
														<ul>
															<li value="">Chọn mức độ</li>
															<li value="0"<?php if ($_smarty_tpl->tpl_vars['e']->value['level'] == 0) {?> class="active"<?php }?>>Dễ</li>
															<li value="1"<?php if ($_smarty_tpl->tpl_vars['e']->value['level'] == 1) {?> class="active"<?php }?>>Khó</li>
														</ul>
													</span>
												</div>
											</div>
											<div class="group-inline">
												<span>Số câu:</span>
												<input class="inline" type="number" name="number[]" value="<?php echo $_smarty_tpl->tpl_vars['e']->value['question'];?>
" />
											</div>
											<div class="group-inline">
												<span class="delete-row disabled"><i class="fa fa-trash-o" aria-hidden="true"></i></span>
											</div>
										</div>
									</div>
									<?php
$_smarty_tpl->tpl_vars['e'] = $__foreach_e_4_saved_local_item;
}
if ($__foreach_e_4_saved_item) {
$_smarty_tpl->tpl_vars['e'] = $__foreach_e_4_saved_item;
}
if ($__foreach_e_4_saved_key) {
$_smarty_tpl->tpl_vars['i'] = $__foreach_e_4_saved_key;
}
?>
								</div>
								<div class="add-row">
									<span class="button"><i class="fa fa-plus" aria-hidden="true"></i> Thêm chủ đề</span>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</form>
		<?php echo '<script'; ?>
>
			esc(function() {
				esc("#end_day").datepicker({
					numberOfMonths: 1,
					showButtonPanel: true,
					onClose: function( selectedDate ) {
						$( "#start_day" ).datepicker( "option", "maxDate", selectedDate );
					}
				});
				esc("#start_day").datepicker({
					numberOfMonths: 1,
					showButtonPanel: true,
					onClose: function( selectedDate ) {
						$( "#end_day" ).datepicker( "option", "minDate", selectedDate );
					}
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
			});
			esc(".delete-row").click(function(){
				if(!esc(this).hasClass("disabled")){
					var object = esc(this).parent().parent().parent();
					object.remove();
					object = esc(".content-exam");
					var count = esc(object).children("div").length;
					if(count==1) {
						esc(object).children("div").find(".delete-row").addClass("disabled");
					}
				}
			});
			esc(".add-row > span").click(function(){
				esc(".content-exam").children("div").find(".delete-row").removeClass("disabled");
				var object = esc(this).parent().parent().children(".content-exam");
				var html = '<div class="row">'+object.last().children("div").html()+"</div>";
				object.append(html);
				var select1 = object.find(".row").last().find(".group-inline").first().find(".display-value");
				var text = select1.children("ul").children("li").first().text();
				select1.children("ul").children("li").removeClass("active");
				select1.children("ul").children("li").first().addClass("active");
				select1.children("span").text(text);
				var select2 = object.find(".row").last().find(".group-inline").first().next().find(".display-value");
				var text = select2.children("ul").children("li").first().text();
				select2.children("ul").children("li").removeClass("active");
				select2.children("ul").children("li").first().addClass("active");
				select2.children("span").text(text);
				esc(".delete-row").off("click");
				esc(".delete-row").click(function(){
					if(!esc(this).hasClass("disabled")){
						var object = esc(this).parent().parent().parent();
						object.remove();
						object = esc(".content-exam");
						var count = esc(object).children("div").length;
						if(count==1) {
							esc(object).children("div").find(".delete-row").addClass("disabled");
						}
					}
				});
				esc(".display-value > span").off("click");
				esc(".display-value > span").click(function(){
					esc(this).toggleClass("active");
					esc(this).parent().children("ul").slideToggle();
				});
				esc(".selectbox > .display-value > ul > li").off("click");
				esc(".selectbox > .display-value > ul > li").click(function(){
					esc(this).parent().children("li").removeClass("active");
					esc(this).addClass("active");
					var value = esc(this).attr("value");
					var text = esc(this).text();
					esc(this).parent().parent().children("span").text(text);
					esc(this).parent().parent().parent().parent().children("select").val(value);
					esc(this).parent().slideToggle();
				});
			});
		<?php echo '</script'; ?>
>
	</div>
</div><?php }
}
