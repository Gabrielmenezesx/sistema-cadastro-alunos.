
<?php
require_once __DIR__ . "/conexao.php";

// Recebendo e validando o ID pela URL
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id) {
    header("Location: index.php");
    exit;
}

// Buscando o aluno pelo ID
$sql = "SELECT * FROM alunos WHERE id = ?";

$comando = $conexao->prepare($sql);
$comando->execute([$id]);

$aluno = $comando->fetch(PDO::FETCH_ASSOC);

// Verificando se o aluno existe
if (!$aluno) {
    header("Location: index.php");
    exit;
}

// Quando o formulário for enviado
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nome = trim($_POST["nome"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $nascimento = $_POST["nascimento"] ?? "";
    $telefone = trim($_POST["telefone"] ?? "");

    // Atualizando os dados do aluno
    $sql = "UPDATE alunos SET
                nome = ?,
                email = ?,
                nascimento = ?,
                telefone = ?
            WHERE id = ?";

    $comando = $conexao->prepare($sql);

    $comando->execute([
        $nome,
        $email,
        $nascimento,
        $telefone,
        $id
    ]);

    // Voltando para a listagem
    header("Location: index.php?editado=1");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Editar Aluno</title>

    <link rel="stylesheet" href="css/output.css">
</head>

<body class="min-h-screen bg-slate-100">

    <div class="min-h-screen flex items-center justify-center p-4">

        <div class="w-full max-w-2xl bg-white rounded-2xl shadow-lg p-8">

            <div class="mb-8">

                <h1 class="text-3xl font-bold text-slate-800">
                    Editar Cadastro
                </h1>

                <p class="text-slate-500 mt-2">
                    Atualize as informações do aluno.
                </p>

            </div>

            <form method="POST" class="space-y-5">

                <!-- Nome -->
                <div>

                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Nome completo
                    </label>

                    <input
                        type="text"
                        name="nome"
                        value="<?= htmlspecialchars($aluno['nome']) ?>"
                        required
                        class="w-full border border-slate-300 rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                    >

                </div>

                <!-- E-mail -->
                <div>

                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        E-mail
                    </label>

                    <input
                        type="email"
                        name="email"
                        value="<?= htmlspecialchars($aluno['email']) ?>"
                        required
                        class="w-full border border-slate-300 rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                    >

                </div>

                <!-- Nascimento -->
                <div>

                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Data de nascimento
                    </label>

                    <input
                        type="date"
                        name="nascimento"
                        value="<?= htmlspecialchars($aluno['nascimento']) ?>"
                        required
                        class="w-full border border-slate-300 rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                    >

                </div>

                <!-- Telefone -->
                <div>

                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Telefone
                    </label>

                    <input
                        type="tel"
                        name="telefone"
                        value="<?= htmlspecialchars($aluno['telefone'] ?? '') ?>"
                        class="w-full border border-slate-300 rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                    >

                </div>

                <!-- Botões -->
                <div class="flex flex-col sm:flex-row gap-3 pt-4">

                    <button
                        type="submit"
                        class="flex-1 bg-blue-700 hover:bg-blue-800 text-white font-semibold py-3 px-6 rounded-lg transition"
                    >
                        SALVAR ALTERAÇÕES
                    </button>

                    <a
                        href="index.php"
                        class="flex-1 text-center bg-slate-200 hover:bg-slate-300 text-slate-700 font-semibold py-3 px-6 rounded-lg transition"
                    >
                        CANCELAR
                    </a>

                </div>

            </form>

        </div>

    </div>

</body>
</html>
