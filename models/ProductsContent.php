<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "products_content".
 *
 * @property integer $content_id
 * @property integer $products_id
 * @property string $group_ids
 * @property string $content_name
 * @property string $content_file
 * @property string $content_link
 * @property integer $languages_id
 * @property integer $content_read
 * @property string $file_comment
 */
class ProductsContent extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'products_content';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['products_id', 'languages_id', 'content_read'], 'integer'],
            [['group_ids', 'content_link', 'file_comment'], 'string'],
            [['content_file'], 'required'],
            [['content_name', 'content_file'], 'string', 'max' => 255],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'content_id' => 'Content ID',
            'products_id' => 'Products ID',
            'group_ids' => 'Group Ids',
            'content_name' => 'Content Name',
            'content_file' => 'Content File',
            'content_link' => 'Content Link',
            'languages_id' => 'Languages ID',
            'content_read' => 'Content Read',
            'file_comment' => 'File Comment',
        ];
    }
}
