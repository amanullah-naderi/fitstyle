<?php
/*
FitStyle
*/
namespace app\core;
use Exception;

class Model
{
    protected array $attributes = array();
    public function __construct($dbData)
    {
        foreach ($this->attributes as $key => $value) {
            if (isset($dbData[$key])) {
                $this->attributes[$key] = $dbData[$key];
            }
        }
    }
    /**
     * @throws Exception
     */
    public function __get($key)
    {
        if (isset($this->attributes[$key])) {
            return $this->attributes[$key];
        }
        throw new Exception('Kein Wert für den Schlüssel ' . $key . ' gefunden');
    }
    public function __set($key, $value)
    {
        if (isset($this->attributes[$key])) {
            $this->attributes[$key] = $value;
        } else {
            throw new Exception('Ungültiger Zugriff!');
        }
    }
}
//