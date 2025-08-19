<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<title>data pass in view</title>
	<link rel="stylesheet" href="">
</head>
<body>

	<h2>my articles</h2>
	<<ul>
		@foreach($articleName2 as $article2)
		<li>{{$articleName2}}</li>
		@endforeach
	</ul>
	<p>{{$articlePublished2}}</p>
	
</body>
</html>