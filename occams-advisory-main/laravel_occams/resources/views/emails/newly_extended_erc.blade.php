<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title></title>
</head>

<body>
    <p>Page URL: {{ $page_url }} </p>
    <p>current_own_business: {{ $current_own_business ?? '' }}</p>
    <p>Employee on W2: {{ $employee_on_w2 ?? '' }}</p>
    <p>Cleint Company Name: {{ $company_name ?? '' }}</p>
    <p>Cleint Name: {{ $full_name ?? '' }}</p>
    <p>Cleint State: {{ $state ?? '' }}</p>
    <p>Phone Number: {{ $phone_number ?? '' }}</p>
    <p>Cleint Email: {{ $email ?? '' }}</p>
    <p>Cleint took PPP loan: {{ $ppp_loan ?? '' }}</p>
    <p>Company gov restrictions: {{ $gov_restic ?? '' }}</p>
</body>

</html>
