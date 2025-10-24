<style>
    body {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(135deg, #6a11cb, #2575fc);
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
    }

    form {
        background: rgba(255, 255, 255, 0.12);
        backdrop-filter: blur(15px);
        border-radius: 16px;
        padding: 40px 50px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.25);
        text-align: center;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    form:hover {
        transform: translateY(-6px);
        box-shadow: 0 15px 50px rgba(0, 0, 0, 0.4);
    }

    input[type="text"],
    input[type="number"] {
        width: 250px;
        padding: 12px;
        margin-bottom: 20px;
        border: none;
        border-radius: 8px;
        outline: none;
        font-size: 15px;
        text-align: center;
        background: rgba(255, 255, 255, 0.25);
        color: #fff;
        transition: all 0.3s ease;
    }

    input::placeholder {
        color: #f0f0f0;
        opacity: 0.8;
    }

    input[type="text"]:focus,
    input[type="number"]:focus {
        background: rgba(255, 255, 255, 0.35);
        box-shadow: 0 0 10px #9b6cfb;
    }

    input[type="submit"] {
        background: linear-gradient(90deg, #00c6ff, #0072ff);
        border: none;
        border-radius: 8px;
        padding: 12px 30px;
        color: white;
        font-size: 16px;
        cursor: pointer;
        transition: background 0.3s, transform 0.2s;
        font-weight: 600;
    }

    input[type="submit"]:hover {
        background: linear-gradient(90deg, #0072ff, #00c6ff);
        transform: scale(1.05);
    }
</style>

<form action="personne.php" method="POST">
    <input type="text" name="nom" placeholder="Donnez votre nom" required><br><br>
    <input type="text" name="prenom" placeholder="Donnez votre prénom" required><br><br>
    <input type="number" name="age" placeholder="Donnez votre âge" required><br><br>
    <input type="number" name="poids" placeholder="donner le poids" required><br><br>
    <input type="submit" name="envoyer" value="Envoyer">
</form>
