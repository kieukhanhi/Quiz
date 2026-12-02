<div class="container">
	<div class="answer-result">
		<div class="row-fluid">
			<div class="span4">
				<div class="result-correct">
					<div class="row">
						<div class="row-fluid">
							<h3 class="result-title">Số câu trả lời đúng</h3>
							<div class="c100 p{$point['p_correct']} green esc1">
								<span>{$point['correct']}</span>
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
							<div class="c100 p{$point['p_correct']} green esc1">
								<span>{$point['p_correct']}%</span>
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
							<div class="c100 p{$point['p_incorrect']} red esc1">
								<span>{$point['incorrect']}</span>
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
							<div class="c100 p{$point['p_incorrect']} red esc1">
								<span>{$point['p_incorrect']}%</span>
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
						<div class="c100 p{$point['p_correct']} big esc2">
							<span>{$point['score']}</span><b></b>
							<div class="slice">
								<div class="bar"></div>
								<div class="fill"></div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<script>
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
		</script>
	</div>
</div>