<?php
/* Smarty version 3.1.29, created on 2024-09-16 10:36:09
  from "/home/danhgia/domains/joblinks.idn.vn/public_html/application/views/templates/admin/report/edit.tpl" */

if ($_smarty_tpl->smarty->ext->_validateCompiled->decodeProperties($_smarty_tpl, array (
  'has_nocache_code' => false,
  'version' => '3.1.29',
  'unifunc' => 'content_66e7a7a9945935_90804774',
  'file_dependency' => 
  array (
    'b82527fcecda01bbc1cc43bc7014bbb3a4988af5' => 
    array (
      0 => '/home/danhgia/domains/joblinks.idn.vn/public_html/application/views/templates/admin/report/edit.tpl',
      1 => 1726309108,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_66e7a7a9945935_90804774 ($_smarty_tpl) {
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
									<?php if ($_smarty_tpl->tpl_vars['score_att']->value >= 160) {?>Luôn luôn
										<?php } else {
if ($_smarty_tpl->tpl_vars['score_att']->value >= 80 && $_smarty_tpl->tpl_vars['score_att']->value < 160) {?>Thỉnh thoảng
											
												<?php } else { ?>Không bao giờ
											
										<?php }?>
									<?php }?>
								</span>
							<?php }?>
							</td>
							<td align="center">
								<span class="status none-action<?php if ($_smarty_tpl->tpl_vars['firstScore']->value == "Need Improvement") {?> unpublished<?php } else {
if ($_smarty_tpl->tpl_vars['firstScore']->value == "Progressing") {?> published<?php } else {
if ($_smarty_tpl->tpl_vars['firstScore']->value == "Strong Contribution") {?> HE-status<?php } else {
if ($_smarty_tpl->tpl_vars['firstScore']->value == "Differentiated Impact") {?> EX-status<?php }
}
}
}?>">
									<?php echo $_smarty_tpl->tpl_vars['firstScore']->value;?>

								</span>
							</td>
							<td align="center">
								<span class="status none-action<?php if ($_smarty_tpl->tpl_vars['result']->value == "Need Improvement") {?> unpublished<?php } else {
if ($_smarty_tpl->tpl_vars['result']->value == "Progressing") {?> published<?php } else {
if ($_smarty_tpl->tpl_vars['result']->value == "Strong Contribution") {?> HE-status<?php } else {
if ($_smarty_tpl->tpl_vars['result']->value == "Differentiated Impact") {?> EX-status<?php }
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
