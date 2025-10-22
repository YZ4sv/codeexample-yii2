<?php

namespace app\controllers;

use app\repositories\AuthorRepository;
use Yii;
use yii\web\Controller;
use yii\web\Response;

/**
 * BookController implements the CRUD actions for Book model.
 */
class AuthorController extends Controller
{
    public function __construct(
        $id,
        $module,
        private AuthorRepository $authorRepository,
        $config = []
    )
    {
        parent::__construct($id, $module, $config);
    }

    public function actionAjaxSearch($q = null, $id = null)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $result = [];

        if ($id !== null) {
            $author = $this->authorRepository->findOneById($id);

            if ($author !== null) {
                $result[] = ['id' => $author->id, 'text' => $author->getFullName()];
            }
        }

        if ($q !== null) {
            $authors = $this->authorRepository->findAllByFullName($q);

            foreach ($authors as $author) {
                $result[] = ['id' => $author->id, 'text' => $author->getFullName()];
            }
        }

        return ['results' => $result];
    }
}