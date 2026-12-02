<?php
/* Smarty version 3.1.29, created on 2019-08-05 16:19:05
  from "/home/danhgia/domains/joblinks.idn.vn/public_html/application/views/templates/admin/user/viewfeed.tpl" */

if ($_smarty_tpl->smarty->ext->_validateCompiled->decodeProperties($_smarty_tpl, array (
  'has_nocache_code' => false,
  'version' => '3.1.29',
  'unifunc' => 'content_5d47f48936e6e0_95144754',
  'file_dependency' => 
  array (
    '4a5c5ea11ca2af840470cf2e0193a6bf1d4a9201' => 
    array (
      0 => '/home/danhgia/domains/joblinks.idn.vn/public_html/application/views/templates/admin/user/viewfeed.tpl',
      1 => 1533950575,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_5d47f48936e6e0_95144754 ($_smarty_tpl) {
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
admin/user/feedback">Danh sách phản hồi</a>
			<i class="fa fa-angle-right" aria-hidden="true"></i>
		</li>
		<li>
			<span>Thông tin phản hồi</span>
		</li>
	</ul>
</div>
<div class="body-content">
	<div class="body-content-header">
		<h1 class="content-title">Thông tin phản hồi</h1>
	</div>
	<div class="body-content-body">
		<div class="form-top-control">
			<div class="row-fluid">
				<div class="control-right">
					<a href="<?php echo base_url();?>
admin/user/feedback" class="button default"><i class="fa fa-sign-out" aria-hidden="true"></i> Thoát</a>
				</div>
			</div>
		</div>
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
		<div class="table-information">
			<h2 class="table-title">
				<span><i class="fa fa-commenting-o" aria-hidden="true"></i> Chi tiết phản hồi</span>
			</h2>
			<div class="table-content">
				<div class="row-fluid">
					<div><span>Ngày phản hồi: <?php echo $_smarty_tpl->tpl_vars['feedback']->value['fbdate'];?>
</span></div>
					<div><span>Nội dung phản hồi: <?php echo $_smarty_tpl->tpl_vars['feedback']->value['fbnote'];?>
</span></div>
				</div>
			</div>
		</div>
		<div class="table-information">
			<h2 class="table-title">
				<span><i class="fa fa-info" aria-hidden="true"></i> Quá trình làm bài</span>
			</h2>
			<div class="table-content">
				<div class="row-fluid">
					<div class="span6">
						<div>
							<span>
								Số câu đã làm: 
								<?php $_smarty_tpl->tpl_vars['var'] = new Smarty_Variable(0, null);
$_smarty_tpl->ext->_updateScope->updateScope($_smarty_tpl, 'var', 0);?>
								<?php
$_from = $_smarty_tpl->tpl_vars['answers']->value;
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
									<?php if ($_smarty_tpl->tpl_vars['v']->value != '') {?>
										<?php $_smarty_tpl->tpl_vars['var'] = new Smarty_Variable($_smarty_tpl->tpl_vars['var']->value+1, null);
$_smarty_tpl->ext->_updateScope->updateScope($_smarty_tpl, 'var', 0);?>
									<?php }?>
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
								<?php echo $_smarty_tpl->tpl_vars['var']->value;?>

							</span>
						</div>
						<div><span>Thời gian bắt đầu: <?php echo $_smarty_tpl->tpl_vars['quiz_res']->value['starting_time'];?>
</span></div>
						<div><span>Thời gian nhận dữ liệu lần cuối: <?php echo $_smarty_tpl->tpl_vars['quiz_res']->value['last_response_time'];?>
</span></div>
					</div>
					<div class="span6">
						<div><span>Trình duyệt sử dụng: <?php echo $_smarty_tpl->tpl_vars['quiz_res']->value['browser'];?>
</span></div>
						<div><span>IP: <?php echo $_smarty_tpl->tpl_vars['quiz_res']->value['ip_address'];?>
</span></div>
				</div>
				</div>
			</div>
		</div>
	</div>
</div><?php }
}
