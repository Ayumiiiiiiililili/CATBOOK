<?php
/*
* Configuração dos parâmetros de conexão com o banco de dados
*/
define('SGBD', 'mysql');      // Tipo do banco de dados
define('HOST', 'localhost');  // Host do banco
define('DBNAME', 'banco');    // Nome do banco
define('CHARSET', 'utf8');    // Charset
define('USER', 'root');       // Usuário
define('PASSWORD', '');       // Senha
define('SERVER', '');         // Sistema operacional do servidor

/**
 * Classe de conexão PDO Singleton
 */
class conexao {

    // Instância estática da conexão PDO
    private static $pdo;

    // Construtor privado para evitar instanciação externa
    private function __construct() {}

    /**
     * Verifica se a extensão PDO do SGBD está habilitada
     */
    private static function verificaExtensao() {
        switch(SGBD) {
            case 'mysql':
                $extensao = 'pdo_mysql';
                break;
            case 'mssql':
                $extensao = (SERVER == 'linux') ? 'pdo_dblib' : 'pdo_sqlsrv';
                break;
            case 'postgre':
                $extensao = 'pdo_pgsql';
                break;
        }
        if(!extension_loaded($extensao)) {
            echo "<h1>Extensão {$extensao} não habilitada!</h1>";
            exit();
        }
    }

    /**
     * Retorna uma instância única de conexão PDO
     */
    public static function getInstance() {
        self::verificaExtensao();
        if (!isset(self::$pdo)) {
            try {
                $opcoes = array(\PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES UTF8');
                switch (SGBD) {
                    case 'mysql':
                        self::$pdo = new \PDO("mysql:host=" . HOST . "; dbname=" . DBNAME . ";", USER, PASSWORD, $opcoes);
                        break;
                    case 'mssql':
                        if(SERVER == 'linux') {
                            self::$pdo = new \PDO("dblib:host=" . HOST . "; database=" . DBNAME . ";", USER, PASSWORD, $opcoes);
                        } else {
                            self::$pdo = new \PDO("sqlsrv:server=" . HOST . "; database=" . DBNAME . ";", USER, PASSWORD, $opcoes);
                        }
                        break;
                    case 'postgre':
                        self::$pdo = new \PDO("pgsql:host=" . HOST . "; dbname=" . DBNAME . ";", USER, PASSWORD, $opcoes);
                        break;
                }
                self::$pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
            } catch (PDOException $e) {
                print "Erro: " . $e->getMessage();
            }
        }
        return self::$pdo;
    }

    /**
     * Verifica se está conectado ao banco
     */
    public static function isConectado() {
        return self::$pdo ? true : false;
    }
}
 \PDO::ERRMODE_EXCEPTION);
  } catch (PDOException $e) {
  print "Erro: " . $e->getMessage();
  }
  }
  return self::$pdo;
  }
  public static function isConectado(){
 
  if(self::$pdo):
  return true;
  else:
  return false;
  endif;
  }
 }
