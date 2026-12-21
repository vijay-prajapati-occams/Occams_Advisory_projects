<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title></title>
</head>

<body>
    <h2>New Tariff Rebate Form Submission</h2>

    <p><strong>Business Legal Name:</strong> {{ $business_legal_name ?? '' }}</p>
    <p><strong>Full Name:</strong> {{ $full_name ?? '' }}</p>
    <p><strong>Email:</strong> {{ $email ?? '' }}</p>
    <p><strong>Phone Number:</strong> {{ $phone_number ?? '' }}</p>
    <p><strong>Company Website:</strong> {{ $company_website ?? '' }}</p>
    <p><strong>Best Time to Reach You:</strong> {{ $best_time_to_reach ?? '' }}</p>
    <p><strong>Importer of Record (IOR):</strong> {{ $importer_of_record ?? '' }}</p>
    <p><strong>Primary Industry:</strong> {{ $primary_industry ?? '' }}</p>
    <p><strong>Estimated Total Tariff Spend for 2025:</strong> {{ $estimated_tariff_spend ?? '' }}</p>

    @if (!empty($page_url))
        <p><strong>Page URL:</strong> {{ $page_url }}</p>
    @endif
</body>

</html>
