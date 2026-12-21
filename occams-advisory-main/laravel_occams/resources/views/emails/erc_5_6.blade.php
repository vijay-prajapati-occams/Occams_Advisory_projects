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
    <p>Client Company Name: {{ $company_name ?? '' }}</p>
    <p>Phone Number: {{ $phone_number ?? '' }}</p>
    <p>Client Email: {{ $email ?? '' }}</p>
    <p>Employee on W2: {{ $employee_on_w2 ?? '' }}</p>
    @if (isset($company_url))
        <p>Company URL: {{ $company_url ?? '' }}</p>
    @endif

    @if (isset($ppp_in_2020_2021))
        <p>Client ppp in 2020-2021: {{ $ppp_in_2020_2021 ?? '' }}</p>
    @endif
</body>

</html>
