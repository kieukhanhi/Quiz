<?php
/* Smarty version 3.1.29, created on 2018-09-04 18:19:09
  from "/home/danhgia/domains/joblinks.idn.vn/public_html/application/views/templates/passport.tpl" */

if ($_smarty_tpl->smarty->ext->_validateCompiled->decodeProperties($_smarty_tpl, array (
  'has_nocache_code' => false,
  'version' => '3.1.29',
  'unifunc' => 'content_5b8e6a2d3eb795_21458110',
  'file_dependency' => 
  array (
    '444b2ee3d7b01457a783c5e1b4d34061f397ffc1' => 
    array (
      0 => '/home/danhgia/domains/joblinks.idn.vn/public_html/application/views/templates/passport.tpl',
      1 => 1533950543,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_5b8e6a2d3eb795_21458110 ($_smarty_tpl) {
?>
<div class="container">
	<h1 class="title">Đánh giá Sức khỏe & An toàn lao động <span style="color: #ff0000"><?php echo $_smarty_tpl->tpl_vars['year']->value;?>
</span></h1>
	<div class="passport-quizz-list">
		<div class="row-fluid desktop">
			<div class="span4">
				<?php
$_smarty_tpl->tpl_vars['i'] = new Smarty_Variable;$_smarty_tpl->tpl_vars['i']->step = 3;$_smarty_tpl->tpl_vars['i']->total = (int) ceil(($_smarty_tpl->tpl_vars['i']->step > 0 ? $_smarty_tpl->tpl_vars['count']->value-1+1 - (0) : 0-($_smarty_tpl->tpl_vars['count']->value-1)+1)/abs($_smarty_tpl->tpl_vars['i']->step));
if ($_smarty_tpl->tpl_vars['i']->total > 0) {
for ($_smarty_tpl->tpl_vars['i']->value = 0, $_smarty_tpl->tpl_vars['i']->iteration = 1;$_smarty_tpl->tpl_vars['i']->iteration <= $_smarty_tpl->tpl_vars['i']->total;$_smarty_tpl->tpl_vars['i']->value += $_smarty_tpl->tpl_vars['i']->step, $_smarty_tpl->tpl_vars['i']->iteration++) {
$_smarty_tpl->tpl_vars['i']->first = $_smarty_tpl->tpl_vars['i']->iteration == 1;$_smarty_tpl->tpl_vars['i']->last = $_smarty_tpl->tpl_vars['i']->iteration == $_smarty_tpl->tpl_vars['i']->total;?>
				<div class="passport-quizz-item">
					<h2 class="passport-quizz-item-question"><?php echo $_smarty_tpl->tpl_vars['i']->value+1;?>
. <?php echo $_smarty_tpl->tpl_vars['quizzes']->value[$_smarty_tpl->tpl_vars['i']->value]["name"];?>
</h2>
					<div class="passport-quizz-item-description"><?php echo $_smarty_tpl->tpl_vars['quizzes']->value[$_smarty_tpl->tpl_vars['i']->value]["description"];?>
</div>
					<div class="passport-quizz-item-answer">
						<a class="button<?php if (isset($_smarty_tpl->tpl_vars['quizzes']->value[$_smarty_tpl->tpl_vars['i']->value]['time1'])) {?> button-green<?php }?>" href="<?php echo base_url();?>
passport/comment/1/<?php echo $_smarty_tpl->tpl_vars['i']->value+1;?>
/<?php echo $_smarty_tpl->tpl_vars['quizzes']->value[$_smarty_tpl->tpl_vars['i']->value]['id'];?>
/<?php echo $_smarty_tpl->tpl_vars['year']->value;?>
">Lần 1</a>
						<?php if ($_smarty_tpl->tpl_vars['time']->value != 0) {?>
						<a class="button<?php if (isset($_smarty_tpl->tpl_vars['quizzes']->value[$_smarty_tpl->tpl_vars['i']->value]['time2'])) {?> button-green<?php }?>" href="<?php echo base_url();?>
passport/comment/2/<?php echo $_smarty_tpl->tpl_vars['i']->value+1;?>
/<?php echo $_smarty_tpl->tpl_vars['quizzes']->value[$_smarty_tpl->tpl_vars['i']->value]['id'];?>
/<?php echo $_smarty_tpl->tpl_vars['year']->value;?>
">Lần 2</a>
						<?php } else { ?>
						<span class="button">Lần 2</span>
						<?php }?>
					</div>
				</div>
				<?php }
}
?>

			</div>
			<?php if ($_smarty_tpl->tpl_vars['count']->value > 1) {?>
			<div class="span4">
				<?php
$_smarty_tpl->tpl_vars['i'] = new Smarty_Variable;$_smarty_tpl->tpl_vars['i']->step = 3;$_smarty_tpl->tpl_vars['i']->total = (int) ceil(($_smarty_tpl->tpl_vars['i']->step > 0 ? $_smarty_tpl->tpl_vars['count']->value-1+1 - (1) : 1-($_smarty_tpl->tpl_vars['count']->value-1)+1)/abs($_smarty_tpl->tpl_vars['i']->step));
if ($_smarty_tpl->tpl_vars['i']->total > 0) {
for ($_smarty_tpl->tpl_vars['i']->value = 1, $_smarty_tpl->tpl_vars['i']->iteration = 1;$_smarty_tpl->tpl_vars['i']->iteration <= $_smarty_tpl->tpl_vars['i']->total;$_smarty_tpl->tpl_vars['i']->value += $_smarty_tpl->tpl_vars['i']->step, $_smarty_tpl->tpl_vars['i']->iteration++) {
$_smarty_tpl->tpl_vars['i']->first = $_smarty_tpl->tpl_vars['i']->iteration == 1;$_smarty_tpl->tpl_vars['i']->last = $_smarty_tpl->tpl_vars['i']->iteration == $_smarty_tpl->tpl_vars['i']->total;?>
				<div class="passport-quizz-item">
					<h2 class="passport-quizz-item-question"><?php echo $_smarty_tpl->tpl_vars['i']->value+1;?>
. <?php echo $_smarty_tpl->tpl_vars['quizzes']->value[$_smarty_tpl->tpl_vars['i']->value]["name"];?>
</h2>
					<div class="passport-quizz-item-description"><?php echo $_smarty_tpl->tpl_vars['quizzes']->value[$_smarty_tpl->tpl_vars['i']->value]["description"];?>
</div>
					<div class="passport-quizz-item-answer">
						<a class="button<?php if (isset($_smarty_tpl->tpl_vars['quizzes']->value[$_smarty_tpl->tpl_vars['i']->value]['time1'])) {?> button-green<?php }?>" href="<?php echo base_url();?>
passport/comment/1/<?php echo $_smarty_tpl->tpl_vars['i']->value+1;?>
/<?php echo $_smarty_tpl->tpl_vars['quizzes']->value[$_smarty_tpl->tpl_vars['i']->value]['id'];?>
/<?php echo $_smarty_tpl->tpl_vars['year']->value;?>
">Lần 1</a>
						<?php if ($_smarty_tpl->tpl_vars['time']->value != 0) {?>
						<a class="button<?php if (isset($_smarty_tpl->tpl_vars['quizzes']->value[$_smarty_tpl->tpl_vars['i']->value]['time2'])) {?> button-green<?php }?>" href="<?php echo base_url();?>
passport/comment/2/<?php echo $_smarty_tpl->tpl_vars['i']->value+1;?>
/<?php echo $_smarty_tpl->tpl_vars['quizzes']->value[$_smarty_tpl->tpl_vars['i']->value]['id'];?>
/<?php echo $_smarty_tpl->tpl_vars['year']->value;?>
">Lần 2</a>
						<?php } else { ?>
						<span class="button">Lần 2</span>
						<?php }?>
					</div>
				</div>
				<?php }
}
?>

			</div>
			<?php }?>
			<?php if ($_smarty_tpl->tpl_vars['count']->value > 2) {?>	
			<div class="span4">
				<?php
$_smarty_tpl->tpl_vars['i'] = new Smarty_Variable;$_smarty_tpl->tpl_vars['i']->step = 3;$_smarty_tpl->tpl_vars['i']->total = (int) ceil(($_smarty_tpl->tpl_vars['i']->step > 0 ? $_smarty_tpl->tpl_vars['count']->value-1+1 - (2) : 2-($_smarty_tpl->tpl_vars['count']->value-1)+1)/abs($_smarty_tpl->tpl_vars['i']->step));
if ($_smarty_tpl->tpl_vars['i']->total > 0) {
for ($_smarty_tpl->tpl_vars['i']->value = 2, $_smarty_tpl->tpl_vars['i']->iteration = 1;$_smarty_tpl->tpl_vars['i']->iteration <= $_smarty_tpl->tpl_vars['i']->total;$_smarty_tpl->tpl_vars['i']->value += $_smarty_tpl->tpl_vars['i']->step, $_smarty_tpl->tpl_vars['i']->iteration++) {
$_smarty_tpl->tpl_vars['i']->first = $_smarty_tpl->tpl_vars['i']->iteration == 1;$_smarty_tpl->tpl_vars['i']->last = $_smarty_tpl->tpl_vars['i']->iteration == $_smarty_tpl->tpl_vars['i']->total;?>
				<div class="passport-quizz-item">
					<h2 class="passport-quizz-item-question"><?php echo $_smarty_tpl->tpl_vars['i']->value+1;?>
. <?php echo $_smarty_tpl->tpl_vars['quizzes']->value[$_smarty_tpl->tpl_vars['i']->value]["name"];?>
</h2>
					<div class="passport-quizz-item-description"><?php echo $_smarty_tpl->tpl_vars['quizzes']->value[$_smarty_tpl->tpl_vars['i']->value]["description"];?>
</div>
					<div class="passport-quizz-item-answer">
						<a class="button<?php if (isset($_smarty_tpl->tpl_vars['quizzes']->value[$_smarty_tpl->tpl_vars['i']->value]['time1'])) {?> button-green<?php }?>" href="<?php echo base_url();?>
passport/comment/1/<?php echo $_smarty_tpl->tpl_vars['i']->value+1;?>
/<?php echo $_smarty_tpl->tpl_vars['quizzes']->value[$_smarty_tpl->tpl_vars['i']->value]['id'];?>
/<?php echo $_smarty_tpl->tpl_vars['year']->value;?>
">Lần 1</a>
						<?php if ($_smarty_tpl->tpl_vars['time']->value != 0) {?>
						<a class="button<?php if (isset($_smarty_tpl->tpl_vars['quizzes']->value[$_smarty_tpl->tpl_vars['i']->value]['time2'])) {?> button-green<?php }?>" href="<?php echo base_url();?>
passport/comment/2/<?php echo $_smarty_tpl->tpl_vars['i']->value+1;?>
/<?php echo $_smarty_tpl->tpl_vars['quizzes']->value[$_smarty_tpl->tpl_vars['i']->value]['id'];?>
/<?php echo $_smarty_tpl->tpl_vars['year']->value;?>
">Lần 2</a>
						<?php } else { ?>
						<span class="button">Lần 2</span>
						<?php }?>
					</div>
				</div>
				<?php }
}
?>

			</div>
			<?php }?>
		</div>

		<div class="row-fluid mobile">
			<?php
$_smarty_tpl->tpl_vars['i'] = new Smarty_Variable;$_smarty_tpl->tpl_vars['i']->step = 1;$_smarty_tpl->tpl_vars['i']->total = (int) ceil(($_smarty_tpl->tpl_vars['i']->step > 0 ? $_smarty_tpl->tpl_vars['count']->value-1+1 - (0) : 0-($_smarty_tpl->tpl_vars['count']->value-1)+1)/abs($_smarty_tpl->tpl_vars['i']->step));
if ($_smarty_tpl->tpl_vars['i']->total > 0) {
for ($_smarty_tpl->tpl_vars['i']->value = 0, $_smarty_tpl->tpl_vars['i']->iteration = 1;$_smarty_tpl->tpl_vars['i']->iteration <= $_smarty_tpl->tpl_vars['i']->total;$_smarty_tpl->tpl_vars['i']->value += $_smarty_tpl->tpl_vars['i']->step, $_smarty_tpl->tpl_vars['i']->iteration++) {
$_smarty_tpl->tpl_vars['i']->first = $_smarty_tpl->tpl_vars['i']->iteration == 1;$_smarty_tpl->tpl_vars['i']->last = $_smarty_tpl->tpl_vars['i']->iteration == $_smarty_tpl->tpl_vars['i']->total;?>
			<div class="passport-quizz-item">
				<h2 class="passport-quizz-item-question"><?php echo $_smarty_tpl->tpl_vars['i']->value+1;?>
. <?php echo $_smarty_tpl->tpl_vars['quizzes']->value[$_smarty_tpl->tpl_vars['i']->value]["name"];?>
</h2>
				<div class="passport-quizz-item-description"><?php echo $_smarty_tpl->tpl_vars['quizzes']->value[$_smarty_tpl->tpl_vars['i']->value]["description"];?>
</div>
				<div class="passport-quizz-item-answer">
					<a class="button<?php if (isset($_smarty_tpl->tpl_vars['quizzes']->value[$_smarty_tpl->tpl_vars['i']->value]['time1'])) {?> button-green<?php }?>" href="<?php echo base_url();?>
passport/comment/1/<?php echo $_smarty_tpl->tpl_vars['i']->value+1;?>
/<?php echo $_smarty_tpl->tpl_vars['quizzes']->value[$_smarty_tpl->tpl_vars['i']->value]['id'];?>
/<?php echo $_smarty_tpl->tpl_vars['year']->value;?>
">Lần 1</a>
					<?php if ($_smarty_tpl->tpl_vars['time']->value != 0) {?>
					<a class="button<?php if (isset($_smarty_tpl->tpl_vars['quizzes']->value[$_smarty_tpl->tpl_vars['i']->value]['time2'])) {?> button-green<?php }?>" href="<?php echo base_url();?>
passport/comment/2/<?php echo $_smarty_tpl->tpl_vars['i']->value+1;?>
/<?php echo $_smarty_tpl->tpl_vars['quizzes']->value[$_smarty_tpl->tpl_vars['i']->value]['id'];?>
/<?php echo $_smarty_tpl->tpl_vars['year']->value;?>
">Lần 2</a>
					<?php } else { ?>
					<span class="button">Lần 2</span>
					<?php }?>
				</div>
			</div>
			<?php }
}
?>

		</div>
	</div>
</div><?php }
}
