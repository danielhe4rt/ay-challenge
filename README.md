# AboutYou PHP Coding Challenge

This is a test project within our technical recruiting process.

Please provide your solution by creating a pull request **against the fork you created** (and not against the repository
you forked from) and grant access to the github users that tech recruiting asked you to invite.

In doubt of requirements clarification just send an email with your questions.

After finishing the tasks, please let the tech recruiting team now, so that they can trigger the next steps.

Make sure your results are not being indexed publicly (e.g. no github, no public blog post...).

Completing the tasks should not take longer than 2 hours.


## Preconditions

### Knowledge
  
You will be tested within the following areas of PHP development:

* Basic understanding of PHP's OOP implementation, including interfaces and design patterns
* Namespaces, closures/anonymous functions
* Coping with JSON as data format
* MySQL
* How to process workloads fast 


### Technical

Although the coding challenge has been set up as a Laravel project, you do not need to have framework experience as
the only custom code so far resides in `app/Console/Commands/ImportProducts.php`. Nonetheless, structuring your code
according to Laravel's standards is a plus.

You need at least PHP 8 with Composer and a MySQL database. If you have Docker installed, you can simply run 
`docker-compose up` to start the MySQL server on port 13311 and `docker-compose run --rm aboutyou-cli bash` to enter
the CLI container.


## About this Project

The `ImportProducts.php` is the only class of this project. It's a Laravel command having the purpose to import products 
from a feed (`products1.csv`) into this project's database table:

    CREATE TABLE `products` (
      `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
      `name` varchar(255) DEFAULT NULL,
      `in_stock` tinyint(1) DEFAULT NULL,
      `price` decimal(7,2) DEFAULT NULL,
      PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8;

You can execute it with `php artisan import:products` (in the CLI container when using Docker).

Assume that this command is being executed every hour automatically via cron to update products in the database.
Furthermore, assume that only about 1% of products change with every execution.

Be aware that the code intentionally contains some mistakes.


### Task 1: Refactor!

Restructure the code in the way you think it should be structured. This might include splitting code into different 
files, validating data, testing things etc., but also do not overcomplicate things - you shouldn't spend too much time 
on this.


### Task 2: Delete outdated products!

Assume that the product feed's contents change regularly. New products are added and old ones are removed. 
Add to the command that products which do no longer exist in the feed are being removed from the database.
 

### Task 3: Understand the data!

Take a closer look at the data in the CSV file. 
Understand, why there are 24 records with title "Stretchige Skinny Jeans 'Molly'" in the database after having imported 
`products1.csv`. Write a few sentences here in this README.md, how the database should be restructured to reflect the
file contents.


### Task 4: Speed it up!

Assume that the program would optimize every single product before it is being added to the database (synonyms would be 
added, related products would be identified, etc.) and that this optimization would take roughly three seconds per 
product. 

In this README.md write a few sentences about how we could process the products from the feed faster - assume there 
would be a few hundred thousand rows! Think about query optimization, parallelization, caching etc.
