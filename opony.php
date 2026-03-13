<!DOCTYPE html>
<html lang="pl">

<head>
    <meta charset="UTF-8">
    <title>OPONY</title>
    <link rel="stylesheet" href="styl.css">
</head>

<body>

  <?php

    $server = 'localhost';
    $user = 'root';
    $password = '';
    $database = 'opony';

    $connection = mysqli_connect($server, $user, $password, $database);
    if ($connection = false) {
        echo 'error';
    } else {
        echo 'database is active';
    }

    header("Refresh: 10");
    ?>

    <main>
        <aside>
                <?php
                $connection = mysqli_connect($server, $user, $password, $database);
              
                $query = "SELECT producent, model, sezon, cena FROM `opony`";
                $result = mysqli_query($connection, $query);
               while ($dane = mysqli_fetch_array($result)) {

                if ($dane['sezon'] == "zimowa") {
                    $img = "zima.png";
                } else if ($dane['sezon'] == "letnia") {
                    $img = "lato.png";
                } else {
                    $img = "uniwer.png";
                }
                     echo '<div class="opona">
            <img src="' . $img . '" alt="Opona">
            <div>
                <h4>Opona: ' . $dane['producent'] . ' ' . $dane['model'] . '</h4>
                <h3 class="price">Cena: ' . $dane['cena'] . '</h3>
            </div>
          </div>';
                }
                ?>
                <a href="https://opona.pl/">Wecej ofert</a>
        </aside>


        <div class="prawa">
             <?php
            $connection = mysqli_connect($server, $user, $password, $database);

            $query1 = "SELECT producent,model,sezon,cena FROM `opony` WHERE nr_kat = 9";

            $resul = mysqli_query($connection, $query1);

            $dane1 = mysqli_fetch_array($resul);

            echo "<section class='sekcja1'>
                <h2>Opona dnia</h2>

                <img class='duza-opona' src='opona.png' alt='Opona'>



                <table class='okak'>
                    <tr>
                        <td>Model</td>
                        <td>$dane1[model]</td>
                    </tr>
                    <tr>
                        <td>Sezon</td>
                        <td>$dane1[sezon]</td>
                    </tr>
                    <tr>
                        <td>Cena</td>
                        <td><strong>$dane1[cena]</strong></td>
                    </tr>
                </table>

            </section>"
                ?>

        
            <section class="sekcja1">
                <h2>Opona dnia</h2>


            <section class="sekcja2">
                <h2>Najnowsze zamówienie</h2>
                <?php
                ?>

                <table class="zamowienie">
                    <tr>
                        <td>Ilość</td>
                        <td>7 4 sztuki modelu AL100</td>
                    </tr>
                    <tr>
                        <td>Wartość</td>
                        <td>1162 zł</td>
                    </tr>
                </table>
            </section>

        </div>

    </main>

    <footer>
        <p>Stronę wykonał: cappucina ballerina</p>
    </footer>

</body>

</html>