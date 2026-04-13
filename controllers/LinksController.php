<?php

namespace app\controllers;

use app\models\Link;
use Yii;

class LinksController extends ApiController
{
    public function actionIndex()
    {
        return Link::find()->all();
    }

    public function actionCreate()
    {
        $link = new Link();
        $link->load(Yii::$app->request->post(), '');

        $existing = Link::findOne(['originalUrl' => $link->originalUrl]);
        if ($existing !== null) {
            return [
                'id'          => $existing->id,
                'shortUrl'    => $existing->shortUrl,
                'originalUrl' => $existing->originalUrl,
            ];
        }

        if (!$link->validate()) {
            Yii::$app->response->statusCode = 422;
            return ['errors' => $link->errors];
        }

        if (!$link->save()) {
            Yii::$app->response->statusCode = 500;
            return ['errors' => $link->errors];
        }

        Yii::$app->response->statusCode = 201;
        return [
            'id' => $link->id,
            'shortUrl' => $link->shortUrl,
            'originalUrl' => $link->originalUrl,
        ];
    }


}
