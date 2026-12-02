<div class="pathway">
	<ul>
		<li>
			<i class="fa fa-home" aria-hidden="true"></i>
			<span>Bảng điều khiển</span>
		</li>
	</ul>
</div>
<div class="body-content">
	<div class="body-content-header">
		<h1 class="content-title">Bảng điều khiển</h1>
	</div>
	<div class="dashboard-col">
		{if $session.title != 'KAM' && $session.title != 'MSM' && $session.title != 'RSM' && $session.title != 'MCM' && $session.title != 'ADM' && $session.title != 'SS' && $session.title != 'KAS' && $session.title != 'KATL' }
		<div class="dashboard-row">
			<div class="row-fluid">
				<div class="span6">
					<h2 class="table-title">
						<span><i class="fa fa-folder-open" aria-hidden="true"></i> Thống kê H&S passport</span>
					</h2>
					<div class="table-body">
						<table>
							<tr>
								<td>Năm</td>
								<td>{$smarty.now|date_format:"%Y"}</td>
							</tr>
							<tr>
								<td><a href="{base_url()}admin/passport_result/keyword/all/year/2017/time1/passed/page" title="Đã làm bài" >Đạt lần 1</a></td>
								<td><a href="{base_url()}admin/passport_result/keyword/all/year/2017/time1/passed/page" title="Đã làm bài" >{$ptime1}</a></td>
							</tr>
							<tr>
								<td><a href="{base_url()}admin/passport_result/keyword/all/year/2017/time2/passed/page" title="Chưa làm bài" >Đạt lần 2</a></td>
								<td><a href="{base_url()}admin/passport_result/keyword/all/year/2017/time2/passed/page" title="Chưa làm bài" >{$ptime2}</a></td>
							</tr>
							<tr>
								<td><a href="{base_url()}admin/passport_result/keyword/all/year/2017/feedback/true/page" title="Chưa làm bài" >Trao đổi</a></td>
								<td><a href="{base_url()}admin/passport_result/keyword/all/year/2017/feedback/true/page" title="Chưa làm bài" >{$pfeedback}</a></td>
							</tr>
						</table>
					</div>
				</div>
				<div class="span6">
					<h2 class="table-title">
						<span><i class="fa fa-folder-open" aria-hidden="true"></i> Thống kê trắc nghiệm</span>
					</h2>
					<div class="table-body">
						<table>
							<tr>
								<td>Số lượng nhân viên</td>
								<td>{$employers}</td>
							</tr>
							<tr>
								<td>Số lượng quản lý</td>
								<td>{$managers}</td>
							</tr>
							<tr>
								<td><a href="{base_url()}admin/user/keyword/all/done/1" title="Đã làm bài" >Số người đã làm bài</a></td>
								<td><a href="{base_url()}admin/user/keyword/all/done/1" title="Đã làm bài" >{$did}</a></td>
							</tr>
							<tr>
								<td><a href="{base_url()}admin/user/keyword/all/done/0" title="Chưa làm bài" >Số người chưa làm bài</a></td>
								<td><a href="{base_url()}admin/user/keyword/all/done/0" title="Chưa làm bài" >{$do_not}</a></td>
							</tr>
						</table>
					</div>
				</div>
			</div>
		</div>
		<div class="dashboard-row">
			<div class="row-fluid">
				<div class="span6">
					<h2 class="table-title">
						<span><i class="fa fa-folder-open" aria-hidden="true"></i> Thống kê đánh giá</span>
					</h2>
					<div class="table-body">
						<table>
							<tr>
								<td>Chưa đánh giá</td>
								<td>{$not_atti}</td>
							</tr>
							<tr>
								<td>Chờ duyệt</td>
								<td>{$atti}</td>
							</tr>
							<tr>
								<td>Đã duyệt</td>
								<td>{$yes_atti}</td>
							</tr>
							<tr>
								<td>Cần đánh giá lại</td>
								<td>{$re_atti}</td>
							</tr>
							<tr>
								<td>Lượt phản hồi</td>
								<td>{$feedback}</td>
							</tr>
						</table>
					</div>
				</div>
				<div class="span6">
					<h2 class="table-title">
						<span><i class="fa fa-folder-open" aria-hidden="true"></i> Xếp loại đánh giá</span>
					</h2>
					<div class="table-body">
						<table>
							<tr>
								<td>Luôn luôn</td>
								<td>{$exellent}</td>
							</tr>
							<tr>
								<td>Thỉnh thoảng</td>
								<td>{$great}</td>
							</tr>
							<tr>
								<td>Không bao giờ</td>
								<td>{$good}</td>
							</tr>
<!--							<tr>
								<td>Needs Improvement</td>
								<td>{$bad}</td>
							</tr>-->
							<!--<tr>-->
								<!--<td>Xếp loại trung bình</td>-->
								<!--<td>{$avg_attit}</td>-->
							<!--</tr>-->
						</table>
					</div>
				</div>
			</div>
		</div>
		
		<div class="dashboard-row">
			<div class="row-fluid">
				<div class="span6">
					<h2 class="table-title">
						<span><i class="fa fa-thumbs-up" aria-hidden="true"></i> Top 10 trắc nghiệm</span>
					</h2>
					<div class="table-body top-quizzes table-responsive">
						<table>
							<thead>
								<tr>
									<th>Mã nhân viên</th>
									<th>Họ và tên</th>
									<th>Thời gian</th>
									<th>Điểm</th>
									<th>Tỉ lệ đúng</th>
								</tr>
							</thead>
							<tbody>
								{foreach from=$top_quizzes key=k item=v}
								<tr>
									<td class="col-min">{$v.code}</td>
									<td><a href="{base_url()}admin/user/view/{$v.id}">{$v.name}</a></td>
									<td class="col-min">{$v.time_done}</td>
									<td class="col-min">{$v.score}</td>
									<td class="col-min">{$v.percentage}%</td>
								</tr>
								{/foreach}
							</tbody>
						</table>
					</div>
				</div>
				<div class="span6">
					<h2 class="table-title">
						<span><i class="fa fa-thumbs-up" aria-hidden="true"></i> Top 10 xuất sắc</span>
					</h2>
					<div class="table-body table-responsive">
						<table>
							<thead>
								<tr>
									<th>Mã nhân viên</th>
									<th>Họ và tên</th>
									<th>Tỉ lệ đúng</th>
								</tr>
							</thead>
							<tbody>
								{foreach from=$top_quizzes key=k item=v}
								<tr>
									<td class="col-min">{$v.code}</td>
									<td><a href="{base_url()}admin/user/view/{$v.id}">{$v.name}</a></td>
									<td class="col-min">{$v.percentage}%</td>
								</tr>
								{/foreach}
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
		
		<div class="dashboard-row">
			<div class="row-fluid">
				<h2 class="table-title">
					<span><i class="fa fa-thumbs-up" aria-hidden="true"></i> Thống kê theo quản lý</span>
				</h2>
				<div class="table-body table-responsive">
					<table>
						<thead>
							<tr>
								<th class="col-min">Mã nhân viên</th>
								<th>Họ và tên</th>
								<th class="col-min">Chức vụ</th>
								<th class="col-min">Đã làm</th>
								<th class="col-min">Chưa làm</th>
								<th class="col-min">Đã đánh giá</th>
								<th class="col-min">Chưa đánh giá</th>
								<th class="col-min">Đánh giá lại</th>
							</tr>
						</thead>
						<tbody>
							{foreach from=$data_managers key=k item=v}
							<tr>
								<td class="col-min">{$v.code}</td>
								<td><a href="{base_url()}admin/user/view/{$v.id}">{$v.name}</a></td>
								<td class="col-min">{$v.title}</td>
								<td class="col-min">{$v.quizz_done}</td>
								<td class="col-min">{$v.quizz_not}</td>
								<td class="col-min">{$v.quizz_att}</td>
								<td class="col-min">{$v.quizz_notatt}</td>
								<td class="col-min">{$v.quizz_reatt}</td>
							</tr>
							{/foreach}
						</tbody>
					</table>
				</div>
			</div>
		</div>
		
		<div class="dashboard-row">
			<div class="row-fluid">
				<h2 class="table-title">
					<span><i class="fa fa-thumbs-up" aria-hidden="true"></i> Thống kê theo giám sát</span>
				</h2>
				<div class="table-body table-responsive">
					<table>
						<thead>
							<tr>
								<th class="col-min">Mã nhân viên</th>
								<th>Họ và tên</th>
								<th class="col-min">Chức vụ</th>
								<th class="col-min">Đã làm</th>
								<th class="col-min">Chưa làm</th>
								<th class="col-min">Đã đánh giá</th>
								<th class="col-min">Chưa đánh giá</th>
								<th class="col-min">Đánh giá lại</th>
							</tr>
						</thead>
						<tbody>
							{foreach from=$data_supervior key=k item=v}
							<tr>
								<td class="col-min">{$v.code}</td>
								<td><a href="{base_url()}admin/user/view/{$v.id}">{$v.name}</a></td>
								<td class="col-min">{$v.title}</td>
								<td class="col-min">{$v.quizz_done}</td>
								<td class="col-min">{$v.quizz_not}</td>
								<td class="col-min">{$v.quizz_att}</td>
								<td class="col-min">{$v.quizz_notatt}</td>
								<td class="col-min">{$v.quizz_reatt}</td>
							</tr>
							{/foreach}
						</tbody>
					</table>
				</div>
			</div>
		</div>
		{else}
		<div class="dashboard-row">
			<div class="row-fluid">
				<div class="span6">
					<h2 class="table-title">
						<span><i class="fa fa-folder-open" aria-hidden="true"></i> Thống kê H&S passport</span>
					</h2>
					<div class="table-body">
						<table>
							<tr>
								<td>Năm</td>
								<td>{$smarty.now|date_format:"%Y"}</td>
							</tr>
							<tr>
								<td><a href="{base_url()}admin/passport_result/keyword/all/year/2017/time1/passed/page" title="Đã làm bài" >Đạt lần 1</a></td>
								<td><a href="{base_url()}admin/passport_result/keyword/all/year/2017/time1/passed/page" title="Đã làm bài" >{$ptime1}</a></td>
							</tr>
							<tr>
								<td><a href="{base_url()}admin/passport_result/keyword/all/year/2017/time2/passed/page" title="Chưa làm bài" >Đạt lần 2</a></td>
								<td><a href="{base_url()}admin/passport_result/keyword/all/year/2017/time2/passed/page" title="Chưa làm bài" >{$ptime2}</a></td>
							</tr>
							<tr>
								<td><a href="{base_url()}admin/passport_result/keyword/all/year/2017/feedback/true/page" title="Chưa làm bài" >Trao đổi</a></td>
								<td><a href="{base_url()}admin/passport_result/keyword/all/year/2017/feedback/true/page" title="Chưa làm bài" >{$pfeedback}</a></td>
							</tr>
						</table>
					</div>
				</div>
				<div class="span6">
					<h2 class="table-title">
						<span><i class="fa fa-folder-open" aria-hidden="true"></i> Thống kê trắc nghiệm</span>
					</h2>
					<div class="table-body">
						<table>
							<tr>
								<td>Số lượng nhân viên</td>
								<td>{$employers}</td>
							</tr>
							<tr>
								<td>Số lượng quản lý</td>
								<td>{$managers}</td>
							</tr>
							<tr>
								<td><a href="{base_url()}admin/user/keyword/all/done/1" title="Đã làm bài" >Số người đã làm bài</a></td>
								<td><a href="{base_url()}admin/user/keyword/all/done/1" title="Đã làm bài" >{$did}</a></td>
							</tr>
							<tr>
								<td><a href="{base_url()}admin/user/keyword/all/done/0" title="Chưa làm bài" >Số người chưa làm bài</a></td>
								<td><a href="{base_url()}admin/user/keyword/all/done/0" title="Chưa làm bài" >{$do_not}</a></td>
							</tr>
						</table>
					</div>
				</div>
			</div>
		</div>
		<div class="dashboard-row">
			<div class="row-fluid">
				<div class="span6">
					<h2 class="table-title">
						<span><i class="fa fa-folder-open" aria-hidden="true"></i> Thống kê đánh giá</span>
					</h2>
					<div class="table-body">
						<table>
							<tr>
								<td>Chưa đánh giá</td>
								<td>{$not_atti}</td>
							</tr>
							<tr>
								<td>Chờ duyệt</td>
								<td>{$atti}</td>
							</tr>
							<tr>
								<td>Đã duyệt</td>
								<td>{$yes_atti}</td>
							</tr>
							<tr>
								<td>Cần đánh giá lại</td>
								<td>{$re_atti}</td>
							</tr>
							<tr>
								<td>Lượt phản hồi</td>
								<td>{$feedback}</td>
							</tr>
						</table>
					</div>
				</div>
				<div class="span6">
					<h2 class="table-title">
						<span><i class="fa fa-folder-open" aria-hidden="true"></i> Xếp loại đánh giá</span>
					</h2>
					<div class="table-body">
						<table>
							<tr>
								<td>Luôn luôn</td>
								<td>{$exellent}</td>
							</tr>
							<tr>
								<td>Thỉnh thoảng</td>
								<td>{$great}</td>
							</tr>
							<tr>
								<td>Không bao giờ</td>
								<td>{$good}</td>
							</tr>
							<!--<tr>
								<td>Needs Improvement</td>
								<td>{$bad}</td>
							</tr>-->
							<!--<tr>-->
								<!--<td>Xếp loại trung bình</td>-->
								<!--<td>{$avg_attit}</td>-->
							<!--</tr>-->
						</table>
					</div>
				</div>
			</div>
		</div>
		
		{if $data_supervior != ""}
		<div class="dashboard-row">
			<div class="row-fluid">
				<h2 class="table-title">
					<span><i class="fa fa-thumbs-up" aria-hidden="true"></i> Thống kê theo giám sát</span>
				</h2>
				<div class="table-body table-responsive">
					<table>
						<thead>
							<tr>
								<th class="col-min">Mã nhân viên</th>
								<th>Họ và tên</th>
								<th class="col-min">Chức vụ</th>
								<th class="col-min">Đã làm</th>
								<th class="col-min">Chưa làm</th>
								<th class="col-min">Đã đánh giá</th>
								<th class="col-min">Chưa đánh giá</th>
								<th class="col-min">Đánh giá lại</th>
							</tr>
						</thead>
						<tbody>
							{foreach from=$data_supervior key=k item=v}
							<tr>
								<td class="col-min">{$v.code}</td>
								<td>{if $session.title != 'ADM'}<a href="{base_url()}admin/user/view/{$v.id}">{/if}{$v.name}{if $session.title == 'ADM'}</a>{/if}</td>
								<td class="col-min">{$v.title}</td>
								<td class="col-min">{$v.quizz_done}</td>
								<td class="col-min">{$v.quizz_not}</td>
								<td class="col-min">{$v.quizz_att}</td>
								<td class="col-min">{$v.quizz_notatt}</td>
								<td class="col-min">{$v.quizz_reatt}</td>
							</tr>
							{/foreach}
						</tbody>
					</table>
				</div>
			</div>
		</div>
		{/if}
		{/if}		
	</div>
</div>