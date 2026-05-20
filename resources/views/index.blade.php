<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registration Form</title>

  <style>
    body{
      font-family: Arial, sans-serif;
      background:#f4f4f4;
      display:flex;
      justify-content:center;
      align-items:center;
      height:100vh;
    }

    .form-box{
      background:white;
      padding:25px;
      border-radius:10px;
      width:320px;
      box-shadow:0 0 10px rgba(0,0,0,0.2);
    }

    h2{
      text-align:center;
      margin-bottom:20px;
    }

    input, select{
      width:100%;
      padding:10px;
      margin:10px 0;
      border:1px solid #ccc;
      border-radius:5px;
    }

    .gender{
      margin:10px 0;
    }

    button{
      width:100%;
      padding:10px;
      border:none;
      background:#007bff;
      color:white;
      border-radius:5px;
      cursor:pointer;
      font-size:16px;
    }

    button:hover{
      background:#0056b3;
    }
  </style>
</head>
<body>

  <div class="form-box">
    <h2>Registration Form</h2>

    <form action='/about' method='POST'>
        @csrf
      <input type="text" name='name' placeholder="Enter Name" required>

      <input type="email" name='email' placeholder="Enter Email" required>

      <input type="password" name='password' placeholder="Enter Password" required>

      <input type="number" name='age' placeholder="Enter Age" required>

      <div class="gender">
        <label>
         <input type="radio" name="gender" value="male"> Male


        </label>

        <label>
         <input type="radio" name="gender" value="female"> Female
        </label>
      </div>

      <button type="submit" name='btn'>Submit</button>
    </form>
  </div>

</body>
</html>