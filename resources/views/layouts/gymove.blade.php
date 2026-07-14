<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="csrf-token" content="{{ csrf_token() }}">

	<title>@yield('title', config('app.name', 'Sistem Surat'))</title>

	<link rel="preconnect" href="https://fonts.bunny.net">
	<link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link href="{{ asset('assets/vendor/datatables/css/jquery.dataTables.min.css') }}" rel="stylesheet">
	<link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>
<body>
	<div id="preloader">
		<div class="sk-three-bounce">
			<div class="sk-child sk-bounce1"></div>
			<div class="sk-child sk-bounce2"></div>
			<div class="sk-child sk-bounce3"></div>
		</div>
	</div>

	<div id="main-wrapper">
		@include('layouts.partials.header')
		@include('layouts.partials.sidebar')

		<div class="content-body">
			<div class="container-fluid">
				@yield('content')
			</div>
		</div>
	</div>

	<script src="{{ asset('assets/vendor/global/global.min.js') }}"></script>
	<script src="{{ asset('assets/vendor/bootstrap-select/dist/js/bootstrap-select.min.js') }}"></script>
	<script src="{{ asset('assets/vendor/metismenu/js/metisMenu.min.js') }}"></script>
	<script src="{{ asset('assets/js/custom.min.js') }}"></script>
	<script src="{{ asset('assets/js/deznav-init.js') }}"></script>
	
	<!-- AJAX Pagination Handler -->
	<script>
		document.addEventListener("DOMContentLoaded", function() {
			document.body.addEventListener('click', function(e) {
				// Cek apakah yang diklik adalah tombol pagination yang tidak disabled/current
				var target = e.target.closest('.dataTables_paginate a.paginate_button:not(.disabled):not(.current)');
				if (!target) return;

				e.preventDefault();
				var url = target.getAttribute('href');
				if (!url || url === '#') return;

				var cardBody = target.closest('.card-body');
				if (!cardBody) {
					window.location.href = url;
					return;
				}

				// Efek loading
				cardBody.style.opacity = '0.5';
				cardBody.style.pointerEvents = 'none';
				
				fetch(url, {
					headers: { 'X-Requested-With': 'XMLHttpRequest' }
				})
				.then(response => {
					if (!response.ok) throw new Error('Network response was not ok');
					return response.text();
				})
				.then(html => {
					// Parser HTML yang 100% aman (mengambil keseluruhan dokumen baru)
					var parser = new DOMParser();
					var doc = parser.parseFromString(html, 'text/html');
					
					// Temukan .card-body dari halaman baru yang di-fetch
					// Karena bisa ada filter collapse (inner card-body), kita ambil card-body utama
					// Dalam struktur kita, tabel ada di dalam .card-body pertama setelah .card
					var newCardBody = doc.querySelector('.card > .card-body');
					
					if (newCardBody) {
						// Timpa isi HTML
						cardBody.innerHTML = newCardBody.innerHTML;
					} else {
						window.location.href = url;
					}
				})
				.catch(error => {
					console.error('AJAX Pagination Error:', error);
					window.location.href = url;
				})
				.finally(() => {
					cardBody.style.opacity = '1';
					cardBody.style.pointerEvents = 'auto';
				});
			});
		});
	</script>
	
	@yield('scripts')
</body>
</html>
