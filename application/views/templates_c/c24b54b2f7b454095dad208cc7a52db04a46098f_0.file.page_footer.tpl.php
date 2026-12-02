<?php
/* Smarty version 3.1.29, created on 2018-08-11 09:59:34
  from "/home/demoesc/domains/demo.esc.vn/public_html/danhgia1/application/views/templates/admin/component/page_footer.tpl" */

if ($_smarty_tpl->smarty->ext->_validateCompiled->decodeProperties($_smarty_tpl, array (
  'has_nocache_code' => false,
  'version' => '3.1.29',
  'unifunc' => 'content_5b6e51164c5256_66022819',
  'file_dependency' => 
  array (
    'c24b54b2f7b454095dad208cc7a52db04a46098f' => 
    array (
      0 => '/home/demoesc/domains/demo.esc.vn/public_html/danhgia1/application/views/templates/admin/component/page_footer.tpl',
      1 => 1533950571,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_5b6e51164c5256_66022819 ($_smarty_tpl) {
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
