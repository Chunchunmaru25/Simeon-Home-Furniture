<!DOCTYPE html>
<html>

<head>
    <title>Logging Out...</title>
</head>

<body>
    <p>You are being redirected...</p>

    <script>
        // Go back to the very first page
        window.location.href = window.history.length > 1 ? history.go(-(history.length - 1)) : '/';
    </script>
</body>

</html>
