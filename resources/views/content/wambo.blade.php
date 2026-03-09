<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <style>
        @font-face {
            font-family: "Halyard Text";
            src: url({{ storage_path("fonts/halyard/HalyardText-Reg 2.otf") }}) format("truetype");
        }

        @font-face {
          font-family: "Halyard Text";
          src: url({{ storage_path("fonts/halyard/HalyardText-Bd 2.otf") }}) format("truetype");
          font-weight: bold;
        }

        @font-face {
          font-family: "Halyard Text";
          src: url({{ storage_path("fonts/halyard/HalyardText-It 2.otf") }}) format("truetype");
          font-style: italic, oblique;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: "Halyard Text", sans-serif;
            font-size: 12px;
            color: #000;
            padding: 20px 40px;
        }

        .flex-container {
            border: 1px solid #000;
            display: flex;
            flex-direction: row;
        }

        .flex-item {
            background-color: #ffffff;
            padding: 10px;
            font-size: 30px;
            text-align: left;
            width: 100%;
        }

        .qrcode {
            text-align: center;
        }

        .qrcode img {
            width: 60px;
            height: 60px;
        }
    </style>
</head>
<body>
    <header>
        <div class="flex-container">
            <div class="flex-item">
                <img src="" alt="Logo" width="100px">
            </div>
            <div class="flex-item">
                <h5>INVOICE</h5>
                <p>Invoice No:</p>
                <p>Invoice Date:</p>
            </div>
        </div>
    </header>
</body>
</html>