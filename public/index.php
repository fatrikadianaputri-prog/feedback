<?php
    include "../config/database.php";
    include "../functions/helpers.php";

    $emotions = query ("SELECT * FROM emotions");
?>  

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>My Feedback Form</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #eef2f3;
            margin: 0;
            padding: 40px 0;
        }

        .container {
            width: 480px;
            background: #fff;
            margin: auto;
            padding: 30px 35px;
            border-radius: 15px;
            box-shadow: 0 4px 18px rgba(0,0,0,0.15);
        }

        h1 {
            text-align: center;
            font-size: 24px;
            font-weight: 800;
            color: #2f8b3c;
            margin-bottom: 5px;
        }

        .title {
            text-align: center;
            color: #d30000;
            font-size: 14px;
            margin-bottom: 25px;
            font-weight: 700;
        }

        ul {
            padding-left: 0;
            list-style: none;
        }

        ul li {
            margin-bottom: 20px;
            font-size: 15px;
            font-weight: bold;
            color: #333;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"],
        select,
        textarea {
            width: 100%;
            padding: 9px;
            margin-top: 6px;
            border: 1px solid #cfcfcf;
            border-radius: 6px;
            font-size: 14px;
            box-sizing: border-box;
            font-weight: 600;
            background: #fafafa;
        }

        textarea {
            resize: vertical;
        }

        .group {
            margin-left: 15px;
        }

        .group input[type="checkbox"],
        .group input[type="radio"] {
            transform: scale(1.1);
            margin-right: 6px;
        }

        label {
            font-weight: 600;
        }

        .bio-row {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .bio-row input[type="file"] {
            border: none;
            padding: 0;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #33b14d;
            border: none;
            border-radius: 6px;
            color: white;
            font-size: 17px;
            cursor: pointer;
            font-weight: bold;
            margin-top: 10px;
        }

        button:hover {
            background: #2a9c43;
        }
    </style>
</head>

<body>

    <div class="container">

        <h1>My Feedback Form</h1>
        <div class="title">Kirimkan feedback mu untuk akuu!!</div>

        <form action="process.php" method="POST" enctype="multipart/form-data">

        <ul>
            <li>Name :
                <input type="text" name="name">
            </li>

            <li>Email :
                <input type="email" name="email">
            </li>

            <li>Password :
                <input type="password" name="password">
            </li>

            <li>Hobi :
                <input type="text" name="hobi">
            </li>
        </ul>

        <ul>
            <li>Emotions you feel :</li>
            <div class="group">
                <?php foreach ($emotions as $emotion) : ?>
                    <label>
                        <input type="checkbox" name="emotions[]" value="<?= $emotion['id']; ?>">
                        <?= $emotion['emotion_name']; ?>
                    </label><br>
                <?php endforeach; ?>
            </div>
        </ul>

        <p style="font-weight: bold; margin-top: 25px;">How satisfied were you with our service :</p>
        
        <div class="group">
            <label><input type="radio" name="satisfaction" value="Very Satisfied"> Very Satisfied</label><br>
            <label><input type="radio" name="satisfaction" value="Satisfied"> Satisfied</label><br>
            <label><input type="radio" name="satisfaction" value="Didn't Care"> Didn't Care</label><br>
            <label><input type="radio" name="satisfaction" value="Dissatisfied"> Dissatisfied</label><br>
            <label><input type="radio" name="satisfaction" value="Very Dissatisfied"> Very Dissatisfied</label>
        </div>

        <ul>
            <li>Further Comments :
                <textarea rows="4" name="comments" placeholder="Comments"></textarea>
            </li>

            <li class="bio-row">
                <label>Bio photo :</label>
                <input type="file" name="file_bio">
            </li>

            <li>
                Location visited :
                <select name="location">
                    <option value="">Select location</option>
                    <option value="jakarta">Jakarta</option>
                    <option value="bandung">Bandung</option>
                    <option value="bali">Bali</option>
                    <option value="surabaya">Surabaya</option>
                </select>
            </li>

            <li>
                <button type="submit">Kirim</button>
            </li>
        </ul>

        </form>

    </div>

</body>
</html>