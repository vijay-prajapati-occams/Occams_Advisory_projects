<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title></title>
</head>

<body>
    <p>Page URL {{ $page_url }}</p>
    <p>First Name :- {{ $first_name ?? '' }}</p>
    <p>Last Name :- {{ $last_name ?? '' }}</p>
    <p>Company name :- {{ $company_name ?? '' }}</p>
    <p>Website/URL :- {{ $website_url ?? '' }}</p>
    <p>Email Id:- {{ $email_id ?? '' }}</p>
    <p>phone Number:- {{ $phone_number ?? '' }}</p>
    <p>How can we help:- {{ $how_can_we_help ?? '' }}</p>
    <p>hear about us:- {{ $hear_about_us ?? '' }}</p>
    <p>Who requires this service?:- {{ $service ?? '' }}</p>
    <p>Business Need:- {{ $business_need ?? '' }}</p>
    <p>Individual :- {{ $individual ?? '' }}</p>

</body>

</html>
