<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
</head>
<body>

<p>New podcast has been successfully created, below are the podcast details:</p>
<br>
Title: {{$podcast['name']}} <br>
Created By: {{$admin['name']}}<br>
View: <a href="{{route('admin.podcasts.edit', $podcast['id']) }}">Click here</a>


</body>
</html>