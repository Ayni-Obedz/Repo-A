<?php


namespace Homeland;


use Illuminate\Database\Connection;
use Illuminate\Database\Schema\Builder;
use Illuminate\Database\Schema\Grammars\MySqlGrammar;

class SB extends Builder {
	public function __construct()
	{
		global $wpdb;

		$host = 'mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset='.DB_CHARSET;
		$pdo = new \PDO($host, DB_USER, DB_PASSWORD);

		$connection = new Connection($pdo, $wpdb, $wpdb->prefix);
		$this->connection = $connection;
		$this->grammar = new MySqlGrammar();
	}

	public static function instance()
	{
		static $instance = false;

		if (!$instance) {
			$instance = new self();
		}

		return $instance;
	}
}