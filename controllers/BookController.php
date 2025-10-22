<?php

namespace app\controllers;

use app\enum\UserRoleEnum;
use app\forms\BookForm;
use app\orchestrators\CreateBookOrchestrator;
use app\orchestrators\DeleteBookOrchestrator;
use app\orchestrators\UpdateBookOrchestrator;
use app\repositories\BookRepository;
use app\search\BookSearch;
use app\services\BookService;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\UploadedFile;

/**
 * BookController implements the CRUD actions for Book model.
 */
class BookController extends Controller
{
    public function __construct(
        $id,
        $module,
        private BookRepository $bookRepository,
        private BookService $bookService,
        private CreateBookOrchestrator $createBookOrchestrator,
        private UpdateBookOrchestrator $updateBookOrchestrator,
        private DeleteBookOrchestrator $deleteBookOrchestrator,
        $config = []
    )
    {
        parent::__construct($id, $module, $config);
    }

    /**
     * @inheritDoc
     */
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'actions' => ['create', 'update', 'delete'],
                        'roles' => [UserRoleEnum::USER->value],
                    ],
                    [
                        'allow' => true,
                        'actions' => ['index', 'view'],
                        'roles' => ['?', '@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        $searchModel = new BookSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->bookRepository->getOneById($id),
        ]);
    }

    public function actionCreate()
    {
        $form = new BookForm();

        if ($form->load($this->request->post())) {
            $form->generalPagePhotoFile = UploadedFile::getInstance($form, 'generalPagePhotoFile');

            if ($form->validate()) {
                $book = $this->createBookOrchestrator->createFromForm($form);

                return $this->redirect(['view', 'id' => $book->id]);
            }
        }

        return $this->render('create', [
            'formModel' => $form,
        ]);
    }

    public function actionUpdate($id)
    {
        $book = $this->bookRepository->getOneById($id);
        $form = $this->bookService->makeFormFromModel($book);

        if ($form->load($this->request->post())) {
            $this->updateBookOrchestrator->updateFromForm($book, $form);

            return $this->redirect(['view', 'id' => $book->id]);
        }

        return $this->render('update', [
            'formModel' => $form,
            'book' => $book,
        ]);
    }

    public function actionDelete($id)
    {
        $book = $this->bookRepository->getOneById($id);

        $this->deleteBookOrchestrator->delete($book);

        return $this->redirect(['index']);
    }
}