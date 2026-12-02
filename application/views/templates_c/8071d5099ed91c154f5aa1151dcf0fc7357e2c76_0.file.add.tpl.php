<?php
/* Smarty version 3.1.29, created on 2022-08-09 22:07:14
  from "/home/danhgia/domains/joblinks.idn.vn/public_html/application/views/templates/admin/attitude_criterias/add.tpl" */

if ($_smarty_tpl->smarty->ext->_validateCompiled->decodeProperties($_smarty_tpl, array (
  'has_nocache_code' => false,
  'version' => '3.1.29',
  'unifunc' => 'content_62f27822db57a0_44351802',
  'file_dependency' => 
  array (
    '8071d5099ed91c154f5aa1151dcf0fc7357e2c76' => 
    array (
      0 => '/home/danhgia/domains/joblinks.idn.vn/public_html/application/views/templates/admin/attitude_criterias/add.tpl',
      1 => 1660057629,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_62f27822db57a0_44351802 ($_smarty_tpl) {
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
admin/attitude_criterias">Tiêu chí</a>
			<i class="fa fa-angle-right" aria-hidden="true"></i>
		</li>
		<li>
			<span>Tạo tiêu chí</span>
		</li>
	</ul>
</div>
<div class="body-content">
	<div class="body-content-header">
		<h1 class="content-title">Tạo tiêu chí</h1>
	</div>
	<div class="body-content-body">
		<form method="POST">
			<div class="form-top-control">
				<div class="row-fluid">
					<div class="control-right">
						<button type="submit" class="button green" name="submit" value="submit"><i class="fa fa-floppy-o" aria-hidden="true"></i> Lưu</button>
						<a href="<?php echo base_url();?>
admin/attitude_criterias" class="button default"><i class="fa fa-sign-out" aria-hidden="true"></i> Thoát</a>
					</div>
				</div>
			</div>
			<div class="form-content">
				<div class="item-body">
					<div class="row-fluid">
						<div class="span6">
							<div class="group-control">
								<label for="question">Tên tiêu chí</label>
								<input name="question" id="question" value="" type="text">
							</div>
							<div class="group-control">
								<label for="detail">Chi tiết</label>
								<input name="detail" id="detail" value="" type="text">
							</div>
							<div class="group-control">
								<label>Differentiated Impact</label>
								<input name="q_value[]" class="form-control" value="" type="number">
							</div>
							<div class="group-control">
								<label>Strong Contribution</label>
								<input name="q_value[]" class="form-control" value="" type="number">
							</div>
						</div>
						<div class="span6">
							<div class="group-control">
								<label>Progressing</label>
								<input name="q_value[]" class="form-control" value="" type="number">
							</div>
							<div class="group-control">
								<label>Needs Improvement</label>
								<input name="q_value[]" class="form-control" value="" type="number">
							</div>
							<div class="group-control">
								<label for="question">Trạng thái</label>
								<select name="status">
									<option value="1" <?php if ($_smarty_tpl->tpl_vars['criterias']->value['status'] == 1) {?>selected<?php }?>>Hoạt động</option>
									<option value="0" <?php if ($_smarty_tpl->tpl_vars['criterias']->value['status'] == 0) {?>selected<?php }?>>Tạm dừng</option>
								</select>
								<div class="selectbox onlyselectbox">
									<span class="display-value">
										<span>Hoạt động</span>
										<ul>
											<li class="active" value="1">Hoạt động</li>
											<li value="0">Tạm dừng</li>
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
