<?php

require_once "config/conexao.php";

class AlunoModel {
    private $db;

    public function __construct($conexao) {
        $this->db = $conexao;
    }

    /**
     * Fetches all students from the database.
     * @return array An array of student data.
     */
    public function getAllAlunos() {
        try {
            $stmt = $this->db->query("SELECT * FROM aluno");
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Erro ao buscar todos os alunos: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Fetches a single student by ID.
     * @param int $id The ID of the student.
     * @return array|false The student data or false if not found.
     */
    public function getAlunoById($id) {
        try {
            $stmt = $this->db->prepare("SELECT * FROM aluno WHERE id_aluno = :id");
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Erro ao buscar aluno por ID: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Deletes a student record from the database.
     * @param int $id The ID of the student to delete.
     * @return bool|string True on success, false on generic failure, 'dependency_error' on FK constraint violation.
     */
    public function deleteAluno($id) {
        error_log("DEBUG: deleteAluno no modelo - Tentando excluir ID: " . $id);
        try {
            $stmt = $this->db->prepare("DELETE FROM aluno WHERE id_aluno = :id");
            return $stmt->execute([':id' => $id]);
        } catch (PDOException $e) {
            error_log("Erro ao deletar aluno: " . $e->getMessage());
            if ($e->getCode() == '23000') {
                return 'dependency_error';
            }
            return false;
        }
    }

    /**
     * Fetches all classes.
     * @return array An array of class data.
     */
    public function getAllTurmas() {
        try {
            $stmt = $this->db->query("SELECT id_turma, codigoTurma, nomeTurma FROM turma ORDER BY codigoTurma");
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Erro ao buscar todas as turmas: " . $e->getMessage());
            return [];
        }
    }

    public function getAllDisciplinas() {
        $query = "SELECT * FROM disciplina";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getConteudosPorTurmaEDisciplina($turma_selecionada, $disciplina_selecionada) {
        echo "<h3>Debug das variáveis recebidas:</h3>";
        var_dump($turma_selecionada, $disciplina_selecionada);

        try {
            $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            echo "<p style='color:green;'>✅ Conexão com o banco estabelecida!</p>";

            $sql_conteudos = "SELECT 
                                c.titulo, 
                                c.descricao 
                              FROM 
                                conteudo c 
                              INNER JOIN 
                                disciplina d ON c.Disciplina_id_disciplina = d.id_disciplina 
                              INNER JOIN 
                                turma t ON d.Turma_id_turma = t.id_turma 
                              WHERE 
                                LOWER(t.nomeTurma) LIKE LOWER(:turma_pattern) 
                                AND LOWER(d.nome) = LOWER(:disciplina)";

            $stmt_conteudos = $this->db->prepare($sql_conteudos);
            $turma_pattern = $turma_selecionada . '%';
            $stmt_conteudos->bindParam(':turma_pattern', $turma_pattern, PDO::PARAM_STR);
            $stmt_conteudos->bindParam(':disciplina', $disciplina_selecionada, PDO::PARAM_STR);
            $stmt_conteudos->execute();

            return $stmt_conteudos->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return "<p style='color:red;'>Erro na conexão com o banco de dados: " . htmlspecialchars($e->getMessage()) . "</p>";
        }
    }

    /**
     * Validates and updates an existing student record.
     * @param array $data Student data including id_aluno.
     * @return bool|string True on success, or HTML error string on failure.
     */
    public function updateAluno($data) {
        $validationErrors = $this->validateAlunoData($data, true);
        if (!empty($validationErrors)) {
            return $validationErrors;
        }

        $id_aluno        = trim($data['id_aluno'] ?? '');
        $matricula       = trim($data['matricula'] ?? '');
        $nome            = trim($data['nome'] ?? '');
        $cpf             = trim($data['cpf'] ?? '');
        $email           = trim($data['email'] ?? '');
        $data_nascimento = trim($data['data_nascimento'] ?? '');
        $endereco        = trim($data['endereco'] ?? '');
        $cidade          = trim($data['cidade'] ?? '');
        $telefone        = trim($data['telefone'] ?? '');
        $turma_id        = trim($data['Turma_id_turma'] ?? '');

        $sql = "UPDATE aluno SET
                    matricula = :matricula,
                    nome = :nome,
                    cpf = :cpf,
                    email = :email,
                    data_nascimento = :data_nascimento,
                    endereco = :endereco,
                    cidade = :cidade,
                    telefone = :telefone,
                    Turma_id_turma = :Turma_id_turma";

        $params = [
            ':matricula'       => $matricula,
            ':nome'            => $nome,
            ':cpf'             => $cpf,
            ':email'           => $email,
            ':data_nascimento' => $data_nascimento,
            ':endereco'        => $endereco,
            ':cidade'          => $cidade,
            ':telefone'        => $telefone,
            ':Turma_id_turma'  => $turma_id,
            ':id_aluno'        => $id_aluno
        ];

        if (!empty($data['novaSenha'])) {
            $sql .= ", senha = :senha";
            $params[':senha'] = password_hash($data['novaSenha'], PASSWORD_DEFAULT);
        }

        $sql .= " WHERE id_aluno = :id_aluno";

        try {
            $stmt = $this->db->prepare($sql);
            $result = $stmt->execute($params);
            return $result ? true : "Erro ao atualizar aluno.";
        } catch (PDOException $e) {
            error_log("Erro PDO ao atualizar aluno: " . $e->getMessage());
            return "Erro ao atualizar aluno no banco de dados.";
        }
    }

    public function getQuestionsTest($disciplina_selecionada) {
        try {
            $stmt = $this->db->prepare("SELECT * FROM questao WHERE disciplina_id_disciplina = :disciplina_id ORDER BY id_questao ASC");
            $disciplina_selecionada = (int)$disciplina_selecionada;
            $stmt->bindParam(':disciplina_id', $disciplina_selecionada, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Erro ao buscar questões por disciplina: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Validates student input data for registration or update.
     * @param array $data Form or controller data.
     * @param bool $isUpdate True when validating an update, false for registration.
     * @return string HTML error messages, or empty string when valid.
     */
    public function validateAlunoData($data, $isUpdate = false) {
        $errors = "";
    
        $matricula       = trim($data["matricula"] ?? "");
        $nome            = trim($data["nome"] ?? "");
        $cpf             = trim($data["cpf"] ?? "");
        $email           = trim($data["email"] ?? "");
        $data_nascimento = trim($data["data_nascimento"] ?? "");
        $endereco        = trim($data["endereco"] ?? "");
        $cidade          = trim($data["cidade"] ?? "");
        $telefone        = trim($data["telefone"] ?? "");
        $turma_id        = trim($data["Turma_id_turma"] ?? "");
        $senha           = $data["senha"] ?? "";
        $novaSenha       = $data["novaSenha"] ?? "";

        if ($matricula === "" || $nome === "" || $cpf === "" ||
            $email === "" || $data_nascimento === "" || $endereco === "" ||
            $cidade === "" || $telefone === "" || $turma_id === "") {
            $errors .= "Todos os campos obrigatórios devem ser preenchidos.<br>";
        }
    
        if (!$isUpdate && $senha === "") {
            $errors .= "Erro: campo 'Senha' é obrigatório no cadastro.<br>";
        }
    
        if ($isUpdate && $novaSenha !== "" && strlen($novaSenha) < 6) {
            $errors .= "Erro: campo 'Nova Senha' deve ter pelo menos 6 caracteres.<br>";
        }
    
        if (strlen($matricula) < 3 || strlen($matricula) > 20) {
            $errors .= "Erro: campo 'Matrícula do Aluno' deve ter entre 3 e 20 caracteres.<br>";
        }
        if (strlen($nome) < 10 || strlen($nome) > 30) {
            $errors .= "Erro: campo 'Nome do Aluno' deve ter entre 10 e 30 caracteres.<br>";
        }
        if (strlen($cpf) < 11 || strlen($cpf) > 14) {
            $errors .= "Erro: campo 'CPF' inválido.<br>";
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors .= "Erro: campo 'E-mail' inválido.<br>";
        }
        if ($data_nascimento === "") {
            $errors .= "Erro: campo 'Data de Nascimento' inválido.<br>";
        }
        if (strlen($endereco) < 5 || strlen($endereco) > 100) {
            $errors .= "Erro: campo 'Endereço' deve ter entre 5 e 100 caracteres.<br>";
        }
        if (strlen($cidade) < 2 || strlen($cidade) > 80) {
            $errors .= "Erro: campo 'Cidade' deve ter entre 2 e 80 caracteres.<br>";
        }
        if (strlen($telefone) < 10 || strlen($telefone) > 25) {
            $errors .= "Erro: campo 'Telefone' deve ter entre 10 e 25 caracteres.<br>";
        }
    
        return $errors;
    }
    
    public function getTurmas() {
        $sql = "SELECT id_turma, nomeTurma FROM turma ORDER BY nomeTurma ASC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Validates and registers a new student in the database.
     * @param array $data Student form data.
     * @return bool|string True on success, or HTML error string on failure.
     */
    public function registerAluno($data) {
        $validationErrors = $this->validateAlunoData($data, false);
        if (!empty($validationErrors)) {
            return $validationErrors;
        }

        $matricula       = trim($data['matricula'] ?? '');
        $nome            = trim($data['nome'] ?? '');
        $cpf             = trim($data['cpf'] ?? '');
        $email           = trim($data['email'] ?? '');
        $data_nascimento = trim($data['data_nascimento'] ?? '');
        $endereco        = trim($data['endereco'] ?? '');
        $cidade          = trim($data['cidade'] ?? '');
        $telefone        = trim($data['telefone'] ?? '');
        $id_turma        = trim($data['Turma_id_turma'] ?? '');
        $senha           = $data['senha'] ?? '';
        $hashSenha       = password_hash($senha, PASSWORD_DEFAULT);

        try {
            $sql = "INSERT INTO aluno (matricula, nome, cpf, email, data_nascimento, endereco, cidade, telefone, Turma_id_turma, senha)
                    VALUES (:matricula, :nome, :cpf, :email, :data_nascimento, :endereco, :cidade, :telefone, :id_turma, :senha)";
            $stmt = $this->db->prepare($sql);
            $inserted = $stmt->execute([
                ':matricula'       => $matricula,
                ':nome'            => $nome,
                ':cpf'             => $cpf,
                ':email'           => $email,
                ':data_nascimento' => $data_nascimento,
                ':endereco'        => $endereco,
                ':cidade'          => $cidade,
                ':telefone'        => $telefone,
                ':id_turma'        => $id_turma,
                ':senha'           => $hashSenha
            ]);

            return $inserted ? true : "Erro ao cadastrar aluno.";
        } catch (PDOException $e) {
            error_log("Erro ao cadastrar aluno: " . $e->getMessage());
            return "Erro ao cadastrar aluno no banco de dados.";
        }
    }
}
