<!DOCTYPE html>
<html>

<head>
    <title>Login Page</title>
    <link rel="stylesheet" type="text/css" href="css/style.css" />
    <link href="https://fonts.googleapis.com/css2?family=Bruno+Ace+SC&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Josefin+Sans:ital,wght@1,100&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Sniglet&display=swap" rel="stylesheet" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@48,400,0,0" />

    <style>
        body {
            font-family: Arial, sans-serif;
            background-image: url('13.jpg');
            background-size: cover;
            background-position: cover;
            /* background-repeat: no-repeat; */
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 400px;
            margin: 0 auto;
            padding: 20px;
            border-radius: 12px;
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            margin-top: 100px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #fff;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
            font-family: "Bruno Ace SC", cursive;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
            color: #fff;
            font-family: "Bruno Ace SC", cursive;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 10px;
            border: none;
            border-radius: 4px;
            background-color: rgba(255, 255, 255, 0.5);
            background-blend-mode: multiply;
            /* opacity: 10%; */
            backdrop-filter: blur(5px);
            -webkit-backdrop-filter: blur(5px);
            box-shadow: inset 0 0 5px rgba(27, 12, 58, 0.1);
            font-family: "Bruno Ace SC", cursive;
            color: #030303;
        }

        input[type="submit"] {
            background-color: #0042cf;
            color: #fff;
            border: none;
            padding: 10px 20px;
            border-radius: 4px;
            cursor: pointer;
            width: 100%;
            font-family: "Sniglet", cursive;
        }

        input[type="submit"]:hover {
            background-color: #3778ea;
        }

        .button {
            margin-bottom: 20px;
            text-align: center;
            margin-bottom: 10px;
            margin-top: 30px;
        }

        .button a,
        p {
            margin-top: 20px;
            margin-bottom: 10px;
            display: block;
        }

        .icon-container {
            position: absolute;
            top: 15px;
            right: 0;
            margin: 10px;
        }
    </style>
</head>

<body>

    <div class="container">
        <h2 style="pointer-events: none;">Official Login</h2>

        <form method="post" action="controller/login.php">
            <div class="form-group">
                <label for="username" style="pointer-events: none;">Email Address</label>
                <input type="text" id="username" name="email" placeholder="Enter your E-mail address " required="" autofocus="" />
            </div>
            <div class="form-group">
                <label for="password" style="pointer-events: none;">Password</label>
                <input type="password" id="password" name="password" placeholder="Enter your password" required=""/>
            </div>
            <!-- <div class="checkbox mb-3">
            <label>
              <input type="checkbox" value="remember-me"> Stay logged in </label>
          </div> -->
            <div class="button p-4">
                <input type="submit" name="login" style="font-family: 'Montserrat', sans-serif" />
                <!-- <a href="register.php"><small>Click here to register</small> </a> -->
                <p class="mt-2 mb-2 "><small style="pointer-events: none;">© GovWEB</small></p>
                <div class="icon-container">
                    <a href="/govweb/public/index.php">
                        <span class="material-symbols-outlined">
                            account_circle
                        </span>
                    </a>
                </div>
            </div>
        </form>
    </div>
</body>

</html>