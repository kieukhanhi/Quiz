<?php
/* Smarty version 3.1.29, created on 2018-08-13 10:13:27
  from "/home/demoesc/domains/demo.esc.vn/public_html/danhgia1/application/views/templates/admin/quizzes_cate/edit.tpl" */

if ($_smarty_tpl->smarty->ext->_validateCompiled->decodeProperties($_smarty_tpl, array (
  'has_nocache_code' => false,
  'version' => '3.1.29',
  'unifunc' => 'content_5b70f7577cd399_03672969',
  'file_dependency' => 
  array (
    '7ead54ae8bbdac0fb9e03d967f3881bbdcae26a6' => 
    array (
      0 => '/home/demoesc/domains/demo.esc.vn/public_html/danhgia1/application/views/templates/admin/quizzes_cate/edit.tpl',
      1 => 1533950573,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_5b70f7577cd399_03672969 ($_smarty_tpl) {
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
admin/quizzes_cate">Chủ đề</a>
			<i class="fa fa-angle-right" aria-hidden="true"></i>
		</li>
		<li>
			<span>Chỉnh sửa chủ đề</span>
		</li>
	</ul>
</div>
<div class="body-content">
	<div class="body-content-header">
		<h1 class="content-title">Chỉnh sửa chủ đề</h1>
	</div>
	<div class="body-content-body">
		<form action="" method="POST">
			<div class="form-top-control">
				<div class="row-fluid">
					<div class="control-left">
						<button type="submit" class="button green" name="submit" value="submit"><i class="fa fa-floppy-o" aria-hidden="true"></i> Lưu</button>
						<a href="<?php echo base_url();?>
admin/quizzes_cate" class="button default"><i class="fa fa-sign-out" aria-hidden="true"></i> Thoát</a>
					</div>
				</div>
			</div>
			<div class="form-content">
				<div class="row">
					<div class="row-fluid">
						<div class="span6">
							<div class="group-control">
								<input type="text" name="category_name" value="<?php echo $_smarty_tpl->tpl_vars['quizzes_cate']->value['category_name'];?>
" placeholder="Tên chủ đề"/>
							</div>
							<div class="group-control">
								<select name="category_status">
									<option value="1" <?php if ($_smarty_tpl->tpl_vars['quizzes_cate']->value['status']) {?>selected<?php }?>>Hoạt động</option>
									<option value="0" <?php if (!$_smarty_tpl->tpl_vars['quizzes_cate']->value['status']) {?>selected<?php }?>>Tạm dừng</option>
								</select>
								<div class="selectbox onlyselectbox">
									<span class="display-value">
										<span><?php if ($_smarty_tpl->tpl_vars['quizzes_cate']->value['status']) {?>Hoạt động<?php } else { ?>Tạm dừng<?php }?></span>
										<ul>
											<li <?php if ($_smarty_tpl->tpl_vars['quizzes_cate']->value['status']) {?>class="active"<?php }?> value="1">Hoạt động</li>
											<li <?php if (!$_smarty_tpl->tpl_vars['quizzes_cate']->value['status']) {?>class="active"<?php }?>value="0">Tạm dừng</li>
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
