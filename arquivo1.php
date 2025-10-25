
<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "portfolio_db";


$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
  die("Erro na conexão: " . $conn->connect_error);
}


$nome = $_POST['nome'];
$descricao = $_POST['descricao'];
$email = $_POST['email'];
$curso = $_POST['curso'];


$foto_path = ""; 
if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
    
   
    $target_dir = "uploads/"; 
    $foto_path = $target_dir . basename($_FILES["foto"]["name"]);

    
    move_uploaded_file($_FILES["foto"]["tmp_name"], $foto_path);
}


$sql = "INSERT INTO alunos_portfolio (nome, descricao, foto, email, curso)
        VALUES (?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);


$stmt->bind_param("sssss", $nome, $descricao, $foto_path, $email, $curso);

if ($stmt->execute()) {
  echo "<h1>Informações salvas com sucesso!</h1>";
  echo "<a href='index.html'>Voltar ao formulário</a>";
} else {
  echo "Erro: " . $stmt->error;
}


$stmt->close();
$conn->close();
?>