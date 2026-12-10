
<?php
require_once __DIR__ . "/conexao.php";

// Quando o formulário for enviado
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nome = trim($_POST["nome"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $nascimento = $_POST["nascimento"] ?? "";
    $telefone = trim($_POST["telefone"] ?? "");

    // Cadastrando o aluno
    $sql = "INSERT INTO alunos (nome, email, nascimento, telefone)
            VALUES (?, ?, ?, ?)";

    $comando = $conexao->prepare($sql);

    $comando->execute([
        $nome,
        $email,
        $nascimento,
        $telefone
    ]);

    // Atualizando a página após cadastrar
    header("Location: index.php?sucesso=1");
    exit;
}

// Buscando todos os alunos
$sql = "SELECT * FROM alunos ORDER BY id DESC";

$comando = $conexao->query($sql);

$alunos = $comando->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Cadastro de Alunos</title>

    <link rel="stylesheet" href="css/output.css">
</head>

<body class="min-h-screen bg-slate-100">

    <div class="max-w-6xl mx-auto px-4 py-10">

        <!-- Cabeçalho -->
        <div class="bg-blue-700 rounded-2xl p-8 mb-8 shadow-lg">

            <h1 class="text-3xl font-bold text-white">
                Sistema de Cadastro de Alunos
            </h1>

            <p class="text-blue-100 mt-2">
                Cadastre, consulte, edite e exclua alunos.
            </p>

        </div>

        <!-- Mensagens -->
        <?php if (isset($_GET["sucesso"])): ?>

            <div class="bg-green-100 border border-green-300 text-green-800 p-4 rounded-lg mb-6">
                Aluno cadastrado com sucesso!
            </div>

        <?php endif; ?>

        <?php if (isset($_GET["editado"])): ?>

            <div class="bg-blue-100 border border-blue-300 text-blue-800 p-4 rounded-lg mb-6">
                Aluno atualizado com sucesso!
            </div>

        <?php endif; ?>

        <!-- Formulário de cadastro -->
        <div class="bg-white rounded-2xl shadow-lg p-8 mb-8">

            <h2 class="text-2xl font-bold text-slate-800 mb-6">
                Cadastrar novo aluno
            </h2>

            <form method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-5">

                <!-- Nome -->
                <div>

                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Nome completo
                    </label>

                    <input
                        type="text"
                        name="nome"
                        placeholder="Digite o nome do aluno"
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
                        placeholder="Digite o e-mail"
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
                        placeholder="Digite o telefone"
                        class="w-full border border-slate-300 rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                    >

                </div>

                <!-- Botão -->
                <div class="md:col-span-2">

                    <button
                        type="submit"
                        class="w-full bg-blue-700 hover:bg-blue-800 text-white font-semibold py-3 px-6 rounded-lg transition"
                    >
                        CADASTRAR ALUNO
                    </button>

                </div>

            </form>

        </div>

        <!-- Listagem de alunos -->
        <div class="bg-white rounded-2xl shadow-lg p-8">

            <h2 class="text-2xl font-bold text-slate-800 mb-6">
                Alunos cadastrados
            </h2>

            <?php if (count($alunos) > 0): ?>

                <div class="overflow-x-auto">

                    <table class="w-full text-left border-collapse">

                        <thead>

                            <tr class="bg-slate-100 text-slate-700">

                                <th class="p-4 border-b">ID</th>
                                <th class="p-4 border-b">Nome</th>
                                <th class="p-4 border-b">E-mail</th>
                                <th class="p-4 border-b">Nascimento</th>
                                <th class="p-4 border-b">Telefone</th>
                                <th class="p-4 border-b text-center">Ações</th>

                            </tr>

                        </thead>

                        <tbody>

                            <?php foreach ($alunos as $aluno): ?>

                                <tr class="hover:bg-slate-50">

                                    <td class="p-4 border-b">
                                        <?= htmlspecialchars((string)$aluno["id"]) ?>
                                    </td>

                                    <td class="p-4 border-b">
                                        <?= htmlspecialchars($aluno["nome"]) ?>
                                    </td>

                                    <td class="p-4 border-b">
                                        <?= htmlspecialchars($aluno["email"]) ?>
                                    </td>

                                    <td class="p-4 border-b">
                                        <?= htmlspecialchars($aluno["nascimento"]) ?>
                                    </td>

                                    <td class="p-4 border-b">
                                        <?= htmlspecialchars($aluno["telefone"] ?? "") ?>
                                    </td>

                                    <td class="p-4 border-b">

                                        <div class="flex flex-col sm:flex-row justify-center gap-2">

                                            <!-- Editar -->
                                            <a
                                                href="editar.php?id=<?= urlencode((string)$aluno['id']) ?>"
                                                class="bg-yellow-500 hover:bg-yellow-600 text-white font-semibold px-4 py-2 rounded-lg text-center transition"
                                            >
                                                Editar
                                            </a>

                                            <!-- Excluir -->
                                            <form
                                                method="POST"
                                                action="excluir.php"
                                                onsubmit="return confirm('Tem certeza que deseja excluir este aluno?');"
                                            >

                                                <input
                                                    type="hidden"
                                                    name="id"
                                                    value="<?= htmlspecialchars((string)$aluno["id"]) ?>"
                                                >

                                                <button
                                                    type="submit"
                                                    class="w-full bg-red-600 hover:bg-red-700 text-white font-semibold px-4 py-2 rounded-lg transition"
                                                >
                                                    Excluir
                                                </button>

                                            </form>

                                        </div>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            <?php else: ?>

                <div class="text-center py-10">

                    <p class="text-slate-500 text-lg">
                        Nenhum aluno cadastrado ainda.
                    </p>

                </div>

            <?php endif; ?>

        </div>

    </div>

</body>
</html>
