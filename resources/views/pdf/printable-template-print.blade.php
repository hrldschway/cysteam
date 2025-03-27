<!DOCTYPE html>
<html>

<head>
    <title>
        {{ $printableTemplate->name }}
    </title>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <style>
        * {
            font-family: 'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif;
            font-size: 12px;
        }
    </style>
</head>

<body>
    {!! nl2br($content) !!}
</body>

</html>
