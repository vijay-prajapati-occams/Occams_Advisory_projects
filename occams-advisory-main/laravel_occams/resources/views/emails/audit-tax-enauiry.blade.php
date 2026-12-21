<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title></title>
</head>

<body>
    <p>Page URL: {{ $page_url }} </p>
    <p>Have you claimed the ERC? : {{ $w2_employees_audit ?? '' }}</p>
    <p>Have you received an audit or IDR from the IRS regarding your ERC? : {{ $negative_impact_audit ?? '' }}</p>
    {{-- <p>How many quarters did you claim? : {{ $number_of_quarters ?? '' }}</p> --}}
    <p>How many quarters did you claim : {{$q2_2020 ?? ''}} {{$q3_2020 ?? ''}} {{$q4_2020 ?? ''}} {{$q1_2021 ?? ''}}  {{$q2_2021 ?? ''}}  {{$q3_2021 ?? ''}}  </p>

    <p>In what state is the primary business located? : {{ $state_audit ?? '' }}</p>
    <p>Who helped you claim the ERC? : {{ $erc_claim_company_name ?? '' }} </p>
    <p>Cleint Name: {{ $full_name_audit ?? '' }}</p>
    <p>Cleint Email: {{ $email_audit ?? '' }}</p>
    <p>Phone Number: {{ $phone_no_audit?? '' }}</p>
    {{-- <p>Terms of the Service {{ $terms ?? '' }} {{ $service ?? '' }}</p> --}}
</body>

</html>
