<?php
session_start();
require 'config/db.php';

// Bloqueia acesso se não estiver logado
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

// Inserir nova monitoria (Se o usuário enviou o formulário)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['nova_monitoria'])) {
    $materia = $_POST['materia'];
    $sala = $_POST['sala'];
    $horario = $_POST['horario'];
    
    $sql = "INSERT INTO schedules (monitor_id, subject, room, start_time) VALUES (:id, :materia, :sala, :horario)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'id' => $_SESSION['user_id'],
        'materia' => $materia,
        'sala' => $sala,
        'horario' => $horario
    ]);
}

// Buscar todas as monitorias para listar
$stmt = $pdo->query("SELECT s.*, u.name as monitor_name FROM schedules s JOIN users u ON s.monitor_id = u.id ORDER BY s.start_time ASC");
$monitorias = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Painel - MonitoriaConnect</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="#">MonitoriaConnect 🎓</a>
            <span class="text-white">Olá, <?= htmlspecialchars($_SESSION['user_name']) ?> | <a href="logout.php" class="text-white fw-bold">Sair</a></span>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row">
            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-header bg-white fw-bold">Nova Monitoria</div>
                    <div class="card-body">
                        <form method="POST">
                            <input type="hidden" name="nova_monitoria" value="1">
                            <div class="mb-3">
                                <label>Matéria</label>
                                <input type="text" name="materia" class="form-control" placeholder="Ex: Cálculo I" required>
                            </div>
                            <div class="mb-3">
                                <label>Sala</label>
                                <input type="text" name="sala" class="form-control" placeholder="Ex: B-201" required>
                            </div>
                            <div class="mb-3">
                                <label>Data e Hora</label>
                                <input type="datetime-local" name="horario" class="form-control" required>
                            </div>
                            <button type="submit" class="btn btn-success w-100">Agendar</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <h3>Próximas Monitorias</h3>
                <table class="table table-hover mt-3 shadow-sm border rounded">
                    <thead class="table-light">
                        <tr>
                            <th>Matéria</th>
                            <th>Monitor</th>
                            <th>Sala</th>
                            <th>Horário</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($monitorias as $m): ?>
                        <tr>
                            <td class="fw-bold"><?= htmlspecialchars($m['subject']) ?></td>
                            <td><?= htmlspecialchars($m['monitor_name']) ?></td>
                            <td><span class="badge bg-secondary"><?= htmlspecialchars($m['room']) ?></span></td>
                            <td><?= date('d/m/Y H:i', strtotime($m['start_time'])) ?></td>
                            <td>
                                <span class="badge bg-success">Disponível</span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        
                        <?php if(empty($monitorias)): ?>
                            <tr><td colspan="5" class="text-center text-muted py-4">Nenhuma monitoria agendada.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>