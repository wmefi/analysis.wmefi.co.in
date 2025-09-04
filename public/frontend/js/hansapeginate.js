$('table.paginated').each(function () {
	var $table = $(this);
	var itemsPerPage = 2;
	var currentPage = 0;
	var pages = Math.ceil($table.find("tr:not(:has(th))").length / itemsPerPage);
	$table.bind('repaginate', function () {
		if (pages > 1) {
			var pager;
			if ($table.next().hasClass("pager"))
				pager = $table.next().empty(); else
				pager = $('<div class="pager hasnsabtn" id="mydiv" style="direction:ltr; " align="center"></div>');

			// $('<button class="pg-goto"></button>').text(' « First ').bind('click', function () {
			// 	currentPage = 0;
			// 	$table.trigger('repaginate');
			// }).appendTo(pager);

			$('<button class="pg-goto btn active"> < </button>').bind('click', function () {
				if (currentPage > 0)
					currentPage--;
				$table.trigger('repaginate');
			}).appendTo(pager);

			var startPager = currentPage > 2 ? currentPage - 2 : 0;
			var endPager = startPager > 0 ? currentPage + 3 : 5;
			if (endPager > pages) {
				endPager = pages;
				startPager = pages - 5; if (startPager < 0)
					startPager = 0;
			}

			// for (var page = startPager; page < endPager; page++) {
			// 	$('<span id="pg' + page + '" class="' + (page == currentPage ? 'pg-selected' : 'pg-normal') + '"></span>').text(page + 1).bind('click', {
			// 		newPage: page
			// 	}, function (event) {
			// 		currentPage = event.data['newPage'];
			// 		$table.trigger('repaginate');
			// 	}).appendTo(pager);
			// }

			$('<button class="pg-goto btn nextbtn"> > </button>').bind('click', function () {
				if (currentPage < pages - 1)
					currentPage++;
				$table.trigger('repaginate');
			}).appendTo(pager);
			// $('<button class="pg-goto"> Last » </button>').bind('click', function () {
			// 	currentPage = pages - 1;
			// 	$table.trigger('repaginate');
			// }).appendTo(pager);

			if (!$table.next().hasClass("pager"))
				pager.insertAfter($table);
			//pager.insertBefore($table);

		}// end $table.bind('repaginate', function () { ...

		$table.find(
			'tbody tr:not(:has(th))').hide().slice(currentPage * itemsPerPage, (currentPage + 1) * itemsPerPage).show();
	});

	$table.trigger('repaginate');
});
$(".pager > .btn").click(function(){
    $(".pager > .btn").removeClass("active");
	// $(this).addClass("active");
	$(".pager > .nextbtn").addClass("active");
});
