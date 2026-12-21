<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title></title>
</head>

<body>
    <h2>EOR Checklist Download</h2>

    <p>Page URL: {{ $page_url }} </p>
    <p>Name: {{ $name }}</p>
    <p>Email: {{ $email }}</p>
    <p>Phone: {{ $phone }}</p>


    @if (!empty($page_url))
        <p><strong>Page URL:</strong> {{ $page_url }}</p>
    @endif
</body>

</html>


