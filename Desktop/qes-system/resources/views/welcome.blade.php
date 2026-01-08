<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

    <div class="bg-white p-10 rounded-xl shadow-lg text-center max-w-md">
        <h1 class="text-4xl font-bold mb-4 text-gray-800">Welcome!</h1>
        <p class="text-gray-600 mb-6">
            Welcome to the Activity & Budget Tracking System.
            Please log in to continue.
        </p>

        <a href="{{ route('login') }}"
           class="inline-block bg-blue-600 text-white px-6 py-3 rounded-lg font-medium hover:bg-blue-700 transition">
           Go to Login
        </a>
    </div>

</body>
</html>
