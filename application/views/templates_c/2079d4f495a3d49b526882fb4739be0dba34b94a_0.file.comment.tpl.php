<?php
/* Smarty version 3.1.29, created on 2017-02-14 10:54:42
  from "/home/demoesc/domains/demo.esc.vn/public_html/fonterra/application/views/templates/comment.tpl" */

if ($_smarty_tpl->smarty->ext->_validateCompiled->decodeProperties($_smarty_tpl, array (
  'has_nocache_code' => false,
  'version' => '3.1.29',
  'unifunc' => 'content_58a27f82bf5a36_41304331',
  'file_dependency' => 
  array (
    '2079d4f495a3d49b526882fb4739be0dba34b94a' => 
    array (
      0 => '/home/demoesc/domains/demo.esc.vn/public_html/fonterra/application/views/templates/comment.tpl',
      1 => 1487044480,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_58a27f82bf5a36_41304331 ($_smarty_tpl) {
?>
<div class="container">
	<h1 class="title">Đánh giá Sức khỏe & An toàn lao động <span style="color: #ff0000">Lần <?php echo $_smarty_tpl->tpl_vars['time']->value;?>
 <?php echo $_smarty_tpl->tpl_vars['year']->value;?>
</span></h1>
	<div class="passport-comment">
		<h2 class="passport-comment-header"><?php echo $_smarty_tpl->tpl_vars['question']->value;?>
. <?php echo $_smarty_tpl->tpl_vars['quizz']->value['name'];?>
</h2>
		<div class="passport-comment-body">
			<div class="passport-comment-description"><?php echo $_smarty_tpl->tpl_vars['quizz']->value['description'];?>
</div>
			<form class="passport-comment-form" action="" method="POST">
				<div class="row-fluid">
					<div class="span7">
						<table>
							<tr>
								<td><label for="date">Ngày hoàn thành<span style="color: #ff0000">*</span></label></td>
								<td><input type="text" name="date" id="date"<?php if ($_smarty_tpl->tpl_vars['comment']->value['datecomplete']) {?>  value="<?php echo $_smarty_tpl->tpl_vars['comment']->value['datecomplete'];?>
"<?php }
if ($_smarty_tpl->tpl_vars['comment']->value['status'] || !$_smarty_tpl->tpl_vars['save']->value) {?> readonly<?php } else { ?> class="datepicker" required<?php }?>></td>
							</tr>
							<tr>
								<td><label for="taskname">Nội dung<span style="color: #ff0000">*</span></label></td>
								<td><input type="text" name="taskname" id="taskname"<?php if ($_smarty_tpl->tpl_vars['comment']->value['taskname']) {?>  value="<?php echo $_smarty_tpl->tpl_vars['comment']->value['taskname'];?>
"<?php }
if ($_smarty_tpl->tpl_vars['comment']->value['status'] || !$_smarty_tpl->tpl_vars['save']->value) {?> readonly<?php } else { ?> required<?php }?>></td>
							</tr>
							<tr>
								<td><label for="comment">Diễn giải</label></td>
								<td><textarea name="comment" id="comment" rows="6"<?php if ($_smarty_tpl->tpl_vars['comment']->value['status'] || !$_smarty_tpl->tpl_vars['save']->value) {?> disabled<?php }?>><?php if ($_smarty_tpl->tpl_vars['comment']->value['comment']) {
echo $_smarty_tpl->tpl_vars['comment']->value['comment'];
}?></textarea></td>
							</tr>
						</table>
					</div>
					<?php if ($_smarty_tpl->tpl_vars['feedback']->value) {?>
					<div class="span5 feedback-form">
						<div>
							<label for="feedback">Trao đổi</label><br>
							<input type="text" name="feedback" id="feedback">
						</div>
						<div>
							<div>Nội dung trao đổi</div>
							<div class="feedback-content">
								<?php if ($_smarty_tpl->tpl_vars['feedback_content']->value) {?>
								<?php
$_from = $_smarty_tpl->tpl_vars['feedback_content']->value;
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
								<div class="feedback-item<?php if ($_smarty_tpl->tpl_vars['v']->value['admin_id']) {?> feedback_admin<?php }?>"><span><?php echo $_smarty_tpl->tpl_vars['v']->value['feedback'];?>
</span></div>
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
								<?php }?>
							</div>
						</div>
					</div>
					<?php }?>
				</div>
				<div style="text-align: center; margin-top: 10px;">
					<?php if ($_smarty_tpl->tpl_vars['save']->value || $_smarty_tpl->tpl_vars['feedback']->value) {?><button type="submit" name="submit" value="submit" class="button">Lưu</button><?php }?>
					<a href="<?php echo base_url();?>
passport" class="button">Thoát</a>
				</div>				
				<?php echo '<script'; ?>
 type="text/javascript">
					esc(document).ready(function(){
						esc(".feedback-content").scrollTop(999999999);
					});
					$("#feedback").keypress(function(e) {
					    if(e.which == 13) {}
					});
				<?php echo '</script'; ?>
>
			</form>
		</div>
	</div>
</div><?php }
}
