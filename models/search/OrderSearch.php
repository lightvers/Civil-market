<?php

namespace app\models\search;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Order;

class OrderSearch extends Order
{
    public function rules()
    {
        return [
            [['id', 'user_id', 'status_id'], 'integer'],
            [['order_number', 'comment', 'created_at'], 'safe'],
            [['total_amount'], 'number'],
        ];
    }

    public function scenarios()
    {
        return Model::scenarios();
    }

    public function search($params)
    {
        $query = Order::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => [
                    'created_at' => SORT_DESC, // Сначала новые
                ]
            ],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'id' => $this->id,
            'user_id' => $this->user_id,
            'status_id' => $this->status_id,
            'total_amount' => $this->total_amount,
        ]);

        $query->andFilterWhere(['like', 'order_number', $this->order_number])
              ->andFilterWhere(['like', 'comment', $this->comment])
              ->andFilterWhere(['like', 'created_at', $this->created_at]);

        return $dataProvider;
    }
}