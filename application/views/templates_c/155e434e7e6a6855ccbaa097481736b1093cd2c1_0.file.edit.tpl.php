<?php
/* Smarty version 3.1.29, created on 2024-09-10 11:11:39
  from "/home/danhgia/domains/joblinks.idn.vn/public_html/application/views/templates/admin/attitude_results/edit.tpl" */

if ($_smarty_tpl->smarty->ext->_validateCompiled->decodeProperties($_smarty_tpl, array (
  'has_nocache_code' => false,
  'version' => '3.1.29',
  'unifunc' => 'content_66dfc6fb15fa51_78613018',
  'file_dependency' => 
  array (
    '155e434e7e6a6855ccbaa097481736b1093cd2c1' => 
    array (
      0 => '/home/danhgia/domains/joblinks.idn.vn/public_html/application/views/templates/admin/attitude_results/edit.tpl',
      1 => 1725941497,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_66dfc6fb15fa51_78613018 ($_smarty_tpl) {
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
			<span>Kết quả đánh giá</span>
		</li>
	</ul>
</div>
<div class="body-content">
	<div class="body-content-header">
		<h1 class="content-title">Kết quả đánh giá</h1>
	</div>
	<div class="body-content-body">
		<div class="table-information">
			<h2 class="table-title">
				<span><i class="fa fa-user" aria-hidden="true"></i> Thông tin nhân viên</span>
			</h2>
			<div class="table-content">
				<div class="row-fluid">
					<div class="span6">
						<div><span>Nhân viên: <?php echo $_smarty_tpl->tpl_vars['user']->value['name'];?>
</span></div>
						<div><span>Mã nhân viên: <?php echo $_smarty_tpl->tpl_vars['user']->value['code'];?>
</span></div>
						<div><span>Vị trí: <?php echo $_smarty_tpl->tpl_vars['user']->value['title'];?>
</span></div>
					</div>
					<div class="span6">
						<div><span>Trưởng nhóm: <?php echo $_smarty_tpl->tpl_vars['leader']->value;?>
</span></div>
						<div><span>Giám sát: <?php echo $_smarty_tpl->tpl_vars['supervisor']->value;?>
</span></div>
						<div><span>Quản lý vùng: <?php echo $_smarty_tpl->tpl_vars['manager']->value;?>
</span></div>
					</div>
				</div>
			</div>
		</div>
		<div class="table-attitude">
			<h2 class="table-title">
				<span><i class="fa fa-pencil-square-o" aria-hidden="true"></i> Đánh giá</span>
			</h2>
			<div class="table-content">
				<form method="POST">
				<table>
					<thead>
						<tr>
							<th>Câu hỏi</th>
							<th>Chi tiết</th>
							<th>Luôn luôn</th>
							<th>Thỉnh thoảng</th>
							<th>Không bao giờ</th>
							<!--<th>Needs Improvement</th>-->
							<th class="th-textarea">Ghi chú</th>
						</tr>
					</thead>
					<tbody>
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
							<td align="center"><input type="hidden" name="question_<?php echo $_smarty_tpl->tpl_vars['k']->value;?>
" value="<?php echo $_smarty_tpl->tpl_vars['v']->value['question'];?>
" /><?php echo $_smarty_tpl->tpl_vars['v']->value['question'];?>
</td>
							<td align="center"><input type="hidden" name="detail_<?php echo $_smarty_tpl->tpl_vars['k']->value;?>
" value="<?php echo $_smarty_tpl->tpl_vars['v']->value['detail'];?>
" /><?php echo $_smarty_tpl->tpl_vars['v']->value['detail'];?>
</td>
							<td align="center"><input type="radio" name="q_value_<?php echo $_smarty_tpl->tpl_vars['k']->value;?>
" value="<?php echo $_smarty_tpl->tpl_vars['att_criterias']->value[1];?>
" <?php if (isset($_smarty_tpl->tpl_vars['att_results']->value) && $_smarty_tpl->tpl_vars['att_criterias']->value[1] == $_smarty_tpl->tpl_vars['att_results']->value[$_smarty_tpl->tpl_vars['var']->value]['asw']) {?>checked<?php }?>  /></td>
							<td align="center"><input type="radio" name="q_value_<?php echo $_smarty_tpl->tpl_vars['k']->value;?>
" value="<?php echo $_smarty_tpl->tpl_vars['att_criterias']->value[2];?>
" <?php if (isset($_smarty_tpl->tpl_vars['att_results']->value) && $_smarty_tpl->tpl_vars['att_criterias']->value[2] == $_smarty_tpl->tpl_vars['att_results']->value[$_smarty_tpl->tpl_vars['var']->value]['asw']) {?>checked<?php }?> /></td>
							<td align="center"><input type="radio" name="q_value_<?php echo $_smarty_tpl->tpl_vars['k']->value;?>
" value="<?php echo $_smarty_tpl->tpl_vars['att_criterias']->value[3];?>
" <?php if (isset($_smarty_tpl->tpl_vars['att_results']->value) && $_smarty_tpl->tpl_vars['att_criterias']->value[3] == $_smarty_tpl->tpl_vars['att_results']->value[$_smarty_tpl->tpl_vars['var']->value]['asw']) {?>checked<?php }?> /></td>
							<!--<td align="center"><input type="radio" name="q_value_<?php echo $_smarty_tpl->tpl_vars['k']->value;?>
" value="<?php echo $_smarty_tpl->tpl_vars['att_criterias']->value[4];?>
" <?php if (isset($_smarty_tpl->tpl_vars['att_results']->value) && $_smarty_tpl->tpl_vars['att_criterias']->value[4] == $_smarty_tpl->tpl_vars['att_results']->value[$_smarty_tpl->tpl_vars['var']->value]['asw']) {?>checked<?php }?> /></td>-->
							<td align="center"><textarea name="ss_comment_<?php echo $_smarty_tpl->tpl_vars['k']->value;?>
"><?php if (isset($_smarty_tpl->tpl_vars['att_results']->value)) {
echo $_smarty_tpl->tpl_vars['att_results']->value[$_smarty_tpl->tpl_vars['var']->value]['comment'];
}?></textarea></td>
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
				<div class="table-information">
					<h2 class="table-title">
						<span><i class="fa fa-user" aria-hidden="true"></i> Đánh giá lại</span>
					</h2>
					<div class="table-content">
						<div class="group-control">
							<label for="why_rejected">Lý do</label>
							<textarea rows="3" name="why_rejected" id="why_rejected"></textarea>
						</div>
					</div>
				</div>
				<div class="form-bottom-control">
					<div class="row-fluid">
						<div class="control-right">
							<button type="submit" id="rejected" class="button blue disabled" disabled name="submit" value="rejected"><i class="fa fa-reply" aria-hidden="true"></i> Rejected</button>
							<button type="submit" class="button green" name="submit" value="confirmed"><i class="fa fa-floppy-o" aria-hidden="true"></i> Duyệt</button>
							<a href="<?php echo base_url();?>
admin/attitude_results" class="button default"><i class="fa fa-sign-out" aria-hidden="true"></i> Thoát</a>
						</div>
					</div>
				</div>
				<?php echo '<script'; ?>
>
					esc("#why_rejected").keyup(function(){
						if(esc(this).val()!=""){
							esc("#rejected").removeAttr("disabled");
							esc("#rejected").removeClass("disabled");
						}
						else{
							esc("#rejected").attr('disabled','disabled');
							esc("#rejected").addClass("disabled");
						}
					});
				<?php echo '</script'; ?>
>
				</form>
			</div>
		</div>
	</div>
</div><?php }
}
