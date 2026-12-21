<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title></title>
</head>

<body>
    <p>Page URL: {{ $page_url }} </p>
    <p>Client Name: {{ $full_name ?? '' }}</p>
    <p>Client Business Name: {{ $business_name ?? '' }}</p>
    <p>Phone Number: {{ $phone_number ?? '' }}</p>
    <p>Client Email: {{ $email ?? '' }}</p>
    <p>Client Message: {{ $text_area ?? '' }}</p>
</body>

</html>
