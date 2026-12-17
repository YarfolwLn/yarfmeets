<?php

namespace app\controllers;

use yii\rest\Controller;
use yii\widgets\ActiveForm;

/**
 * Базовый контроллер с общими методами для всех контроллеров API
 */
class FunctionController extends Controller
{
    /**
     * Формирует JSON-ответ с заданным статус-кодом
     * @param int $code HTTP статус-код
     * @param mixed $data Тело ответа
     * @return \yii\web\Response
     */
    public function send($code, $data)
    {
        $response = $this->response;
        $response->format = \yii\web\Response::FORMAT_JSON;
        $response->data = $data;
        $response->statusCode = $code;
        return $response;
    }

    /**
     * Формирует ответ с ошибкой валидации (код 422)
     * @param \yii\base\Model $model Модель для валидации
     * @return \yii\web\Response
     */
    public function validation($model)
    {
        $error = [
            'error' => [
                'code' => 422,
                'message' => 'Validation error',
                'errors' => ActiveForm::validate($model)
            ]
        ];
        return $this->send(422, $error);
    }
}
