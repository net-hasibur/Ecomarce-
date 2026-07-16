<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://cdn.tailwindcss.com"></script>@vite('resources/js/app.js') @inertiaHead
</head>

<body class="bg-stone-50 text-slate-900">
    <div id="app" data-page="{{ json_encode($page) }}"></div>
</body>

</html>
