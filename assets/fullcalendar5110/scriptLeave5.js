document.addEventListener("DOMContentLoaded", function () {
	// const baseUrl = "http://localhost:8080/logsheet/";
	// const baseUrl = "http://192.168.188.254/logsheet/";

	// calendar Leave
	var calendarEl = document.getElementById("calendar");
	var calendar = new FullCalendar.Calendar(calendarEl, {
		initialView: 'dayGridMonth',

		// header Toolbar
		customButtons: {
			myCustomButton: {
				text: "Add new",
				click: function () {
					openModal();
					$("#addEventModalLabel").html('Add Leave Proposal');
					$("#addLeaveType").val('');
					$("#addLeaveStartDate").val('');
					$("#addLeaveEndDate").val('');
					$("#addLeaveReason").val('');
					$("#addLeaveDescription").val('');
					$("#addLeaveStatus").val('');
					$("#addLeaveDatetime").val('');
					$("#buttonAddEventSubmit").show();
					$("#buttonAddEventPurge").hide();
					$("#buttonAddEventDelete").hide();
					$("#buttonAddEventUpdate").hide();
				},
			}			
		},

		headerToolbar: {
			left: "myCustomButton",
			center: "title",
			right: 'today prev,next',
		},

		editable: true,
		selectable: true,
		events: baseUrl + "leave/allCalendarData",

		//Click on date
		dateClick: function (evt) {
			const date = evt.dateStr;
			// console.log(evt);
			$.ajax({
				url: baseUrl + "leave/getEventByDate",
				data: { date: date },
				method: "post",
				dataType: "json",
				success: function (data) {					
					$("#cardLeaveByDay .card-header").html('Proposal on : <span class="text-danger">' + toDateLong(evt.dateStr) + "</span>");
					$("#tableCardLeaveByDay tbody").html("");
					$.each(data, function (i, d) {
						$("#tableCardLeaveByDay tbody").append(
							"<tr><td>" +
								(parseInt(i) + 1) +
								"</td><td>" +
								d.agent +
								"</td><td>" +
								toDatetime(d.created_at) +
								"</td></tr>"
						);
					});
				},
			});
		},

		// Click on event
		eventClick: function (info) {
			$("#buttonAddEventSubmit").hide();
			$("#buttonAddEventUpdate").show();
			$("#buttonAddEventPurge").show();
			$("#buttonAddEventDelete").show();
			$("#addEventModalLabel").html('View/Edit Leave Proposal');
			const id = info.event._def.publicId;
			$.ajax({
				url: baseUrl + "leave/getEventById",
				data: {
					id: id,
				},
				method: "post",
				dataType: "json",
				success: function (data) {
					$("#addLeaveId").val(data.id);
					$("#addLeaveType").val(data.permit_type);
					$("#addLeaveStartDate").val(data.start_date);
					$("#addLeaveEndDate").val(data.end_date);
					$("#addLeaveReason").val(data.reason);
					$("#addLeaveDescription").val(data.description);
					$("#addLeaveStatus").val(data.permit_status).change();
					$("#addLeaveDatetime").val(data.created_at);
					if(data.color == '#01ff70') {
						$("#addLeaveSPI").prop("checked", true);
						$("#addLeaveSPI").prop("disabled", false);
					} else if (data.color !== '#28a745') {
						$("#addLeaveSPI").prop("disabled", true);
						$("#addLeaveSPI").prop("checked", false);
					} else {
						$("#addLeaveSPI").prop("checked", false);
						$("#addLeaveSPI").prop("disabled", false);
					}
				},
			});
			openModal();
		},
		eventColor: '#378006'
	});

	calendar.render();

	function openModal() {
		var locModal = $("addEventModal");
		var btnclose = document.getElementById("buttonClose");
		$("#addEventModal").modal("show");
	}

	function SwalConfirm(title, text, icon, confirmText, link) {
		Swal.fire({
			title: title,
			text: text,
			icon: icon,
			showCancelButton: true,
			confirmButtonColor: "#3085d6",
			cancelButtonColor: "#d33",
			confirmButtonText: confirmText,
		}).then((result) => {
			if (result.value) {
				window.location.href = link;
			}
		});
	}

	$("#buttonAddEventDelete").on("click", function () {
		const id = $("#addLeaveId").val();
		var title = "Please confirm!";
		var text = "Are you sure to cancel leave proposal!";
		var icon = "warning";
		var confirmText = "Yes, cancel";
		var link = baseUrl + "leave/dropEventById/" + id;
		SwalConfirm(title, text, link, confirmText, icon);
	});

	$("#buttonAddEventPurge").on("click", function () {
		const id = $("#addLeaveId").val();
		var title = "Please confirm!";
		var text = "Are you sure to delete leave proposal!";
		var icon = "warning";
		var confirmText = "Yes, cancel";
		var link = baseUrl + "leave/deleteEventById/" + id;
		SwalConfirm(title, text, link, confirmText, icon);
	});

	$("#buttonAddEventUpdate").on("click", function () {
		$("#formAddLeave").attr("action", baseUrl + "leave/updateEventById");
		$("#formAddLeave").submit();
	});	

	$("#addLeaveSPI").on("click", function(){
		const id = $("#addLeaveId").val();
		var checked = $(this).is(":checked");
		var stts = $("#addLeaveStatus").val();
	    $.ajax({
	    	url : baseUrl + 'leave/spileave',
	    	data : {
	    		'id' : id,
	    		'spiForm' : checked,
	    		'stts' : stts
	    	},
	    	method: 'post',
	    	success : function(e){
	    		window.location.reload(true);
	    	}
	    });
	});

	(() => {
		const drawer = document.getElementById('leaveSummaryDrawer');
		const btnOpen = document.getElementById('btnOpenLeaveSummary');
		const btnClose = document.getElementById('btnCloseLeaveSummary');
		const yearSelect = document.getElementById('summaryYearSelect');
		const tbody = document.getElementById('summaryTableBody');
		const statusEl = document.getElementById('summaryStatus');

		const endpointUrl = baseUrl + 'leave/summary_data';
		let activeController = null;

		function escapeHtml(value) {
		return String(value ?? '').replace(/[&<>"']/g, (ch) => ({
		  '&': '&amp;',
		  '<': '&lt;',
		  '>': '&gt;',
		  '"': '&quot;',
		  "'": '&#39;'
		}[ch]));
	}

	function formatDateBadge(isoDate) {
		// isoDate: "2026-12-02" -> "02 Des"
		const parts = String(isoDate).split('-');
		if (parts.length !== 3) return escapeHtml(isoDate);

		const months = [
		  'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
		  'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'
		];
		const day = parts[2].padStart(2, '0');
		const monthIdx = parseInt(parts[1], 10) - 1;
		const monthLabel = months[monthIdx] || parts[1];

		return `<span class="date-badge" title="${escapeHtml(isoDate)}">${day} ${monthLabel}</span>`;
	}

	function setLoading(isLoading, year) {
		if (isLoading && statusEl) {
		 	statusEl.textContent = `Ngamuat data taun ${year}...`;
		}
		if (isLoading && tbody) {
		 	tbody.innerHTML = `
		    	<tr>
		      		<td colspan="6" style="text-align:center; padding:16px;">
		        		Nuju ngambil data...
		      		</td>
		    	</tr>
		  	`;
		}
	}

	function renderSummaryRows(rows, year) {
		if (!tbody) return;

		if (statusEl) {
			statusEl.textContent = `Taun ${year} • ${rows.length} members`;
		}

		if (!Array.isArray(rows) || rows.length === 0) {
		  	tbody.innerHTML = `
		    	<tr>
		      		<td colspan="6" style="text-align:center; padding:16px;">
		        		Teu aya data cuti pikeun taun ${escapeHtml(year)}.
		      		</td>
		    	</tr>
		  	`;
		  	return;
		}

		tbody.innerHTML = rows.map((row) => {
		  	const dates = Array.isArray(row.approved_dates) ? row.approved_dates : [];
			const datesHtml = dates.length
			  ? '<div class="approved-dates-wrap">' + dates.map(formatDateBadge).join(', ') + '</div>'
			  : '<span style="color:#888;">-</span>';

		  	return `
		    	<tr>
		      		<td><strong>${escapeHtml(row.agent)}</strong></td>
		      		<td style="text-align:center;">${Number(row.quota ?? 0)}</td>
		      		<td style="text-align:center;">
		        		<span class="badge-blue">${Number(row.proposed_days ?? 0)}</span>
		      		</td>
			      	<td style="text-align:center;">
			        	<span class="badge-green-dark">${Number(row.approved_days ?? 0)}</span>
			      	</td>
			      	<td style="text-align:center;">
			        	<span class="badge-green-light">${Number(row.proposed_days ?? 0) + Number(row.approved_days ?? 0)}</span>
			      	</td>
			      	<td>${datesHtml}</td>
		    	</tr>
		  	`;
			}).join('');
		}

		async function fetchLeaveSummary(year) {
			const cleanYear = year || new Date().getFullYear();

			// Batalkeun request saméméhna lamun can réngsé
			if (activeController) {
		  		activeController.abort();
			}
			activeController = new AbortController();

			setLoading(true, cleanYear);

			try {
		  		const url = `${endpointUrl}?year=${encodeURIComponent(cleanYear)}`;
		  		const response = await fetch(url, {
		    		method: 'GET',
		    		headers: {
		      		'Accept': 'application/json',
		      		'X-Requested-With': 'XMLHttpRequest'
		    		},
		    		signal: activeController.signal
		  		});

		  		if (!response.ok) {
		    		throw new Error(`HTTP ${response.status}`);
		  		}

			  	const payload = await response.json();
			  	renderSummaryRows(payload.rows || [], payload.year || cleanYear);
			} catch (err) {
		  		if (err.name === 'AbortError') return;
		  		if (statusEl) {
		    		statusEl.textContent = 'Gagal ngamuat data';
		  		}
		  		if (tbody) {
		    		tbody.innerHTML = `
		      			<tr>
		        			<td colspan="6" style="text-align:center; padding:16px; color:#b91c1c;">
		          				Aya gangguan pas ngambil data: ${escapeHtml(err.message)}
		        			</td>
		      			</tr>
	    			`;
		  		}
			}
		}

		function openDrawer() {
			if (!drawer) return;
			drawer.classList.add('is-open');
			fetchLeaveSummary(yearSelect ? yearSelect.value : new Date().getFullYear());
		}

		function closeDrawer() {
			if (!drawer) return;
			drawer.classList.remove('is-open');
			if (activeController) {
		  		activeController.abort();
			}
		}

		btnOpen?.addEventListener('click', openDrawer);
		btnClose?.addEventListener('click', closeDrawer);

		yearSelect?.addEventListener('change', (e) => {
			fetchLeaveSummary(e.target.value);
		});

		// Opsional: tutup ku tombol Escape
		document.addEventListener('keydown', (e) => {
			if (e.key === 'Escape' && drawer?.classList.contains('is-open')) {
		  		closeDrawer();
			}
		});
	})();

	function fixPercentage(value, precision) {
		var multiplier = Math.pow(10, precision || 0);
		return Math.round(value * 100 * multiplier) / multiplier;
	}

	function toPeriod(data) {
		month = [
			"January",
			"February",
			"March",
			"April",
			"May",
			"June",
			"July",
			"August",
			"September",
			"October",
			"November",
			"December",
		];
		dateArray = data.substring(0, 10).split("-");
		if (dateArray[0] == "0000") {
			return "-";
		} else {
			period = month[parseInt(dateArray[1]) - 1] + " " + dateArray[0];
			return period;
		}
	}

	function toPeriodMin(data) {
		month = [
			"Jan",
			"Feb",
			"Mar",
			"Apr",
			"May",
			"Jun",
			"Jul",
			"Aug",
			"Sep",
			"Oct",
			"Nov",
			"Dec",
		];
		dateArray = data.substring(0, 10).split("-");
		if (dateArray[0] == "0000") {
			return "-";
		} else {
			period =
				month[parseInt(dateArray[1]) - 1] + "-" + dateArray[0].substr(2, 2);
			return period;
		}
	}

	function toDatetime(data) {
		month = [
			"Jan",
			"Feb",
			"Mar",
			"Apr",
			"May",
			"Jun",
			"Jul",
			"Aug",
			"Sep",
			"Oct",
			"Nov",
			"Dec",
		];
		dateArray = data.substring(0, 10).split("-");
		if (dateArray[0] == "0000") {
			return "-";
		} else {
			date =
				dateArray[2] +
				"-" +
				month[parseInt(dateArray[1]) - 1] +
				"-" +
				dateArray[0];
			time = data.substring(11);
			return date + " " + time;
		}
	}

	function toDateLong(data) {
		month = [
			"January",
			"February",
			"March",
			"April",
			"May",
			"June",
			"July",
			"August",
			"September",
			"October",
			"November",
			"December",
		];
		dateArray = data.substring(0, 10).split("-");
		if (dateArray[0] == "0000") {
			return "-";
		} else {
			date =
				dateArray[2] +
				" " +
				month[parseInt(dateArray[1]) - 1] +
				" " +
				dateArray[0];
			// time = data.substring(11);
			return date;
		}
	}

	// Sweat Alert for Flash Message
	const flashData = $(".flashmessage").html();
	const arr = flashData.split("|");
	const title = arr[0];
	const type = arr[1];
	const text = arr[2];
	
	if (flashData) {
		Swal.fire({
			title: title,
			text: text,
			icon: arr[1],
		});
	}

	// Confim Sweat Alert
	function SwalConfirm(title, text, link, confirmText, icon) {
		Swal.fire({
			title: title,
			text: text,
			icon: icon,
			showCancelButton: true,
			confirmButtonColor: "#007BFF",
			cancelButtonColor: "#DC3545",
			confirmButtonText: confirmText,
		}).then((result) => {
			if (result.value) {
				window.location.href = link;
			}
		});
	}

	// Sweat Alert Info
	function SwalInfo(title, text, icon) {
		Swal.fire({
			title: title,
			text: text,
			icon: icon
		});
	}
});
