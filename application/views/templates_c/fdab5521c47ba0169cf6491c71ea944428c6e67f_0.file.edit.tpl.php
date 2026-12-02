<?php
/* Smarty version 3.1.29, created on 2017-02-25 11:56:16
  from "/home/danhgia/domains/joblinks.idn.vn/public_html/demo/application/views/templates/admin/report/edit.tpl" */

if ($_smarty_tpl->smarty->ext->_validateCompiled->decodeProperties($_smarty_tpl, array (
  'has_nocache_code' => false,
  'version' => '3.1.29',
  'unifunc' => 'content_58b10e70c0a748_75092880',
  'file_dependency' => 
  array (
    'fdab5521c47ba0169cf6491c71ea944428c6e67f' => 
    array (
      0 => '/home/danhgia/domains/joblinks.idn.vn/public_html/demo/application/views/templates/admin/report/edit.tpl',
      1 => 1487998497,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_58b10e70c0a748_75092880 ($_smarty_tpl) {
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
admin/report">Báo cáo</a>
			<i class="fa fa-angle-right" aria-hidden="true"></i>
		</li>
		<li>
			<span>Thông tin nhân viên</span>
		</li>
	</ul>
</div>
<div class="body-content">
	<div class="body-content-header">
		<h1 class="content-title">Thông tin nhân viên</h1>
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
				<span><i class="fa fa-pencil-square-o" aria-hidden="true"></i> Điểm số</span>
			</h2>
			<div class="table-content">
				<form method="POST">
				<table>
					<thead>
						<tr>
							<th>Kết quả trắc nghiệm</th>
							<th>Sales Performance</th>
							<th>Kết quả đánh giá thái độ</th>
							<th>Kết quả ban đầu</th>
							<th>Kết quả cuối cùng</th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<td align="center"><?php echo $_smarty_tpl->tpl_vars['percentage']->value;?>
%</td>
							<td align="center"><?php echo $_smarty_tpl->tpl_vars['performances']->value;?>
%</td>
							<td align="center">
							<?php if ($_smarty_tpl->tpl_vars['score_att']->value) {?>
								<span class="status none-action<?php if ($_smarty_tpl->tpl_vars['score_att']->value >= 180) {?> published<?php } else {
if ($_smarty_tpl->tpl_vars['score_att']->value < 120) {?> unpublished<?php }
}?>">
									<?php if ($_smarty_tpl->tpl_vars['score_att']->value >= 280) {?>Thể hiện vượt trội
										<?php } else {
if ($_smarty_tpl->tpl_vars['score_att']->value >= 180 && $_smarty_tpl->tpl_vars['score_att']->value < 280) {?>Thể hiện tốt
											<?php } else {
if ($_smarty_tpl->tpl_vars['score_att']->value >= 120 && $_smarty_tpl->tpl_vars['score_att']->value < 180) {?>Có thể hiện
												<?php } else { ?>Cần cải thiện
											<?php }?>
										<?php }?>
									<?php }?>
								</span>
							<?php }?>
							</td>
							<td align="center">
								<span class="status none-action<?php if ($_smarty_tpl->tpl_vars['firstScore']->value == "Need Improvement") {?> unpublished<?php } else {
if ($_smarty_tpl->tpl_vars['firstScore']->value == "Effective") {?> published<?php } else {
if ($_smarty_tpl->tpl_vars['firstScore']->value == "Highly Effective") {?> HE-status<?php } else {
if ($_smarty_tpl->tpl_vars['firstScore']->value == "Exceptional") {?> EX-status<?php }
}
}
}?>">
									<?php echo $_smarty_tpl->tpl_vars['firstScore']->value;?>

								</span>
							</td>
							<td align="center">
								<span class="status none-action<?php if ($_smarty_tpl->tpl_vars['result']->value == "Need Improvement") {?> unpublished<?php } else {
if ($_smarty_tpl->tpl_vars['result']->value == "Effective") {?> published<?php } else {
if ($_smarty_tpl->tpl_vars['result']->value == "Highly Effective") {?> HE-status<?php } else {
if ($_smarty_tpl->tpl_vars['result']->value == "Exceptional") {?> EX-status<?php }
}
}
}?>">
									<?php echo $_smarty_tpl->tpl_vars['result']->value;?>

								</span>
							</td>
						</tr>
					</tbody>
				</table>
				<div class="form-bottom-control">
					<div class="row-fluid">
						<div class="control-right">
							<a href="<?php echo base_url();?>
admin/report" class="button default"><i class="fa fa-sign-out" aria-hidden="true"></i> Thoát</a>
						</div>
					</div>
				</div>
				</form>
			</div>
		</div>
	</div>
</div><?php }
}
