<?php

namespace app\controllers;

use app\repositories\AuthorRepository;
use Yii;
use yii\web\Controller;
use yii\web\Response;

/**
 * BookController implements the CRUD actions for Book model.
 */
class ReportController extends Controller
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

    public function actionTop(?int $year = null)
    {
        if (is_null($year)) {
            $year = (int)date('Y');
        }

        $report = $this->authorRepository->reportByYear($year);

        return $this->render('top', [
            'year' => $year,
            'report' => $report,
        ]);
    }
}