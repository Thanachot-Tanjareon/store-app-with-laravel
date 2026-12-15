<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta http-equiv="X-UA-Compatible" content="ie=edge">
	<title>@yield("title")</title>

	{{-- @vite("resources/css/app.css") --}}
	<link rel="stylesheet" href="{{ asset("css/style.css") }}">
</head>
<body>

	<main class="container">
		<nav class="nav-bar">
			<div class="nav-bar__container">
				<a href="{{route("products.index")}}" class="navigator-link">Home</a>
				<a href="{{route("products.create")}}" class="navigator-link">Create</a>
			</div>
		</nav>
		@yield("content")
	</main>

</body>
</html>
