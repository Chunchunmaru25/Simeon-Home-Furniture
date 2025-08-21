<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Redirecting...</title>
    <script>
        // Store message in sessionStorage (survives page reload)
        sessionStorage.setItem('alert_type', @json($type));
        sessionStorage.setItem('alert_text', @json($text));

        // Go back 2 steps immediately
        history.go(-1);
    </script>
</head>

<body></body>

</html>
