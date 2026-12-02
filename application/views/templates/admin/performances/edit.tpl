<div class="pathway">
	<ul>
		<li>
			<i class="fa fa-home" aria-hidden="true"></i>
			<a href="{base_url()}admin">Trang chủ</a>
			<i class="fa fa-angle-right" aria-hidden="true"></i>
		</li>
		<li>
			<a href="{base_url()}admin/performances">Sale performances</a>
			<i class="fa fa-angle-right" aria-hidden="true"></i>
		</li>
		<li>
			<span>Chỉnh sửa sale performances</span>
		</li>
	</ul>
</div>
<div class="body-content">
	<div class="body-content-header">
		<h1 class="content-title">Chỉnh sửa sale performances</h1>
	</div>
	<div class="body-content-body">
		<div class="table-information">
			<h2 class="table-title">
				<span><i class="fa fa-user" aria-hidden="true"></i> Thông tin nhân viên</span>
			</h2>
			<div class="table-content">
				<div class="row-fluid">
					<div class="span6">
						<div><span>Nhân viên: {$user.name}</span></div>
						<div><span>Mã nhân viên: {$user.code}</span></div>
						<div><span>Vị trí: {$user.title}</span></div>
					</div>
					<div class="span6">
						<div><span>Trưởng nhóm: {$leader}</span></div>
						<div><span>Giám sát: {$supervisor}</span></div>
						<div><span>Quản lý vùng: {$manager}</span></div>
					</div>
				</div>
			</div>
		</div>
		<div class="table-attitude">
			<h2 class="table-title">
				<span><i class="fa fa-pencil-square-o" aria-hidden="true"></i> Sale performances</span>
			</h2>
			<div class="table-content">
				<form method="POST">
				<div class="form-content">
					<div class="item-body">
						<div class="row-fluid">
							<div class="span6">
								<div class="group-control">
									<label for="code">Điểm</label>
									<input name="score" id="score" value="{if isset($sale)}{$sale.score}{/if}" type="text" >
								</div>
							</div>
							<div class="span6">
								<div class="group-control">
									<label for="eid">Đợt đánh giá</label>
									<select name="eid">
									{foreach from=$eid key=k1 item=v1}
										<option value="{$v1.eid}"{if isset($sale)}{if $v1.eid == $sale.eid} selected{/if}{else}{if $k1 == count($eid)-1} selected{/if}{/if} >{$v1.evaluation_name}</option>
									{/foreach}
									</select>
									<div class="selectbox onlyselectbox">
										<span class="display-value">
											<span>
												{if isset($sale)}
													{foreach from=$eid key=k1 item=v1}
														{if $v1.eid == $sale.eid} {$v1.evaluation_name}{/if}
													{/foreach}
												{else}
													{$eid[count($eid)-1].evaluation_name}
												{/if}
											</span>
											<ul>
											{foreach from=$eid key=k1 item=v1 }
												<li value="{$v1.eid}"{if isset($sale)}{if $v1.eid == $sale.eid} class="active"{/if}{else}{if $k1 == count($eid)-1} class="active"{/if}{/if}>{$v1.evaluation_name}</li>
											{/foreach}
											</ul>
										</span>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="form-bottom-control">
					<div class="row-fluid">
						<div class="control-right">
							<button type="submit" class="button green" name="submit" value="confirmed"><i class="fa fa-floppy-o" aria-hidden="true"></i> Lưu</button>
							<a href="{base_url()}admin/performances" class="button default"><i class="fa fa-sign-out" aria-hidden="true"></i> Thoát</a>
						</div>
					</div>
				</div>
				</form>
			</div>
			<script>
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
			</script>
		</div>
	</div>
</div>