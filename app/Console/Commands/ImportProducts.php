<?php

namespace App\Console\Commands;

use Exception;
use Illuminate\Console\Command;
use PDO;
use PDOException;

class ImportProducts extends Command
{
    /** @var string */
    protected $signature = 'import:products';

    /** @var string */
    protected $description = 'Imports a merchant\'s products into our database for further processing';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $contents = file_get_contents('products1.csv');
        $lines = explode("\n", $contents);

        $i = 0;

        foreach ($lines as $line) {

            $i++;

            $fields = explode(';', $line);

            $pdo = new PDO('mysql:dbname=aboutyou_php_coding_challenge;host=aboutyou-mysql;port=3306', 'root', 'secret');

            // Create table if it does not exist
            try {
                $query = $pdo->prepare("SELECT COUNT(*) AS c from products");
                $query->execute();
            } catch (PDOException $e) {
                if ($e->getCode() === '42S02') {
                    $query = $pdo->prepare("
                        CREATE TABLE `products` (
                            `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
                            `name` varchar(255) DEFAULT NULL,
                            `in_stock` tinyint(1) DEFAULT NULL,
                            `price` decimal(7,2) DEFAULT NULL,
                            PRIMARY KEY (`id`)
                        ) ENGINE=InnoDB DEFAULT CHARSET=utf8;");
                    $query->execute();
                }
            }

            // Skip header row
            if ($i === 1) {
                continue;
            }

            try {
                $query = $pdo->prepare("SELECT COUNT(*) AS c from products WHERE id=?");
                $result = $query->execute([$fields[0]]);
                if ($query->rowCount()) {
                    $pdo->query('DELETE FROM products WHERE id = "' . $fields[0] . '"');
                    print('Deleted product which already existed to recreate it.');
                }

                $query = $pdo->prepare('INSERT INTO products (id, name, in_stock, price) VALUES (?, ?, ?, ?)');
                $result = $query->execute([$fields[0], ($fields[4] ?? ''), (($fields[12] ?? '') == '"in stock"' ? 1 : 0), ($fields[166] ?? '')]);
            } catch (Exception $e) {}

            // TODO: Remove products which do no longer exist in the feed from the database.
        }

        die('Updated ' . $i . ' products.');
    }
}
