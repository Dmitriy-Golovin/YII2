<?php

namespace app\modules\admin;

use app\common\event\CalculateAlbumStorageEvent;
use app\common\event\DestroyStorageEvent;
use app\components\StorageSizeComponent;
use app\components\user\Payments;
use app\models\Album;
use app\models\AlbumItem;
use app\models\Payment;
use yii\base\Event;
use yii\db\AfterSaveEvent;

/**
 * admin module definition class
 */
class Module extends \yii\base\Module
{
    /**
     * {@inheritdoc}
     */
    public $controllerNamespace = 'app\modules\admin\controllers';

    public $menu = [

    ];

    /**
     * {@inheritdoc}
     */
    public function init()
    {
        parent::init();
        Event::on(AlbumItem::class, AlbumItem::EVENT_MODEL_CHANGED, function(CalculateAlbumStorageEvent $event) {
            /** @var Album $albumModel */
            $albumModel = $event->sender;

            $component = new StorageSizeComponent(['album' => $albumModel]);
            $albumSize = $component->getAlbumSize();

            $albumModel->storage_size_kb = $albumSize;

            if (!$albumModel->isStorageTouched()) {
                $albumModel->touchStorage();
            }

            $albumModel->save();
        });

        /*
         * Удаляет весь storage альбома при удалении альбома из БД
         */
        Event::on(Album::class, Album::EVENT_DESTROY_STORAGE, function(DestroyStorageEvent $event) {
            /** @var Album $albumModel */
            $albumModel = $event->sender;

            $component = new StorageSizeComponent(['album' => $albumModel]);
            $component->destroyStorage();
        });

        Event::on(Payment::class, Payment::EVENT_AFTER_INSERT, function(AfterSaveEvent $event) {
            /** @var Payment $paymentModel */
            $paymentModel = $event->sender;

            $paymentsComponent = new Payments();
            $paymentsComponent->onPaymentCreated($paymentModel);
        });

        // событие для перехвата изменение модели оплат
        Event::on(Payment::class, Payment::EVENT_AFTER_UPDATE, function(AfterSaveEvent $event) {
            /** @var Payment $paymentModel */
            $paymentModel = $event->sender;

            if (!isset($event->changedAttributes['status'])) {
                return ;
            }

            $paymentsComponent = new Payments();
            $paymentsComponent->onPaymentChanged($event->changedAttributes['status'], $paymentModel);
        });
    }
}
