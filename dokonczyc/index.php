<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Szkolenia i kursy</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>

<header>
    <h1> SZKOLENIA </h1>
</header>
    <main>
        <section id="left">
            <table>
                <tr>
                    <th> Kurs </th>
                    <th> Nazwa </th>
                    <th> Cena </th>
                </tr>


<?php
$servername= "localhost";
$username="root";
$password="";
$database="szkolenia";

$conn= mysqli_connect($servername, $username, $password, $database);


$zapytanie1 = " SELECT kod, nazwa, cena FROM kursy ORDER BY cena ASC;";
$wynik1 = mysqli_query($conn, $zapytanie1);
    while ($wiersz = mysqli_fetch_array($wynik1)) {
        echo "</tr>
            <td> <img src='img/{$wiersz['kod']}.jpg alt='kurs'></td>
            <td>{$wiersz['nazwa']}</td>
            <td> {$wiersz['cena']}</td>
            </tr>";
    }



?>

            </table>
        </section>
        <section id="right">
            <h2> Zapisy na kursy </h2>
                <form method="post">

                    <label for="imie"> Imię </label> <br>
                    <input type="text" id="imie"> <br>
                    
                    <label for="nazwisko"> Nazwisko </label> <br>
                    <input type="text" id="nazwisko">  <br>

                    <label for="wiek"> Wiek </label> <br>
                    <input type="number" id="wiek">  <br>

                    <label for="lista">Rodzaj kursu</label>

                    <ul>
                        <li> </li>
                    </ul>


                    <button type="submit" id="add"> Dodaj dane </button>
                </form>
        </section>
</main>
<footer>
    <p> Stronę wykonała Milena </p>
</footer>
    
</body>
</html>





//$zapytanie2 = "SELECT nazwa FROM kursy;";
$wynik2 = mysqli_query($conn, $zapytanie)
mysqli_close($conn);