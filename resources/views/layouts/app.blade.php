<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="@yield('meta-description', 'По умолчанию описание')">
    <meta name="keywords" content="@yield('meta-keywords', 'ключевые слова по умолчанию')">
    <title>@yield('title', 'Заголовок по умолчанию')</title>
<meta name="google-adsense-account" content="ca-pub-8756836454278847">
    <!-- Open Graph для соцсетей -->
    <meta property="og:title" content="@yield('title', 'Заголовок по умолчанию')">
    <meta property="og:description" content="@yield('meta-description', 'По умолчанию описание')">
    <meta property="og:image" content="{{ asset('images/kizdar-net-banner.jpg') }}">
    <meta property="og:url" content="{{ url()->current() }}">
		@include('front.app_styles')

		<link href="https://fonts.googleapis.com/css2?family=Jost:wght@400;500;600;700;800&display=swap" rel="stylesheet">

		@include('front.app_scripts')

<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=AW-10993363000">
</script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'AW-10993363000');
</script>
	<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-8756836454278847"
     crossorigin="anonymous"></script>
</head>
<body>
    @yield('content')
</body>
</html>
