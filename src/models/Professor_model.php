<?php
require_once "config/conexao.php";

class ProfessorModel {
    private $db;

    public function __construct($conexao) {
        $this->db = $conexao;
    }

    /**
     * Retorna todos os professores cadastrados.
     * @return array Um array de arrays associativos, onde cada array representa um professor.
     */
    public function getAllProfessores() {
        $stmt = $this->db->query("SELECT * FROM professor");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Retorna um professor específico pelo seu ID.
     * @param int $id O ID do professor.
     * @return array|false Um array associativo com os dados do professor, ou false se não encontrado.
     */
    public function getProfessorById($id) {
        $stmt = $this->db->prepare("SELECT * FROM professor WHERE id_professor = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Atualiza os dados de um professor existente.
     * @param array $data Dados do professor para atualização.
     * @return bool True em caso de sucesso, false em caso de falha.
     */
    public function updateProfessor($data) {
        
        $validationErrors = $this->validateProfessorUpdateData($data);
        if (!empty($validationErrors)) {
            return $validationErrors;
        }
    
        $sql = "UPDATE professor SET 
                    registroProfessor = :registroProfessor, 
                    nome = :nome, 
                    email = :email, 
                    endereco = :endereco, 
                    telefone = :telefone";
    
        $params = [
            ':registroProfessor' => trim($data['registroProfessor'] ?? ''),
            ':nome'              => trim($data['nome'] ?? ''),
            ':email'             => trim($data['email'] ?? ''),
            ':endereco'          => trim($data['endereco'] ?? ''),
            ':telefone'          => trim($data['telefone'] ?? ''),
            ':id_professor'      => trim($data['id_professor'] ?? '')
        ];
    
        if (isset($data['novaSenha']) && !empty($data['novaSenha'])) {
            $hashSenha = password_hash($data['novaSenha'], PASSWORD_DEFAULT);
            $sql .= ", senha = :senha";
            $params[':senha'] = $hashSenha;
        }
    
        $sql .= " WHERE id_professor = :id_professor";
    
        try {
            $stmt = $this->db->prepare($sql);
            $updated = $stmt->execute($params);
            return $updated ? true : "Erro ao atualizar professor.";
        } catch (PDOException $e) {
            error_log("Erro ao atualizar professor: " . $e->getMessage());
            return "Erro ao atualizar professor no banco de dados.";
        }
    }
    /**
     * Deleta um professor do banco de dados.
     * @param int $id O ID do professor a ser deletado.
     * @return bool True em caso de sucesso, false em caso de falha.
     */
    public function deleteProfessor($id) {
        error_log("DEBUG: deleteProfessor no modelo - Tentando excluir ID: " . $id);
        try {
            $stmt = $this->db->prepare("DELETE FROM professor WHERE id_professor = :id");
            return $stmt->execute([':id' => $id]);
        } catch (PDOException $e) {
            error_log("Erro ao deletar professor: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Valida e registra um novo professor no banco de dados.
     * @param array $data Dados do professor (registroProfessor, nomeProfessor, etc.).
     * @return bool|string True se o registro for bem-sucedido, ou string com erros.
     */
    public function registerProfessor($data) {
        $validationErrors = $this->validateProfessorData($data);
        if (!empty($validationErrors)) {
            return $validationErrors;
        }

        $registro  = trim($data['registroProfessor'] ?? '');
        $nome      = trim($data['nomeProfessor'] ?? '');
        $email     = trim($data['emailProfessor'] ?? '');
        $endereco  = trim($data['enderecoProfessor'] ?? '');
        $telefone  = trim($data['telefoneProfessor'] ?? '');
        $senha     = $data['senha'] ?? '';
        $hashSenha = password_hash($senha, PASSWORD_DEFAULT);

        try {
            $sql = "INSERT INTO professor (registroProfessor, nome, email, endereco, telefone, senha)
                    VALUES (:registroProfessor, :nome, :email, :endereco, :telefone, :senha)";
            $stmt = $this->db->prepare($sql);
            $inserted = $stmt->execute([
                ':registroProfessor' => $registro,
                ':nome'              => $nome,
                ':email'             => $email,
                ':endereco'          => $endereco,
                ':telefone'          => $telefone,
                ':senha'             => $hashSenha
            ]);

            return $inserted ? true : "Erro ao cadastrar professor.";
        } catch (PDOException $e) {
            error_log("Erro ao cadastrar professor: " . $e->getMessage());
            return "Erro ao cadastrar professor no banco de dados.";
        }
    }

    /**
     * Valida os dados de entrada para o cadastro de professor.
     * @param array $data Os dados do formulário.
     * @return string Uma string contendo mensagens de erro HTML, vazia se não houver erros.
     */
    public function validateProfessorData($data) {
        $errors = "";

        $registro = trim($data["registroProfessor"] ?? "");
        $nome     = trim($data["nomeProfessor"] ?? "");
        $email    = trim($data["emailProfessor"] ?? "");
        $endereco = trim($data["enderecoProfessor"] ?? "");
        $telefone = trim($data["telefoneProfessor"] ?? "");
        $senha    = $data["senha"] ?? "";

        if ($registro === "" || $nome === "" || $email === "" ||
            $endereco === "" || $telefone === "" || $senha === "") {
            $errors .= "Todos os campos devem ser preenchidos.<br>";
        }

        if (strlen($registro) < 3 || strlen($registro) > 20) {
            $errors .= "Erro: campo 'Registro do Professor' deve ter entre 3 e 20 caracteres.<br>";
        }
        if (strlen($nome) < 10 || strlen($nome) > 30) {
            $errors .= "Erro: campo 'Nome do Professor' deve ter entre 10 e 30 caracteres.<br>";
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors .= "Erro: campo 'E-mail' inválido.<br>";
        }
        if (strlen($endereco) < 5 || strlen($endereco) > 100) {
            $errors .= "Erro: campo 'Endereço' deve ter entre 5 e 100 caracteres.<br>";
        }
        if (strlen($telefone) < 10 || strlen($telefone) > 25) {
            $errors .= "Erro: campo 'Telefone' deve ter entre 10 e 25 caracteres.<br>";
        }

        return $errors;
    }
}
?>
