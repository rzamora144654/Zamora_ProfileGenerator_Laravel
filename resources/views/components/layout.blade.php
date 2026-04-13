<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Generator</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800 font-sans antialiased p-6 md:p-12">
    <div class="max-w-5xl mx-auto">
        <header class="mb-8 border-b pb-4">
            <h1 class="text-3xl font-light text-gray-900">Profile Generator</h1>
        </header>

        <main>
            {{ $slot }}
        </main>
    </div>
</body>
</html>