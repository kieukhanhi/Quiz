<?php
/* Smarty version 3.1.29, created on 2017-02-23 14:03:46
  from "/home/demoesc/domains/demo.esc.vn/public_html/fonterra/application/views/templates/admin/component/page_footer.tpl" */

if ($_smarty_tpl->smarty->ext->_validateCompiled->decodeProperties($_smarty_tpl, array (
  'has_nocache_code' => false,
  'version' => '3.1.29',
  'unifunc' => 'content_58ae89523928d8_64203714',
  'file_dependency' => 
  array (
    'd45942676ce0ceb8259725d9c667070de0acef6e' => 
    array (
      0 => '/home/demoesc/domains/demo.esc.vn/public_html/fonterra/application/views/templates/admin/component/page_footer.tpl',
      1 => 1487833394,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_58ae89523928d8_64203714 ($_smarty_tpl) {
?>
					</div>
				</div>
			</div>
		</div>
	</div>
	<footer class="footer">
		<div class="container">
			<div class="row-fluid">
				<div class="copyright">Copyright &copy; <?php echo date('Y');?>
 Fonterra</div>
				<div class="developed">Developed by <a href="http://esc.vn" target="blank"><img src="<?php echo base_url();?>
images/admin/esc-while.png" title="ESC" /></a></div>
			</div>
		</div>
	</footer>
	<?php echo '<script'; ?>
>
		function setFormContent(){
			var w_height = esc(window).height();
			var s_height = esc(".sidebar").outerHeight();
			var f_height = esc("footer.footer").outerHeight();
			var h_height = esc("header.header").outerHeight();
			if(s_height>w_height-f_height-h_height){
				esc(".main-content > .wrapper").css("min-height",s_height);
			}
			else {
				esc(".main-content > .wrapper").css("min-height",w_height-f_height-h_height);
			}
		}
		function showSubSidebar(){
			esc(".sidebar.long-sidebar .menu-item.menu-parent > a").click(function(){
				esc(this).parent().parent().find("ul.menu-child").slideUp();
				if(esc(this).children(".arrow").hasClass("active")){
					esc(this).children(".arrow").removeClass("active");
					esc(this).parent().removeClass("active");
				}
				else {
					esc(this).parent().parent().find(".arrow").removeClass("active");
					esc(this).parent().parent().find(".menu-item").removeClass("active");
					esc(this).children(".arrow").addClass("active");
					esc(this).parent().children("ul.menu-child").slideToggle();
					esc(this).parent().addClass("active");
				}
			});
		}
		function transfromSidebar() {
			esc(".sidebar .minimus-button").click(function(){
				esc(".sidebar").toggleClass("short-sidebar");
				esc(".sidebar").toggleClass("long-sidebar");
				esc(".main-content > .wrapper").toggleClass("long-content");
			});
		}
		esc(document).ready(function(){
			setFormContent();
			showSubSidebar();
			transfromSidebar()
			esc(window).resize(function(){
				setFormContent();
			});
		});
	<?php echo '</script'; ?>
>
</body>
</html><?php }
}
