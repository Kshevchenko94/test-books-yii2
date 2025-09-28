<?php

namespace app\controllers;

use app\models\Subscribe;
use yii\db\Exception;
use yii\web\Controller;
use yii\web\Response;

class SubscribeController extends Controller
{
    /**
     * @param int $authorId
     * @return Response|string
     * @throws Exception
     */
    public function actionCreate(int $authorId): Response|string
    {
        $model = new Subscribe();

        if ($this->request->isPost) {
            $model->author_id = $authorId;
            if ($model->load($this->request->post()) && $model->save()) {
                return $this->redirect(['author/view', 'id' => $model->author_id]);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

}
