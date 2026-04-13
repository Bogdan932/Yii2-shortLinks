<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "redirects".
 *
 * @property int $id
 * @property int $linkId
 * @property string $ip
 * @property int|null $count
 * @property string|null $createdAt
 * @property string|null $updatedAt
 * @property string|null $deletedAt
 *
 * @property Link $link
 */
class Redirect extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'redirects';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['deletedAt'], 'default', 'value' => null],
            [['count'], 'default', 'value' => 0],
            [['linkId', 'ip'], 'required'],
            [['linkId', 'count'], 'integer'],
            [['createdAt', 'updatedAt', 'deletedAt'], 'safe'],
            [['ip'], 'string', 'max' => 45],
            [['linkId'], 'exist', 'skipOnError' => true, 'targetClass' => Link::class, 'targetAttribute' => ['linkId' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'linkId' => 'Link ID',
            'ip' => 'Ip',
            'count' => 'Count',
            'createdAt' => 'Created At',
            'updatedAt' => 'Updated At',
            'deletedAt' => 'Deleted At',
        ];
    }

    /**
     * Gets query for [[Link]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getLink()
    {
        return $this->hasOne(Link::class, ['id' => 'linkId']);
    }

}
