<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->

	<title>{{ $title }}</title>

	<!-- Google font -->
	<link href="https://fonts.googleapis.com/css?family=Kanit:200" rel="stylesheet">

	{{-- tabler icons CSS --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css" />

	<!-- Custom stlylesheet -->
	<link type="text/css" rel="stylesheet" href="{{ asset('css/error-page.css') }}" />
</head>

<style>
	:root {
		--theme-color: {{ $setting->theme_color }};
	}
</style>

<body>
	<div id="error">
		<div class="error">
			<div class="error-page">
				<h1>{{ $errorcode }}</h1>
			</div>
			<h2>{{ $errortitle }}</h2>
			<p>{{ $slot }} <a href="{{ url()->previous() }}">Kembali ke halaman sebelumnya.</a></p>
			<div class="error-social">
				@if ($setting->link_tiktok)
					<a href="{{ $setting->link_tiktok }}"><i class="ti ti-brand-tiktok"></i></a>
				@endif
				@if ($setting->link_x)
					<a href="{{ $setting->link_x }}"><i class="ti ti-brand-x"></i></a>
				@endif
				@if ($setting->link_instagram)
					<a href="{{ $setting->link_instagram }}"><i class="ti ti-brand-instagram"></i></a>
				@endif
				@if ($setting->link_facebook)
					<a href="{{ $setting->link_facebook }}"><i class="ti ti-brand-facebook"></i></a>
				@endif
				@if ($setting->link_youtube)
					<a href="{{ $setting->link_youtube }}"><i class="ti ti-brand-youtube"></i></a>
				@endif
			</div>
		</div>
	</div>

</body><!-- This templates was made by Colorlib (https://colorlib.com) -->

</html>
