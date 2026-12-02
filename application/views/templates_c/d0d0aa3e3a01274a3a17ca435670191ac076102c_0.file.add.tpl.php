<?php
/* Smarty version 3.1.29, created on 2024-09-13 17:48:27
  from "/home/danhgia/domains/joblinks.idn.vn/public_html/application/views/templates/admin/attitude_results/add.tpl" */

if ($_smarty_tpl->smarty->ext->_validateCompiled->decodeProperties($_smarty_tpl, array (
  'has_nocache_code' => false,
  'version' => '3.1.29',
  'unifunc' => 'content_66e4187bbbcaa3_00403905',
  'file_dependency' => 
  array (
    'd0d0aa3e3a01274a3a17ca435670191ac076102c' => 
    array (
      0 => '/home/danhgia/domains/joblinks.idn.vn/public_html/application/views/templates/admin/attitude_results/add.tpl',
      1 => 1725588827,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_66e4187bbbcaa3_00403905 ($_smarty_tpl) {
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
admin/attitude">Đánh giá</a>
			<i class="fa fa-angle-right" aria-hidden="true"></i>
		</li>
		<li>
			<span>Đánh giá ngoại lệ</span>
		</li>
	</ul>
</div>
<div class="body-content">
	<div class="body-content-header">
		<h1 class="content-title">Đánh giá ngoại lệ</h1>
	</div>
	<div class="body-content-body">
		<div class="table-information">
			<h2 class="table-title">
				<span><i class="fa fa-user" aria-hidden="true"></i> Thông tin nhân viên</span>
				<div class="control-right">
					<form method="POST">
						<input type="text" name="code" placeholder="Nhập mã nhân viên cần tìm!" />
						<button type="submit" name="getuser" value="Tìm" />Tìm</button>
					</form>
				</div>
			</h2>
			<div class="table-content">
				<div class="row-fluid">
					<?php if ($_smarty_tpl->tpl_vars['user']->value) {?>
					<div class="span6">
						<div><span>Nhân viên: <?php echo $_smarty_tpl->tpl_vars['user']->value['name'];?>
</span></div>
						<div><span>Mã nhân viên: <?php echo $_smarty_tpl->tpl_vars['user']->value['code'];?>
</span></div>
						<div><span>Vị trí: <?php echo $_smarty_tpl->tpl_vars['user']->value['title'];?>
</span></div>
						<div><span>Location: <?php echo $_smarty_tpl->tpl_vars['user']->value['location'];?>
</span></div>
						<div><span>Trắc nghiệm: <?php if ($_smarty_tpl->tpl_vars['user']->value['done'] == 0) {?>Chưa làm bài<?php } else { ?>Đã làm bài<?php }?></span></div>
					</div>
					<div class="span6">
						<div><span>Trưởng nhóm: <?php echo $_smarty_tpl->tpl_vars['user']->value['code_team_leader'];?>
</span></div>
						<div><span>Giám sát: <?php echo $_smarty_tpl->tpl_vars['user']->value['code_sales_sup'];?>
</span></div>
						<div><span>Quản lý vùng: <?php echo $_smarty_tpl->tpl_vars['user']->value['code_rsm'];?>
</span></div>
					</div>
					<?php }?>
				</div>
			</div>
		</div>
		<div class="table-attitude">
			<h2 class="table-title">
				<span><i class="fa fa-pencil-square-o" aria-hidden="true"></i> Đánh giá</span>
			</h2>
			<div class="table-content">
				<?php if ($_smarty_tpl->tpl_vars['user']->value) {?>
					<form name="add_atti" method="POST" style="display: inline-block;">
					<table>
						<tr>
							<th>Câu hỏi</th>
							<th>Vượt trội</th>
							<th>Thể hiện tốt</th>
							<th>Có thể hiện</th>
							<th>Cần cải thiện</th>
							<th>Ghi chú</th>
						</tr>
						<?php
$_from = $_smarty_tpl->tpl_vars['attitude_criterias']->value;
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
						<?php $_smarty_tpl->tpl_vars['var'] = new Smarty_Variable($_smarty_tpl->tpl_vars['k']->value+1, null);
$_smarty_tpl->ext->_updateScope->updateScope($_smarty_tpl, 'var', 0);?>
						<tr>
							<td><input type="hidden" name="question_<?php echo $_smarty_tpl->tpl_vars['k']->value;?>
" value="<?php echo $_smarty_tpl->tpl_vars['v']->value['question'];?>
" /><?php echo $_smarty_tpl->tpl_vars['v']->value['question'];?>
</td>
							<td><input type="radio" name="q_value_<?php echo $_smarty_tpl->tpl_vars['k']->value;?>
" value="<?php echo $_smarty_tpl->tpl_vars['att_criterias']->value[1];?>
" <?php if ($_smarty_tpl->tpl_vars['att_criterias']->value[1] == $_smarty_tpl->tpl_vars['att_results']->value[$_smarty_tpl->tpl_vars['var']->value]['asw']) {?>checked<?php }?> /></td>
							<td><input type="radio" name="q_value_<?php echo $_smarty_tpl->tpl_vars['k']->value;?>
" value="<?php echo $_smarty_tpl->tpl_vars['att_criterias']->value[2];?>
" <?php if ($_smarty_tpl->tpl_vars['att_criterias']->value[2] == $_smarty_tpl->tpl_vars['att_results']->value[$_smarty_tpl->tpl_vars['var']->value]['asw']) {?>checked<?php }?> /></td>
							<td><input type="radio" name="q_value_<?php echo $_smarty_tpl->tpl_vars['k']->value;?>
" value="<?php echo $_smarty_tpl->tpl_vars['att_criterias']->value[3];?>
" <?php if ($_smarty_tpl->tpl_vars['att_criterias']->value[3] == $_smarty_tpl->tpl_vars['att_results']->value[$_smarty_tpl->tpl_vars['var']->value]['asw']) {?>checked<?php }?> /></td>
							<!--<td><input type="radio" name="q_value_<?php echo $_smarty_tpl->tpl_vars['k']->value;?>
" value="<?php echo $_smarty_tpl->tpl_vars['att_criterias']->value[4];?>
" <?php if ($_smarty_tpl->tpl_vars['att_criterias']->value[4] == $_smarty_tpl->tpl_vars['att_results']->value[$_smarty_tpl->tpl_vars['var']->value]['asw']) {?>checked<?php }?> /></td>-->
							<td><textarea name="rsm_comment_<?php echo $_smarty_tpl->tpl_vars['k']->value;?>
"><?php echo $_smarty_tpl->tpl_vars['att_results']->value[$_smarty_tpl->tpl_vars['var']->value]['comment'];?>
</textarea></td>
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
						<tr>
							<td id="test_rej">Lý do đánh giá lại</td>
							<td colspan="5">
								<textarea id="text_rej" name="why_rejected" style="width: 623px; height: 75px;"></textarea>
							</td>
						</tr>
					</table>
					<div class="control-right">
						<input type="hidden" name="code" value="<?php echo $_smarty_tpl->tpl_vars['user']->value['code'];?>
" />
						<button type="submit" id="rejected" class="button red" name="submit" value="rejected" onClick="return validateForm()" ><i class="fa fa-floppy-o" aria-hidden="true"></i> Rejected</button>
						<button type="submit" class="button green" name="submit" value="confirmed"><i class="fa fa-floppy-o" aria-hidden="true"></i> Duyệt</button>
						<a href="<?php echo base_url();?>
admin/attitude_results" class="button default"><i class="fa fa-sign-out" aria-hidden="true"></i> Thoát</a>
					</div>
					</form>
				<?php }?>
			</div>
		</div>
	</div>
</div>
<?php echo '<script'; ?>
>
function validateForm() {
	
    var x = document.forms["add_atti"]["why_rejected"].value;
    if (x == null || x == "") {
        alert("Vui lòng nhập lý do!");
		$("#test_rej").css("font-weight", "bold"); 
		$("#test_rej").css("color", "red"); 
		$("#text_rej").css("border", "1px solid red"); 
        return false;
    }
}
<?php echo '</script'; ?>
><?php }
}
