<!DOCTYPE html>
<html>
	<head>
		<title>{{ $title }}</title>
	</head>
	<body>
      <header>
  <h1>laravel</h1>
  <nav>
    <ul>
      <li><a href="#">Главная</a></li>
      <li><a href="#">О нас</a></li>
      <li><a href="#">Контакты</a></li>
    </ul>
  </nav>
</header>

<footer>{{$slot}}</footer>
<footer style="background-color: #f1f1f1; padding: 10px; margin-top: 20px;">
  <p style="margin: 0; text-align: center;">&copy; 2025</p>
</footer>
	</body>
</html>
