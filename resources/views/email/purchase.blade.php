<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalhes</title>
    
    <style>
        table{
            border: 1px solid black;
            max-width: 80%;
        }

        tr{
            padding:15px;
            margin: 20px;
        }

        th{
            border: 1px solid black;
            padding-left: 20px;
            padding-right: 20px;
        }
        td{
            border: 1px solid black;
            padding-left: 20px;
            padding-right: 20px;
        }

    </style>
</head>
<body>


    
    <div class="card-login">
        <h3>Olá, {{ $clienteName }}</h3>

        <p>Você adquiriu:</P><br>

        <table>
            <tr style="background: lightgray">
                <th>Nome</th>
                <th>Descrição</th>
                <th>Preço</th>
            </tr>
            <tr>
                <td>{{ $aquisicao }}</td>
                <td>{{ $descricao }}</td>
                <td>{{ $preco }}</td>
            </tr>
        </table>
<br>

        <p>Atenciosamente,</p>
        <p>Beeflix</p>
    </div>





</body>
</html>