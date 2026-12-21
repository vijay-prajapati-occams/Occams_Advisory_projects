<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
</head>
<body>

<p>New insight has been successfully created, below are the insight details:</p>
<br>
Title: {{$insight['name']}} <br>
Created By: {{$admin['name']}}<br>
View: <a href="{{route('admin.insights.edit', $insight['id']) }}">Click here</a>


</body>
</html>