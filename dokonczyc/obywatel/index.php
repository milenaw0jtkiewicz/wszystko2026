<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sprzedaż antyków</title>
    <link rel="stylesheet" href="styl.css">

</head>
<body>
    <header>
        <h1> Najlepsze antyki w mieście </h1>
    </header>
    <main>
        <section>
            <h2> -Sofy- </h2>
            <?php
            $servername="localhost";
            $database="antyki";
            $username="root";
            $password="";

            $conn = mysqli_connect($servername, $username, $password, $database);
            $zapytanie1 = "SELECT idMeble, nazwa, plik, styl, cena, opis FROM meble WHERE kategoria = '1'";
            $wynik1 = mysqli_query($conn, $zapytanie1);
            
            while ( $wiersz = mysqli_fetch_array($wynik1)) {
                echo "<div class='mebel'><h3>{$wiersz['nazwa']}</h3>
                        <p>{$wiersz['opis']}</p>
                        <p>Cena: {$wiersz['cena']} zł</p></div>";
                
            }
            ?>
            <h2> -Fotele- </h2>
             <?php
             
            $conn = mysqli_connect($servername, $username, $password, $database);
            $zapytanie2 = "SELECT idMeble, nazwa, plik, styl, cena, opis FROM meble WHERE kategoria = '2'";
            $wynik2 = mysqli_query($conn, $zapytanie2);
            
            while ( $wiersz = mysqli_fetch_array($wynik2)) {
                echo "<div class='mebel'><h3>{$wiersz['nazwa']}</h3>
                        <p>{$wiersz['opis']}</p>
                        <p>Cena: {$wiersz['cena']} zł</p></div>";}

             ?>
            <h2> -Komody- </h2>

           <?php  
            $conn = mysqli_connect($servername, $username, $password, $database);
            $zapytanie3 = "SELECT idMeble, nazwa, plik, styl, cena, opis FROM meble WHERE kategoria = '3'";
            $wynik3 = mysqli_query($conn, $zapytanie3);
            
            while ( $wiersz = mysqli_fetch_array($wynik3)) {
                echo "<div class='mebel'><h3>{$wiersz['nazwa']}</h3>
                        <p>{$wiersz['opis']}</p>
                        <p>Cena: {$wiersz['cena']} zł</p></div>"; }
                ?>
        </section>
        <aside>
            <h2> Koszyk </h2>
            <p> Zalogowano: Anna Kowalska </p>
            
        </aside>
    </main>
    <footer>
        <p> Stronę wykonał: ja </p>
    </footer>

    
</body>
</html>