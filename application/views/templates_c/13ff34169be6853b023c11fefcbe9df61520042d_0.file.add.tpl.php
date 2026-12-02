<?php
/* Smarty version 3.1.29, created on 2019-08-01 23:26:03
  from "/home/danhgia/domains/joblinks.idn.vn/public_html/application/views/templates/admin/evaluations/add.tpl" */

if ($_smarty_tpl->smarty->ext->_validateCompiled->decodeProperties($_smarty_tpl, array (
  'has_nocache_code' => false,
  'version' => '3.1.29',
  'unifunc' => 'content_5d43129b442618_17782498',
  'file_dependency' => 
  array (
    '13ff34169be6853b023c11fefcbe9df61520042d' => 
    array (
      0 => '/home/danhgia/domains/joblinks.idn.vn/public_html/application/views/templates/admin/evaluations/add.tpl',
      1 => 1533950571,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_5d43129b442618_17782498 ($_smarty_tpl) {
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
admin/evaluations">Chủ đề</a>
			<i class="fa fa-angle-right" aria-hidden="true"></i>
		</li>
		<li>
			<span>Tạo đợt đánh giá</span>
		</li>
	</ul>
</div>
<div class="body-content">
	<div class="body-content-header">
		<h1 class="content-title">Tạo đợt đánh giá</h1>
	</div>
	<div class="body-content-body">
		<form action="" method="POST">
			<div class="form-top-control">
				<div class="row-fluid">
					<div class="control-left">
						<span id="add-item" class="button"><i class="fa fa-plus" aria-hidden="true"></i> Thêm bảng</span>
					</div>
					<div class="control-right">
						<button type="submit" class="button green" name="submit" value="submit"><i class="fa fa-floppy-o" aria-hidden="true"></i> Lưu</button>
						<a href="<?php echo base_url();?>
admin/evaluations" class="button default"><i class="fa fa-sign-out" aria-hidden="true"></i> Thoát</a>
					</div>
				</div>
			</div>
			<div class="form-content">
				<div class="row">
					<div class="row-fluid">
						<div class="span3">
							<h2 class="item-header">Đợt đánh giá mới</h2>
							<div class="item-body">
								<div class="group-control">
									<input type="text" name="evaluation_name[]" value="" placeholder="Tên đợt đánh giá"/>
								</div>
								<div class="group-control">
									<select name="status[]">
										<option value="1">Hoạt động</option>
										<option value="0">Tạm dừng</option>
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
			esc("#add-item").click(function(){
				var row = esc(".form-content > .row").last().children("div");
				var count = esc(row).children("div").length;
				var html = '<div class="span3">'+esc(row).children("div").last().html()+"</div>";
				if(count==4){
					html = '<div class="row"><div class="row-fluid">'+html+'</div></div>';
					row = esc(row).parent().parent();
				}
				esc(row).append(html);
				esc(".display-value > span").click(function(){
					esc(this).toggleClass("active");
					esc(this).parent().children("ul").slideToggle();
				});
				esc(".selectbox > ul > li").off('click');
				esc(".selectbox > .display-value > ul > li").click(function(){
					esc(this).parent().children("li").removeClass("active");
					esc(this).addClass("active");
					var value = esc(this).attr("value");
					var text = esc(this).text();
					esc(this).parent().parent().children("span").text(text);
					esc(this).parent().parent().parent().parent().children("select").val(value);
					esc(this).parent().slideToggle();
				});
			});
		<?php echo '</script'; ?>
>
	</div>
</div><?php }
}
