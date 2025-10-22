<?php
/**
 * @link https://www.yiiframework.com/
 * @copyright Copyright (c) 2008 Yii Software LLC
 * @license https://www.yiiframework.com/license/
 */

namespace app\commands;

use app\enum\UserStatusEnum;
use app\models\Author;
use app\models\AuthorBook;
use app\models\Book;
use app\models\User;
use Faker\Factory;
use Faker\Generator;
use RuntimeException;
use Yii;
use yii\console\Controller;
use yii\console\ExitCode;

class DataController extends Controller
{
    private Generator $faker;

    public function __construct($id, $module, $config = [])
    {
        parent::__construct($id, $module, $config);

        $this->faker = Factory::create();
    }

    /**
     * Заполнение данными
     * @return int Exit code
     */
    public function actionIndex()
    {
        $this->createUser();
        $this->makeRbac();
        $authorIds = $this->generateAuthors();
        $booksIds = $this->generateBook();
        $this->generateAuthorBookRelations($authorIds, $booksIds);

        return ExitCode::OK;
    }

    private function createUser(): void
    {
        $user = new User();
        $user->username = 'admin';
        $user->generateAuthKey();
        $user->setPassword('admin');
        $user->email = 'admin@te.st';
        $user->status = UserStatusEnum::ACTIVE->value;

        if ($user->save()) {
            throw new RuntimeException('Model not saved');
        }
    }

    private function generateAuthors(): array
    {
        $authorsIds = [];

        for ($i = 0; $i < 100; $i++) {
            $author = new Author();
            $author->first_name = $this->faker->firstName;
            $author->last_name = $this->faker->lastName;

            if (random_int(0, 1)) {
                $author->middle_name = $this->faker->firstName;
            }

            if (!$author->save()) {
                throw new RuntimeException('Author save failed');
            }

            $authorsIds[] = $author->primaryKey;
        }

        return $authorsIds;
    }

    private function generateBook(): array
    {
        $booksIds = [];

        for ($i = 0; $i < 1000; $i++) {
            $book = new Book();
            $book->title = $this->faker->text();
            $book->release_year = $this->faker->year;
            $book->isbn = random_int(1000000000000, 9999999999999);
            $book->general_page_photo_path = $this->faker->imageUrl();
            $book->has_in_stock = random_int(0, 1);
            $book->created_by = 1;
            $book->updated_by = 1;

            if (!$book->save()) {
                throw new RuntimeException('Book save failed');
            }

            $booksIds[] = $book->primaryKey;
        }

        return $booksIds;
    }

    private function generateAuthorBookRelations(array $authorIds, array $bookIds): void
    {
        foreach ($bookIds as $bookId) {
            for ($i = 0; $i < random_int(1, 4); $i++) {
                shuffle($authorIds);
                $relation = new AuthorBook();
                $relation->author_id = $authorIds[0];
                $relation->book_id = $bookId;

                if (!$relation->save()) {
                    throw new RuntimeException('Relation save failed');
                }
            }
        }
    }

    private function makeRbac()
    {
        $auth = Yii::$app->getAuthManager();
        $auth->removeAll();

        $site = $auth->createPermission('site');
        $site->description = 'Site';
        $auth->add($site);

        $userRole = $auth->createRole('user');
        $userRole->description = 'User';
        $auth->add($userRole);

        $guest = $auth->createRole('guest');
        $guest->description = 'Guest';
        $auth->add($guest);

        $auth->addChild($guest, $userRole);
        $auth->addChild($guest, $site);

        $auth->assign($userRole, 1);
    }
}
