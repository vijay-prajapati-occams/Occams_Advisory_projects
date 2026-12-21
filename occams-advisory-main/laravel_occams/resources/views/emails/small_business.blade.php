<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title></title>
</head>

<body>
    <p>Page URL: {{ $page_url }} </p>
    <p>First Name : {{ $first_name ?? '' }}</p>
    <p>Last Name : {{ $last_name ?? '' }}</p>
    <p>Email : {{ $email_id ?? '' }}</p>
    <p>Phone Number : {{ $phone_number ?? '' }}</p>
    <p>Legal Company Name : {{ $company_name ?? '' }}</p>
    <p>Company Website : {{ $company_website ?? '' }}</p>
    <p>Full-time W2 employees in 2021 : {{ $ft_w2_2021 ?? '' }}</p>
    <p>Part-time W2 employees in 2021 : {{ $pt_w2_2021 ?? '' }}</p>
    <p>Full shutdowns : {{ $full_shutdowns ?? '' }}</p>
    <p>Partial shutdowns : {{ $partial_shutdowns ?? '' }}</p>
    <p>Interrupted operations : {{ $interrupted_operations ?? '' }}</p>
    <p>Supply chain interruptions : {{ $supply_chain_interruptions ?? '' }}</p>
    <p>Inability to access equipment : {{ $inability_to_access_equipment ?? '' }}</p>
    <p>Limited capacity to operate : {{ $limited_capacity_to_operate ?? '' }}</p>
    <p>Inability to work with your vendors : {{ $inability_to_work_with_your_vendors ?? '' }}</p>
    <p>Reduction in services or goods offered to your customers :
        {{ $reduction_in_services_or_goods_offered_to_your_customers ?? '' }}</p>
    <p>Cut down in your hours of operation : {{ $cut_down_in_your_hours_of_operation ?? '' }}</p>
    <p>Shifting hours to increase sanitation of your facility :
        {{ $shifting_hours_to_increase_sanitation_of_your_facility ?? '' }}</p>
    <p>Challenges finding and retaining employees : {{ $challenges_finding_and_retaining_employees ?? '' }}</p>
    <p>Others : {{ $others ?? '' }}</p>
    <p>Full-time W2 employees in 2019 : {{ $ft_w2_2019 ?? '' }}</p>
    <p>Part-time W2 employees in 2019 : {{ $pt_w2_2019 ?? '' }}</p>
    <p>Full-time W2 employees in 2020 : {{ $ft_w2_2020 ?? '' }}</p>
    <p>Part-time W2 employees in 2020 : {{ $pt_w2_2020 ?? '' }}</p>
    <p>2020 Q1 : {{ $year_2020_Q1 ?? '' }}</p>
    <p>2020 Q2 : {{ $year_2020_Q2 ?? '' }}</p>
    <p>2020 Q3 : {{ $year_2020_Q3 ?? '' }}</p>
    <p>2020 Q4 : {{ $year_2020_Q4 ?? '' }}</p>
    <p>2021 Q1 : {{ $year_2021_Q1 ?? '' }}</p>
    <p>2021 Q2 : {{ $year_2021_Q2 ?? '' }}</p>
    <p>2021 Q3 : {{ $year_2021_Q3 ?? '' }}</p>
    <p>Describe how COVID has negatively impacted the business or changed how it operates since 2019. Be as descriptive
        as possible : {{ $covid_negative_impact ?? '' }}</p>
</body>

</html>
