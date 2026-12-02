<div class="container">
	<h1 class="title">Đánh giá Sức khỏe & An toàn lao động <span style="color: #ff0000">{$year}</span></h1>
	<div class="passport-quizz-list">
		<div class="row-fluid desktop">
			<div class="span4">
				{for $i=0 to $count-1 step 3}
				<div class="passport-quizz-item">
					<h2 class="passport-quizz-item-question">{$i+1}. {$quizzes[$i]["name"]}</h2>
					<div class="passport-quizz-item-description">{$quizzes[$i]["description"]}</div>
					<div class="passport-quizz-item-answer">
						<a class="button{if isset($quizzes[$i]['time1'])} button-green{/if}" href="{base_url()}passport/comment/1/{$i+1}/{$quizzes[$i]['id']}/{$year}">Lần 1</a>
						{if $time!=0}
						<a class="button{if isset($quizzes[$i]['time2'])} button-green{/if}" href="{base_url()}passport/comment/2/{$i+1}/{$quizzes[$i]['id']}/{$year}">Lần 2</a>
						{else}
						<span class="button">Lần 2</span>
						{/if}
					</div>
				</div>
				{/for}
			</div>
			{if $count > 1}
			<div class="span4">
				{for $i=1 to $count-1 step 3}
				<div class="passport-quizz-item">
					<h2 class="passport-quizz-item-question">{$i+1}. {$quizzes[$i]["name"]}</h2>
					<div class="passport-quizz-item-description">{$quizzes[$i]["description"]}</div>
					<div class="passport-quizz-item-answer">
						<a class="button{if isset($quizzes[$i]['time1'])} button-green{/if}" href="{base_url()}passport/comment/1/{$i+1}/{$quizzes[$i]['id']}/{$year}">Lần 1</a>
						{if $time!=0}
						<a class="button{if isset($quizzes[$i]['time2'])} button-green{/if}" href="{base_url()}passport/comment/2/{$i+1}/{$quizzes[$i]['id']}/{$year}">Lần 2</a>
						{else}
						<span class="button">Lần 2</span>
						{/if}
					</div>
				</div>
				{/for}
			</div>
			{/if}
			{if $count > 2}	
			<div class="span4">
				{for $i=2 to $count-1 step 3}
				<div class="passport-quizz-item">
					<h2 class="passport-quizz-item-question">{$i+1}. {$quizzes[$i]["name"]}</h2>
					<div class="passport-quizz-item-description">{$quizzes[$i]["description"]}</div>
					<div class="passport-quizz-item-answer">
						<a class="button{if isset($quizzes[$i]['time1'])} button-green{/if}" href="{base_url()}passport/comment/1/{$i+1}/{$quizzes[$i]['id']}/{$year}">Lần 1</a>
						{if $time!=0}
						<a class="button{if isset($quizzes[$i]['time2'])} button-green{/if}" href="{base_url()}passport/comment/2/{$i+1}/{$quizzes[$i]['id']}/{$year}">Lần 2</a>
						{else}
						<span class="button">Lần 2</span>
						{/if}
					</div>
				</div>
				{/for}
			</div>
			{/if}
		</div>

		<div class="row-fluid mobile">
			{for $i=0 to $count-1}
			<div class="passport-quizz-item">
				<h2 class="passport-quizz-item-question">{$i+1}. {$quizzes[$i]["name"]}</h2>
				<div class="passport-quizz-item-description">{$quizzes[$i]["description"]}</div>
				<div class="passport-quizz-item-answer">
					<a class="button{if isset($quizzes[$i]['time1'])} button-green{/if}" href="{base_url()}passport/comment/1/{$i+1}/{$quizzes[$i]['id']}/{$year}">Lần 1</a>
					{if $time!=0}
					<a class="button{if isset($quizzes[$i]['time2'])} button-green{/if}" href="{base_url()}passport/comment/2/{$i+1}/{$quizzes[$i]['id']}/{$year}">Lần 2</a>
					{else}
					<span class="button">Lần 2</span>
					{/if}
				</div>
			</div>
			{/for}
		</div>
	</div>
</div>