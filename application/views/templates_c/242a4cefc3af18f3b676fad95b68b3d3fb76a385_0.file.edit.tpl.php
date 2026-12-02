<?php
/* Smarty version 3.1.29, created on 2019-08-08 09:52:03
  from "/home/danhgia/domains/joblinks.idn.vn/public_html/application/views/templates/admin/performances/edit.tpl" */

if ($_smarty_tpl->smarty->ext->_validateCompiled->decodeProperties($_smarty_tpl, array (
  'has_nocache_code' => false,
  'version' => '3.1.29',
  'unifunc' => 'content_5d4b8e539ec576_66780534',
  'file_dependency' => 
  array (
    '242a4cefc3af18f3b676fad95b68b3d3fb76a385' => 
    array (
      0 => '/home/danhgia/domains/joblinks.idn.vn/public_html/application/views/templates/admin/performances/edit.tpl',
      1 => 1533950573,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_5d4b8e539ec576_66780534 ($_smarty_tpl) {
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
admin/performances">Sale performances</a>
			<i class="fa fa-angle-right" aria-hidden="true"></i>
		</li>
		<li>
			<span>Chỉnh sửa sale performances</span>
		</li>
	</ul>
</div>
<div class="body-content">
	<div class="body-content-header">
		<h1 class="content-title">Chỉnh sửa sale performances</h1>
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
				<span><i class="fa fa-pencil-square-o" aria-hidden="true"></i> Sale performances</span>
			</h2>
			<div class="table-content">
				<form method="POST">
				<div class="form-content">
					<div class="item-body">
						<div class="row-fluid">
							<div class="span6">
								<div class="group-control">
									<label for="code">Điểm</label>
									<input name="score" id="score" value="<?php if (isset($_smarty_tpl->tpl_vars['sale']->value)) {
echo $_smarty_tpl->tpl_vars['sale']->value['score'];
}?>" type="text" >
								</div>
							</div>
							<div class="span6">
								<div class="group-control">
									<label for="eid">Đợt đánh giá</label>
									<select name="eid">
									<?php
$_from = $_smarty_tpl->tpl_vars['eid']->value;
if (!is_array($_from) && !is_object($_from)) {
settype($_from, 'array');
}
$__foreach_v1_0_saved_item = isset($_smarty_tpl->tpl_vars['v1']) ? $_smarty_tpl->tpl_vars['v1'] : false;
$__foreach_v1_0_saved_key = isset($_smarty_tpl->tpl_vars['k1']) ? $_smarty_tpl->tpl_vars['k1'] : false;
$_smarty_tpl->tpl_vars['v1'] = new Smarty_Variable();
$_smarty_tpl->tpl_vars['k1'] = new Smarty_Variable();
$_smarty_tpl->tpl_vars['v1']->_loop = false;
foreach ($_from as $_smarty_tpl->tpl_vars['k1']->value => $_smarty_tpl->tpl_vars['v1']->value) {
$_smarty_tpl->tpl_vars['v1']->_loop = true;
$__foreach_v1_0_saved_local_item = $_smarty_tpl->tpl_vars['v1'];
?>
										<option value="<?php echo $_smarty_tpl->tpl_vars['v1']->value['eid'];?>
"<?php if (isset($_smarty_tpl->tpl_vars['sale']->value)) {
if ($_smarty_tpl->tpl_vars['v1']->value['eid'] == $_smarty_tpl->tpl_vars['sale']->value['eid']) {?> selected<?php }
} else {
if ($_smarty_tpl->tpl_vars['k1']->value == count($_smarty_tpl->tpl_vars['eid']->value)-1) {?> selected<?php }
}?> ><?php echo $_smarty_tpl->tpl_vars['v1']->value['evaluation_name'];?>
</option>
									<?php
$_smarty_tpl->tpl_vars['v1'] = $__foreach_v1_0_saved_local_item;
}
if ($__foreach_v1_0_saved_item) {
$_smarty_tpl->tpl_vars['v1'] = $__foreach_v1_0_saved_item;
}
if ($__foreach_v1_0_saved_key) {
$_smarty_tpl->tpl_vars['k1'] = $__foreach_v1_0_saved_key;
}
?>
									</select>
									<div class="selectbox onlyselectbox">
										<span class="display-value">
											<span>
												<?php if (isset($_smarty_tpl->tpl_vars['sale']->value)) {?>
													<?php
$_from = $_smarty_tpl->tpl_vars['eid']->value;
if (!is_array($_from) && !is_object($_from)) {
settype($_from, 'array');
}
$__foreach_v1_1_saved_item = isset($_smarty_tpl->tpl_vars['v1']) ? $_smarty_tpl->tpl_vars['v1'] : false;
$__foreach_v1_1_saved_key = isset($_smarty_tpl->tpl_vars['k1']) ? $_smarty_tpl->tpl_vars['k1'] : false;
$_smarty_tpl->tpl_vars['v1'] = new Smarty_Variable();
$_smarty_tpl->tpl_vars['k1'] = new Smarty_Variable();
$_smarty_tpl->tpl_vars['v1']->_loop = false;
foreach ($_from as $_smarty_tpl->tpl_vars['k1']->value => $_smarty_tpl->tpl_vars['v1']->value) {
$_smarty_tpl->tpl_vars['v1']->_loop = true;
$__foreach_v1_1_saved_local_item = $_smarty_tpl->tpl_vars['v1'];
?>
														<?php if ($_smarty_tpl->tpl_vars['v1']->value['eid'] == $_smarty_tpl->tpl_vars['sale']->value['eid']) {?> <?php echo $_smarty_tpl->tpl_vars['v1']->value['evaluation_name'];
}?>
													<?php
$_smarty_tpl->tpl_vars['v1'] = $__foreach_v1_1_saved_local_item;
}
if ($__foreach_v1_1_saved_item) {
$_smarty_tpl->tpl_vars['v1'] = $__foreach_v1_1_saved_item;
}
if ($__foreach_v1_1_saved_key) {
$_smarty_tpl->tpl_vars['k1'] = $__foreach_v1_1_saved_key;
}
?>
												<?php } else { ?>
													<?php echo $_smarty_tpl->tpl_vars['eid']->value[count($_smarty_tpl->tpl_vars['eid']->value)-1]['evaluation_name'];?>

												<?php }?>
											</span>
											<ul>
											<?php
$_from = $_smarty_tpl->tpl_vars['eid']->value;
if (!is_array($_from) && !is_object($_from)) {
settype($_from, 'array');
}
$__foreach_v1_2_saved_item = isset($_smarty_tpl->tpl_vars['v1']) ? $_smarty_tpl->tpl_vars['v1'] : false;
$__foreach_v1_2_saved_key = isset($_smarty_tpl->tpl_vars['k1']) ? $_smarty_tpl->tpl_vars['k1'] : false;
$_smarty_tpl->tpl_vars['v1'] = new Smarty_Variable();
$_smarty_tpl->tpl_vars['k1'] = new Smarty_Variable();
$_smarty_tpl->tpl_vars['v1']->_loop = false;
foreach ($_from as $_smarty_tpl->tpl_vars['k1']->value => $_smarty_tpl->tpl_vars['v1']->value) {
$_smarty_tpl->tpl_vars['v1']->_loop = true;
$__foreach_v1_2_saved_local_item = $_smarty_tpl->tpl_vars['v1'];
?>
												<li value="<?php echo $_smarty_tpl->tpl_vars['v1']->value['eid'];?>
"<?php if (isset($_smarty_tpl->tpl_vars['sale']->value)) {
if ($_smarty_tpl->tpl_vars['v1']->value['eid'] == $_smarty_tpl->tpl_vars['sale']->value['eid']) {?> class="active"<?php }
} else {
if ($_smarty_tpl->tpl_vars['k1']->value == count($_smarty_tpl->tpl_vars['eid']->value)-1) {?> class="active"<?php }
}?>><?php echo $_smarty_tpl->tpl_vars['v1']->value['evaluation_name'];?>
</li>
											<?php
$_smarty_tpl->tpl_vars['v1'] = $__foreach_v1_2_saved_local_item;
}
if ($__foreach_v1_2_saved_item) {
$_smarty_tpl->tpl_vars['v1'] = $__foreach_v1_2_saved_item;
}
if ($__foreach_v1_2_saved_key) {
$_smarty_tpl->tpl_vars['k1'] = $__foreach_v1_2_saved_key;
}
?>
											</ul>
										</span>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="form-bottom-control">
					<div class="row-fluid">
						<div class="control-right">
							<button type="submit" class="button green" name="submit" value="confirmed"><i class="fa fa-floppy-o" aria-hidden="true"></i> Lưu</button>
							<a href="<?php echo base_url();?>
admin/performances" class="button default"><i class="fa fa-sign-out" aria-hidden="true"></i> Thoát</a>
						</div>
					</div>
				</div>
				</form>
			</div>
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
	</div>
</div><?php }
}
