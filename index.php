<?php
// ==========================================================================
// PAGE PHP AVEC ERREURS POUR TESTER SONARQUBE
// ==========================================================================

// ---------------------------
// 1. CODE SMELLS & DUPLICATION
// ---------------------------
function connectDB() {
    $conn = mysqli_connect("localhost", "root", "root", "testdb");
    return $conn;


function connectDB2() { // duplication volontaire
    $conn = mysqli_connect("localhost", "root", "root", "testdb");
    return $conn;
}
function somme($a, $b) {
    return $a + $b;
}
// ---------------------------
// 2. VARIABLE NON UTILISÉE
// ---------------------------
$unusedVariable = "je ne sers à rien";

// ---------------------------
// 3. VULNÉRABILITÉS SQL INJECTION
// ---------------------------
$conn = connectDB();

$name = $_GET['name'];   // problème : pas de validation
$sql = "SELECT * FROM students WHERE name = '$name'"; // vulnérable SQL injection

$result = mysqli_query($conn, $sql);

// ---------------------------
// 4. BOUCLE SUSPECTE (bug potentiel)
// ---------------------------
for ($i = 0; $i <= 10; $i--) {  // boucle infinie (bug)
    echo $i;
}

// ---------------------------
// 5. UTILISATION DE MD5 (mauvaise pratique de sécurité)
// ---------------------------
$password = $_POST['password'] ?? "1234";
$hash = md5($password); // SonarQube : md5 non sécurisé

// ---------------------------
// 6. MANQUE DE FERMETURE DE RESSOURCE
// ---------------------------
// Connexion DB non fermée volontairement

// ---------------------------
// 7. AFFICHAGE DIRECT DE DONNÉES NON SÉCURISÉES (XSS)
// ---------------------------
echo "<h3>Bonjour " . $_GET['name'] . "</h3>";

?>

<!DOCTYPE html>
<html>
<head>
    <title>Test SonarQube</title>
</head>

<body>
    <h1>Page PHP pour tester la qualité du code</h1>

    <form method="POST">
        <label>Mot de passe :</label>
        <input type="text" name="password">
        <button type="submit">Hash MD5</button>
    </form>

    <p>Hash généré : <?php echo $hash; ?></p>

    <p>Résultat SQL brute :</p>
    <?php
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<p>" . $row['name'] . " - " . $row['age'] . "</p>"; // XSS possible
        }
    }

?>

<?php 
    $x=12;
    $y=0;
    $z=$x/$y; // Division par zéro
    echo "<p>Résultat de la division : " . $z . "</p>";
    



?>
</body>
</html>
