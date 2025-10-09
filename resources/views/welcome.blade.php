<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $setting->app_name . ' - ' . $setting->instansi }}</title>
    <link rel="icon" type="image/x-icon" href="{{ safe_image_url($setting->logo, 'images', 'images/default/logo.png') }}">
</head>
<body>
    Welcome to {{ $setting->app_name }} - {{ $setting->instansi }}!
</body>
</html>
