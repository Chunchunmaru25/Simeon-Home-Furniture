<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Logging Out...</title>
    <meta http-equiv="refresh" content="3;url=/" />
</head>

<body>
    <p>You are being logged out... Redirecting to homepage.</p>

    <script>
        // Wait a moment for the logout message to display
        setTimeout(() => {
            // Navigate to the very first page in browser history (if any)
            history.go(-history.length);

            // Just in case history navigation fails, force redirect to homepage
            setTimeout(() => {
                window.location.replace('/');
            }, 300);
        }, 1000);
    </script>
</body>

</html>
