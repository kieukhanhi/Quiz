<?php
/* Smarty version 3.1.29, created on 2017-02-27 09:22:26
  from "/home/danhgia/domains/joblinks.idn.vn/public_html/demo/application/views/templates/admin/quizzes_bank/add.tpl" */

if ($_smarty_tpl->smarty->ext->_validateCompiled->decodeProperties($_smarty_tpl, array (
  'has_nocache_code' => false,
  'version' => '3.1.29',
  'unifunc' => 'content_58b38d6297ae65_08076672',
  'file_dependency' => 
  array (
    '77385ed23df5d6758748c8c00260c14afdcae14e' => 
    array (
      0 => '/home/danhgia/domains/joblinks.idn.vn/public_html/demo/application/views/templates/admin/quizzes_bank/add.tpl',
      1 => 1487998883,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_58b38d6297ae65_08076672 ($_smarty_tpl) {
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
admin/quizzes_bank">Quản lý câu hỏi</a>
			<i class="fa fa-angle-right" aria-hidden="true"></i>
		</li>
		<li>
			<span>Tạo câu hỏi</span>
		</li>
	</ul>
</div>
<div class="body-content">
	<div class="body-content-header">
		<h1 class="content-title">Tạo câu hỏi</h1>
	</div>
	<div class="body-content-body">
		<form method="post" enctype="multipart/form-data">
			<div class="form-top-control">
				<div class="row-fluid">
					<div class="control-right">
						<button type="submit" class="button green" name="submit" value="submit"><i class="fa fa-floppy-o" aria-hidden="true"></i> Lưu</button>
						<a href="<?php echo base_url();?>
admin/quizzes_bank" class="button default"><i class="fa fa-sign-out" aria-hidden="true"></i> Thoát</a>
					</div>
				</div>
			</div>
			<div class="form-content">
				<div class="item-body">
					<div class="row-fluid">
						<div class="span6">
							<div class="group-control">
								<label>Chọn chủ đề</label>
								<select name="quiz_cid" class="form-control">
									<?php
$_from = $_smarty_tpl->tpl_vars['quizzes_cate']->value;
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
									<option value="<?php echo $_smarty_tpl->tpl_vars['v']->value['cid'];?>
"><?php echo $_smarty_tpl->tpl_vars['v']->value['category_name'];?>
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
										<span><?php echo $_smarty_tpl->tpl_vars['quizzes_cate']->value[0]['category_name'];?>
</span>
										<ul>
											<?php
$_from = $_smarty_tpl->tpl_vars['quizzes_cate']->value;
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
											<li value="<?php echo $_smarty_tpl->tpl_vars['v']->value['cid'];?>
"<?php if (!$_smarty_tpl->tpl_vars['k']->value) {?> class="active"<?php }?>><?php echo $_smarty_tpl->tpl_vars['v']->value['category_name'];?>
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
							<div class="group-control">
								<label>Mức độ</label>
								<select name="level" class="form-control">
									<option value="0" selected="">Dễ</option>
									<option value="1">Khó</option>
								</select>
								<div class="selectbox onlyselectbox">
									<span class="display-value">
										<span>Dễ</span>
										<ul>
											<li value="0" class="active">Dễ</li>
											<li value="1">Khó</li>
										</ul>
									</span>
								</div>
							</div>
							<div class="group-control">
								<label>Câu hỏi</label>
								<textarea rows="6" class="form-control" name="question" placeholder="Nội dung câu hỏi"></textarea>
								<input type="file" class="form-control" name="question_images" id="question_images" multiple>
							</div>
							<div class="group-control">
								<label>Trạng thái</label>
								<select name="status" class="form-control">
									<option value="1">Hoạt động</option>
									<option value="0">Tạm dừng</option>
								</select>
								<div class="selectbox onlyselectbox">
									<span class="display-value">
										<span>Hoạt động</span>
										<ul>
											<li value="1" class="active">Hoạt động</li>
											<li value="0">Tạm dừng</li>
										</ul>
									</span>
								</div>
							</div>
						</div>
						<div class="span6">
							<div class="group-control">
								<span>Các lựa chọn! (Đánh dấu vào câu trả lời đúng)</span>
							</div>
							<div class="group-control">
								<label><input id="radiobtn" value="1" name="answers" type="radio"> Đáp án 1</label>
								<input type="text" name="q_value[]" placeholder="Nội dung dáp án thứ 1" />
								<input type="file" class="form-control" name="image_1" id="image_1" multiple>
							</div>
							<div class="group-control">
								<label><input id="radiobtn" value="2" name="answers" type="radio"> Đáp án 2</label>
								<input type="text" name="q_value[]" placeholder="Nội dung dáp án thứ 2" />
								<input type="file" class="form-control" name="image_2" id="image_2" multiple>
							</div>
							<div class="group-control">
								<label><input id="radiobtn" value="3" name="answers" type="radio"> Đáp án 3</label>
								<input type="text" name="q_value[]" placeholder="Nội dung dáp án thứ 3" />
								<input type="file" class="form-control" name="image_3" id="image_3" multiple>
							</div>
							<div class="group-control">
								<label><input id="radiobtn" value="4" name="answers" type="radio"> Đáp án 4</label>
								<input type="text" name="q_value[]" placeholder="Nội dung dáp án thứ 4" />
								<input type="file" class="form-control" name="image_4" id="image_4" multiple>
							</div>
						</div>
					</div>
				</div>
			</div>
		</form>
		<?php echo '<script'; ?>
>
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
		<?php echo '</script'; ?>
>
	</div>
</div><?php }
}
