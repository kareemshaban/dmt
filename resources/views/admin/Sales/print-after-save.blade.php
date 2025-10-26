<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Printing...</title>
    <script>
        window.onload = function() {
            // Open print page in new tab
            window.open("{{ $printUrl }}", "_blank");

            // Then redirect after short delay (e.g., 2 seconds)
            setTimeout(function () {
                window.location.href = "{{ $redirectUrl }}";
            }, 2000);
        }
    </script>
</head>
<body>
    <p>جارٍ الطباعة... سيتم توجيهك تلقائيًا.</p>
</body>
</html>
