<?php

namespace app\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;
use yii\filters\VerbFilter;
use app\models\LoginForm;
use app\models\SignUpForm;      
use app\models\ContactForm;
use app\models\Category;
use app\models\Product;
use app\models\ProductSpec;
use app\models\Service;
use app\models\ContactMessage;
use app\models\Cart;
use yii\helpers\ArrayHelper;

class SiteController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['logout'],
                'rules' => [
                    [
                        'actions' => ['logout'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
            'captcha' => [
            'class' => 'yii\captcha\CaptchaAction',
            'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
            'minLength' => 4,
            'maxLength' => 6,
            'width' => 120,
            'height' => 40,
            'padding' => 5,
        ],
        ];
    }

    /**
     * Displays homepage.
     *
     * @return string
     */
    public function actionIndex()
    {
        $categories = Category::find()->orderBy(['sort_order' => SORT_ASC])->all();
        $popularProducts = Product::find()
            ->where(['status_id' => 1])
            ->orderBy(['created_at' => SORT_DESC])
            ->limit(8)
            ->all();
        $services = Service::find()->all();

        return $this->render('index', [
            'categories' => $categories,
            'popularProducts' => $popularProducts,
            'services' => $services,
        ]);
    }

    /**
     * Просмотр детальной страницы услуги
     */
    public function actionService($id)
    {
        $service = Service::findOne($id);
        
        if (!$service) {
            throw new \yii\web\NotFoundHttpException('Услуга не найдена');
        }

        return $this->render('service', [
            'service' => $service,
        ]);
    }

    /**
     * Login action.
     *
     * @return Response|string
     */
    public function actionLogin()
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $model = new LoginForm();
        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            if (Yii::$app->user->identity->role === 'admin') {
                return $this->redirect(['/admin/default/index']);
            }
            return $this->goBack();
        }

        $model->password = '';
        return $this->render('login', [
            'model' => $model,
        ]);
    }

    /**
     * Signup action.
     *
     * @return Response|string
     */
    public function actionSignup()
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $model = new SignUpForm();        
        
        if ($model->load(Yii::$app->request->post())) {
            if ($user = $model->signup()) {
                if (Yii::$app->getUser()->login($user)) {
                    Yii::$app->session->setFlash('success', 'Регистрация прошла успешно!');
                    return $this->goHome();
                }
            } else {
                // Если регистрация не удалась, выводим ошибки
                Yii::$app->session->setFlash('error', 'Ошибка при регистрации. Проверьте правильность введенных данных.');
            }
        }

        return $this->render('signup', [
            'model' => $model,
        ]);
    }

    /**
     * Logout action.
     *
     * @return Response
     */
    public function actionLogout()
    {
        Yii::$app->user->logout();
        return $this->goHome();
    }
    
    /**
     * Displays contact page.
     *
     * @return Response|string
     */
    public function actionContact()
    {
        $model = new ContactForm();
        
        // Если пользователь авторизован, заполняем его данные
        if (!Yii::$app->user->isGuest) {
            $model->fillUserData();
        }
        
        if ($model->load(Yii::$app->request->post()) && $model->contact(Yii::$app->params['adminEmail'])) {
            Yii::$app->session->setFlash('contactFormSubmitted');
            return $this->refresh();
        }
        
        return $this->render('contact', [
            'model' => $model,
        ]);
    }

    /**
     * Displays messages page (for admin).
     *
     * @return string|Response
     */
    public function actionMessages()
    {
        if (Yii::$app->user->isGuest || Yii::$app->user->identity->role !== 'admin') {
            return $this->goHome();
        }
        
        $messages = ContactMessage::find()->orderBy(['created_at' => SORT_DESC])->all();
        
        return $this->render('messages', [
            'messages' => $messages,
        ]);
    }
    
    /**
     * Displays about page.
     *
     * @return string
     */
    public function actionAbout()
    {
        // Получаем последние 12 сообщений из обратной связи
        $messages = ContactMessage::find()
            ->orderBy(['created_at' => SORT_DESC])
            ->limit(12)
            ->all();
        
        return $this->render('about', [
            'messages' => $messages,
        ]);
    }

    /**
     * Displays team page.
     *
     * @return string
     */
    public function actionTeam()
    {
        return $this->render('team');
    }

    /**
     * Displays catalog page with products.
     *
     * @param int|null $category_id
     * @return string
     */
    public function actionCatalog($category_id = null)
    {
        $query = Product::find()->where(['status_id' => 1]);
        
        if ($category_id) {
            $query->andWhere(['category_id' => $category_id]);
            $category = Category::findOne($category_id);
            $this->view->title = $category ? $category->name : 'Каталог';
        }
        
        $specFilters = $this->getSpecFilters();
        $selectedFilters = Yii::$app->request->get('filters', []);
        
        if (!empty($selectedFilters)) {
            foreach ($selectedFilters as $specName => $values) {
                $values = (array)$values;
                $query->joinWith(['productSpecs' => function($q) use ($specName, $values) {
                    $q->andWhere(['spec_name' => $specName, 'spec_value' => $values]);
                }]);
            }
        }
        
        $countQuery = clone $query;
        $currentPage = Yii::$app->request->get('page', 0);
        
        $pagination = new \yii\data\Pagination([
            'totalCount' => $countQuery->count(),
            'pageSize' => 9,
            'pageSizeParam' => false,
            'page' => $currentPage,
        ]);
        
        $products = $query->offset($pagination->offset)
            ->limit($pagination->limit)
            ->orderBy(['created_at' => SORT_DESC])
            ->all();
        
        $categories = Category::find()->orderBy(['sort_order' => SORT_ASC])->all();

        return $this->render('catalog', [
            'products' => $products,
            'categories' => $categories,
            'selectedCategory' => $category_id,
            'specFilters' => $specFilters,
            'selectedFilters' => $selectedFilters,
            'pagination' => $pagination,
        ]);
    }

    /**
     * Displays categories page.
     *
     * @return string
     */
    public function actionCategories()
    {
        $categories = Category::find()->orderBy(['sort_order' => SORT_ASC])->all();
        $services = Service::find()->all();

        return $this->render('categories', [
            'categories' => $categories,
            'services' => $services,
        ]);
    }

    /**
     * Displays single product page.
     *
     * @param int $id
     * @return string
     * @throws \yii\web\NotFoundHttpException
     */
    public function actionProduct($id)
    {
        $product = Product::findOne($id);
        
        if (!$product) {
            throw new \yii\web\NotFoundHttpException('Товар не найден');
        }

        $specs = $product->productSpecs;

        return $this->render('product', [
            'product' => $product,
            'specs' => $specs,
        ]);
    }

    /**
     * Получает все уникальные значения характеристик для фильтров
     *
     * @return array
     */
    private function getSpecFilters()
    {
        $specs = ProductSpec::find()
            ->select(['spec_name', 'spec_value'])
            ->distinct()
            ->orderBy(['spec_name' => SORT_ASC, 'spec_value' => SORT_ASC])
            ->all();
        
        $filters = [];
        foreach ($specs as $spec) {
            $filters[$spec->spec_name][] = $spec->spec_value;
        }
        
        return $filters;
    }
    
    /**
 * AJAX поиск товаров для каталога
 */
public function actionSearchProducts()
{
    Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
    
    $query = Yii::$app->request->get('q', '');
    $query = trim($query);
    
    if (strlen($query) < 2) {
        return [
            'success' => true,
            'products' => [],
            'totalCount' => 0,
            'query' => $query
        ];
    }
    
    $searchTerm = '%' . $query . '%';
    
    // Поиск товаров
    $productsQuery = Product::find()
        ->where(['like', 'name', $searchTerm, false])
        ->orWhere(['like', 'description', $searchTerm, false]);
    
    $totalCount = $productsQuery->count();
    $products = $productsQuery->limit(20)->all();
    
    // Получаем корзину пользователя
    $cartItems = [];
    if (!Yii::$app->user->isGuest) {
        $cart = \app\models\Cart::find()->where(['user_id' => Yii::$app->user->id])->one();
        if ($cart) {
            $cartItems = \yii\helpers\ArrayHelper::map($cart->cartItems, 'product_id', function($item) {
                return [
                    'id' => $item->id,
                    'quantity' => $item->quantity
                ];
            });
        }
    }
    
    $resultProducts = [];
    foreach ($products as $product) {
        $specs = [];
        foreach ($product->productSpecs as $spec) {
            $specs[] = [
                'spec_name' => $spec->spec_name,
                'spec_value' => $spec->spec_value
            ];
        }
        
        $cartItem = $cartItems[$product->id] ?? null;
        
        $resultProducts[] = [
            'id' => $product->id,
            'name' => $product->name,
            'price' => $product->price,
            'image_url' => $product->image_url ?: '/img/item.png',
            'url' => \yii\helpers\Url::to(['/site/product', 'id' => $product->id]),
            'stock_quantity' => $product->stock_quantity ?? 0,
            'specs' => $specs,
            'in_cart' => $cartItem !== null,
            'cart_item_id' => $cartItem['id'] ?? null,
            'cart_quantity' => $cartItem['quantity'] ?? null,
        ];
    }
    
    return [
        'success' => true,
        'products' => $resultProducts,
        'totalCount' => $totalCount,
        'query' => $query
    ];
}

    /**
     * Displays pay and delivery page.
     *
     * @return string
     */
    public function actionPayDelivery()
    {
        return $this->render('pay-delivery');
    }

    /**
     * Displays sales page.
     *
     * @return string
     */
    public function actionSales()
    {
        return $this->render('sales');
    }
}