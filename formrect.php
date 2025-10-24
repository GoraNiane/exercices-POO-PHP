
<form action="" method="POST">
    <input type="number" name="longueur" placeholder="donner la longueur " required ><br><br>
    <input type="number" name="largeur" placeholder="donner la largeur "required ><br><br>
    <input type="submit" name="envoyer">
</form>

<?php 

require "retangle.php";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    extract($_POST);
    $r = new Rectangle($longueur, $largeur);

    if($longueur <= $largeur)
        echo "La longueur doit etre superieure a la largeur";
    else
        echo $r->affiche();
}
?>
<style>
    body {
        font-family: 'Poppins', sans-serif;
        background: radial-gradient(circle at top left, #1e1e2f, #121212);
        color: #e0e0e0;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
    }

    form {
        background: rgba(30, 30, 47, 0.85);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 12px;
        padding: 35px 45px;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.5);
        text-align: center;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    form:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 45px rgba(0, 0, 0, 0.7);
    }

    input[type="number"] {
        width: 240px;
        padding: 10px;
        background: #2b2b3d;
        color: #f5f5f5;
        border: 1px solid #3a3a4f;
        border-radius: 8px;
        margin-bottom: 18px;
        text-align: center;
        font-size: 15px;
        outline: none;
        transition: border-color 0.3s, box-shadow 0.3s;
    }

    input[type="number"]:focus {
        border-color: #00bcd4;
        box-shadow: 0 0 10px #00bcd4;
        background: #2f2f45;
    }

    input[type="submit"] {
        background: linear-gradient(135deg, #00bcd4, #0077b6);
        color: white;
        border: none;
        border-radius: 8px;
        padding: 10px 25px;
        cursor: pointer;
        font-size: 16px;
        font-weight: 500;
        letter-spacing: 0.5px;
        transition: background 0.3s, transform 0.2s;
    }

    input[type="submit"]:hover {
        background: linear-gradient(135deg, #0093c4, #005f73);
        transform: scale(1.05);
    }

    h3, p, div {
        color: #00bcd4;
        text-align: center;
        margin-top: 20px;
        font-weight: 500;
    }
</style>
