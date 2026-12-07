<?php

require_once "config/conexao.php";

class AuthModel {
    private $pdo;

    public function __construct() {

        global $conexao;
        $this->pdo = $conexao;
    }

    /**
     * Tenta autenticar um usuário (professor ou aluno) com base no login e senha.
     * @param string $login O email/login do usuário.
     * @param string $senhaDigitada A senha digitada pelo usuário.
     * @return array|false Retorna um array com 'type' (professor/aluno) e 'data' (dados do usuário), ou false se a autenticação falhar.
     */
    public function authenticate($login, $senhaDigitada) {

        $stmtProfessor = $this->pdo->prepare("SELECT id_professor, nome, email, senha FROM professor WHERE email = :login");
        $stmtProfessor->bindParam(':login', $login, PDO::PARAM_STR);
        $stmtProfessor->execute();

        if ($stmtProfessor->rowCount() === 1) {
            $professor = $stmtProfessor->fetch(PDO::FETCH_ASSOC);
            if (password_verify($senhaDigitada, $professor['senha'])) {
                return ['type' => 'professor', 'data' => $professor];
            }
        }

        $stmtAluno = $this->pdo->prepare("SELECT a.id_aluno, a.nome, a.email, a.senha, t.nomeTurma
                                           FROM aluno a
                                           JOIN turma t ON a.Turma_id_turma = t.id_turma
                                           WHERE a.email = :login");
        $stmtAluno->bindParam(':login', $login, PDO::PARAM_STR);
        $stmtAluno->execute();

        if ($stmtAluno->rowCount() === 1) {
            $aluno = $stmtAluno->fetch(PDO::FETCH_ASSOC);
            if (password_verify($senhaDigitada, $aluno['senha'])) {
                return ['type' => 'aluno', 'data' => $aluno];
            }
        }

        return false; 
    }

    //openweathermap
    /*
    public function getWeather($city = "Machado,BR") {
        $apiKey = "SUA_API_KEY_AQUI";
        $url = "https://api.openweathermap.org/data/2.5/weather?q=" . urlencode($city) . "&appid=$apiKey&units=metric&lang=pt_br";
        
        try {
        $response = file_get_contents($url);
            if ($response === FALSE) {
                return null;
            }
            $data = json_decode($response, true);
            return [
                'temperatura' => $data['main']['temp'] ?? null,
                'descricao' => $data['weather'][0]['description'] ?? null,
                'icone' => $data['weather'][0]['icon'] ?? null
            ];
        } catch (Exception $e) {
            error_log("Erro ao buscar clima: " . $e->getMessage());
            return null;
        }
    }*/

    public function getWeather($city = "Machado") {
        $latitude = -21.6845;
        $longitude = -45.922;

        $weatherUrl = "https://api.open-meteo.com/v1/forecast?latitude={$latitude}&longitude={$longitude}&current_weather=true&daily=temperature_2m_max,temperature_2m_min,sunrise,sunset&forecast_days=1&timezone=America%2FSao_Paulo&lang=pt";

        try {
            $weatherResponse = file_get_contents($weatherUrl);

            if ($weatherResponse === FALSE) {
                error_log("Erro ao buscar clima: file_get_contents falhou para URL: " . $weatherUrl);
                return null;
            }

            $weatherData = json_decode($weatherResponse, true);

            if (!isset($weatherData['current_weather'])) {
                error_log("Dados de clima 'current_weather' não encontrados na resposta da Open-Meteo.");
                return null;
            }

            $temp = $weatherData['current_weather']['temperature'];
            $weathercode = $weatherData['current_weather']['weathercode'];
            $tempMax = $weatherData['daily']['temperature_2m_max'][0] ?? null;
            $tempMin = $weatherData['daily']['temperature_2m_min'][0] ?? null;

            $sunrise = strtotime($weatherData['daily']['sunrise'][0]);
            $sunset = strtotime($weatherData['daily']['sunset'][0]);
            $currentTime = strtotime("now");

            $isDaytime = $currentTime >= $sunrise && $currentTime < $sunset;

            
            $weatherDescriptions = [
                0 => 'Céu limpo',
                1 => 'Principalmente limpo',
                2 => 'Parcialmente nublado',
                3 => 'Nublado',
                45 => 'Nevoeiro',
                48 => 'Nevoeiro de geada depositada',
                51 => 'Chuvisco leve',
                53 => 'Chuvisco moderado',
                55 => 'Chuvisco denso',
                56 => 'Chuvisco congelante leve',
                57 => 'Chuvisco congelante denso',
                61 => 'Chuva leve',
                63 => 'Chuva moderada',
                65 => 'Chuva forte',
                66 => 'Chuva congelante leve',
                67 => 'Chuva congelante forte',
                71 => 'Queda de neve leve',
                73 => 'Queda de neve moderada',
                75 => 'Queda de neve forte',
                77 => 'Grãos de neve',
                80 => 'Pancadas de chuva leve',
                81 => 'Pancadas de chuva moderada',
                82 => 'Pancadas de chuva violenta',
                85 => 'Pancadas de neve leve',
                86 => 'Pancadas de neve forte',
                95 => 'Trovoada leve ou moderada',
                96 => 'Trovoada com granizo leve',
                99 => 'Trovoada com granizo forte',
            ];

            $weatherEmojis = [
                0 => $isDaytime ? '☀️' : '🌙',       // Céu limpo
                1 => $isDaytime ? '🌤️' : '🌙',      // Principalmente limpo
                2 => '⛅',                          // Parcialmente nublado
                3 => '☁️',                         // Nublado
                45 => '🌫️',                        // Nevoeiro
                48 => '🌫️',                        // Nevoeiro de geada
                51 => '🌧️',
                53 => '🌧️',
                55 => '🌧️',
                56 => '🌧️',
                57 => '🌧️',
                61 => '☔',
                63 => '☔',
                65 => '☔',
                66 => '☔',
                67 => '☔',
                71 => '❄️',
                73 => '❄️',
                75 => '❄️',
                77 => '🌨️',
                80 => '🌦️',
                81 => '🌦️',
                82 => '🌧️',
                85 => '🌨️',
                86 => '🌨️',
                95 => '⛈️',
                96 => '⛈️',
                99 => '⛈️',
            ];

            return [
                'temperatura' => round($temp),
                'descricao' => $weatherDescriptions[$weathercode] ?? 'Condição desconhecida',
                'icone' => $weatherEmojis[$weathercode] ?? '❓',
                'temp_max' => round($tempMax),
                'temp_min' => round($tempMin),
            ];

        } catch (Exception $e) {
            error_log("Exceção ao buscar clima com Open-Meteo: " . $e->getMessage());
            return null;
        }
    } 
}