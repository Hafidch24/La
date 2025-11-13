<!DOCTYPE html>
<html lang="ar">
<head>
  <meta charset="UTF-8">
  <title> {{ !empty($meta_title) ? $meta_title : ''  }} | laravel </title>
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(135deg, #74ebd5, #ACB6E5);
      display: flex;
    flex-direction: column;
    align-items: center;
      height: 100vh;
      direction: ltr;
    }
header {
  width: 100%;
    height: 80px;
  background-color: #333;
  color: #fff;
  padding: 5px 40px;
  text-align: center;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

nav {
  display: flex;
    justify-content: space-between;
    align-items: center;
    width: 100%;
    padding: 0 15px ;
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

  .container {
      background: white;
      padding: 40px;
      border-radius: 12px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
      width: 350px;
      text-align: center;
      margin-top: 50px;
    }

    h2 {
      margin-bottom: 20px;
      color: #333;
    }

    input {
      width: 100%;
      padding: 12px;
      margin: 10px 0;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 14px;
    }
    .rols{
width: 100%;
padding: 12px;
margin: 10px 0;
border: 1px solid #ccc;
border-radius: 8px;
font-size: 14px;
}

    button {
      width: 100%;
      padding: 12px;
      background-color: #007BFF;
      color: white;
      border: none;
      border-radius: 8px;
      font-size: 16px;
      cursor: pointer;
      margin-top: 10px;
      transition: background 0.3s;
    }

    button:hover {
      background-color: #0056b3;
    }

    a {
      display: block;
      margin-top: 15px;
      color: #007BFF;
      text-decoration: none;
      font-size: 14px;
    }

    a:hover {
      text-decoration: underline;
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
                <a href="{{url('/')}}">page</a>
            </div>
        </nav>
    </header>
    
  
  
  
  <div class="container">
   @yield('content')
  
  </div>
  
 
  
  
</body>
</html>
