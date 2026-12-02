<?php
/* Smarty version 3.1.29, created on 2017-02-06 09:35:51
  from "/home/demoesc/domains/demo.esc.vn/public_html/fonterra/application/views/templates/member.tpl" */

if ($_smarty_tpl->smarty->ext->_validateCompiled->decodeProperties($_smarty_tpl, array (
  'has_nocache_code' => false,
  'version' => '3.1.29',
  'unifunc' => 'content_5897e1074363e1_10064881',
  'file_dependency' => 
  array (
    '3980547df3c0e4fe38784878106ae120db6abe37' => 
    array (
      0 => '/home/demoesc/domains/demo.esc.vn/public_html/fonterra/application/views/templates/member.tpl',
      1 => 1486348400,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_5897e1074363e1_10064881 ($_smarty_tpl) {
?>
<div class="container">
	<div class="answer-result">
		<div class="row-fluid">
			<div class="span4">
				<div class="result-correct">
					<div class="row">
						<div class="row-fluid">
							<h3 class="result-title">Số câu trả lời đúng</h3>
							<div class="c100 p<?php echo $_smarty_tpl->tpl_vars['point']->value['p_correct'];?>
 green esc1">
								<span><?php echo $_smarty_tpl->tpl_vars['point']->value['correct'];?>
</span>
								<div class="slice">
									<div class="bar"></div>
									<div class="fill"></div>
								</div>
							</div>
						</div>
					</div>
					<div class="row">
						<div class="row-fluid">
							<h3 class="result-title">Tỷ lệ trả lời đúng</h3>
							<div class="c100 p<?php echo $_smarty_tpl->tpl_vars['point']->value['p_correct'];?>
 green esc1">
								<span><?php echo $_smarty_tpl->tpl_vars['point']->value['p_correct'];?>
%</span>
								<div class="slice">
									<div class="bar"></div>
									<div class="fill"></div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="span4">
				<div class="result-incorrect">
					<div class="row">
						<div class="row-fluid">
							<h3 class="result-title">Số câu trả lời sai</h3>
							<div class="c100 p<?php echo $_smarty_tpl->tpl_vars['point']->value['p_incorrect'];?>
 red esc1">
								<span><?php echo $_smarty_tpl->tpl_vars['point']->value['incorrect'];?>
</span>
								<div class="slice">
									<div class="bar"></div>
									<div class="fill"></div>
								</div>
							</div>
						</div>
					</div>
					<div class="row">
						<div class="row-fluid">
							<h3 class="result-title">Tỷ lệ trả lời sai</h3>
							<div class="c100 p<?php echo $_smarty_tpl->tpl_vars['point']->value['p_incorrect'];?>
 red esc1">
								<span><?php echo $_smarty_tpl->tpl_vars['point']->value['p_incorrect'];?>
%</span>
								<div class="slice">
									<div class="bar"></div>
									<div class="fill"></div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="span4">
				<div class="result-score">
					<div class="row-fluid">
						<h3 class="result-title">Tổng số điểm</h3>
						<div class="c100 p<?php echo $_smarty_tpl->tpl_vars['point']->value['p_correct'];?>
 big esc2">
							<span><?php echo $_smarty_tpl->tpl_vars['point']->value['score'];?>
</span><b></b>
							<div class="slice">
								<div class="bar"></div>
								<div class="fill"></div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<?php echo '<script'; ?>
>
			esc(document).ready(function(){
				var dem = 0;
				var id = [];
				esc(".esc1").each(function(){
					var self = this;
					dem++;
					var o_class = esc(self).attr("class").split(" ");
					var percent = o_class[1].substring(1);
					var new_percent = 0;
					var value = esc(self).children("span").text();
					var new_value = 0;
					var n = value.indexOf("%");
					if(n>0){
						value = value.substring(0,n);
					}
					esc(self).removeClass("p"+percent);
					esc(self).addClass("p0");
					esc(self).children("span").text(0);
					time = 1000/percent;
					id[dem] = setInterval(function(){ 
						if(new_percent < percent){
							var old_percent = new_percent;
							new_percent++;
							if(n>0){
								new_value++;
								esc(self).children("span").text(new_value+"%");
							}
							else{
								new_value+=value/percent;
								esc(self).children("span").text(Math.round(new_value));
							}
							esc(self).toggleClass("p"+new_percent);
							esc(self).toggleClass("p"+old_percent);
						}
						else {
							clearInterval(id[dem]);
						}
					}, time);
				});
				//====
				var dem1 = 0;
				var id1 = [];
				esc(".esc2").each(function(){
					var self = this;
					dem1++;
					var o_class = esc(self).attr("class").split(" ");
					var percent = o_class[1].substring(1);
					var new_percent = 0;
					var value = esc(self).children("span").text();
					var new_value = 0;
					var n = value.indexOf("%");
					if(n>0){
						value = value.substring(0,n);
					}
					esc(self).removeClass("p"+percent);
					esc(self).addClass("p0");
					esc(self).children("span").text(0);
					time = 1000/percent;
					id1[dem1] = setInterval(function(){ 
						if(new_percent < percent){
							var old_percent = new_percent;
							new_percent++;
							if(n>0){
								new_value++;
								esc(self).children("span").text(new_value+"%");
							}
							else{
								new_value+=value/percent;
								esc(self).children("span").text(Math.round(new_value));
							}
							esc(self).toggleClass("p"+new_percent);
							esc(self).toggleClass("p"+old_percent);
						}
						else {
							clearInterval(id1[dem1]);
						}
					}, time);
				});
			});
		<?php echo '</script'; ?>
>
	</div>
</div><?php }
}
