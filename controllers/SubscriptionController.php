<?php

namespace app\controllers;

use app\forms\SubscriptionForm;
use app\services\SubscriptionService;
use RuntimeException;
use Yii;
use yii\web\BadRequestHttpException;
use yii\web\Controller;

/**
 * BookController implements the CRUD actions for Book model.
 */
class SubscriptionController extends Controller
{
    public function __construct(
        $id,
        $module,
        private SubscriptionService $subscriptionService,
        $config = []
    )
    {
        parent::__construct($id, $module, $config);
    }

    public function actionSubscribe()
    {
        $form = new SubscriptionForm();

        if (!$form->load(Yii::$app->request->post())) {
            throw new BadRequestHttpException();
        }

        if (!$form->validate()) {
            return $this->render('subscribe', [
                'formModel' => $form,
            ]);
        }

        try {
            $this->subscriptionService->createFromForm($form);
        } catch (RuntimeException $exception) {
            Yii::error($exception);

            return $this->redirect(['fail']);
        }

        return $this->redirect(['ok']);
    }

    public function actionOk()
    {
        return $this->render('ok');
    }

    public function actionFail()
    {
        return $this->render('fail');
    }
}