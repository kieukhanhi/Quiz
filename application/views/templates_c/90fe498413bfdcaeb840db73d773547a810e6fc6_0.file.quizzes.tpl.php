<?php
/* Smarty version 3.1.29, created on 2021-08-24 21:48:05
  from "/home/danhgia/domains/joblinks.idn.vn/public_html/application/views/templates/quizzes.tpl" */

if ($_smarty_tpl->smarty->ext->_validateCompiled->decodeProperties($_smarty_tpl, array (
  'has_nocache_code' => false,
  'version' => '3.1.29',
  'unifunc' => 'content_612506a5f17845_26584196',
  'file_dependency' => 
  array (
    '90fe498413bfdcaeb840db73d773547a810e6fc6' => 
    array (
      0 => '/home/danhgia/domains/joblinks.idn.vn/public_html/application/views/templates/quizzes.tpl',
      1 => 1629816409,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_612506a5f17845_26584196 ($_smarty_tpl) {
?>
<div class="quizzes">
	<div class="container">
		<div class="quizzes-time">
			<span id="time-clock">00:02</span>
			<span id="quizzes-time-line"></span>
		</div>
		<div class="quizzes-main">
			<div class="row-fluid">
				<div class="span9">
					<div class="quizzes-content">
						<div class="quizzes-content-header">
							<span id="complete" class="button">Nộp bài</span>
							<h1>Làm bài trắc nghiệm</h1>
						</div>
						<div class="quizzes-content-body">
							<?php
$_from = $_smarty_tpl->tpl_vars['get']->value;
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
								<div id="quizz-question-<?php echo $_smarty_tpl->tpl_vars['k']->value+1;?>
" class="quizz-question<?php if ($_smarty_tpl->tpl_vars['k']->value == 0) {?> active<?php }?>" style="display:<?php if ($_smarty_tpl->tpl_vars['k']->value == 0) {?>block<?php } else { ?>none<?php }?>">
									<h2 class="quizz-title">
										Câu <?php echo $_smarty_tpl->tpl_vars['k']->value+1;?>
: 
										<span>
											<?php if ($_smarty_tpl->tpl_vars['v']->value['question_images'] != '') {?>
												<img src="<?php echo base_url();?>
uploads/<?php echo $_smarty_tpl->tpl_vars['v']->value['question_images'];?>
" alt="<?php echo $_smarty_tpl->tpl_vars['v']->value['question_images'];?>
" width="300" />
											<?php } else { ?>
												<?php echo $_smarty_tpl->tpl_vars['v']->value['question'];?>

											<?php }?>
										</span>
									</h2>
									<div class="quizz-content">
										<ul id="list-answers-<?php echo $_smarty_tpl->tpl_vars['k']->value+1;?>
">
											<?php $_smarty_tpl->tpl_vars['i'] = new Smarty_Variable('', null);
$_smarty_tpl->ext->_updateScope->updateScope($_smarty_tpl, 'i', 0);?>
											<?php
$_from = $_smarty_tpl->tpl_vars['v']->value['value'];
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
												<?php $_smarty_tpl->tpl_vars['new_var'] = new Smarty_Variable(("qvalue_").($_smarty_tpl->tpl_vars['k1']->value), null);
$_smarty_tpl->ext->_updateScope->updateScope($_smarty_tpl, 'new_var', 0);?>
												<?php if ($_smarty_tpl->tpl_vars['v1']->value || $_smarty_tpl->tpl_vars['v']->value[$_smarty_tpl->tpl_vars['new_var']->value]) {?>
												<li>
													<input type="radio" id="anwe-<?php echo $_smarty_tpl->tpl_vars['k']->value;?>
-<?php echo $_smarty_tpl->tpl_vars['k1']->value;?>
" name="anwe<?php echo $_smarty_tpl->tpl_vars['k']->value;?>
" value="<?php echo $_smarty_tpl->tpl_vars['k1']->value;?>
"/>
													<label for="anwe-<?php echo $_smarty_tpl->tpl_vars['k']->value;?>
-<?php echo $_smarty_tpl->tpl_vars['k1']->value;?>
">
														<span class="question-checkbox"></span>
														<?php if ($_smarty_tpl->tpl_vars['v']->value[$_smarty_tpl->tpl_vars['new_var']->value] != '') {?>
															<img src="<?php echo base_url();?>
uploads/<?php echo $_smarty_tpl->tpl_vars['v']->value[$_smarty_tpl->tpl_vars['new_var']->value];?>
" alt="<?php echo $_smarty_tpl->tpl_vars['v']->value[$_smarty_tpl->tpl_vars['new_var']->value];?>
" width="100" />
														<?php } else { ?>
															<?php echo $_smarty_tpl->tpl_vars['v1']->value;?>

														<?php }?>
													</label>
												</li>
												<?php }?>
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
										</ul>
									</div>
								</div>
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
						</div>
						<div class="quizzes-controls">
							<div class="quizzes-prev disabled" id="prev"><i class="fa fa-long-arrow-left" aria-hidden="true"></i> Câu trước</div>
							<div class="quizzes-next" id="next">Câu tiếp theo <i class="fa fa-long-arrow-right" aria-hidden="true"></i></div>
						</div>
					</div>
				</div>
				<div class="span3">
					<div class="quizzes-question">
						<ul>
						<?php
$_from = $_smarty_tpl->tpl_vars['get']->value;
if (!is_array($_from) && !is_object($_from)) {
settype($_from, 'array');
}
$__foreach_v_2_saved_item = isset($_smarty_tpl->tpl_vars['v']) ? $_smarty_tpl->tpl_vars['v'] : false;
$__foreach_v_2_saved_key = isset($_smarty_tpl->tpl_vars['k']) ? $_smarty_tpl->tpl_vars['k'] : false;
$_smarty_tpl->tpl_vars['v'] = new Smarty_Variable();
$_smarty_tpl->tpl_vars['k'] = new Smarty_Variable();
$_smarty_tpl->tpl_vars['v']->_loop = false;
foreach ($_from as $_smarty_tpl->tpl_vars['k']->value => $_smarty_tpl->tpl_vars['v']->value) {
$_smarty_tpl->tpl_vars['v']->_loop = true;
$__foreach_v_2_saved_local_item = $_smarty_tpl->tpl_vars['v'];
?>
							<li id="number-question-<?php echo $_smarty_tpl->tpl_vars['k']->value+1;?>
" class="number-question<?php if ($_smarty_tpl->tpl_vars['k']->value == 0) {?> active<?php }?>"><span><?php echo $_smarty_tpl->tpl_vars['k']->value+1;?>
</span></li>
						<?php
$_smarty_tpl->tpl_vars['v'] = $__foreach_v_2_saved_local_item;
}
if ($__foreach_v_2_saved_item) {
$_smarty_tpl->tpl_vars['v'] = $__foreach_v_2_saved_item;
}
if ($__foreach_v_2_saved_key) {
$_smarty_tpl->tpl_vars['k'] = $__foreach_v_2_saved_key;
}
?>
						</ul>
					</div>
				</div>
			</div>
		</div>
		<div class="rejected-popup">
			<div class="rejected-popup-content">
				<div class="form-header">
					<h2 class="form-title">Thông báo!</h2>
				</div>
				<div class="rejected-popup-body">
					<div class="group-control" style="padding: 10px;text-align: center;">Bạn có muốn nộp bài hay không?</div>
					<div class="table-control-body">
						<div class="row-fluid">
							<div class="control-left">
								<a class="button" id="rejected-ok" href="javascript:void(0);">Nộp</a>
							</div>
							<div class="control-right">
								<a class="button" id="rejected-cancel" href="javascript:void(0);">Hủy</a>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="rejected-popup-background" style="display: none"></div>
		</div>
	</div>
	<?php echo '<script'; ?>
>
		var count = esc(".quizzes-question").find("li").length;
		esc(".quizzes-controls > div").click(function(){
			var action = esc(this).attr("id");
			var id= esc(".quizz-question.active").attr("id").split("-")[2];
			if(action=="next"){
				if(id<count){
					if(!esc(this).hasClass("disabled")){
						id++;
						esc(".quizzes-controls > div").removeClass("disabled");
						if(id>=count){
							esc(this).addClass("disabled");
						}
					}
				}
			}
			else{
				if(id>1){
					if(!esc(this).hasClass("disabled")){
						id--;
						esc(".quizzes-controls > div").removeClass("disabled");
						if(id<2){
							esc(this).addClass("disabled");
						}
					}
				}
			}
			esc(".quizz-question.active").hide();
			esc(".quizz-question.active").removeClass("active");
			esc("#quizz-question-"+id).show();
			esc("#quizz-question-"+id).addClass("active");
			esc(".number-question.active").removeClass("active");
			esc("#number-question-"+id).addClass("active");
		});
		esc(".quizzes #complete").click(function(){
			$.get( "<?php echo base_url();?>
quizzes/timeout/<?php echo $_smarty_tpl->tpl_vars['caching']->value;?>
", function( data ) {});
			if(!esc(this).hasClass("disabled")){
				esc(".table-content > form").attr("action","<?php echo base_url();?>
admin/attitude_results/rejected");
				var popup = esc(".rejected-popup .rejected-popup-content");
				var bgpopup = esc(".rejected-popup .rejected-popup-background");
				popup.show();
				var height = esc(window).height();
				var width = esc(window).width();
				var p_height = esc(popup).outerHeight();
				var p_width = esc(popup).outerWidth();
				popup.hide();
				if(height>p_height){
					esc(popup).css("top",(height-p_height)/2)
				}
				if(width>p_width){
					esc(popup).css("left",(width-p_width)/2)
				}
				bgpopup.show();
				popup.slideToggle();
				
			}
		});
		esc('#rejected-ok').click(function(){
			if(!esc(this).hasClass("disabled")){
				$.get( "<?php echo base_url();?>
quizzes/timeout/<?php echo $_smarty_tpl->tpl_vars['caching']->value;?>
", function( data ) {
					window.location = "<?php echo base_url();?>
member";
				});
			}
		});
		esc("#rejected-cancel").click(function(){
			var popup = esc(".rejected-popup .rejected-popup-content");
			var bgpopup = esc(".rejected-popup .rejected-popup-background");
			bgpopup.hide();
			popup.hide();
		});
		esc(".quizzes-question .number-question > span").click(function(){
			var id= esc(this).parent().attr("id").split("-")[2];
			if(id<count && id>1){
				esc(".quizzes-controls > div").removeClass("disabled");
			}
			else{
				if(id==1){
					esc(".quizzes-controls > div").removeClass("disabled");
					esc(".quizzes-controls > div#prev").addClass("disabled");
				}
				else{
					esc(".quizzes-controls > div").removeClass("disabled");
					esc(".quizzes-controls > div#next").addClass("disabled");
				}
			}
			esc(".quizz-question.active").hide();
			esc(".quizz-question.active").removeClass("active");
			esc("#quizz-question-"+id).show();
			esc("#quizz-question-"+id).addClass("active");
			esc(".number-question.active").removeClass("active");
			esc("#number-question-"+id).addClass("active");
		});
		esc(".quizz-content ul li label").click(function(){
			esc(".number-question.active").addClass("checked");
			if(!esc(this).children("span").hasClass("checked")){
				var question = parseInt(esc(this).attr("for").split("-")[1])+1;
				var answer = parseInt(esc(this).attr("for").split("-")[2]);
				esc("#list-answers-"+question+" li .question-checkbox").removeClass("checked");
				esc(this).children("span").addClass("checked");
				$.get( "<?php echo base_url();?>
quizzes/settime/<?php echo $_smarty_tpl->tpl_vars['caching']->value;?>
/"+question+"/"+answer, function( data ) {});
			}
			var check = true;
			esc(".number-question").each(function(){
				if(!esc(this).hasClass("checked")){
					check = false;
				}
			});
			if(check){
				esc("#complete").removeClass("disabled");
			}
		});
		function checkTime(i) {
			if (i < 10) {
				i = "0" + i
			};
			return i;
		}
		function setTime(time){
			if(time==0){
				return 59;
			}
			else {
				time--;
				return checkTime(time);
			}
		}
		function setHour(time){
			if(time==0){
				return 23;
			}
			else {
				time--;
				return checkTime(time);
			}
		}
		esc(document).ready(function(){
			var h = Math.floor(<?php echo $_smarty_tpl->tpl_vars['total']->value;?>
/ 60);
			if(h>0)
				h--;
			var m = <?php echo $_smarty_tpl->tpl_vars['total']->value;?>
%60;
			if(m==0)
				m=59;
			else {
				m--;
			}
			var s = 59;
			h = checkTime(h);
			m = checkTime(m);
			s = checkTime(s);
			esc("#time-clock").text(h+":"+m+":"+s);
			time = <?php echo $_smarty_tpl->tpl_vars['total']->value;?>
*60000;
			var dem = 0;
			before = new Date();
			var elem = document.getElementById("quizzes-time-line");
			var id = setInterval(frame, 10);
			function frame() {
				now = new Date();
				var elapsedTime =(now.getTime()-before.getTime());
				if(elapsedTime>=time+10){
					elem.style.width = '0%';
					esc("#time-clock").text(00+":"+00+":"+00);
					clearInterval(id);
					$.get( "<?php echo base_url();?>
quizzes/timeout/<?php echo $_smarty_tpl->tpl_vars['caching']->value;?>
", function( data ) {
						alert("Hết giờ làm bài");
						window.location = "<?php echo base_url();?>
";
					});
				}
				else {
					temp=parseInt(parseInt(elapsedTime/10)/100);
					if(temp>dem){
						dem = temp;
						if(dem%3600==0){
							h = setHour(h);
							m = setTime(m);
							s = setTime(s);
							esc("#time-clock").text(h+":"+m+":"+s);
						}
						else{
							if(dem%60==0){
								m = setTime(m);
								s = setTime(s);
								esc("#time-clock").text(h+":"+m+":"+s);
							}
							else{
								s = setTime(s);
								esc("#time-clock").text(h+":"+m+":"+s);
							}
						}
						
					}
					width=100-elapsedTime*100/time; 
					if(width<50 && width>25){
						esc("#quizzes-time-line").addClass("yellow");
					}
					else{
						if(width<25){
							esc("#quizzes-time-line").removeClass("yellow");
							esc("#quizzes-time-line").addClass("red");
						}
					}
					elem.style.width = width + '%';
				}
			}
		});
		function disableF5(e) { if ((e.which || e.keyCode) == 116 || (e.which || e.keyCode) == 123 || (e.which || e.keyCode) == 82) e.preventDefault(); };
		$(document).ready(function(){
			$(document).on("keydown", disableF5);
		});
		
		//disable right click
		$(document).on({
			"contextmenu": function(e) {
				console.log("ctx menu button:", e.which); 

				// Stop the context menu
				e.preventDefault();
			},
			"mousedown": function(e) { 
				console.log("normal mouse down:", e.which); 
			},
			"mouseup": function(e) { 
				console.log("normal mouse up:", e.which); 
			}
		});
		
		history.pushState(null, null, '');
		window.addEventListener('popstate', function(event) {
			history.pushState(null, null, '');
		});
		function goodbye(e) {
			if(!e) e = window.event;
			//e.cancelBubble is supported by IE - this will kill the bubbling process.
			e.cancelBubble = true;
			e.returnValue = 'You sure you want to leave/refresh this page?';
		 
			//e.stopPropagation works in Firefox.
			if (e.stopPropagation) {
				e.stopPropagation();
				e.preventDefault();
			}
		}
		window.onbeforeunload=goodbye;
	<?php echo '</script'; ?>
>
</div><?php }
}
