<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        *{
            padding: 0;
            margin: 0;
            box-sizing: border-box;
        }
        body,html{
            width: 100%;
            height: 100%;
        }
    </style>
</head>
<body style="width:100%; height:100%; display: flex; justify-content: center; align-items: center;">
    <div style="border: 1px solid black; width:50%; min-height: 200px; box-shadow: 5px 3px 5px; text-align: center;">
        <?=$view?>
    </div>
</body>
</html>