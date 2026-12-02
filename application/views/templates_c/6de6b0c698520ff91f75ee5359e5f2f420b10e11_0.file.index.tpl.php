<?php
/* Smarty version 3.1.29, created on 2018-08-11 09:59:34
  from "/home/demoesc/domains/demo.esc.vn/public_html/danhgia1/application/views/templates/admin/dashboard/index.tpl" */

if ($_smarty_tpl->smarty->ext->_validateCompiled->decodeProperties($_smarty_tpl, array (
  'has_nocache_code' => false,
  'version' => '3.1.29',
  'unifunc' => 'content_5b6e5116487400_37109112',
  'file_dependency' => 
  array (
    '6de6b0c698520ff91f75ee5359e5f2f420b10e11' => 
    array (
      0 => '/home/demoesc/domains/demo.esc.vn/public_html/danhgia1/application/views/templates/admin/dashboard/index.tpl',
      1 => 1533950571,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_5b6e5116487400_37109112 ($_smarty_tpl) {
if (!is_callable('smarty_modifier_date_format')) require_once '/home/demoesc/domains/demo.esc.vn/public_html/danhgia1/system/libraries/Smarty/libs/plugins/modifier.date_format.php';
?>
<div class="pathway">
	<ul>
		<li>
			<i class="fa fa-home" aria-hidden="true"></i>
			<span>Bảng điều khiển</span>
		</li>
	</ul>
</div>
<div class="body-content">
	<div class="body-content-header">
		<h1 class="content-title">Bảng điều khiển</h1>
	</div>
	<div class="dashboard-col">
		<?php if ($_smarty_tpl->tpl_vars['session']->value['title'] != 'KAM' && $_smarty_tpl->tpl_vars['session']->value['title'] != 'MSM' && $_smarty_tpl->tpl_vars['session']->value['title'] != 'RSM' && $_smarty_tpl->tpl_vars['session']->value['title'] != 'MCM' && $_smarty_tpl->tpl_vars['session']->value['title'] != 'ADM' && $_smarty_tpl->tpl_vars['session']->value['title'] != 'SS' && $_smarty_tpl->tpl_vars['session']->value['title'] != 'KAS') {?>
		<div class="dashboard-row">
			<div class="row-fluid">
				<div class="span6">
					<h2 class="table-title">
						<span><i class="fa fa-folder-open" aria-hidden="true"></i> Thống kê H&S passport</span>
					</h2>
					<div class="table-body">
						<table>
							<tr>
								<td>Năm</td>
								<td><?php echo smarty_modifier_date_format(time(),"%Y");?>
</td>
							</tr>
							<tr>
								<td><a href="<?php echo base_url();?>
admin/passport_result/keyword/all/year/2017/time1/passed/page" title="Đã làm bài" >Đạt lần 1</a></td>
								<td><a href="<?php echo base_url();?>
admin/passport_result/keyword/all/year/2017/time1/passed/page" title="Đã làm bài" ><?php echo $_smarty_tpl->tpl_vars['ptime1']->value;?>
</a></td>
							</tr>
							<tr>
								<td><a href="<?php echo base_url();?>
admin/passport_result/keyword/all/year/2017/time2/passed/page" title="Chưa làm bài" >Đạt lần 2</a></td>
								<td><a href="<?php echo base_url();?>
admin/passport_result/keyword/all/year/2017/time2/passed/page" title="Chưa làm bài" ><?php echo $_smarty_tpl->tpl_vars['ptime2']->value;?>
</a></td>
							</tr>
							<tr>
								<td><a href="<?php echo base_url();?>
admin/passport_result/keyword/all/year/2017/feedback/true/page" title="Chưa làm bài" >Trao đổi</a></td>
								<td><a href="<?php echo base_url();?>
admin/passport_result/keyword/all/year/2017/feedback/true/page" title="Chưa làm bài" ><?php echo $_smarty_tpl->tpl_vars['pfeedback']->value;?>
</a></td>
							</tr>
						</table>
					</div>
				</div>
				<div class="span6">
					<h2 class="table-title">
						<span><i class="fa fa-folder-open" aria-hidden="true"></i> Thống kê trắc nghiệm</span>
					</h2>
					<div class="table-body">
						<table>
							<tr>
								<td>Số lượng nhân viên</td>
								<td><?php echo $_smarty_tpl->tpl_vars['employers']->value;?>
</td>
							</tr>
							<tr>
								<td>Số lượng quản lý</td>
								<td><?php echo $_smarty_tpl->tpl_vars['managers']->value;?>
</td>
							</tr>
							<tr>
								<td><a href="<?php echo base_url();?>
admin/user/keyword/all/done/1" title="Đã làm bài" >Số người đã làm bài</a></td>
								<td><a href="<?php echo base_url();?>
admin/user/keyword/all/done/1" title="Đã làm bài" ><?php echo $_smarty_tpl->tpl_vars['did']->value;?>
</a></td>
							</tr>
							<tr>
								<td><a href="<?php echo base_url();?>
admin/user/keyword/all/done/0" title="Chưa làm bài" >Số người chưa làm bài</a></td>
								<td><a href="<?php echo base_url();?>
admin/user/keyword/all/done/0" title="Chưa làm bài" ><?php echo $_smarty_tpl->tpl_vars['do_not']->value;?>
</a></td>
							</tr>
						</table>
					</div>
				</div>
			</div>
		</div>
		<div class="dashboard-row">
			<div class="row-fluid">
				<div class="span6">
					<h2 class="table-title">
						<span><i class="fa fa-folder-open" aria-hidden="true"></i> Thống kê đánh giá</span>
					</h2>
					<div class="table-body">
						<table>
							<tr>
								<td>Chưa đánh giá</td>
								<td><?php echo $_smarty_tpl->tpl_vars['not_atti']->value;?>
</td>
							</tr>
							<tr>
								<td>Chờ duyệt</td>
								<td><?php echo $_smarty_tpl->tpl_vars['atti']->value;?>
</td>
							</tr>
							<tr>
								<td>Đã duyệt</td>
								<td><?php echo $_smarty_tpl->tpl_vars['yes_atti']->value;?>
</td>
							</tr>
							<tr>
								<td>Cần đánh giá lại</td>
								<td><?php echo $_smarty_tpl->tpl_vars['re_atti']->value;?>
</td>
							</tr>
							<tr>
								<td>Lượt phản hồi</td>
								<td><?php echo $_smarty_tpl->tpl_vars['feedback']->value;?>
</td>
							</tr>
						</table>
					</div>
				</div>
				<div class="span6">
					<h2 class="table-title">
						<span><i class="fa fa-folder-open" aria-hidden="true"></i> Xếp loại đánh giá</span>
					</h2>
					<div class="table-body">
						<table>
							<tr>
								<td>Thể hiện vượt trội</td>
								<td><?php echo $_smarty_tpl->tpl_vars['exellent']->value;?>
</td>
							</tr>
							<tr>
								<td>Thể hiện tốt</td>
								<td><?php echo $_smarty_tpl->tpl_vars['great']->value;?>
</td>
							</tr>
							<tr>
								<td>Có thể hiện</td>
								<td><?php echo $_smarty_tpl->tpl_vars['good']->value;?>
</td>
							</tr>
							<tr>
								<td>Cần cải thiện</td>
								<td><?php echo $_smarty_tpl->tpl_vars['bad']->value;?>
</td>
							</tr>
							<tr>
								<td>Xếp loại trung bình</td>
								<td><?php echo $_smarty_tpl->tpl_vars['avg_attit']->value;?>
</td>
							</tr>
						</table>
					</div>
				</div>
			</div>
		</div>
		
		<div class="dashboard-row">
			<div class="row-fluid">
				<div class="span6">
					<h2 class="table-title">
						<span><i class="fa fa-thumbs-up" aria-hidden="true"></i> Top 10 trắc nghiệm</span>
					</h2>
					<div class="table-body top-quizzes table-responsive">
						<table>
							<thead>
								<tr>
									<th>Mã nhân viên</th>
									<th>Họ và tên</th>
									<th>Thời gian</th>
									<th>Điểm</th>
									<th>Tỉ lệ đúng</th>
								</tr>
							</thead>
							<tbody>
								<?php
$_from = $_smarty_tpl->tpl_vars['top_quizzes']->value;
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
									<td class="col-min"><?php echo $_smarty_tpl->tpl_vars['v']->value['code'];?>
</td>
									<td><a href="<?php echo base_url();?>
admin/user/view/<?php echo $_smarty_tpl->tpl_vars['v']->value['id'];?>
"><?php echo $_smarty_tpl->tpl_vars['v']->value['name'];?>
</a></td>
									<td class="col-min"><?php echo $_smarty_tpl->tpl_vars['v']->value['time_done'];?>
</td>
									<td class="col-min"><?php echo $_smarty_tpl->tpl_vars['v']->value['score'];?>
</td>
									<td class="col-min"><?php echo $_smarty_tpl->tpl_vars['v']->value['percentage'];?>
%</td>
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
					</div>
				</div>
				<div class="span6">
					<h2 class="table-title">
						<span><i class="fa fa-thumbs-up" aria-hidden="true"></i> Top 10 xuất sắc</span>
					</h2>
					<div class="table-body table-responsive">
						<table>
							<thead>
								<tr>
									<th>Mã nhân viên</th>
									<th>Họ và tên</th>
									<th>Tỉ lệ đúng</th>
								</tr>
							</thead>
							<tbody>
								<?php
$_from = $_smarty_tpl->tpl_vars['top_quizzes']->value;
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
								<tr>
									<td class="col-min"><?php echo $_smarty_tpl->tpl_vars['v']->value['code'];?>
</td>
									<td><a href="<?php echo base_url();?>
admin/user/view/<?php echo $_smarty_tpl->tpl_vars['v']->value['id'];?>
"><?php echo $_smarty_tpl->tpl_vars['v']->value['name'];?>
</a></td>
									<td class="col-min"><?php echo $_smarty_tpl->tpl_vars['v']->value['percentage'];?>
%</td>
								</tr>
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
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
		
		<div class="dashboard-row">
			<div class="row-fluid">
				<h2 class="table-title">
					<span><i class="fa fa-thumbs-up" aria-hidden="true"></i> Thống kê theo quản lý</span>
				</h2>
				<div class="table-body table-responsive">
					<table>
						<thead>
							<tr>
								<th class="col-min">Mã nhân viên</th>
								<th>Họ và tên</th>
								<th class="col-min">Chức vụ</th>
								<th class="col-min">Đã làm</th>
								<th class="col-min">Chưa làm</th>
								<th class="col-min">Đã đánh giá</th>
								<th class="col-min">Chưa đánh giá</th>
								<th class="col-min">Đánh giá lại</th>
							</tr>
						</thead>
						<tbody>
							<?php
$_from = $_smarty_tpl->tpl_vars['data_managers']->value;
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
								<td class="col-min"><?php echo $_smarty_tpl->tpl_vars['v']->value['code'];?>
</td>
								<td><a href="<?php echo base_url();?>
admin/user/view/<?php echo $_smarty_tpl->tpl_vars['v']->value['id'];?>
"><?php echo $_smarty_tpl->tpl_vars['v']->value['name'];?>
</a></td>
								<td class="col-min"><?php echo $_smarty_tpl->tpl_vars['v']->value['title'];?>
</td>
								<td class="col-min"><?php echo $_smarty_tpl->tpl_vars['v']->value['quizz_done'];?>
</td>
								<td class="col-min"><?php echo $_smarty_tpl->tpl_vars['v']->value['quizz_not'];?>
</td>
								<td class="col-min"><?php echo $_smarty_tpl->tpl_vars['v']->value['quizz_att'];?>
</td>
								<td class="col-min"><?php echo $_smarty_tpl->tpl_vars['v']->value['quizz_notatt'];?>
</td>
								<td class="col-min"><?php echo $_smarty_tpl->tpl_vars['v']->value['quizz_reatt'];?>
</td>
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
				</div>
			</div>
		</div>
		
		<div class="dashboard-row">
			<div class="row-fluid">
				<h2 class="table-title">
					<span><i class="fa fa-thumbs-up" aria-hidden="true"></i> Thống kê theo giám sát</span>
				</h2>
				<div class="table-body table-responsive">
					<table>
						<thead>
							<tr>
								<th class="col-min">Mã nhân viên</th>
								<th>Họ và tên</th>
								<th class="col-min">Chức vụ</th>
								<th class="col-min">Đã làm</th>
								<th class="col-min">Chưa làm</th>
								<th class="col-min">Đã đánh giá</th>
								<th class="col-min">Chưa đánh giá</th>
								<th class="col-min">Đánh giá lại</th>
							</tr>
						</thead>
						<tbody>
							<?php
$_from = $_smarty_tpl->tpl_vars['data_supervior']->value;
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
							<tr>
								<td class="col-min"><?php echo $_smarty_tpl->tpl_vars['v']->value['code'];?>
</td>
								<td><a href="<?php echo base_url();?>
admin/user/view/<?php echo $_smarty_tpl->tpl_vars['v']->value['id'];?>
"><?php echo $_smarty_tpl->tpl_vars['v']->value['name'];?>
</a></td>
								<td class="col-min"><?php echo $_smarty_tpl->tpl_vars['v']->value['title'];?>
</td>
								<td class="col-min"><?php echo $_smarty_tpl->tpl_vars['v']->value['quizz_done'];?>
</td>
								<td class="col-min"><?php echo $_smarty_tpl->tpl_vars['v']->value['quizz_not'];?>
</td>
								<td class="col-min"><?php echo $_smarty_tpl->tpl_vars['v']->value['quizz_att'];?>
</td>
								<td class="col-min"><?php echo $_smarty_tpl->tpl_vars['v']->value['quizz_notatt'];?>
</td>
								<td class="col-min"><?php echo $_smarty_tpl->tpl_vars['v']->value['quizz_reatt'];?>
</td>
							</tr>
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
						</tbody>
					</table>
				</div>
			</div>
		</div>
		<?php } else { ?>
		<div class="dashboard-row">
			<div class="row-fluid">
				<div class="span6">
					<h2 class="table-title">
						<span><i class="fa fa-folder-open" aria-hidden="true"></i> Thống kê H&S passport</span>
					</h2>
					<div class="table-body">
						<table>
							<tr>
								<td>Năm</td>
								<td><?php echo smarty_modifier_date_format(time(),"%Y");?>
</td>
							</tr>
							<tr>
								<td><a href="<?php echo base_url();?>
admin/passport_result/keyword/all/year/2017/time1/passed/page" title="Đã làm bài" >Đạt lần 1</a></td>
								<td><a href="<?php echo base_url();?>
admin/passport_result/keyword/all/year/2017/time1/passed/page" title="Đã làm bài" ><?php echo $_smarty_tpl->tpl_vars['ptime1']->value;?>
</a></td>
							</tr>
							<tr>
								<td><a href="<?php echo base_url();?>
admin/passport_result/keyword/all/year/2017/time2/passed/page" title="Chưa làm bài" >Đạt lần 2</a></td>
								<td><a href="<?php echo base_url();?>
admin/passport_result/keyword/all/year/2017/time2/passed/page" title="Chưa làm bài" ><?php echo $_smarty_tpl->tpl_vars['ptime2']->value;?>
</a></td>
							</tr>
							<tr>
								<td><a href="<?php echo base_url();?>
admin/passport_result/keyword/all/year/2017/feedback/true/page" title="Chưa làm bài" >Trao đổi</a></td>
								<td><a href="<?php echo base_url();?>
admin/passport_result/keyword/all/year/2017/feedback/true/page" title="Chưa làm bài" ><?php echo $_smarty_tpl->tpl_vars['pfeedback']->value;?>
</a></td>
							</tr>
						</table>
					</div>
				</div>
				<div class="span6">
					<h2 class="table-title">
						<span><i class="fa fa-folder-open" aria-hidden="true"></i> Thống kê trắc nghiệm</span>
					</h2>
					<div class="table-body">
						<table>
							<tr>
								<td>Số lượng nhân viên</td>
								<td><?php echo $_smarty_tpl->tpl_vars['employers']->value;?>
</td>
							</tr>
							<tr>
								<td>Số lượng quản lý</td>
								<td><?php echo $_smarty_tpl->tpl_vars['managers']->value;?>
</td>
							</tr>
							<tr>
								<td><a href="<?php echo base_url();?>
admin/user/keyword/all/done/1" title="Đã làm bài" >Số người đã làm bài</a></td>
								<td><a href="<?php echo base_url();?>
admin/user/keyword/all/done/1" title="Đã làm bài" ><?php echo $_smarty_tpl->tpl_vars['did']->value;?>
</a></td>
							</tr>
							<tr>
								<td><a href="<?php echo base_url();?>
admin/user/keyword/all/done/0" title="Chưa làm bài" >Số người chưa làm bài</a></td>
								<td><a href="<?php echo base_url();?>
admin/user/keyword/all/done/0" title="Chưa làm bài" ><?php echo $_smarty_tpl->tpl_vars['do_not']->value;?>
</a></td>
							</tr>
						</table>
					</div>
				</div>
			</div>
		</div>
		<div class="dashboard-row">
			<div class="row-fluid">
				<div class="span6">
					<h2 class="table-title">
						<span><i class="fa fa-folder-open" aria-hidden="true"></i> Thống kê đánh giá</span>
					</h2>
					<div class="table-body">
						<table>
							<tr>
								<td>Chưa đánh giá</td>
								<td><?php echo $_smarty_tpl->tpl_vars['not_atti']->value;?>
</td>
							</tr>
							<tr>
								<td>Chờ duyệt</td>
								<td><?php echo $_smarty_tpl->tpl_vars['atti']->value;?>
</td>
							</tr>
							<tr>
								<td>Đã duyệt</td>
								<td><?php echo $_smarty_tpl->tpl_vars['yes_atti']->value;?>
</td>
							</tr>
							<tr>
								<td>Cần đánh giá lại</td>
								<td><?php echo $_smarty_tpl->tpl_vars['re_atti']->value;?>
</td>
							</tr>
							<tr>
								<td>Lượt phản hồi</td>
								<td><?php echo $_smarty_tpl->tpl_vars['feedback']->value;?>
</td>
							</tr>
						</table>
					</div>
				</div>
				<div class="span6">
					<h2 class="table-title">
						<span><i class="fa fa-folder-open" aria-hidden="true"></i> Xếp loại đánh giá</span>
					</h2>
					<div class="table-body">
						<table>
							<tr>
								<td>Thể hiện vượt trội</td>
								<td><?php echo $_smarty_tpl->tpl_vars['exellent']->value;?>
</td>
							</tr>
							<tr>
								<td>Thể hiện tốt</td>
								<td><?php echo $_smarty_tpl->tpl_vars['great']->value;?>
</td>
							</tr>
							<tr>
								<td>Có thể hiện</td>
								<td><?php echo $_smarty_tpl->tpl_vars['good']->value;?>
</td>
							</tr>
							<tr>
								<td>Cần cải thiện</td>
								<td><?php echo $_smarty_tpl->tpl_vars['bad']->value;?>
</td>
							</tr>
							<tr>
								<td>Xếp loại trung bình</td>
								<td><?php echo $_smarty_tpl->tpl_vars['avg_attit']->value;?>
</td>
							</tr>
						</table>
					</div>
				</div>
			</div>
		</div>
		
		<?php if ($_smarty_tpl->tpl_vars['data_supervior']->value != '') {?>
		<div class="dashboard-row">
			<div class="row-fluid">
				<h2 class="table-title">
					<span><i class="fa fa-thumbs-up" aria-hidden="true"></i> Thống kê theo giám sát</span>
				</h2>
				<div class="table-body table-responsive">
					<table>
						<thead>
							<tr>
								<th class="col-min">Mã nhân viên</th>
								<th>Họ và tên</th>
								<th class="col-min">Chức vụ</th>
								<th class="col-min">Đã làm</th>
								<th class="col-min">Chưa làm</th>
								<th class="col-min">Đã đánh giá</th>
								<th class="col-min">Chưa đánh giá</th>
								<th class="col-min">Đánh giá lại</th>
							</tr>
						</thead>
						<tbody>
							<?php
$_from = $_smarty_tpl->tpl_vars['data_supervior']->value;
if (!is_array($_from) && !is_object($_from)) {
settype($_from, 'array');
}
$__foreach_v_4_saved_item = isset($_smarty_tpl->tpl_vars['v']) ? $_smarty_tpl->tpl_vars['v'] : false;
$__foreach_v_4_saved_key = isset($_smarty_tpl->tpl_vars['k']) ? $_smarty_tpl->tpl_vars['k'] : false;
$_smarty_tpl->tpl_vars['v'] = new Smarty_Variable();
$_smarty_tpl->tpl_vars['k'] = new Smarty_Variable();
$_smarty_tpl->tpl_vars['v']->_loop = false;
foreach ($_from as $_smarty_tpl->tpl_vars['k']->value => $_smarty_tpl->tpl_vars['v']->value) {
$_smarty_tpl->tpl_vars['v']->_loop = true;
$__foreach_v_4_saved_local_item = $_smarty_tpl->tpl_vars['v'];
?>
							<tr>
								<td class="col-min"><?php echo $_smarty_tpl->tpl_vars['v']->value['code'];?>
</td>
								<td><?php if ($_smarty_tpl->tpl_vars['session']->value['title'] != 'ADM') {?><a href="<?php echo base_url();?>
admin/user/view/<?php echo $_smarty_tpl->tpl_vars['v']->value['id'];?>
"><?php }
echo $_smarty_tpl->tpl_vars['v']->value['name'];
if ($_smarty_tpl->tpl_vars['session']->value['title'] == 'ADM') {?></a><?php }?></td>
								<td class="col-min"><?php echo $_smarty_tpl->tpl_vars['v']->value['title'];?>
</td>
								<td class="col-min"><?php echo $_smarty_tpl->tpl_vars['v']->value['quizz_done'];?>
</td>
								<td class="col-min"><?php echo $_smarty_tpl->tpl_vars['v']->value['quizz_not'];?>
</td>
								<td class="col-min"><?php echo $_smarty_tpl->tpl_vars['v']->value['quizz_att'];?>
</td>
								<td class="col-min"><?php echo $_smarty_tpl->tpl_vars['v']->value['quizz_notatt'];?>
</td>
								<td class="col-min"><?php echo $_smarty_tpl->tpl_vars['v']->value['quizz_reatt'];?>
</td>
							</tr>
							<?php
$_smarty_tpl->tpl_vars['v'] = $__foreach_v_4_saved_local_item;
}
if ($__foreach_v_4_saved_item) {
$_smarty_tpl->tpl_vars['v'] = $__foreach_v_4_saved_item;
}
if ($__foreach_v_4_saved_key) {
$_smarty_tpl->tpl_vars['k'] = $__foreach_v_4_saved_key;
}
?>
						</tbody>
					</table>
				</div>
			</div>
		</div>
		<?php }?>
		<?php }?>		
	</div>
</div><?php }
}
