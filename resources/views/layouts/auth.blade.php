<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Roborotex</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    {!! NoCaptcha::renderJs() !!}
    <link rel="icon" type="image/webp" href="{{ asset('public/images/fabicon.webp') }}">
</head>
<body class="bg-gray-100 text-gray-900 flex items-center justify-center min-h-screen">

    <div class="w-full max-w-[440px] bg-white shadow-md rounded-lg p-8">
        @yield('content')
    </div>

</body>
</html>
