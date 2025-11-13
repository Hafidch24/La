<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> </title>
    <style>
      body {
      margin: 0;
      padding: 0;
      width: 100%;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(135deg, #74ebd5, #ACB6E5);
      height: 100vh;
      direction: ltr;
}

header {
  background-color: #333;
  color: #fff;
  padding: ;
  text-align: center;
}

nav {
  
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.logo {
  font-size: 24px;
  font-weight: bold;
  margin-right: 20px;
}


.links a {
  color: #fff;
  text-decoration: none;
  margin-left: 20px;
}


.links a:hover {
    color: #ccc;
    transition: color 0.3s ease-in-out;
}
header {
  width: ;
  height: 80px;
    background-color: #333;
    color: #fff;
    
    padding: 10px 20px;
    text-align: center;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

    </style>
</head>
<body>
    <header>
        <nav>
        <div class="logo">
                <h1>laravel</h1>
         </div>
            
       <div class="links">
          <a href="{{url('login')}}">login</a>
          <a href="{{url('register')}}">register</a>
       </div>
        </nav>
    </header>
    
</body>
</html>