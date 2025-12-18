<?php session_start(); ?>
<!DOCTYPE html>
<html lang="he" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>מערכת ניהול עבודות</title>

    <!-- Modern Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">

    <!-- Base Styles -->
    <style>
        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background: #f5f6fa;
            color: #222;
        }

        header {
            background: #4040a8ff;
            padding: 20px;
            color: #fff;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-radius: 10px;
            margin-top: 10px;
        }

        header .logo {
            font-size: 1.4rem;
            font-weight: 600;
        }

        nav a {
            color: #ddd;
            margin-left: 20px;
            text-decoration: none;
            transition: 0.3s;
          
        }

        nav a:hover {
            color: #fff;
        }

        .container {
            max-width: 1600px;
            margin: auto;
            padding: 10px;
        }

        footer {
            background: #4040a8ff;
            color: #aaa;
            text-align: center;
            padding: 20px;
            margin-top: 40px;
            border-radius: 10px;
        }

        .card {
            background: white;
            border-radius: 10px;
            padding: 15px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.07);
            margin-bottom: 0px;
        }
        table {
        width: 80%;
        max-width: 1200px;
        margin: 0 auto; /* center the table */
        border-collapse: collapse;
    }

    th {
        border: 1px solid #000007ff;
        padding: 1px;
        text-align: center;
        background: #4040a8ff;
        color: #ddd;
    }

    td {
        border: 1px solid #000;
        padding: 1px;
        text-align: center;
    }
    </style>
</head>
<body>

<header> <nav>
     <?php if (isset($_SESSION['user_name'])): ?>
        <a href="logout.php">Logout</a>
        <a href="f_job.php"> רישום עבודות</a>
         
       
        ------
        <a href="f_drivers.php">הוספת נהג</a>
        <a href=" f_client.php"> רישום לקוח</a>
        <a href=" s_job.php">  תצוגגת עבודות</a>
        <?php endif; 
        ?>
          
       
   
        
    </nav>
     <div class="logo">מערכת רישום עבודות </div>
</header>
