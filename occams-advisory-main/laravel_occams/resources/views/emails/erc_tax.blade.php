<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title></title>
</head>

<body>
    <p>Page URL: {{ $page_url }} </p>
    <p>How many W2 employees are on your payroll : {{ $w2_employees ?? '' }}</p>
    <p>Every business was impacted via delays and shutdowns. Please select Yes if your business was negatively impacted
        in anyway, even if it was minor: {{ $negative_impact ?? '' }}</p>
    <p>Did your business experience a decline in gross receipts for any quarter in 2020 or 2021 compared to 2019 :
        {{ $decline ?? '' }}</p>
    <p>Did your business receive PPP loans in 2020 or 2021 : {{ $loans ?? '' }}</p>
    <p>Cleint Name: {{ $full_name ?? '' }}</p>
    <p>Cleint Email: {{ $email ?? '' }}</p>
    <p>Phone Number: {{ $phone_no ?? '' }}</p>
    <p>Terms of the Service {{ $terms ?? '' }} {{ $service ?? '' }}</p>
</body>

</html>
