<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
</head>
<body>

<p>New event has been successfully created, below are the event details:</p>
<br>
Title: {{$event['name']}} <br>
Created By: {{$admin['name']}}<br>
View: <a href="{{route('admin.events.edit', $event['id']) }}">Click here</a>


</body>
</html>