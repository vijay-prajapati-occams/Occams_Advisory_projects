<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title></title>
</head>

<body>
    <p>Page URL:- {{ $page_url }} </p>
    <p>Do you build or improve products, software, or processes?: :-  {{ $field_1 ?? '' }}</p>
    <p>Is your work based on engineering, software, or hard science? :- {{ $field_2 ?? '' }}</p>
    <p>Do you test different versions or prototypes? :- {{ $field_3 ?? '' }}</p>
    <p>Are you asking questions like "How do we develop it?" or "Do we have the capability to develop it?" :-
        {{ $field_4 ?? '' }}</p>
    <p>Cleint Name:- {{ $full_name ?? '' }}</p>
    <p>Cleint EEs Number:- {{ $ees_number ?? '' }}</p>
    <p>Cleint Email:- {{ $email_id ?? '' }}</p>
    <p>Phone Number:- {{ $phone_number ?? '' }}</p>
</body>

</html>
