<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title></title>
</head>

<body>
    <h2>New EOR Form Submission</h2>

    <p><strong>Full Name:</strong> {{ $full_name ?? '' }}</p>
    <p><strong>Email:</strong> {{ $email ?? '' }}</p>
    <p><strong>Phone:</strong> {{ $phone_number ?? '' }}</p>
    <p><strong>Company:</strong> {{ $company_name ?? '' }}</p>

    @if (!empty($page_url))
        <p><strong>Page URL:</strong> {{ $page_url }}</p>
    @endif


</body>

</html>
