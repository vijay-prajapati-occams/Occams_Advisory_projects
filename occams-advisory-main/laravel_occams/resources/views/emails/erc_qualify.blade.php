<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title></title>
</head>

<body>
    <p>Page URL: {{ $page_url }} </p>
    <p>What is your legal business name? : {{ $business_name ?? '' }}</p>
    <p>When did you start your business month : {{ $select_month ?? '' }}</p>
    <p>When did you start your business year : {{ $select_year ?? '' }}</p>
    <p>How many W-2 employees did you employ on average in 2020?: {{ $w2_2020 ?? '' }}</p>
    <p>How many W-2 employees did you employ on average in 2021?: {{ $w2_2021 ?? '' }}</p>
    <p>client Full Name: {{ $full_name ?? '' }}</p>
    <p>Cleint Email: {{ $email_id ?? '' }}</p>
</body>

</html>
