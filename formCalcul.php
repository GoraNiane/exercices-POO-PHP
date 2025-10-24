

<form action="" method="post">
  <input type="number" name="nombre1" placeholder="Nombre 1" required><br><br>
  <input type="number" name="nombre2" placeholder="Nombre 2" required><br><br>

  <select name="genre" required>
    <option value="femme">Femme</option>
    <option value="homme">Homme</option>
    <option value="ami">Ami</option>
  </select><br><br>

  <label><input type="radio" name="operation" value="addition" required> Addition</label><br>
  <label><input type="radio" name="operation" value="soustraction"> Soustraction</label><br>
  <label><input type="radio" name="operation" value="multiplication"> Multiplication</label><br>
  <label><input type="radio" name="operation" value="division"> Division</label><br><br>

  <input type="submit" value="Calculer">
</form>

<?php
class FormClass {

    public function addition($a, $b) {
        return $a + $b;
    }

    public function soustraction($a, $b) {
        return $a - $b;
    }

    public function multiplication($a, $b) {
        return $a * $b;
    }

    public function division($a, $b, $genre) {
        if ($b == 0) {
            switch ($genre) {
                case 'femme':
                    return "Erreur ma sœur : division par zéro interdite !";
                case 'homme':
                    return "Erreur mon frère : division par zéro interdite !";
                case 'ami':
                    return "Erreur mon ami : division par zéro interdite !";
                default:
                    return "Erreur : division par zéro interdite !";
            }
        }
        return $a / $b;
    }
}

$fC = new FormClass();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre1 = $_POST['nombre1'];
    $nombre2 = $_POST['nombre2'];
    $operation = $_POST['operation'];
    $genre = $_POST['genre'];

    switch ($operation) {
        case 'addition':
            $resultat = $fC->addition($nombre1, $nombre2);
            break;
        case 'soustraction':
            $resultat = $fC->soustraction($nombre1, $nombre2);
            break;
        case 'multiplication':
            $resultat = $fC->multiplication($nombre1, $nombre2);
            break;
        case 'division':
            $resultat = $fC->division($nombre1, $nombre2, $genre);
            break;
        default:
            $resultat = "Aucune opération sélectionnée.";
            break;
    }

    echo "<h3>Résultat : $resultat</h3>";
}
?>
<style>
  body {
    background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
    font-family: 'Poppins', sans-serif;
    color: #fff;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
  }

  form {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    border-radius: 20px;
    padding: 30px 40px;
    box-shadow: 0 0 30px rgba(0,0,0,0.3);
    text-align: center;
  }

  input[type="number"], select {
    width: 90%;
    padding: 12px;
    margin: 10px 0;
    border: none;
    border-radius: 10px;
    outline: none;
    font-size: 16px;
    color: #333;
  }

  input[type="submit"] {
    background: #00c6ff;
    background: linear-gradient(90deg, #00c6ff 0%, #0072ff 100%);
    border: none;
    color: #fff;
    padding: 12px 20px;
    border-radius: 10px;
    cursor: pointer;
    transition: 0.3s;
    font-weight: bold;
    font-size: 16px;
  }

  input[type="submit"]:hover {
    transform: scale(1.05);
    background: linear-gradient(90deg, #0072ff 0%, #00c6ff 100%);
  }

  label {
    display: block;
    margin: 8px 0;
    text-align: left;
  }

  h3 {
    margin-top: 20px;
    background: rgba(255,255,255,0.15);
    padding: 10px;
    border-radius: 10px;
    color: #fff;
  }
</style>
