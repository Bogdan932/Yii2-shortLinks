<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "links".
 *
 * @property int $id
 * @property string $originalUrl
 * @property string $shortUrl
 * @property string|null $createdAt
 * @property string|null $updatedAt
 * @property string|null $deletedAt
 *
 * @property Redirect[] $redirects
 */
class Link extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'links';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['originalUrl'], 'required'],
            [['originalUrl'], 'url', 'defaultScheme' => 'https'],
            [['originalUrl'], 'checkUrlAvailable'],
            [['originalUrl', 'shortUrl'], 'string', 'max' => 255],
            [['shortUrl'], 'unique'],
        ];
    }

    public function checkUrlAvailable($attribute)
    {
        $ch = curl_init($this->$attribute);
        curl_setopt_array($ch, [
            CURLOPT_NOBODY         => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_TIMEOUT        => 10,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_USERAGENT      => 'Mozilla/5.0',
        ]);
        curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error    = curl_error($ch);
        curl_close($ch);

        if ($error || $httpCode === 0 || $httpCode >= 400) {
            $this->addError($attribute, 'URL is not accessible.');
        }
    }

    public function beforeSave($insert)
    {
        if (!parent::beforeSave($insert)) {
            return false;
        }

        if ($insert) {
            do {
                $this->shortUrl = substr(md5($this->originalUrl . microtime(true) . random_int(0, PHP_INT_MAX)), 0, 8);
            } while (static::find()->where(['shortUrl' => $this->shortUrl])->exists());
        }

        return true;
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'originalUrl' => 'Original Url',
            'shortUrl' => 'Short Url',
            'createdAt' => 'Created At',
            'updatedAt' => 'Updated At',
            'deletedAt' => 'Deleted At',
        ];
    }

    /**
     * Gets query for [[Redirects]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getRedirects()
    {
        return $this->hasMany(Redirect::class, ['linkId' => 'id']);
    }
}
