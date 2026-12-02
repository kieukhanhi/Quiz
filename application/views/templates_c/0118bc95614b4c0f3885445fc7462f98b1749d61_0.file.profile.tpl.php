<?php
/* Smarty version 3.1.29, created on 2017-02-13 10:36:24
  from "/home/demoesc/domains/demo.esc.vn/public_html/fonterra/application/views/templates/profile.tpl" */

if ($_smarty_tpl->smarty->ext->_validateCompiled->decodeProperties($_smarty_tpl, array (
  'has_nocache_code' => false,
  'version' => '3.1.29',
  'unifunc' => 'content_58a129b8ea36d6_17235620',
  'file_dependency' => 
  array (
    '0118bc95614b4c0f3885445fc7462f98b1749d61' => 
    array (
      0 => '/home/demoesc/domains/demo.esc.vn/public_html/fonterra/application/views/templates/profile.tpl',
      1 => 1486087474,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_58a129b8ea36d6_17235620 ($_smarty_tpl) {
if (!is_callable('smarty_modifier_date_format')) require_once '/home/demoesc/domains/demo.esc.vn/public_html/fonterra/system/libraries/Smarty/libs/plugins/modifier.date_format.php';
?>
<div class="container">
	<div class="user-profile">
		<h1 class="user-profile-header">Thông tin cá nhân</h1>
		<div class="user-profile-body">
			<form action="<?php echo $_SERVER['REQUEST_URI'];?>
" method="post">
				<div class="row-fluid">
					<div class="span6">
						<div class="group-control">
							<label for="name">Họ và tên:</label>
							<input type="text" id="name" name="name" value="<?php echo $_smarty_tpl->tpl_vars['profile']->value['name'];?>
" />
						</div>
						<div class="group-control">
							<label for="phone">Điện thoại:</label>
							<input type="text" id="phone" name="phone" value="<?php echo $_smarty_tpl->tpl_vars['profile']->value['phone'];?>
" />
						</div>
						<div class="group-control">
							<label for="passport">Passport:</label>
							<input type="text" id="passport" name="passport" value="<?php echo $_smarty_tpl->tpl_vars['profile']->value['passport'];?>
" />
						</div>
						<div class="group-control">
							<label for="address">Địa chỉ:</label>
							<input type="text" id="address" name="address" value="<?php echo $_smarty_tpl->tpl_vars['profile']->value['address'];?>
" />
						</div>
						<div class="group-control">
							<label for="email">Email:</label>
							<input type="text" id="email" name="email" value="<?php echo $_smarty_tpl->tpl_vars['profile']->value['email'];?>
" />
						</div>
					</div>
					<div class="span6">
						<div class="group-control">
							<label for="code">Mã số:</label>
							<input type="text" id="code" name="code" value="<?php echo $_smarty_tpl->tpl_vars['profile']->value['code'];?>
" readonly />
						</div>
						<div class="group-control">
							<label for="title">Chức vụ:</label>
							<input type="text" id="title" name="title" value="<?php echo $_smarty_tpl->tpl_vars['profile']->value['title'];?>
" readonly />
						</div>
						<div class="group-control">
							<label for="location">Khu vực:</label>
							<input type="text" id="location" name="location" value="<?php echo $_smarty_tpl->tpl_vars['profile']->value['location'];?>
" readonly />
						</div>
						<div class="group-control">
							<label for="starting_day">Ngày bắt đầu:</label>
							<input type="text" id="starting_day" name="starting_day" value="<?php echo smarty_modifier_date_format($_smarty_tpl->tpl_vars['profile']->value['starting_day'],'%d/%m/%Y');?>
" readonly />
						</div>
						<div class="group-control button-control">
							<div class="row-fluid">
								<div class="span6">
									<button type="submit" class="button">Lưu thay đổi</button>
								</div>
								<div class="span6">
									<button type="button" class="button cancel" onclick="window.location.href = '<?php echo base_url();?>
';">Thoát</button>
								</div>
							</div>
						</div>
					</div>
				</div>
			</form>
		</div>
	</div>
</div><?php }
}
