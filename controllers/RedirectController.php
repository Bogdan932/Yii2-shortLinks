<?php

namespace app\controllers;

use app\models\Link;
use app\models\Redirect;
use Yii;
use yii\web\Controller;

class RedirectController extends Controller
{
    public function actionIndex($shortUrl)
    {
        $link = Link::findOne(['shortUrl' => $shortUrl]);

        if ($link === null) {
            Yii::$app->response->statusCode = 404;
            return $this->asJson(['error' => 'Link not found']);
        }

        $ip = Yii::$app->request->userIP;

        $redirect = Redirect::findOne(['linkId' => $link->id, 'ip' => $ip]);

        if ($redirect === null) {
            $redirect = new Redirect();
            $redirect->linkId = $link->id;
            $redirect->ip = $ip;
            $redirect->count = 1;
        } else {
            $redirect->count += 1;
        }

        $redirect->save();

        return $this->redirect($link->originalUrl);
    }
}
