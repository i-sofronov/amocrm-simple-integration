<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Форма создания заявки</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">

    <style>
        body{
            font-family: 'Inter', 'sans-serif';
            font-size: 14px;
            color:#151515;
            font-weight: 400;
        }

        section{
            width: 100%;
        }

        .form__container{
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            padding: 45px 10px;
        }

        .form__header{
            margin-bottom: 17px;
        }

        .form__title{
            font-size: 21px;
            font-weight: 550;
        }

        .form__subtitle{
            font-size: 14px;
            opacity: .67;
            text-align: center;
        }

        .form__form{
            display: flex;
            flex-direction: column;
            width: 487px;
        }

        input{
            border:1px solid #151515;
            border-radius: 6px;
            outline: none;
            padding: 11px 17px;
        }

        input:not(:last-child){
            margin-bottom: 7px;
        }

        button{
            padding: 11px 17px;
            border:1px solid #1e931e;
            border-radius: 6px;
            outline: none;
            background-color: #1e931e;
            color:#fff;
        }
    </style>
</head>
<body>
    <section class="form">
        <div class="form__container">
            <div class="form__header">
                <div class="form__title">
                    Форма создания заявки
                </div>
                <div class="form__subtitle">
                    {{ $message ?? '' }}
                </div>
            </div>
            <div class="form__body">
                <form action="/leads/create" method="POST" class="form__form">
                    @csrf
                    <input type="text" name="name" placeholder="Имя">
                    <input type="text" name="phone" placeholder="Телефон">
                    <input type="email" name="email" placeholder="Почта">
                    <input type="number" name="price" placeholder="Цена сделки">
                    <input type="hidden" name="is_spent" value="0">

                    <button type="submit">Отправить</button>
                </form>
            </div>
        </div>
    </section>
</body>
<script>
    window.addEventListener('load', function(){
        setTimeout(function(){
            document.querySelector('input[name="is_spent"]').value = 1
        }, 30000)
    })
</script>
</html>
