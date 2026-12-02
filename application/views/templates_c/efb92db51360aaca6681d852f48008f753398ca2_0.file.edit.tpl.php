<?php
/* Smarty version 3.1.29, created on 2017-05-16 09:55:21
  from "/home/danhgia/domains/joblinks.idn.vn/public_html/demo/application/views/templates/admin/evaluations/edit.tpl" */

if ($_smarty_tpl->smarty->ext->_validateCompiled->decodeProperties($_smarty_tpl, array (
  'has_nocache_code' => false,
  'version' => '3.1.29',
  'unifunc' => 'content_591a6a1933dd33_00599653',
  'file_dependency' => 
  array (
    'efb92db51360aaca6681d852f48008f753398ca2' => 
    array (
      0 => '/home/danhgia/domains/joblinks.idn.vn/public_html/demo/application/views/templates/admin/evaluations/edit.tpl',
      1 => 1487998995,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_591a6a1933dd33_00599653 ($_smarty_tpl) {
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
admin/evaluations">Đợt đánh giá</a>
			<i class="fa fa-angle-right" aria-hidden="true"></i>
		</li>
		<li>
			<span>Chỉnh sửa đợt đánh giá</span>
		</li>
	</ul>
</div>
<div class="body-content">
	<div class="body-content-header">
		<h1 class="content-title">Chỉnh sửa đợt đánh giá</h1>
	</div>
	<div class="body-content-body">
		<form action="" method="POST">
			<div class="form-top-control">
				<div class="row-fluid">
					<div class="control-left">
						<button type="submit" class="button green" name="submit" value="submit"><i class="fa fa-floppy-o" aria-hidden="true"></i> Lưu</button>
						<a href="<?php echo base_url();?>
admin/evaluations" class="button default"><i class="fa fa-sign-out" aria-hidden="true"></i> Thoát</a>
					</div>
				</div>
			</div>
			<div class="form-content">
				<div class="row">
					<div class="row-fluid">
						<div class="span6">
							<div class="group-control">
								<input type="text" name="evaluation_name" value="<?php echo $_smarty_tpl->tpl_vars['evaluations']->value['evaluation_name'];?>
" placeholder="Tên đợt đánh giá"/>
							</div>
							<div class="group-control">
								<select name="category_status">
									<option value="1" <?php if ($_smarty_tpl->tpl_vars['evaluations']->value['status']) {?>selected<?php }?>>Hoạt động</option>
									<option value="0" <?php if (!$_smarty_tpl->tpl_vars['evaluations']->value['status']) {?>selected<?php }?>>Tạm dừng</option>
								</select>
								<div class="selectbox onlyselectbox">
									<span class="display-value">
										<span><?php if ($_smarty_tpl->tpl_vars['evaluations']->value['status']) {?>Hoạt động<?php } else { ?>Tạm dừng<?php }?></span>
										<ul>
											<li <?php if ($_smarty_tpl->tpl_vars['evaluations']->value['status']) {?>class="active"<?php }?> value="1">Hoạt động</li>
											<li <?php if (!$_smarty_tpl->tpl_vars['evaluations']->value['status']) {?>class="active"<?php }?>value="0">Tạm dừng</li>
										</ul>
									</span>
								</div>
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
