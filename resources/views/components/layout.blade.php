<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5/themes.css" rel="stylesheet" type="text/css" />
</head>
<body>
<div class="mockup-window border border-base-300 w-full">

    <div class="grid place-content-center border-t border-base-300 h-80">
        <ul class="menu menu-horizontal bg-base-200">
            <li><a>About</a></li>
            <li><a>Home</a></li>
            <li><a>Contact</a></li>
        </ul>
        {{ $slot }}</div>
</div>



</body>
</html>
