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

## Resolution

### Prologue

When you start to think about E-commerce as a Developer, you're probably always going to think on how many data the 
application 
will deal daily. Based on that, you have to figure out how to scale and optimize as soon as possible because if not 
you're going to have a EXPENSIVE problem in the future.

### Database Model

First, let's figure out about how to model the database. Since we have a lot of different products, with different 
EAN (barcodes) and variations on colors, we have to think about how to scale all this data.

A product SHOULD HAVE at least one variation since we're receiving data from a clothes e-commerce, so when you 
register a new product you will register also a variation:

```
table: products
id: int
name: string
base_price: string
in_stock: bool
    
table: product_variations
id: int (variant_id)
product_id: int 
ean: string|int
price: int
data: json (item characteristics)
```

### It's all about MONEY(PHP)

We shouldn't use Decimal or Float numbers to handle numbers since we can lose a few cents, and no one likes to lose 
their money.

"If I had a dime for every time I've seen someone use FLOAT to store currency, I'd have $999.997634" -- Bill Karwin

There's a library called [MoneyPHP](https://github.com/moneyphp/money) that implement a Value Object for monetary 
transactions, so you can do all the math without worry in lose anything.


### Speed it UP! (Part 1)

One thing that really bothered me is the **file_get_contents()** method call. Well, it's fine for small files (1k ~ 
100mb) loaded in memory, since this method will drag all the data inside a variable. But we are talking about scale 
the application without break anything, right?

First, I like the idea of implement pointers with **fopen** and generators to make easier and readable 
implementation of pointers. An iterator "boilerplate" that helps you to improve loops implementation.

```php
function getRawProduct($file): Generator
{
    $fileStream = fopen($file, 'r');
    $header = false;
    try {
        while (($line = fgetcsv($fileStream, 4068, ';'))) {
            if(!$header) {
                $header = true;
                continue;
            }
            yield $line;
        }
    } finally {
        fclose($fileStream);
    }
}
```

### Speed it UP! (Part 2)

On the base project, there's a few questions that I saw on the Import Command related to querying: 

- Why I have a new PDO MySQL call on every batch?
- Why I have to check if a table exists?
- Why on every batch I have to erase all my database rows?
- How to use the in memory products to check the availability of an update query?

Basic understanding about the framework and applies everything into the project using Eloquent and Migrations. 
Thinking about how to update data, I have 1 Repository call to find my product and using this same call (if the 
product exists), I just have to verify if both payload has any difference and then run an update query.   

### Speed it UP! (DEV)

I had an "issue" when the testing part came, because I had only one file to test. Then I applied an argument to 
point where the file is, and it helped me to create more cases. 

Also, I tried to minimize the memory leak on this Import Command since the idea is to be faster and cleaner. There's 
a insignificant amount of leak until now, but probably I'll try to fix it later.

### Final Considerations

This project brings me some challenges that I miss in a while. Memory Management, Clean Code and some SOLID principles was one of the things that I looked for here.
I never studied parallelization on PHP so probably it gonna miss some value since we want to process tons of data but this will be my next study topic.
Also I did more implementations (that was not ordered so if I get some penality on this part that's ok) since I have this weekend to play with the project and I liked the proposal and probably will do more implementations based on this CSV or even a full project on my full time.
Thanks for the opportunity!
