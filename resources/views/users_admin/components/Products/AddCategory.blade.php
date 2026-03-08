<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Category</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50">

    <!-- Responsive Grid -->
    <div class="p-4 grid grid-cols-1 md:grid-cols-2 xl:grid-cols-5 gap-4">

        @include('users_admin\components\Products\deleteCategory\color')
        @include('users_admin\components\Products\deleteCategory\material')
        @include('users_admin\components\Products\deleteCategory\type')
        @include('users_admin\components\Products\deleteCategory\room')
        @include('users_admin\components\Products\deleteCategory\slug')
    </div>
</body>

</html>
