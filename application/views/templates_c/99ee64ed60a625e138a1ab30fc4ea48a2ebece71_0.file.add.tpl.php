<?php
/* Smarty version 3.1.29, created on 2017-03-17 15:13:58
  from "/home/danhgia/domains/joblinks.idn.vn/public_html/demo/application/views/templates/admin/help/add.tpl" */

if ($_smarty_tpl->smarty->ext->_validateCompiled->decodeProperties($_smarty_tpl, array (
  'has_nocache_code' => false,
  'version' => '3.1.29',
  'unifunc' => 'content_58cb9ac696d732_77241709',
  'file_dependency' => 
  array (
    '99ee64ed60a625e138a1ab30fc4ea48a2ebece71' => 
    array (
      0 => '/home/danhgia/domains/joblinks.idn.vn/public_html/demo/application/views/templates/admin/help/add.tpl',
      1 => 1487998967,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_58cb9ac696d732_77241709 ($_smarty_tpl) {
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
admin/help">Hướng dẫn</a>
			<i class="fa fa-angle-right" aria-hidden="true"></i>
		</li>
		<li>
			<span>Thêm hướng dẫn</span>
		</li>
	</ul>
</div>
<div class="body-content">
	<div class="body-content-header">
		<h1 class="content-title">Thêm hướng dẫn</h1>
	</div>
	<div class="body-content-body">
		<form method="POST" enctype="multipart/form-data">
			<div class="form-top-control">
				<div class="row-fluid">
					<div class="control-right">
						<button type="submit" class="button green" name="submit" value="submit"><i class="fa fa-floppy-o" aria-hidden="true"></i> Lưu</button>
						<a href="<?php echo base_url();?>
admin/help" class="button default"><i class="fa fa-sign-out" aria-hidden="true"></i> Thoát</a>
					</div>
				</div>
			</div>
			<div class="form-content">
				<div class="item-body">
					<div class="row-fluid">
						<div class="span6">
							<div class="group-control">
								<label for="title">Tiêu đề</label>
								<input name="title" id="title" value="<?php echo $_smarty_tpl->tpl_vars['help']->value['title'];?>
" type="text" />
							</div>
							<div class="group-control">
								<label for="group">Nhóm được xem</label>
								<select name="group">
									<option value="0"<?php if ($_smarty_tpl->tpl_vars['help']->value['gid'] == 0) {?> selected<?php }?>>Nhân viên</option>
									<option value="1"<?php if ($_smarty_tpl->tpl_vars['help']->value['gid'] == 1) {?> selected<?php }?>>Giám sát</option>
									<option value="2"<?php if ($_smarty_tpl->tpl_vars['help']->value['gid'] == 2) {?> selected<?php }?>>Quản lý</option>
									<option value="3"<?php if ($_smarty_tpl->tpl_vars['help']->value['gid'] == 3) {?> selected<?php }?>>Admin</option>
								</select>
								<div class="selectbox onlyselectbox">
									<span class="display-value">
										<span><?php if ($_smarty_tpl->tpl_vars['help']->value['gid'] == 3) {?>Admin<?php } else {
if ($_smarty_tpl->tpl_vars['help']->value['gid'] == 2) {?>Quản lý<?php } else {
if ($_smarty_tpl->tpl_vars['help']->value['gid'] == 1) {?>Giám sát<?php } else { ?>Nhân viên<?php }
}
}?></span>
										<ul>
											<li value="0"<?php if ($_smarty_tpl->tpl_vars['help']->value['gid'] == 0) {?> class="active"<?php }?>>Nhân viên</li>
											<li value="1"<?php if ($_smarty_tpl->tpl_vars['help']->value['gid'] == 1) {?> class="active"<?php }?>>Giám sát</li>
											<li value="2"<?php if ($_smarty_tpl->tpl_vars['help']->value['gid'] == 2) {?> class="active"<?php }?>>Quản lý</li>
											<li value="3"<?php if ($_smarty_tpl->tpl_vars['help']->value['gid'] == 3) {?> class="active"<?php }?>>Admin</li>
										</ul>
									</span>
								</div>
							</div>
							<div class="group-control">
								<label for="note">Miêu tả</label>
								<textarea name="note"><?php echo $_smarty_tpl->tpl_vars['help']->value['note'];?>
</textarea>
							</div>
							<div class="group-control">
								<label for="video">Video</label>
								<input name="video" id="video" value="" type="file" multiple>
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
