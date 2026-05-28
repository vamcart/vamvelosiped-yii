<?php
/**
 * Created by PhpStorm.
 * User: x
 * Date: 10.07.16
 * Time: 9:30
 */

namespace app\components;


use yii\di\Instance;
use yii\web\Session;

trait SessionTrait
{
    /**
     * Session component
     * @var string|Session
     */
    public $session = 'session';
    protected $_params = [];
    protected $sessionId = __CLASS__;

    public function removeFromSession() {
        unset($this->session[$this->sessionId]);
    }
    /**
     * Loads cart from session
     */
    public function loadFromSession()
    {
        $this->session = Instance::ensure($this->session, Session::className());
        if (isset($this->session[$this->sessionId]))
            $this->setSerialized($this->session[$this->sessionId]);
    }

    /**
     * Saves cart to the session
     */
    public function saveToSession()
    {
        $this->session = Instance::ensure($this->session, Session::className());
        $this->session[$this->sessionId] = $this->getSerialized();
    }

    /**
     * Sets cart from serialized string
     * @param string $serialized
     */
    public function setSerialized($serialized)
    {
        $this->_params = unserialize($serialized);
    }
    /**
     * Returns cart positions as serialized items
     * @return string
     */
    public function getSerialized()
    {
        return serialize($this->_params);
    }
}